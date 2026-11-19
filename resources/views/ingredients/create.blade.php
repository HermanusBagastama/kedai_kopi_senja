@extends('layouts.app')

@section('title', 'Tambah Bahan Baku')

@section('content')

<style>
    .ingredient-form-page {
        max-width: 850px;
    }

    .form-heading {
        margin-bottom: 24px;
    }

    .form-heading h2 {
        margin: 0 0 7px;
        font-size: 20px;
    }

    .form-heading p {
        margin: 0;
        color: #777;
        font-size: 13px;
    }

    .ingredient-form-card {
        padding: 25px;
        border: 1px solid #ccc;
        border-radius: 10px;
        background: #fff;
    }

    .form-section-title {
        margin: 0 0 20px;
        padding-bottom: 13px;
        border-bottom: 1px solid #ddd;
        font-size: 15px;
        font-weight: 700;
    }

    .ingredient-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .ingredient-form-group {
        margin-bottom: 20px;
    }

    .ingredient-form-group label {
        display: block;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: 700;
    }

    .ingredient-form-group input,
    .ingredient-form-group select {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #bbb;
        border-radius: 7px;
        background: #fff;
        color: #000;
        font-size: 13px;
    }

    .ingredient-form-group input:focus,
    .ingredient-form-group select:focus {
        outline: none;
        border-color: #000;
    }

    .ingredient-form-group small {
        display: block;
        margin-top: 7px;
        color: #777;
        font-size: 11px;
        line-height: 1.5;
    }

    .ingredient-form-error {
        margin-top: 6px;
        color: #b42318;
        font-size: 12px;
    }

    .ingredient-form-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 10px;
        padding-top: 20px;
        border-top: 1px solid #ddd;
    }

    .ingredient-back-button {
        display: inline-block;
        padding: 10px 18px;
        border: 1px solid #000;
        border-radius: 6px;
        color: #000;
        background: #fff;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }

    .ingredient-back-button:hover {
        background: #eee;
    }

    @media (max-width: 600px) {
        .ingredient-form-grid {
            grid-template-columns: 1fr;
            gap: 0;
        }

        .ingredient-form-card {
            padding: 18px;
        }
    }
</style>

<div class="ingredient-form-page">

    <div class="form-heading">
        <h2>Tambah Bahan Baku</h2>
        <p>Masukkan informasi bahan baku baru ke dalam sistem persediaan.</p>
    </div>

    <div class="ingredient-form-card">

        <form action="{{ route('ingredients.store') }}" method="POST">
            @csrf

            <h3 class="form-section-title">Informasi Bahan Baku</h3>

            <div class="ingredient-form-group">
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
                    <div class="ingredient-form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="ingredient-form-group">
                <label for="unit">Satuan Dasar</label>

                <select id="unit" name="unit" required>
                    <option value="" disabled {{ old('unit') ? '' : 'selected' }}>
                        Pilih satuan
                    </option>

                    <option value="g" {{ old('unit') == 'g' ? 'selected' : '' }}>
                        Gram (g)
                    </option>

                    <option value="ml" {{ old('unit') == 'ml' ? 'selected' : '' }}>
                        Mililiter (ml)
                    </option>

                    <option value="pcs" {{ old('unit') == 'pcs' ? 'selected' : '' }}>
                        Pieces (pcs)
                    </option>
                </select>

                @error('unit')
                    <div class="ingredient-form-error">{{ $message }}</div>
                @enderror
            </div>

            <h3 class="form-section-title" style="margin-top: 28px;">
                Informasi Persediaan
            </h3>

            <div class="ingredient-form-grid">

                <div class="ingredient-form-group">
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
                        <div class="ingredient-form-error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="ingredient-form-group">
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

                    <small>
                        Sistem memberikan indikator stok menipis ketika jumlah
                        stok mencapai atau berada di bawah batas ini.
                    </small>

                    @error('minimum_stock')
                        <div class="ingredient-form-error">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="ingredient-form-group">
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

                <small>
                    Harga untuk satu satuan dasar, misalnya 1 gram,
                    1 mililiter, atau 1 pcs.
                </small>

                @error('unit_cost')
                    <div class="ingredient-form-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="ingredient-form-actions">
                <button type="submit" class="btn">
                    Simpan Bahan Baku
                </button>

                <a
                    href="{{ route('ingredients.index') }}"
                    class="ingredient-back-button"
                >
                    Kembali
                </a>
            </div>

        </form>

    </div>

</div>

@endsection
