<?php

namespace App\Http\Controllers;

use App\Models\StockEntry;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockEntryController extends Controller
{
    public function index()
    {
        $stockEntries = StockEntry::with('ingredient')
            ->latest('entry_date')
            ->latest('id')
            ->get();

        return view('stock_entries.index', compact('stockEntries'));
    }

    public function create()
    {
        $ingredients = Ingredient::orderBy('name')->get();

        return view('stock_entries.create', compact('ingredients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'ingredient_id' => ['required', 'exists:ingredients,id'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'unit_cost' => ['required', 'numeric', 'min:0'],
            'entry_date' => ['required', 'date'],
        ]);

        DB::transaction(function () use ($validated) {
            $ingredient = Ingredient::where(
                'id',
                $validated['ingredient_id']
            )->lockForUpdate()->firstOrFail();

            $stockEntry = StockEntry::create($validated);

            $ingredient->increment(
                'current_stock',
                $validated['quantity']
            );

            $ingredient->update([
                'unit_cost' => $validated['unit_cost'],
            ]);
        });

        return redirect()
            ->route('stock-entries.index')
            ->with('success', 'Stok masuk berhasil dicatat dan persediaan telah diperbarui.');
    }

    public function show(string $id)
    {
        $stockEntry = StockEntry::with('ingredient')
            ->findOrFail($id);

        return view('stock_entries.show', compact('stockEntry'));
    }
}
