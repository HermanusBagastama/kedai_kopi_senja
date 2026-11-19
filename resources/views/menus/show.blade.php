@extends('layouts.app')

@section('title', 'Detail Menu')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Detail Menu</h1>
            <p>Informasi lengkap menu Kafe Senja.</p>
        </div>
    </div>

    <div class="card" style="margin-bottom:24px;">
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
            <div>
                <h2 style="margin:0;">{{ $menu->name }}</h2>
                <p style="margin:6px 0 0; color:#777;">
                    {{ $menu->code ?? 'Tanpa kode menu' }}
                </p>
            </div>

            <span style="padding:6px 12px; border:1px solid #ccc; border-radius:20px; font-size:13px;">
                {{ $menu->is_active ? 'Aktif' : 'Nonaktif' }}
            </span>
        </div>

        <table>
            <tbody>
                <tr>
                    <th style="width:200px;">Kode Menu</th>
                    <td>{{ $menu->code ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Nama Menu</th>
                    <td>{{ $menu->name }}</td>
                </tr>
                <tr>
                    <th>Kategori</th>
                    <td>{{ $menu->category->name ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Deskripsi</th>
                    <td>{{ $menu->description ?: '-' }}</td>
                </tr>
                <tr>
                    <th>Harga Jual</th>
                    <td>
                        <strong>Rp {{ number_format($menu->price, 0, ',', '.') }}</strong>
                    </td>
                </tr>
                <tr>
                    <th>Status Menu</th>
                    <td>{{ $menu->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                </tr>
                <tr>
                    <th>Ketersediaan</th>
                    <td>{{ $menu->availability_status }}</td>
                </tr>
            </tbody>
        </table>

        <div style="display:flex; gap:10px; margin-top:24px; flex-wrap:wrap;">
            <a href="{{ route('menus.edit', $menu->id) }}" class="btn">
                Edit Menu
            </a>

            <a
                href="{{ route('menus.index') }}"
                class="btn"
                style="background:white; color:#222; border:1px solid #d9d9d9;"
            >
                Kembali
            </a>
        </div>
    </div>

    <div class="card">
        <div style="margin-bottom:20px;">
            <h2 style="margin:0;">Resep Menu</h2>
            <p style="margin:6px 0 0; color:#777;">
                Daftar bahan baku yang digunakan untuk membuat menu ini.
            </p>
        </div>

        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Bahan Baku</th>
                        <th>Jumlah Kebutuhan</th>
                        <th>Satuan</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($menu->recipes as $recipe)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                {{ $recipe->ingredient->name ?? 'Bahan tidak ditemukan' }}
                            </td>
                            <td>{{ (float) $recipe->quantity }}</td>
                            <td>{{ $recipe->ingredient->unit ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align:center; padding:24px; color:#777;">
                                Menu ini belum memiliki resep.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
