@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')

<style>
    .detail-page {
        max-width: 1100px;
    }

    .detail-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .detail-heading h2 {
        margin: 0 0 6px;
        font-size: 20px;
    }

    .detail-heading p {
        margin: 0;
        color: #777;
        font-size: 13px;
    }

    .detail-card {
        border: 1px solid #999;
        border-radius: 7px;
        padding: 22px;
        margin-bottom: 20px;
    }

    .detail-card h3 {
        margin: 0 0 18px;
        padding-bottom: 13px;
        border-bottom: 1px solid #ddd;
        font-size: 16px;
    }

    .detail-info {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .detail-info-item span {
        display: block;
        margin-bottom: 6px;
        color: #777;
        font-size: 12px;
    }

    .detail-info-item strong {
        font-size: 14px;
    }

    .detail-status {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 20px;
        background: #000;
        color: #fff;
        font-size: 12px;
    }

    .detail-status.diproses {
        background: #fff;
        color: #000;
        border: 1px solid #000;
    }

    .detail-status.selesai {
        background: #d1d1d1;
        color: #000;
    }

    .detail-status.dibatalkan {
        background: #eee;
        color: #555;
    }

    .detail-table-wrapper {
        overflow-x: auto;
    }

    .detail-table {
        min-width: 500px;
        margin: 0;
    }

    .detail-table th,
    .detail-table td {
        padding: 13px;
    }

    .detail-table .text-right {
        text-align: right;
    }

    .payment-summary {
        max-width: 400px;
        margin-left: auto;
    }

    .payment-row {
        display: flex;
        justify-content: space-between;
        gap: 15px;
        padding: 10px 0;
        border-bottom: 1px solid #eee;
    }

    .payment-total {
        margin-top: 8px;
        padding-top: 15px;
        border-top: 1px solid #000;
        font-size: 17px;
        font-weight: 700;
    }

    .status-form {
        display: flex;
        align-items: end;
        gap: 12px;
        flex-wrap: wrap;
    }

    .status-form .form-group {
        flex: 1;
        min-width: 200px;
        margin: 0;
    }

    .status-form select {
        height: 42px;
    }

    .detail-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
        margin-top: 20px;
    }

    .outline-btn {
        display: inline-block;
        padding: 10px 16px;
        border: 1px solid #000;
        border-radius: 7px;
        background: #fff;
        color: #000;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
    }

    .outline-btn:hover {
        background: #eee;
    }

    @media (max-width: 600px) {
        .detail-info {
            grid-template-columns: 1fr;
        }

        .detail-card {
            padding: 16px;
        }

        .payment-summary {
            max-width: 100%;
        }
    }
</style>

<div class="detail-page">

    <div class="detail-heading">
        <div>
            <h2>Detail Pesanan #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</h2>
            <p>Informasi lengkap transaksi pesanan.</p>
        </div>

        <span class="detail-status {{ strtolower($order->status) }}">
            {{ $order->status }}
        </span>
    </div>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="detail-card">
        <h3>Informasi Pesanan</h3>

        <div class="detail-info">
            <div class="detail-info-item">
                <span>Nomor Pesanan</span>
                <strong>#{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</strong>
            </div>

            <div class="detail-info-item">
                <span>Kasir</span>
                <strong>{{ $order->user->name ?? '-' }}</strong>
            </div>

            <div class="detail-info-item">
                <span>Tanggal Pesanan</span>
                <strong>{{ $order->created_at->format('d/m/Y') }}</strong>
            </div>

            <div class="detail-info-item">
                <span>Waktu Pesanan</span>
                <strong>{{ $order->created_at->format('H:i') }}</strong>
            </div>
        </div>
    </div>

    <div class="detail-card">
        <h3>Rincian Item</h3>

        <div class="detail-table-wrapper">
            <table class="detail-table">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Menu</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th class="text-right">Subtotal</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                {{ $item->menu->name ?? 'Menu tidak ditemukan' }}
                            </td>

                            <td>
                                Rp{{ number_format((float) $item->unit_price, 0, ',', '.') }}
                            </td>

                            <td>{{ $item->quantity }}</td>

                            <td class="text-right">
                                Rp{{ number_format((float) $item->unit_price * $item->quantity, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="detail-card">
        <h3>Ringkasan Pembayaran</h3>

        <div class="payment-summary">
            <div class="payment-row">
                <span>Subtotal</span>
                <strong>
                    Rp{{ number_format((float) $order->subtotal, 0, ',', '.') }}
                </strong>
            </div>

            <div class="payment-row">
                <span>Biaya Layanan (5%)</span>
                <strong>
                    Rp{{ number_format((float) $order->service_charge, 0, ',', '.') }}
                </strong>
            </div>

            <div class="payment-row">
                <span>Pajak (10%)</span>
                <strong>
                    Rp{{ number_format((float) $order->tax, 0, ',', '.') }}
                </strong>
            </div>

            <div class="payment-row payment-total">
                <span>Total Pembayaran</span>
                <strong>
                    Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}
                </strong>
            </div>
        </div>
    </div>

    @if (in_array($order->status, ['Baru', 'Diproses']))
        <div class="detail-card">
            <h3>Perbarui Status Pesanan</h3>

            <form
                action="{{ route('orders.update', $order->id) }}"
                method="POST"
                class="status-form"
            >
                @csrf
                @method('PATCH')

                <div class="form-group">
                    <label for="status">Status Pesanan</label>

                    <select name="status" id="status" required>
                        @if ($order->status === 'Baru')
                            <option value="Diproses">Diproses</option>
                            <option value="Dibatalkan">Dibatalkan</option>
                        @elseif ($order->status === 'Diproses')
                            <option value="Selesai">Selesai</option>
                        @endif
                    </select>
                </div>

                <button type="submit" class="btn">
                    Simpan Status
                </button>
            </form>
        </div>
    @endif

    <div class="detail-actions">
        <a href="{{ route('orders.index') }}" class="outline-btn">
            Kembali ke Daftar Pesanan
        </a>
    </div>

</div>

@endsection
