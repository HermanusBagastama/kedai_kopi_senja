@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<style>
    .dashboard-welcome {
        margin-bottom: 28px;
    }

    .dashboard-welcome h2 {
        margin: 0 0 8px;
        font-size: 21px;
        font-weight: 700;
    }

    .dashboard-welcome p {
        margin: 0;
        color: #777;
        font-size: 13px;
    }

    .dashboard-stats {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        margin-bottom: 28px;
    }

    .dashboard-stat {
        padding: 23px;
        background: #fff;
        border: 1px solid #ccc;
        border-radius: 10px;
    }

    .dashboard-stat-label {
        margin: 0 0 15px;
        color: #666;
        font-size: 13px;
    }

    .dashboard-stat-number {
        margin: 0 0 18px;
        font-size: 34px;
        font-weight: 700;
        line-height: 1;
    }

    .dashboard-stat a {
        display: inline-block;
        color: #000;
        font-size: 12px;
        font-weight: 700;
        text-decoration: underline;
        text-underline-offset: 4px;
    }

    .dashboard-section {
        padding: 23px;
        background: #fff;
        border: 1px solid #ccc;
        border-radius: 10px;
    }

    .dashboard-section h3 {
        margin: 0 0 7px;
        font-size: 16px;
    }

    .dashboard-section > p {
        margin: 0 0 20px;
        color: #777;
        font-size: 12px;
    }

    .dashboard-actions {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .dashboard-action {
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

    .dashboard-action:hover {
        background: #f5f5f5;
    }

    .dashboard-action strong {
        font-size: 13px;
    }

    .dashboard-action span {
        color: #777;
        font-size: 12px;
    }

    .dashboard-action .action-arrow {
        align-self: flex-end;
        color: #000;
        font-size: 18px;
    }

    @media (max-width: 700px) {
        .dashboard-stats {
            grid-template-columns: 1fr;
        }

        .dashboard-actions {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard-welcome">
    <h2>Selamat Datang, {{ auth()->user()->name }}!</h2>
    <p>Berikut ringkasan aktivitas operasional kasir Kedai Kopi Senja.</p>
</div>

<div class="dashboard-stats">

    <div class="dashboard-stat">
        <p class="dashboard-stat-label">Total Menu Aktif</p>

        <h2 class="dashboard-stat-number">
            {{ $totalMenus }}
        </h2>

        <a href="{{ route('kasir.menus.index') }}">
            Lihat Daftar Menu →
        </a>
    </div>

    <div class="dashboard-stat">
        <p class="dashboard-stat-label">Pesanan Hari Ini</p>

        <h2 class="dashboard-stat-number">
            {{ $totalOrdersToday }}
        </h2>

        <a href="{{ route('orders.index') }}">
            Lihat Daftar Pesanan →
        </a>
    </div>

</div>

<div class="dashboard-section">
    <h3>Menu Navigasi</h3>
    <p>Pilih aktivitas yang ingin dilakukan.</p>

    <div class="dashboard-actions">

        <a href="{{ route('kasir.menus.index') }}" class="dashboard-action">
            <strong>Daftar Menu</strong>
            <span>Lihat menu dan ketersediaannya</span>
            <span class="action-arrow">→</span>
        </a>

        <a href="{{ route('orders.create') }}" class="dashboard-action">
            <strong>Buat Pesanan</strong>
            <span>Buat transaksi pesanan pelanggan</span>
            <span class="action-arrow">→</span>
        </a>

        <a href="{{ route('orders.index') }}" class="dashboard-action">
            <strong>Daftar Pesanan</strong>
            <span>Lihat dan kelola status pesanan</span>
            <span class="action-arrow">→</span>
        </a>

    </div>
</div>

@endsection
