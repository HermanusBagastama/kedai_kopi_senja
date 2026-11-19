@extends('layouts.app')

@section('title', 'Detail Stok Masuk')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Detail Stok Masuk</h1>
            <p>Informasi lengkap pencatatan pembelian bahan baku.</p>
        </div>

        <a
            href="{{ route('stock-entries.index') }}"
            class="btn"
            style="background:white; color:#222; border:1px solid #d9d9d9;"
        >
            Kembali ke Riwayat
        </a>
    </div>

    <div class="card" style="max-width:800px;">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:22px;">
            <div>
                <h2 style="font-size:18px; margin:0;">Informasi Transaksi</h2>
                <p style="font-size:13px; color:#777; margin:5px 0 0;">
                    Transaksi #{{ $stockEntry->id }}
                </p>
            </div>

            <span style="padding:7px 12px; border:1px solid #ddd; border-radius:20px; font-size:12px; color:#444;">
                Stok Masuk
            </span>
        </div>

        <div style="overflow-x:auto;">
            <table>
                <tbody>
                    <tr>
                        <th style="width:220px;">ID Transaksi</th>
                        <td>#{{ $stockEntry->id }}</td>
                    </tr>

                    <tr>
                        <th>Nama Bahan</th>
                        <td><strong>{{ $stockEntry->ingredient->name }}</strong></td>
                    </tr>

                    <tr>
                        <th>Jumlah Stok Masuk</th>
                        <td>
                            {{ (float) $stockEntry->quantity }}
                            {{ $stockEntry->ingredient->unit }}
                        </td>
                    </tr>

                    <tr>
                        <th>Harga per Satuan Dasar</th>
                        <td>
                            Rp {{ number_format((float) $stockEntry->unit_cost, 2, ',', '.') }}
                        </td>
                    </tr>

                    <tr>
                        <th>Tanggal Pembelian</th>
                        <td>{{ $stockEntry->entry_date->format('d-m-Y') }}</td>
                    </tr>

                    <tr>
                        <th>Dicatat Pada</th>
                        <td>{{ $stockEntry->created_at->format('d-m-Y H:i') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
