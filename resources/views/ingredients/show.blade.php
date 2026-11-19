@extends('layouts.app')

@section('title', 'Detail Bahan Baku')

@section('content')

<style>
    .ingredient-detail-page {
        max-width: 850px;
    }

    .detail-heading {
        margin-bottom: 24px;
    }

    .detail-heading h2 {
        margin: 0 0 7px;
        font-size: 20px;
    }

    .detail-heading p {
        margin: 0;
        color: #777;
        font-size: 13px;
    }

    .detail-card {
        padding: 25px;
        border: 1px solid #ccc;
        border-radius: 10px;
        background: #fff;
    }

    .detail-card-title {
        margin: 0 0 20px;
        padding-bottom: 13px;
        border-bottom: 1px solid #ddd;
        font-size: 15px;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .detail-item {
        padding: 15px;
        border: 1px solid #ddd;
        border-radius: 7px;
    }

    .detail-item label {
        display: block;
        margin-bottom: 9px;
        color: #777;
        font-size: 12px;
    }

    .detail-item p {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
    }

    .detail-stock-status {
        display: inline-block;
        padding: 6px 12px;
        border: 1px solid #aaa;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .detail-stock-status.normal {
        background: #000;
        color: #fff;
        border-color: #000;
    }

    .detail-stock-status.low {
        background: #eee;
        color: #333;
    }

    .detail-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 25px;
        padding-top: 20px;
        border-top: 1px solid #ddd;
    }

    .detail-back {
        display: inline-block;
        padding: 10px 18px;
        border: 1px solid #000;
        border-radius: 6px;
        color: #000;
        background: #fff;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
    }

    .detail-back:hover {
        background: #eee;
    }

    @media (max-width: 600px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }

        .detail-card {
            padding: 18px;
        }
    }
</style>

@php
    $isLowStock = (float) $ingredient->current_stock
        <= (float) $ingredient->minimum_stock;
@endphp

<div class="ingredient-detail-page">

    <div class="detail-heading">
        <h2>Detail Bahan Baku</h2>
        <p>Informasi lengkap persediaan bahan baku.</p>
    </div>

    <div class="detail-card">

        <h3 class="detail-card-title">Informasi Bahan Baku</h3>

        <div class="detail-grid">

            <div class="detail-item">
                <label>Nama Bahan</label>
                <p>{{ $ingredient->name }}</p>
            </div>

            <div class="detail-item">
                <label>Satuan Dasar</label>
                <p>{{ $ingredient->unit }}</p>
            </div>

            <div class="detail-item">
                <label>Jumlah Stok Saat Ini</label>
                <p>
                    {{ (float) $ingredient->current_stock }}
                    {{ $ingredient->unit }}
                </p>
            </div>

            <div class="detail-item">
                <label>Batas Minimum Stok</label>
                <p>
                    {{ (float) $ingredient->minimum_stock }}
                    {{ $ingredient->unit }}
                </p>
            </div>

            <div class="detail-item">
                <label>Harga per Satuan Dasar</label>
                <p>
                    Rp{{ number_format((float) $ingredient->unit_cost, 2, ',', '.') }}
                    / {{ $ingredient->unit }}
                </p>
            </div>

            <div class="detail-item">
                <label>Status Persediaan</label>

                @if ($isLowStock)
                    <span class="detail-stock-status low">
                        Stok Menipis
                    </span>
                @else
                    <span class="detail-stock-status normal">
                        Normal
                    </span>
                @endif
            </div>

        </div>

        <div class="detail-actions">

            <a
                href="{{ route('ingredients.edit', $ingredient->id) }}"
                class="btn"
            >
                Edit Bahan
            </a>

            <a
                href="{{ route('ingredients.index') }}"
                class="detail-back"
            >
                Kembali
            </a>

        </div>

    </div>

</div>

@endsection
