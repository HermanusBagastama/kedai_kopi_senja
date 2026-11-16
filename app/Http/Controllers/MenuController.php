<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    // Menampilkan seluruh menu
    public function index()
    {
        $menus = Menu::latest()->get();

        return response()->json($menus);
    }

    // Menampilkan form tambah menu
    public function create()
    {
        return response()->json([
            'message' => 'Form tambah menu',
        ]);
    }

    // Menyimpan menu baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $menu = Menu::create($validated);

        return response()->json([
            'message' => 'Menu berhasil ditambahkan.',
            'data' => $menu,
        ], 201);
    }

    // Menampilkan detail menu
    public function show(string $id)
    {
        $menu = Menu::findOrFail($id);

        return response()->json($menu);
    }

    // Menampilkan data untuk form edit
    public function edit(string $id)
    {
        $menu = Menu::findOrFail($id);

        return response()->json($menu);
    }

    // Memperbarui menu
    public function update(Request $request, string $id)
    {
        $menu = Menu::findOrFail($id);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $menu->update($validated);

        return response()->json([
            'message' => 'Menu berhasil diperbarui.',
            'data' => $menu,
        ]);
    }

    // Menghapus menu
    public function destroy(string $id)
    {
        $menu = Menu::findOrFail($id);
        $menu->delete();

        return response()->json([
            'message' => 'Menu berhasil dihapus.',
        ]);
    }
}
