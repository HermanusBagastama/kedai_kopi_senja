@extends('layouts.app')

@section('title', 'Edit Bahan Baku')

@section('content')
    <div class="card">
        <h1>Edit Bahan Baku</h1>
        <p>Ubah informasi bahan baku di bawah ini.</p>

        <form action="{{ route('ingredients.update', $ingredient->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- NAMA BAHAN --}}
            <div class="form-group">
                <label for="name">Nama Bahan</label>
                <input type="text" id="name" name="name"
                    value="{{ old('name', $ingredient->name) }}" required>

                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- SATUAN DASAR (Dropdown) --}}
            <div class="form-group">
                <label for="unit">Satuan Dasar</label>
                <select id="unit" name="unit" required>
                    <option value="g" {{ old('unit', $ingredient->unit) == 'g' ? 'selected' : '' }}>Gram (g)</option>
                    <option value="ml" {{ old('unit', $ingredient->unit) == 'ml' ? 'selected' : '' }}>Mililiter (ml)</option>
                    <option value="pcs" {{ old('unit', $ingredient->unit) == 'pcs' ? 'selected' : '' }}>Pcs</option>
                </select>

                @error('unit')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- STOK SAAT INI --}}
            <div class="form-group">
                <label for="current_stock">Jumlah Stok Saat Ini</label>
                <input type="number" id="current_stock" name="current_stock"
                    value="{{ old('current_stock', $ingredient->current_stock) }}"
                    min="0" step="any" required>

                @error('current_stock')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- BATAS MINIMUM --}}
            <div class="form-group">
                <label for="minimum_stock">Batas Minimum Stok</label>
                <input type="number" id="minimum_stock" name="minimum_stock"
                    value="{{ old('minimum_stock', $ingredient->minimum_stock) }}"
                    min="0" step="any" required>
                <small style="display: block; margin-top: 4px; color: #666;">
                    Sistem akan memberi peringatan jika stok menyentuh angka ini.
                </small>

                @error('minimum_stock')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- HARGA SATUAN --}}
            <div class="form-group">
                <label for="unit_cost">Harga per Satuan Dasar (Rp)</label>
                <input type="number" id="unit_cost" name="unit_cost"
                    value="{{ old('unit_cost', $ingredient->unit_cost) }}"
                    min="0" step="any" required>
                <small style="display: block; margin-top: 4px; color: #666;">
                    Harga untuk 1 gram / 1 ml / 1 pcs.
                </small>

                @error('unit_cost')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn">Simpan Perubahan</button>

            <a href="{{ route('ingredients.index') }}" class="btn">
                Kembali
            </a>
        </form>
    </div>
@endsection