<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\MenuCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MenuController extends Controller
{
    // Menampilkan seluruh menu untuk Manajer
    public function index(Request $request)
    {
        $menus = Menu::with(['category', 'recipes.ingredient'])
            ->latest()
            ->get();

        if ($request->expectsJson()) {
            return response()->json($menus);
        }

        return view('menus.index', compact('menus'));
    }

    // Menampilkan daftar menu khusus Kasir
    public function cashierIndex(Request $request)
    {
        $menus = Menu::with(['category', 'recipes.ingredient'])
            ->latest()
            ->get();

        $menus = $menus->map(function ($menu) {
            return [
                'id' => $menu->id,
                'code' => $menu->code,
                'name' => $menu->name,
                'description' => $menu->description,
                'price' => $menu->price,
                'is_active' => $menu->is_active,
                'availability_status' => $menu->availability_status,
            ];
        });

        if ($request->expectsJson()) {
            return response()->json($menus);
        }

        return view('kasir.menus.index', compact('menus'));
    }

    // Menampilkan form tambah menu
    public function create(Request $request)
    {
        $categories = MenuCategory::orderBy('name')->get();

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Form tambah menu',
                'categories' => $categories,
            ]);
        }

        return view('menus.create', compact('categories'));
    }

    // Menyimpan menu baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => [
                'nullable',
                'string',
                'max:255',
                'unique:menus,code',
            ],
            'category_id' => [
                'nullable',
                'exists:menu_categories,id',
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $menu = Menu::create($validated);

        $menu->load(['category', 'recipes.ingredient']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Menu berhasil ditambahkan.',
                'data' => $menu,
            ], 201);
        }

        return redirect()
            ->route('menus.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    // Menampilkan detail menu
    public function show(Request $request, string $id)
    {
        $menu = Menu::with(['category', 'recipes.ingredient'])
            ->findOrFail($id);

        if ($request->expectsJson()) {
            return response()->json($menu);
        }

        return view('menus.show', compact('menu'));
    }

    // Menampilkan data menu untuk diedit
    public function edit(Request $request, string $id)
    {
        $menu = Menu::findOrFail($id);
        $categories = MenuCategory::orderBy('name')->get();

        if ($request->expectsJson()) {
            return response()->json([
                'data' => $menu,
                'categories' => $categories,
            ]);
        }

        return view('menus.edit', compact('menu', 'categories'));
    }

    // Memperbarui menu
    public function update(Request $request, string $id)
    {
        $menu = Menu::findOrFail($id);

        $validated = $request->validate([
            'code' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('menus', 'code')->ignore($menu->id),
            ],
            'category_id' => [
                'nullable',
                'exists:menu_categories,id',
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $menu->update($validated);

        $menu->load(['category', 'recipes.ingredient']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Menu berhasil diperbarui.',
                'data' => $menu,
            ]);
        }

        return redirect()
            ->route('menus.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }
}
