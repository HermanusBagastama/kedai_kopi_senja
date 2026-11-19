
@extends('layouts.app')

@section('title', 'Daftar Menu')

@section('content')

<style>
    .menu-page {
        width: 100%;
    }

    .menu-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .menu-heading h2 {
        margin: 0 0 7px;
        font-size: 20px;
    }

    .menu-heading p {
        margin: 0;
        color: #777;
        font-size: 13px;
    }

    .menu-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }

    .menu-filters {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .menu-filter {
        padding: 9px 18px;
        border: 1px solid #000;
        border-radius: 30px;
        background: #fff;
        color: #000;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .menu-filter.active {
        background: #000;
        color: #fff;
    }

    .menu-search {
        width: 270px;
        max-width: 100%;
    }

    .menu-search input {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #777;
        border-radius: 7px;
    }

    .menu-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .menu-table {
        min-width: 850px;
        margin-top: 0;
        border: 1px solid #777;
        font-size: 13px;
    }

    .menu-table th {
        padding: 14px 12px;
        white-space: nowrap;
    }

    .menu-table td {
        padding: 14px 12px;
        vertical-align: middle;
    }

    .menu-name {
        font-weight: 700;
    }

    .menu-code {
        color: #666;
    }

    .menu-description {
        max-width: 240px;
        color: #666;
    }

    .menu-price {
        font-weight: 700;
        white-space: nowrap;
    }

    .menu-badge {
        display: inline-block;
        padding: 5px 11px;
        border-radius: 20px;
        border: 1px solid #000;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .menu-badge.available {
        background: #000;
        color: #fff;
    }

    .menu-badge.unavailable {
        background: #eee;
        color: #555;
        border-color: #aaa;
    }

    .menu-badge.inactive {
        background: #fff;
        color: #777;
        border-color: #aaa;
    }

    .menu-order-action {
        display: inline-block;
        padding: 8px 13px;
        border: 1px solid #000;
        border-radius: 6px;
        background: #000;
        color: #fff;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .menu-order-action:hover {
        background: #333;
    }

    .menu-order-action.disabled {
        background: #eee;
        color: #888;
        border-color: #ccc;
        cursor: not-allowed;
    }

    .menu-empty {
        padding: 30px;
        text-align: center;
        color: #777;
    }

    .menu-result-count {
        margin-top: 15px;
        color: #777;
        font-size: 12px;
    }

    @media (max-width: 650px) {
        .menu-toolbar {
            align-items: stretch;
        }

        .menu-search {
            width: 100%;
        }
    }
</style>

<div class="menu-page">

    <div class="menu-heading">
        <div>
            <h2>Daftar Menu</h2>
            <p>Lihat menu dan ketersediaannya sebelum menerima pesanan.</p>
        </div>

        <a href="{{ route('orders.create') }}" class="btn">
            + Buat Pesanan
        </a>
    </div>

    @php
        $activeMenus = $menus->where('is_active', true);
        $availableMenus = $activeMenus->where('availability_status', 'Tersedia');
        $unavailableMenus = $activeMenus->where('availability_status', '!=', 'Tersedia');
        $inactiveMenus = $menus->where('is_active', false);
    @endphp

    <div class="menu-toolbar">

        <div class="menu-filters">
            <button class="menu-filter active" data-filter="semua" type="button">
                Semua ({{ $menus->count() }})
            </button>

            <button class="menu-filter" data-filter="tersedia" type="button">
                Tersedia ({{ $availableMenus->count() }})
            </button>

            <button class="menu-filter" data-filter="habis" type="button">
                Tidak Tersedia ({{ $unavailableMenus->count() }})
            </button>

            <button class="menu-filter" data-filter="nonaktif" type="button">
                Nonaktif ({{ $inactiveMenus->count() }})
            </button>
        </div>

        <div class="menu-search">
            <input
                type="text"
                id="menuSearch"
                placeholder="Cari nama atau kode menu..."
                autocomplete="off"
            >
        </div>

    </div>

    <div class="menu-table-wrapper">
        <table class="menu-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Kode</th>
                    <th>Nama Menu</th>
                    <th>Deskripsi</th>
                    <th>Harga</th>
                    <th>Status Menu</th>
                    <th>Ketersediaan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody id="menuTableBody">

                @forelse ($menus as $menu)
                    @php
                        $filterStatus = !$menu['is_active']
                            ? 'nonaktif'
                            : ($menu['availability_status'] === 'Tersedia'
                                ? 'tersedia'
                                : 'habis');
                    @endphp

                    <tr
                        class="menu-row"
                        data-status="{{ $filterStatus }}"
                        data-search="{{ strtolower(($menu['name'] ?? '') . ' ' . ($menu['code'] ?? '') . ' ' . ($menu['description'] ?? '')) }}"
                    >
                        <td>{{ $loop->iteration }}</td>

                        <td class="menu-code">
                            {{ $menu['code'] ?? '-' }}
                        </td>

                        <td class="menu-name">
                            {{ $menu['name'] }}
                        </td>

                        <td class="menu-description">
                            {{ $menu['description'] ?? '-' }}
                        </td>

                        <td class="menu-price">
                            Rp{{ number_format((float) $menu['price'], 0, ',', '.') }}
                        </td>

                        <td>
                            @if ($menu['is_active'])
                                <span class="menu-badge available">Aktif</span>
                            @else
                                <span class="menu-badge inactive">Nonaktif</span>
                            @endif
                        </td>

                        <td>
                            @if ($menu['availability_status'] === 'Tersedia')
                                <span class="menu-badge available">
                                    Tersedia
                                </span>
                            @else
                                <span class="menu-badge unavailable">
                                    {{ $menu['availability_status'] }}
                                </span>
                            @endif
                        </td>

                        <td>
                            @if ($menu['is_active'] && $menu['availability_status'] === 'Tersedia')
                                <a
                                    href="{{ route('orders.create') }}"
                                    class="menu-order-action"
                                >
                                    Pesan
                                </a>
                            @else
                                <span class="menu-order-action disabled">
                                    Tidak Tersedia
                                </span>
                            @endif
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8" class="menu-empty">
                            Belum ada data menu.
                        </td>
                    </tr>
                @endforelse

                <tr id="menuNoResult" style="display: none;">
                    <td colspan="8" class="menu-empty">
                        Menu tidak ditemukan.
                    </td>
                </tr>

            </tbody>
        </table>
    </div>

    <div class="menu-result-count" id="menuResultCount">
        Menampilkan {{ $menus->count() }} menu.
    </div>

</div>

<script>
    const menuFilters = document.querySelectorAll('.menu-filter');
    const menuRows = document.querySelectorAll('.menu-row');
    const menuSearch = document.getElementById('menuSearch');
    const menuNoResult = document.getElementById('menuNoResult');
    const menuResultCount = document.getElementById('menuResultCount');

    let selectedFilter = 'semua';

    function filterMenus() {
        const keyword = menuSearch.value.toLowerCase().trim();
        let visibleCount = 0;

        menuRows.forEach(row => {
            const status = row.dataset.status;
            const searchText = row.dataset.search;

            const matchesFilter =
                selectedFilter === 'semua' || status === selectedFilter;

            const matchesSearch =
                searchText.includes(keyword);

            const visible = matchesFilter && matchesSearch;

            row.style.display = visible ? '' : 'none';

            if (visible) {
                visibleCount++;
            }
        });

        menuNoResult.style.display =
            visibleCount === 0 ? '' : 'none';

        menuResultCount.textContent =
            `Menampilkan ${visibleCount} menu.`;
    }

    menuFilters.forEach(button => {
        button.addEventListener('click', function () {
            menuFilters.forEach(item => item.classList.remove('active'));

            this.classList.add('active');
            selectedFilter = this.dataset.filter;

            filterMenus();
        });
    });

    menuSearch.addEventListener('input', filterMenus);
</script>

@endsection
