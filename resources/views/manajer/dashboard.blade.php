@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<style>
    .manager-welcome {
        margin-bottom: 28px;
    }

    .manager-welcome h2 {
        margin: 0 0 8px;
        font-size: 21px;
        font-weight: 700;
    }

    .manager-welcome p {
        margin: 0;
        color: #777;
        font-size: 13px;
    }

    .manager-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 28px;
    }

    .manager-stat {
        padding: 23px;
        background: #fff;
        border: 1px solid #ccc;
        border-radius: 10px;
    }

    .manager-stat-label {
        margin: 0 0 15px;
        color: #666;
        font-size: 13px;
    }

    .manager-stat-number {
        margin: 0 0 18px;
        font-size: 34px;
        font-weight: 700;
        line-height: 1;
    }

    .manager-stat a {
        color: #000;
        font-size: 12px;
        font-weight: 700;
        text-decoration: underline;
        text-underline-offset: 4px;
    }

    .manager-section {
        margin-bottom: 24px;
        padding: 23px;
        background: #fff;
        border: 1px solid #ccc;
        border-radius: 10px;
    }

    .manager-section h3 {
        margin: 0 0 7px;
        font-size: 16px;
    }

    .manager-section > p {
        margin: 0 0 20px;
        color: #777;
        font-size: 12px;
    }

    .manager-actions {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .manager-action {
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        min-height: 115px;
        padding: 17px;
        border: 1px solid #ccc;
        border-radius: 8px;
        color: #000;
        text-decoration: none;
        transition: background .15s ease;
    }

    .manager-action:hover {
        background: #f5f5f5;
    }

    .manager-action strong {
        font-size: 13px;
    }

    .manager-action span {
        color: #777;
        font-size: 12px;
    }

    .manager-action .action-arrow {
        align-self: flex-end;
        color: #000;
        font-size: 18px;
    }

    .supplier-info {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }

    .supplier-info-item {
        padding: 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
    }

    .supplier-info-item span {
        display: block;
        margin-bottom: 8px;
        color: #777;
        font-size: 12px;
    }

    .supplier-info-item strong {
        font-size: 14px;
    }

    .supplier-button {
        padding: 11px 18px;
        border: 1px solid #000;
        border-radius: 6px;
        background: #000;
        color: #fff;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .supplier-button:hover {
        background: #333;
    }

    .supplier-note {
        margin: 14px 0 0 !important;
        color: #777;
        font-size: 12px;
    }

    .supplier-alert {
        margin-bottom: 18px;
        padding: 12px 15px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 13px;
    }

    .supplier-alert.success {
        background: #f5f5f5;
        color: #222;
    }

    .supplier-alert.error {
        background: #fff;
        color: #900;
        border-color: #c99;
    }

    @media (max-width: 800px) {
        .manager-actions {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .manager-stats,
        .manager-actions,
        .supplier-info {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="manager-welcome">
    <h2>Selamat Datang, {{ auth()->user()->name }}!</h2>
    <p>Berikut ringkasan pengelolaan operasional Kedai Kopi Senja.</p>
</div>

<div class="manager-stats">

    <div class="manager-stat">
        <p class="manager-stat-label">Total Bahan Baku</p>
        <h2 class="manager-stat-number">{{ $totalIngredients }}</h2>
        <a href="{{ route('ingredients.index') }}">Kelola Bahan Baku →</a>
    </div>

    <div class="manager-stat">
        <p class="manager-stat-label">Total Menu</p>
        <h2 class="manager-stat-number">{{ $totalMenus }}</h2>
        <a href="{{ route('menus.index') }}">Kelola Menu →</a>
    </div>

    <div class="manager-stat">
        <p class="manager-stat-label">Total Resep</p>
        <h2 class="manager-stat-number">{{ $totalRecipes }}</h2>
        <a href="{{ route('recipes.index') }}">Kelola Resep →</a>
    </div>

    <div class="manager-stat">
        <p class="manager-stat-label">Total Stok Masuk</p>
        <h2 class="manager-stat-number">{{ $totalStockEntries }}</h2>
        <a href="{{ route('stock-entries.index') }}">Lihat Riwayat Stok →</a>
    </div>

</div>

{{-- Notifikasi Supplier API --}}
@if (session('success'))
    <div class="supplier-alert success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="supplier-alert error">
        {{ session('error') }}
    </div>
@endif

{{-- Supplier API --}}
<div class="manager-section">
    <h3>Sinkronisasi Harga Supplier</h3>
    <p>
        Perbarui harga satuan bahan baku berdasarkan data dari Supplier API.
    </p>

    <div class="supplier-info">
        <div class="supplier-info-item">
            <span>Pembaruan Harga dari Supplier</span>
            <strong>
                {{ $lastSupplierSync
                    ? \Carbon\Carbon::parse($lastSupplierSync->source_updated_at)->format('d-m-Y')
                    : 'Belum tersedia' }}
            </strong>
        </div>

        <div class="supplier-info-item">
            <span>Sinkronisasi Terakhir</span>
            <strong>
                {{ $lastSupplierSync
                    ? \Carbon\Carbon::parse($lastSupplierSync->synced_at)->format('d-m-Y H:i')
                    : 'Belum pernah sinkronisasi' }}
            </strong>
        </div>
    </div>

    <form action="{{ route('supplier.sync') }}" method="POST">
        @csrf

        <button type="submit" class="supplier-button">
            Sinkronkan Harga Sekarang
        </button>
    </form>

    <p class="supplier-note">
        Sinkronisasi hanya memperbarui harga satuan bahan baku yang cocok
        berdasarkan kode dan satuan dasar.
    </p>
</div>

<div class="manager-section">
    <h3>Menu Navigasi</h3>
    <p>Pilih modul yang ingin dikelola.</p>

    <div class="manager-actions">

        <a href="{{ route('imports.index') }}" class="manager-action">
            <strong>Impor Data CSV</strong>
            <span>Impor data bahan baku dan menu</span>
            <span class="action-arrow">→</span>
        </a>

        <a href="{{ route('ingredients.index') }}" class="manager-action">
            <strong>Bahan Baku</strong>
            <span>Kelola data dan informasi bahan baku</span>
            <span class="action-arrow">→</span>
        </a>

        <a href="{{ route('menus.index') }}" class="manager-action">
            <strong>Data Menu</strong>
            <span>Kelola daftar menu kafe</span>
            <span class="action-arrow">→</span>
        </a>

        <a href="{{ route('recipes.index') }}" class="manager-action">
            <strong>Data Resep</strong>
            <span>Kelola komposisi setiap menu</span>
            <span class="action-arrow">→</span>
        </a>

        <a href="{{ route('stock-entries.index') }}" class="manager-action">
            <strong>Stok Masuk</strong>
            <span>Catat dan lihat riwayat stok masuk</span>
            <span class="action-arrow">→</span>
        </a>

    </div>
</div>

@endsection
