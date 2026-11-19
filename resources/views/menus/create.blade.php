
@extends('layouts.app')

@section('title', 'Tambah Menu')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Tambah Menu</h1>
            <p>Tambahkan menu baru ke dalam daftar menu Kafe Senja.</p>
        </div>
    </div>

    <div class="card" style="max-width: 760px;">
        <form action="{{ route('menus.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="code">Kode Menu</label>
                <input
                    type="text"
                    id="code"
                    name="code"
                    value="{{ old('code') }}"
                    placeholder="Contoh: MN001"
                >
                @error('code')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="category_id">Kategori Menu</label>
                <select id="category_id" name="category_id">
                    <option value="">-- Tanpa Kategori --</option>
                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ old('category_id') == $category->id ? 'selected' : '' }}
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="name">Nama Menu</label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Contoh: Espresso"
                    required
                >
                @error('name')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    placeholder="Masukkan deskripsi menu (opsional)"
                >{{ old('description') }}</textarea>
                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="price">Harga Jual (Rp)</label>
                <input
                    type="number"
                    id="price"
                    name="price"
                    value="{{ old('price') }}"
                    placeholder="Contoh: 18000"
                    min="0"
                    step="any"
                    required
                >
                @error('price')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="is_active">Status Menu</label>
                <select id="is_active" name="is_active">
                    <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>
                        Nonaktif
                    </option>
                </select>
                @error('is_active')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display:flex; gap:10px; margin-top:28px;">
                <button type="submit" class="btn">
                    Simpan Menu
                </button>

                <a
                    href="{{ route('menus.index') }}"
                    class="btn"
                    style="background:white; color:#222; border:1px solid #d9d9d9;"
                >
                    Kembali
                </a>
            </div>
        </form>
    </div>
@endsection
