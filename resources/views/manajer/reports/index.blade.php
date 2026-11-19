@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
<style>
    .report-page {
        max-width: 1200px;
    }

    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .report-header h1 {
        margin: 0 0 6px;
        font-size: 25px;
    }

    .report-header p {
        margin: 0;
        color: #777;
    }

    .report-filter {
        display: flex;
        align-items: end;
        flex-wrap: wrap;
        gap: 12px;
        padding: 18px;
        border: 1px solid #ddd;
        border-radius: 8px;
        margin-bottom: 20px;
    }

    .report-filter label {
        display: block;
        margin-bottom: 7px;
        font-size: 12px;
        color: #555;
    }

    .report-filter input {
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font: inherit;
    }

    .report-btn {
        padding: 10px 17px;
        background: #000;
        color: #fff;
        border: 1px solid #000;
        border-radius: 6px;
        cursor: pointer;
        text-decoration: none;
        font: inherit;
    }

    .report-btn:hover {
        background: #333;
    }

    .report-reset {
        padding: 10px 15px;
        border: 1px solid #bbb;
        border-radius: 6px;
        color: #222;
        text-decoration: none;
    }

    .report-cards {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 25px;
    }

    .report-card {
        border: 1px solid #ddd;
        border-radius: 8px;
        padding: 19px;
        background: #fff;
    }

    .report-card p {
        margin: 0 0 12px;
        color: #777;
        font-size: 13px;
    }

    .report-card h2 {
        margin: 0;
        font-size: 23px;
    }

    .report-table {
        width: 100%;
        border-collapse: collapse;
        background: #fff;
    }

    .report-table th,
    .report-table td {
        padding: 14px 12px;
        border-bottom: 1px solid #e5e5e5;
        text-align: left;
        white-space: nowrap;
    }

    .report-table th {
        color: #666;
        font-size: 12px;
        font-weight: 600;
    }

    .report-table td {
        font-size: 13px;
    }

    .report-status {
        display: inline-block;
        padding: 5px 9px;
        border: 1px solid #ccc;
        border-radius: 20px;
        font-size: 11px;
    }

    .report-table-wrapper {
        overflow-x: auto;
        border: 1px solid #ddd;
        border-radius: 8px;
    }

    .report-section-title {
        margin: 0 0 15px;
        font-size: 17px;
    }

    .report-pagination {
        padding: 15px;
    }

    @media (max-width: 900px) {
        .report-cards {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 600px) {
        .report-cards {
            grid-template-columns: 1fr;
        }

        .report-header {
            align-items: flex-start;
        }
    }
</style>

<div class="report-page">
    <div class="report-header">
        <div>
            <h1>Laporan Penjualan</h1>
            <p>Ringkasan dan riwayat transaksi Kedai Kopi Senja</p>
        </div>
    </div>

    <form method="GET" action="{{ route('reports.index') }}" class="report-filter">
        <div>
            <label for="start_date">Dari tanggal</label>
            <input
                type="date"
                id="start_date"
                name="start_date"
                value="{{ $startDate }}"
            >
        </div>

        <div>
            <label for="end_date">Sampai tanggal</label>
            <input
                type="date"
                id="end_date"
                name="end_date"
                value="{{ $endDate }}"
            >
        </div>

        <button type="submit" class="report-btn">Terapkan Filter</button>

        <a href="{{ route('reports.index') }}" class="report-reset">
            Reset
        </a>
    </form>

    <div class="report-cards">
        <div class="report-card">
            <p>Total Pendapatan</p>
            <h2>Rp{{ number_format($totalRevenue, 0, ',', '.') }}</h2>
        </div>

        <div class="report-card">
            <p>Total Transaksi</p>
            <h2>{{ number_format($totalOrders, 0, ',', '.') }}</h2>
        </div>

        <div class="report-card">
            <p>Transaksi Selesai</p>
            <h2>{{ number_format($totalCompleted, 0, ',', '.') }}</h2>
        </div>

        <div class="report-card">
            <p>Transaksi Dibatalkan</p>
            <h2>{{ number_format($totalCancelled, 0, ',', '.') }}</h2>
        </div>
    </div>

    <h2 class="report-section-title">Riwayat Transaksi</h2>

    <div class="report-table-wrapper">
        <table class="report-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tanggal</th>
                    <th>Kasir</th>
                    <th>Meja</th>
                    <th>Metode Pembayaran</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($orders as $order)
                    <tr>
                        <td>#{{ $order->id }}</td>

                        <td>
                            {{ $order->created_at->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            {{ $order->user->name ?? 'Tidak diketahui' }}
                        </td>

                        <td>
                            {{ $order->table_number ?? '-' }}
                        </td>

                        <td>
                            {{ $order->payment_method ?? '-' }}
                        </td>

                        <td>
                            Rp{{ number_format($order->total_amount, 0, ',', '.') }}
                        </td>

                        <td>
                            <span class="report-status">
                                {{ $order->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:30px;">
                            Belum ada transaksi pada periode ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="report-pagination">
            {{ $orders->links() }}
        </div>
    </div>
</div>
@endsection
