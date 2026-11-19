@extends('layouts.app')

@section('title', 'Riwayat Stok Masuk')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Riwayat Stok Masuk</h1>
            <p>Catatan pembelian dan penambahan persediaan bahan baku.</p>
        </div>

        <a href="{{ route('stock-entries.create') }}" class="btn">
            + Catat Stok Masuk
        </a>
    </div>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:12px; flex-wrap:wrap; margin-bottom:20px;">
            <div>
                <h2 style="font-size:17px; margin:0;">Daftar Transaksi</h2>
                <p style="font-size:13px; color:#777; margin:5px 0 0;">
                    Seluruh pencatatan stok bahan baku.
                </p>
            </div>

            <input
                type="text"
                id="searchStock"
                placeholder="Cari nama bahan..."
                style="max-width:260px;"
            >
        </div>

        <div style="overflow-x:auto;">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Bahan</th>
                        <th>Jumlah</th>
                        <th>Harga per Satuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="stockTable">
                    @forelse ($stockEntries as $stockEntry)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td style="white-space:nowrap;">
                                {{ $stockEntry->entry_date->format('d-m-Y') }}
                            </td>

                            <td>
                                <strong>{{ $stockEntry->ingredient->name }}</strong>
                            </td>

                            <td>
                                {{ (float) $stockEntry->quantity }}
                                {{ $stockEntry->ingredient->unit }}
                            </td>

                            <td style="white-space:nowrap;">
                                Rp {{ number_format((float) $stockEntry->unit_cost, 2, ',', '.') }}
                            </td>

                            <td>
                                <a
                                    href="{{ route('stock-entries.show', $stockEntry->id) }}"
                                    class="btn"
                                    style="background:white; color:#222; border:1px solid #d9d9d9;"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding:35px; color:#777;">
                                Belum ada pencatatan stok masuk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.getElementById('searchStock').addEventListener('input', function () {
            const keyword = this.value.toLowerCase();

            document.querySelectorAll('#stockTable tr').forEach(function (row) {
                row.style.display = row.textContent.toLowerCase().includes(keyword)
                    ? ''
                    : 'none';
            });
        });
    </script>
@endsection
