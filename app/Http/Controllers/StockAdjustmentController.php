<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\StockAdjustment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockAdjustmentController extends Controller
{
    public function index()
    {
        $stockAdjustments = StockAdjustment::with(['ingredient', 'user'])
            ->latest()
            ->get();

        return view(
            'stock_adjustments.index',
            compact('stockAdjustments')
        );
    }

    public function create()
    {
        $ingredients = Ingredient::orderBy('name')->get();

        return view(
            'stock_adjustments.create',
            compact('ingredients')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ingredient_id' => ['required', 'exists:ingredients,id'],
            'type' => ['required', 'in:tambah,kurang'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($validated) {
            $ingredient = Ingredient::where(
                'id',
                $validated['ingredient_id']
            )->lockForUpdate()->firstOrFail();

            if (
                $validated['type'] === 'kurang'
                && $ingredient->current_stock < $validated['quantity']
            ) {
                throw ValidationException::withMessages([
                    'quantity' => 'Jumlah pengurangan melebihi stok yang tersedia.',
                ]);
            }

            StockAdjustment::create([
                'ingredient_id' => $ingredient->id,
                'user_id' => auth()->id(),
                'type' => $validated['type'],
                'quantity' => $validated['quantity'],
                'reason' => $validated['reason'],
            ]);

            if ($validated['type'] === 'tambah') {
                $ingredient->increment(
                    'current_stock',
                    $validated['quantity']
                );
            } else {
                $ingredient->decrement(
                    'current_stock',
                    $validated['quantity']
                );
            }
        });

        return redirect()
            ->route('stock-adjustments.index')
            ->with(
                'success',
                'Penyesuaian stok berhasil dicatat dan persediaan telah diperbarui.'
            );
    }

    public function show(string $id)
    {
        $stockAdjustment = StockAdjustment::with([
            'ingredient',
            'user',
        ])->findOrFail($id);

        return view(
            'stock_adjustments.show',
            compact('stockAdjustment')
        );
    }
}
