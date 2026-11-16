@extends('layouts.app')

@section('title', 'Tambah Bahan Baku')

@section('content')

    <div class="card">

        <h1>Tambah Bahan Baku</h1>
        <p>Masukkan informasi bahan baku baru.</p>

        <form action="{{ route('ingredients.store') }}" method="POST">

            @csrf

            {{-- NAMA BAHAN --}}
            <div class="form-group">
                <label for="name">Nama Bahan</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Kopi Arabika"
                    required
                >

                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- SATUAN DASAR (Pakai Dropdown/Select) --}}
            <div class="form-group">
                <label for="unit">Satuan Dasar</label>

                <select id="unit" name="unit" required>
                    <option value="" disabled {{ old('unit') ? '' : 'selected' }}>-- Pilih Satuan --</option>
                    <option value="g" {{ old('unit') == 'g' ? 'selected' : '' }}>Gram (g)</option>
                    <option value="ml" {{ old('unit') == 'ml' ? 'selected' : '' }}>Mililiter (ml)</option>
                    <option value="pcs" {{ old('unit') == 'pcs' ? 'selected' : '' }}>Pcs</option>
                </select>

                @error('unit')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- STOK AWAL --}}
            <div class="form-group">
                <label for="current_stock">Jumlah Stok Awal</label>

                <input
                    type="number"
                    id="current_stock"
                    name="current_stock"
                    value="{{ old('current_stock') }}"
                    placeholder="Contoh: 1000"
                    min="0"
                    step="any"
                    required
                >

                @error('current_stock')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- BATAS MINIMUM --}}
            <div class="form-group">
                <label for="minimum_stock">Batas Minimum Stok</label>

                <input
                    type="number"
                    id="minimum_stock"
                    name="minimum_stock"
                    value="{{ old('minimum_stock', 0) }}"
                    placeholder="Contoh: 100"
                    min="0"
                    step="any"
                    required
                >
                <small style="display: block; margin-top: 4px; color: #666;">
                    Sistem akan memberi peringatan jika stok menyentuh angka ini.
                </small>

                @error('minimum_stock')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            {{-- HARGA SATUAN (HPP) --}}
            <div class="form-group">
                <label for="unit_cost">Harga per Satuan Dasar (Rp)</label>

                <input
                    type="number"
                    id="unit_cost"
                    name="unit_cost"
                    value="{{ old('unit_cost') }}"
                    placeholder="Contoh: 200"
                    min="0"
                    step="any"
                    required
                >
                <small style="display: block; margin-top: 4px; color: #666;">
                    Harga untuk 1 gram / 1 ml / 1 pcs.
                </small>

                @error('unit_cost')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn">
                Simpan Bahan Baku
            </button>

            <a href="{{ route('ingredients.index') }}" class="btn">
                Kembali
            </a>

        </form>

    </div>

@endsection