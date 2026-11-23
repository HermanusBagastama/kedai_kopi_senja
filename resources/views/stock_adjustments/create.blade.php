@extends('layouts.app')

@section('title', 'Penyesuaian Stok')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Penyesuaian Stok</h1>
            <p>Perbarui persediaan bahan baku berdasarkan kondisi aktual.</p>
        </div>
    </div>

    <div class="card" style="max-width:760px;">
        <form action="{{ route('stock-adjustments.store') }}" method="POST">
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
                            {{ $ingredient->name }}
                            (Stok: {{ (float) $ingredient->current_stock }} {{ $ingredient->unit }})
                        </option>
                    @endforeach
                </select>

                @error('ingredient_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="type">Jenis Penyesuaian</label>

                <select id="type" name="type" required>
                    <option value="" disabled {{ old('type') ? '' : 'selected' }}>
                        Pilih jenis penyesuaian
                    </option>

                    <option value="tambah" {{ old('type') === 'tambah' ? 'selected' : '' }}>
                        Tambah Stok
                    </option>

                    <option value="kurang" {{ old('type') === 'kurang' ? 'selected' : '' }}>
                        Kurangi Stok
                    </option>
                </select>

                @error('type')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="quantity">Jumlah Penyesuaian</label>

                <input
                    type="number"
                    id="quantity"
                    name="quantity"
                    value="{{ old('quantity') }}"
                    placeholder="Contoh: 500"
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
                <label for="reason">Alasan Penyesuaian</label>

                <textarea
                    id="reason"
                    name="reason"
                    rows="4"
                    placeholder="Contoh: Stok rusak, hasil stock opname, atau koreksi pencatatan."
                    required
                >{{ old('reason') }}</textarea>

                @error('reason')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display:flex; gap:10px; margin-top:28px;">
                <button type="submit" class="btn">
                    Simpan Penyesuaian
                </button>

                <a
                    href="{{ route('stock-adjustments.index') }}"
                    class="btn"
                    style="background:white; color:#222; border:1px solid #d9d9d9;"
                >
                    Kembali
                </a>
            </div>
        </form>
    </div>
@endsection