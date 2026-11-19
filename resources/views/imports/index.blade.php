@extends('layouts.app')

@section('title', 'Impor Data CSV')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Impor Data Awal</h1>
            <p>Unggah data awal bahan baku, menu, dan resep Kafe Senja.</p>
        </div>
    </div>

    @if (session('import_report'))
        @php
            $report = session('import_report');
        @endphp

        <div class="card" style="margin-bottom:20px;">
            <div style="margin-bottom:18px;">
                <h2 style="font-size:18px; margin:0;">Hasil Import</h2>
                <p style="font-size:13px; color:#777; margin:5px 0 0;">
                    Ringkasan pemrosesan data CSV.
                </p>
            </div>

            <div style="display:flex; gap:14px; flex-wrap:wrap; margin-bottom:22px;">
                <div style="flex:1; min-width:160px; padding:18px; border:1px solid #ddd; border-radius:8px;">
                    <p style="font-size:13px; color:#777; margin:0 0 8px;">Data Berhasil Diproses</p>
                    <h2 style="font-size:26px; margin:0;">
                        {{ $report['imported'] }}
                    </h2>
                </div>

                <div style="flex:1; min-width:160px; padding:18px; border:1px solid #ddd; border-radius:8px;">
                    <p style="font-size:13px; color:#777; margin:0 0 8px;">Data Dilewati</p>
                    <h2 style="font-size:26px; margin:0;">
                        {{ $report['skipped'] }}
                    </h2>
                </div>
            </div>

            @if (count($report['details']) > 0)
                <h3 style="font-size:15px; margin-bottom:12px;">
                    Detail Data yang Dilewati
                </h3>

                <div style="overflow-x:auto;">
                    <table>
                        <thead>
                            <tr>
                                <th>File</th>
                                <th>Baris CSV</th>
                                <th>Alasan</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($report['details'] as $detail)
                                <tr>
                                    <td>{{ ucfirst($detail['type']) }}</td>
                                    <td>{{ $detail['row'] }}</td>
                                    <td>{{ $detail['reason'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p style="font-size:13px; color:#555;">
                    Tidak ada baris yang dilewati. Seluruh data berhasil diproses.
                </p>
            @endif
        </div>
    @endif

    @if ($errors->any())
        <div class="error" style="margin-bottom:20px;">
            <strong>Import belum dapat diproses.</strong>
            <p style="margin:5px 0 0;">Periksa kembali file yang diunggah.</p>
        </div>
    @endif

    <div class="card" style="max-width:850px;">
        <div style="margin-bottom:22px;">
            <h2 style="font-size:18px; margin:0;">Unggah File CSV</h2>
            <p style="font-size:13px; color:#777; margin:5px 0 0;">
                Pilih ketiga file data awal sebelum menjalankan import.
            </p>
        </div>

        <form
            action="{{ route('imports.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <div class="form-group">
                <label for="bahan">1. File Bahan Baku</label>
                <input
                    type="file"
                    id="bahan"
                    name="bahan"
                    accept=".csv,text/csv"
                    required
                >
                <small style="display:block; margin-top:6px; color:#777;">
                    Pilih file bahan.csv
                </small>
                @error('bahan')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="menu">2. File Menu</label>
                <input
                    type="file"
                    id="menu"
                    name="menu"
                    accept=".csv,text/csv"
                    required
                >
                <small style="display:block; margin-top:6px; color:#777;">
                    Pilih file menu.csv
                </small>
                @error('menu')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="resep">3. File Resep</label>
                <input
                    type="file"
                    id="resep"
                    name="resep"
                    accept=".csv,text/csv"
                    required
                >
                <small style="display:block; margin-top:6px; color:#777;">
                    Pilih file resep.csv
                </small>
                @error('resep')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div style="padding:14px; background:#f8f8f8; border:1px solid #e5e5e5; border-radius:7px; margin:22px 0;">
                <p style="font-size:13px; color:#555; margin:0;">
                    <strong>Informasi:</strong> Data valid akan diproses.
                    Baris yang bermasalah akan dilewati dan dicatat dalam laporan hasil import.
                </p>
            </div>

            <button type="submit" class="btn">
                Impor Data
            </button>
        </form>
    </div>
@endsection
