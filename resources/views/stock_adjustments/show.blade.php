@extends('layouts.app')

@section('title', 'Detail Penyesuaian Stok')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Detail Penyesuaian Stok</h1>
            <p>Informasi lengkap perubahan persediaan bahan baku.</p>
        </div>

        <a
            href="{{ route('stock-adjustments.index') }}"
            class="btn"
            style="background:white; color:#222; border:1px solid #d9d9d9;"
        >
            Kembali ke Riwayat
        </a>
    </div>

    <div class="card" style="max-width:800px;">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:22px;">
            <div>
                <h2 style="font-size:18px; margin:0;">Informasi Penyesuaian</h2>
                <p style="font-size:13px; color:#777; margin:5px 0 0;">
                    Transaksi #{{ $stockAdjustment->id }}
                </p>
            </div>

            <span style="padding:7px 12px; border:1px solid #ddd; border-radius:20px; font-size:12px; color:#444;">
                {{ ucfirst($stockAdjustment->type) }}
            </span>
        </div>

        <div style="overflow-x:auto;">
            <table>
                <tbody>
                    <tr>
                        <th style="width:220px;">ID Transaksi</th>
                        <td>#{{ $stockAdjustment->id }}</td>
                    </tr>

                    <tr>
                        <th>Nama Bahan</th>
                        <td>
                            <strong>{{ $stockAdjustment->ingredient->name }}</strong>
                        </td>
                    </tr>

                    <tr>
                        <th>Jenis Penyesuaian</th>
                        <td>{{ ucfirst($stockAdjustment->type) }}</td>
                    </tr>

                    <tr>
                        <th>Jumlah Penyesuaian</th>
                        <td>
                            {{ (float) $stockAdjustment->quantity }}
                            {{ $stockAdjustment->ingredient->unit }}
                        </td>
                    </tr>

                    <tr>
                        <th>Alasan</th>
                        <td>{{ $stockAdjustment->reason }}</td>
                    </tr>

                    <tr>
                        <th>Petugas</th>
                        <td>{{ $stockAdjustment->user->name }}</td>
                    </tr>

                    <tr>
                        <th>Dicatat Pada</th>
                        <td>{{ $stockAdjustment->created_at->format('d-m-Y H:i') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection