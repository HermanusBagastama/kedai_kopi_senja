@extends('layouts.app')

@section('title', 'Detail Bahan Baku')

@section('content')
    <div class="card">
        <h1>Detail Bahan Baku</h1>

        <div class="form-group">
            <label>Nama Bahan</label>
            <p>{{ $ingredient->name }}</p>
        </div>

        <div class="form-group">
            <label>Satuan Dasar</label>
            <p>{{ $ingredient->unit }}</p>
        </div>

        <div class="form-group">
            <label>Jumlah Stok Saat Ini</label>
            {{-- Ubah stock jadi current_stock --}}
            <p>{{ (float) $ingredient->current_stock }} {{ $ingredient->unit }}</p>
        </div>

        <div class="form-group">
            <label>Batas Minimum Stok</label>
            {{-- Tambah minimum_stock --}}
            <p>{{ (float) $ingredient->minimum_stock }} {{ $ingredient->unit }}</p>
        </div>

        <div class="form-group">
            <label>Harga per Satuan Dasar</label>
            {{-- Tambah unit_cost --}}
            <p>Rp {{ number_format((float) $ingredient->unit_cost, 0, ',', '.') }} / {{ $ingredient->unit }}</p>
        </div>

        <a href="{{ route('ingredients.index') }}" class="btn">
            Kembali
        </a>

        <a href="{{ route('ingredients.edit', $ingredient->id) }}" class="btn">
            Edit Bahan
        </a>
    </div>
@endsection