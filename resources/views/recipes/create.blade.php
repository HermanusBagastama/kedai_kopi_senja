@extends('layouts.app')

@section('title', 'Tambah Resep')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Tambah Resep</h1>
            <p>Tentukan komposisi bahan baku yang dibutuhkan untuk satu menu.</p>
        </div>
    </div>

    <div class="card" style="max-width:760px;">
        <form action="{{ route('recipes.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="menu_id">Menu</label>
                <select name="menu_id" id="menu_id" required>
                    <option value="">-- Pilih Menu --</option>
                    @foreach ($menus as $menu)
                        @if ($menu->is_active)
                            <option
                                value="{{ $menu->id }}"
                                {{ old('menu_id') == $menu->id ? 'selected' : '' }}
                            >
                                {{ $menu->name }}
                            </option>
                        @endif
                    @endforeach
                </select>
                @error('menu_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="ingredient_id">Bahan Baku</label>
                <select name="ingredient_id" id="ingredient_id" required>
                    <option value="">-- Pilih Bahan Baku --</option>
                    @foreach ($ingredients as $ingredient)
                        <option
                            value="{{ $ingredient->id }}"
                            {{ old('ingredient_id') == $ingredient->id ? 'selected' : '' }}
                        >
                            {{ $ingredient->name }} ({{ $ingredient->unit }})
                        </option>
                    @endforeach
                </select>
                @error('ingredient_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="quantity">Jumlah Kebutuhan</label>
                <input
                    type="number"
                    name="quantity"
                    id="quantity"
                    step="0.01"
                    min="0.01"
                    value="{{ old('quantity') }}"
                    placeholder="Masukkan jumlah bahan baku"
                    required
                >
                <small style="display:block; margin-top:6px; color:#777;">
                    Masukkan jumlah bahan baku yang diperlukan untuk satu porsi menu.
                </small>
                @error('quantity')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display:flex; gap:10px; margin-top:28px;">
                <button type="submit" class="btn">
                    Simpan Resep
                </button>

                <a
                    href="{{ route('recipes.index') }}"
                    class="btn"
                    style="background:white; color:#222; border:1px solid #d9d9d9;"
                >
                    Kembali
                </a>
            </div>
        </form>
    </div>
@endsection
