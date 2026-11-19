<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Menu;
use App\Models\Ingredient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RecipeController extends Controller
{
    // Menampilkan seluruh resep
    public function index(Request $request)
    {
        $recipes = Recipe::with(['menu', 'ingredient'])
            ->latest()
            ->get();

        if ($request->expectsJson()) {
            return response()->json($recipes);
        }

        return view('recipes.index', compact('recipes'));
    }

    // Menampilkan form tambah resep
    public function create(Request $request)
    {
        $menus = Menu::all();
        $ingredients = Ingredient::all();

        if ($request->expectsJson()) {
            return response()->json([
                'menus' => $menus,
                'ingredients' => $ingredients,
            ]);
        }

        return view('recipes.create', compact('menus', 'ingredients'));
    }

    // Menyimpan resep baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'menu_id' => [
                'required',
                'exists:menus,id',
                Rule::exists('menus', 'id')->where('is_active', true),
            ],
            'ingredient_id' => [
                'required',
                'exists:ingredients,id',
                Rule::unique('recipes')->where(function ($query) use ($request) {
                    return $query->where('menu_id', $request->menu_id);
                }),
            ],
            'quantity' => ['required', 'numeric', 'gt:0'],
        ]);

        $recipe = Recipe::create($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Resep berhasil ditambahkan.',
                'data' => $recipe->load(['menu', 'ingredient']),
            ], 201);
        }

        return redirect()
            ->route('recipes.index')
            ->with('success', 'Resep berhasil ditambahkan.');
    }

    // Menampilkan detail resep
    public function show(Request $request, string $id)
    {
        $recipe = Recipe::with(['menu', 'ingredient'])->findOrFail($id);

        if ($request->expectsJson()) {
            return response()->json($recipe);
        }

        return view('recipes.show', compact('recipe'));
    }

    // Menampilkan form edit resep
    public function edit(Request $request, string $id)
    {
        $recipe = Recipe::with(['menu', 'ingredient'])->findOrFail($id);
        $menus = Menu::all();
        $ingredients = Ingredient::all();

        if ($request->expectsJson()) {
            return response()->json([
                'recipe' => $recipe,
                'menus' => $menus,
                'ingredients' => $ingredients,
            ]);
        }

        return view('recipes.edit', compact(
            'recipe',
            'menus',
            'ingredients'
        ));
    }

    // Memperbarui resep
    public function update(Request $request, string $id)
    {
        $recipe = Recipe::findOrFail($id);

        $validated = $request->validate([
            'menu_id' => [
                'required',
                'exists:menus,id',
                Rule::exists('menus', 'id')->where('is_active', true),
            ],
            'ingredient_id' => [
                'required',
                'exists:ingredients,id',
                Rule::unique('recipes')
                    ->where(fn ($query) => $query->where('menu_id', $request->menu_id))
                    ->ignore($recipe->id),
            ],
            'quantity' => ['required', 'numeric', 'gt:0'],
        ]);

        $recipe->update($validated);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Resep berhasil diperbarui.',
                'data' => $recipe->load(['menu', 'ingredient']),
            ]);
        }

        return redirect()
            ->route('recipes.index')
            ->with('success', 'Resep berhasil diperbarui.');
    }
}
