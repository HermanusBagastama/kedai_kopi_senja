@extends('layouts.app')

@section('title', 'Edit Bahan Baku')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Edit Bahan Baku</h1>
            <p>Perbarui informasi bahan baku yang tersimpan dalam sistem.</p>
        </div>
    </div>

    <div class="card" style="max-width: 760px;">
        <form action="{{ route('ingredients.update', $ingredient->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nama Bahan Baku</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $ingredient->name) }}"
                    placeholder="Masukkan nama bahan baku"
                    required
                >
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="unit">Satuan Dasar</label>
                <select id="unit" name="unit" required>
                    <option value="g" {{ old('unit', $ingredient->unit) == 'g' ? 'selected' : '' }}>
                        Gram (g)
                    </option>
                    <option value="ml" {{ old('unit', $ingredient->unit) == 'ml' ? 'selected' : '' }}>
                        Mililiter (ml)
                    </option>
                    <option value="pcs" {{ old('unit', $ingredient->unit) == 'pcs' ? 'selected' : '' }}>
                        Pcs
                    </option>
                </select>
                @error('unit')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="current_stock">Jumlah Stok Saat Ini</label>
                <input
                    type="number"
                    id="current_stock"
                    name="current_stock"
                    value="{{ old('current_stock', $ingredient->current_stock) }}"
                    min="0"
                    step="any"
                    required
                >
                @error('current_stock')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="minimum_stock">Batas Minimum Stok</label>
                <input
                    type="number"
                    id="minimum_stock"
                    name="minimum_stock"
                    value="{{ old('minimum_stock', $ingredient->minimum_stock) }}"
                    min="0"
                    step="any"
                    required
                >
                <small style="display: block; margin-top: 6px; color: #777;">
                    Sistem akan memberikan peringatan ketika stok mencapai batas minimum.
                </small>
                @error('minimum_stock')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="unit_cost">Harga per Satuan Dasar (Rp)</label>
                <input
                    type="number"
                    id="unit_cost"
                    name="unit_cost"
                    value="{{ old('unit_cost', $ingredient->unit_cost) }}"
                    min="0"
                    step="any"
                    required
                >
                <small style="display: block; margin-top: 6px; color: #777;">
                    Harga untuk satu gram, satu mililiter, atau satu pcs.
                </small>
                @error('unit_cost')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 10px; margin-top: 28px;">
                <button type="submit" class="btn">
                    Simpan Perubahan
                </button>

                <a href="{{ route('ingredients.index') }}" class="btn"
                   style="background: white; color: #222; border: 1px solid #d9d9d9;">
                    Kembali
                </a>
            </div>
        </form>
    </div>
@endsection
