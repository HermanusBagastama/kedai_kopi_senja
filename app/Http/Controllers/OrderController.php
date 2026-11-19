<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Menu;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    // Menampilkan daftar pesanan
    public function index(Request $request)
    {
        $orders = Order::with(['user', 'items.menu'])
            ->latest()
            ->get();

        if ($request->expectsJson()) {
            return response()->json($orders);
        }

        return view('orders.index', compact('orders'));
    }

    // Menampilkan form pembuatan pesanan
    public function create(Request $request)
    {
        $menus = Menu::with('recipes.ingredient')->get();

        if ($request->expectsJson()) {
            return response()->json([
                'menus' => $menus,
            ]);
        }

        return view('orders.create', compact('menus'));
    }

    // Membuat pesanan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.menu_id' => [
                'required',
                'integer',
                'distinct',
                'exists:menus,id',
            ],
            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
                'max:999999',
            ],
        ]);

        $order = DB::transaction(function () use ($validated) {
            $preparedItems = [];
            $requiredIngredients = [];
            $subtotalCents = 0;

            // 1. Periksa seluruh menu dan kumpulkan kebutuhan bahan.
            foreach ($validated['items'] as $item) {
                $menu = Menu::with('recipes.ingredient')
                    ->findOrFail($item['menu_id']);

                if (!$menu->is_active) {
                    throw ValidationException::withMessages([
                        'items' => "Menu {$menu->name} sedang tidak aktif.",
                    ]);
                }

                if ($menu->recipes->isEmpty()) {
                    throw ValidationException::withMessages([
                        'items' => "Menu {$menu->name} belum memiliki resep.",
                    ]);
                }

                $quantity = (int) $item['quantity'];

                $unitPriceCents = (int) round(
                    (float) $menu->price * 100
                );

                $subtotalCents += $unitPriceCents * $quantity;

                foreach ($menu->recipes as $recipe) {
                    $ingredientId = $recipe->ingredient_id;

                    $requiredMilli = (int) round(
                        (float) $recipe->quantity * $quantity * 1000
                    );

                    $requiredIngredients[$ingredientId] =
                        ($requiredIngredients[$ingredientId] ?? 0)
                        + $requiredMilli;
                }

                $preparedItems[] = [
                    'menu' => $menu,
                    'quantity' => $quantity,
                    'unit_price_cents' => $unitPriceCents,
                ];
            }

            // 2. Kunci semua bahan berdasarkan urutan ID.
            $ingredients = Ingredient::whereIn(
                'id',
                array_keys($requiredIngredients)
            )
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            // 3. Periksa kecukupan seluruh stok.
            $shortages = [];

            foreach ($requiredIngredients as $ingredientId => $requiredMilli) {
                $ingredient = $ingredients->get($ingredientId);

                if (!$ingredient) {
                    throw ValidationException::withMessages([
                        'items' => 'Data bahan resep tidak ditemukan.',
                    ]);
                }

                $availableMilli = (int) round(
                    (float) $ingredient->current_stock * 1000
                );

                if ($availableMilli < $requiredMilli) {
                    $missingMilli = $requiredMilli - $availableMilli;

                    $shortages[] = sprintf(
                        '%s (kurang %.3f %s)',
                        $ingredient->name,
                        $missingMilli / 1000,
                        $ingredient->unit
                    );
                }
            }

            if (!empty($shortages)) {
                throw ValidationException::withMessages([
                    'items' => 'Stok tidak mencukupi: '
                        . implode(', ', $shortages),
                ]);
            }

            // 4. Hitung biaya layanan dan pajak.
            $serviceChargeCents = (int) round(
                $subtotalCents * 0.05
            );

            $taxCents = (int) round(
                ($subtotalCents + $serviceChargeCents) * 0.10
            );

            $totalCents = $subtotalCents
                + $serviceChargeCents
                + $taxCents;

            // 5. Buat transaksi.
            $order = Order::create([
                'user_id' => auth()->id(),
                'subtotal' => $this->centsToMoney($subtotalCents),
                'service_charge' => $this->centsToMoney(
                    $serviceChargeCents
                ),
                'tax' => $this->centsToMoney($taxCents),
                'total_amount' => $this->centsToMoney($totalCents),
                'status' => 'Baru',
            ]);

            // 6. Simpan detail pesanan dan snapshot bahan.
            foreach ($preparedItems as $preparedItem) {
                $menu = $preparedItem['menu'];

                $orderItem = $order->items()->create([
                    'menu_id' => $menu->id,
                    'quantity' => $preparedItem['quantity'],
                    'unit_price' => $this->centsToMoney(
                        $preparedItem['unit_price_cents']
                    ),
                ]);

                foreach ($menu->recipes as $recipe) {
                    $requiredMilli = (int) round(
                        (float) $recipe->quantity
                        * $preparedItem['quantity']
                        * 1000
                    );

                    $orderItem->ingredients()->create([
                        'ingredient_id' => $recipe->ingredient_id,
                        'quantity_used' => $requiredMilli / 1000,
                    ]);
                }
            }

            // 7. Kurangi stok setelah seluruh validasi berhasil.
            foreach ($requiredIngredients as $ingredientId => $requiredMilli) {
                $ingredients->get($ingredientId)->decrement(
                    'current_stock',
                    $requiredMilli / 1000
                );
            }

            return $order;
        });

        // Respons untuk API atau browser.
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Pesanan berhasil dibuat.',
                'data' => $order->load([
                    'user',
                    'items.menu',
                    'items.ingredients.ingredient',
                ]),
            ], 201);
        }

        return redirect()
            ->route('orders.show', $order->id)
            ->with('success', 'Pesanan berhasil dibuat.');
    }

    // Menampilkan detail pesanan
    public function show(Request $request, string $id)
    {
        $order = Order::with(['user', 'items.menu'])
            ->findOrFail($id);

        if ($request->expectsJson()) {
            return response()->json($order);
        }

        return view('orders.show', compact('order'));
    }

    // Memperbarui status pesanan
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'in:Diproses,Selesai,Dibatalkan',
            ],
        ]);

        $newStatus = $validated['status'];

        $order = DB::transaction(function () use ($id, $newStatus) {
            // Kunci pesanan agar status tidak diproses bersamaan.
            $order = Order::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            // Periksa urutan perubahan status.
            if ($newStatus === 'Diproses' && $order->status !== 'Baru') {
                throw ValidationException::withMessages([
                    'status' => 'Hanya pesanan Baru yang dapat diproses.',
                ]);
            }

            if ($newStatus === 'Selesai' && $order->status !== 'Diproses') {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan harus berstatus Diproses sebelum diselesaikan.',
                ]);
            }

            if ($newStatus === 'Dibatalkan' && $order->status !== 'Baru') {
                throw ValidationException::withMessages([
                    'status' => 'Pesanan hanya dapat dibatalkan saat berstatus Baru.',
                ]);
            }

            // Kembalikan stok jika pesanan dibatalkan.
            if ($newStatus === 'Dibatalkan') {
                $order->load('items.ingredients');

                $restoredIngredients = [];

                foreach ($order->items as $item) {
                    foreach ($item->ingredients as $usedIngredient) {
                        $ingredientId = $usedIngredient->ingredient_id;

                        $restoredIngredients[$ingredientId] =
                            ($restoredIngredients[$ingredientId] ?? 0)
                            + (int) round(
                                (float) $usedIngredient->quantity_used * 1000
                            );
                    }
                }

                $ingredients = Ingredient::whereIn(
                    'id',
                    array_keys($restoredIngredients)
                )
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($restoredIngredients as $ingredientId => $quantityMilli) {
                    $ingredient = $ingredients->get($ingredientId);

                    if (!$ingredient) {
                        throw ValidationException::withMessages([
                            'status' => 'Bahan untuk pengembalian stok tidak ditemukan.',
                        ]);
                    }

                    $ingredient->increment(
                        'current_stock',
                        $quantityMilli / 1000
                    );
                }
            }

            $order->update([
                'status' => $newStatus,
            ]);

            return $order;
        });

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Status pesanan berhasil diperbarui.',
                'data' => $order->fresh()->load([
                    'user',
                    'items.menu',
                    'items.ingredients.ingredient',
                ]),
            ]);
        }

        return redirect()
            ->route('orders.show', $order->id)
            ->with('success', 'Status pesanan berhasil diperbarui.');
    }

    // Mengubah satuan sen menjadi format uang.
    private function centsToMoney(int $cents): string
    {
        return number_format($cents / 100, 2, '.', '');
    }
}
