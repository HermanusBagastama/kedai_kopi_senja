@extends('layouts.app')

@section('title', 'Catat Stok Masuk')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Catat Stok Masuk</h1>
            <p>Catat pembelian bahan baku untuk memperbarui persediaan.</p>
        </div>
    </div>

    <div class="card" style="max-width:760px;">
        <form action="{{ route('stock-entries.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="ingredient_id">Bahan Baku</label>

                <select id="ingredient_id" name="ingredient_id" required>
                    <option value="" disabled {{ old('ingredient_id') ? '' : 'selected' }}>
                        Pilih bahan baku
                    </option>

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
                <label for="quantity">Jumlah Stok Masuk</label>

                <input
                    type="number"
                    id="quantity"
                    name="quantity"
                    value="{{ old('quantity') }}"
                    placeholder="Contoh: 1000"
                    min="0.001"
                    step="0.001"
                    required
                >

                <small style="display:block; margin-top:6px; color:#777;">
                    Masukkan jumlah dalam satuan dasar bahan baku (g, ml, atau pcs).
                </small>

                @error('quantity')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="unit_cost">Harga per Satuan Dasar (Rp)</label>

                <input
                    type="number"
                    id="unit_cost"
                    name="unit_cost"
                    value="{{ old('unit_cost') }}"
                    placeholder="Contoh: 18"
                    min="0"
                    step="0.0001"
                    required
                >

                <small style="display:block; margin-top:6px; color:#777;">
                    Harga untuk 1 g, 1 ml, atau 1 pcs.
                </small>

                @error('unit_cost')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="entry_date">Tanggal Pembelian</label>

                <input
                    type="date"
                    id="entry_date"
                    name="entry_date"
                    value="{{ old('entry_date', date('Y-m-d')) }}"
                    required
                >

                @error('entry_date')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display:flex; gap:10px; margin-top:28px;">
                <button type="submit" class="btn">
                    Simpan Stok Masuk
                </button>

                <a
                    href="{{ route('stock-entries.index') }}"
                    class="btn"
                    style="background:white; color:#222; border:1px solid #d9d9d9;"
                >
                    Kembali
                </a>
            </div>
        </form>
    </div>
@endsection
