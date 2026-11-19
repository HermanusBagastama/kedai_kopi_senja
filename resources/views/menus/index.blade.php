@extends('layouts.app')

@section('title', 'Daftar Menu')

@section('content')
    <div class="page-heading" style="display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap;">
        <div>
            <h1>Daftar Menu</h1>
            <p>Kelola seluruh menu yang tersedia di Kafe Senja.</p>
        </div>

        <a href="{{ route('menus.create') }}" class="btn">
            + Tambah Menu
        </a>
    </div>

    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:20px;">
            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <button type="button" class="btn menu-filter active" data-filter="semua">Semua</button>
                <button type="button" class="btn menu-filter" data-filter="aktif">Aktif</button>
                <button type="button" class="btn menu-filter" data-filter="nonaktif">Nonaktif</button>
            </div>

            <input
                type="text"
                id="menuSearch"
                placeholder="Cari kode atau nama menu..."
                style="max-width:280px;"
            >
        </div>

        <div style="overflow-x:auto;">
            <table id="menuTable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Kode</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Status</th>
                        <th>Ketersediaan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($menus as $menu)
                        <tr
                            data-status="{{ $menu->is_active ? 'aktif' : 'nonaktif' }}"
                            data-search="{{ strtolower(($menu->code ?? '') . ' ' . $menu->name) }}"
                        >
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $menu->code ?? '-' }}</td>
                            <td><strong>{{ $menu->name }}</strong></td>
                            <td>{{ $menu->category->name ?? '-' }}</td>
                            <td>Rp {{ number_format($menu->price, 0, ',', '.') }}</td>

                            <td>
                                @if ($menu->is_active)
                                    <span style="display:inline-block; padding:5px 10px; border:1px solid #b7b7b7; border-radius:20px; font-size:12px;">
                                        Aktif
                                    </span>
                                @else
                                    <span style="display:inline-block; padding:5px 10px; background:#eee; border-radius:20px; font-size:12px; color:#666;">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>

                            <td>{{ $menu->availability_status }}</td>

                            <td style="white-space:nowrap;">
                                <a href="{{ route('menus.show', $menu->id) }}" class="btn">
                                    Detail
                                </a>
                                <a href="{{ route('menus.edit', $menu->id) }}" class="btn">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center; padding:30px; color:#777;">
                                Belum ada data menu.
                            </td>
                        </tr>
                    @endforelse

                    <tr id="emptySearch" style="display:none;">
                        <td colspan="8" style="text-align:center; padding:24px; color:#777;">
                            Tidak ada menu yang cocok dengan pencarian.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <style>
        .menu-filter {
            background: #fff;
            color: #333;
            border: 1px solid #ddd;
        }

        .menu-filter.active {
            background: #222;
            color: #fff;
            border-color: #222;
        }
    </style>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const search = document.getElementById('menuSearch');
            const filters = document.querySelectorAll('.menu-filter');
            const rows = document.querySelectorAll('#menuTable tbody tr[data-status]');
            const emptySearch = document.getElementById('emptySearch');

            let activeFilter = 'semua';

            function applyFilters() {
                const keyword = search.value.toLowerCase().trim();
                let visibleCount = 0;

                rows.forEach(row => {
                    const matchesFilter =
                        activeFilter === 'semua' ||
                        row.dataset.status === activeFilter;

                    const matchesSearch =
                        row.dataset.search.includes(keyword);

                    const visible = matchesFilter && matchesSearch;
                    row.style.display = visible ? '' : 'none';

                    if (visible) visibleCount++;
                });

                emptySearch.style.display =
                    rows.length > 0 && visibleCount === 0 ? '' : 'none';
            }

            filters.forEach(button => {
                button.addEventListener('click', function () {
                    filters.forEach(item => item.classList.remove('active'));
                    this.classList.add('active');

                    activeFilter = this.dataset.filter;
                    applyFilters();
                });
            });

            search.addEventListener('input', applyFilters);
        });
    </script>
@endsection
