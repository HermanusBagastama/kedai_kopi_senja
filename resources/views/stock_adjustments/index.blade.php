@extends('layouts.app')

@section('title', 'Penyesuaian Stok')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Penyesuaian Stok</h1>
            <p>Catatan penambahan dan pengurangan persediaan bahan baku.</p>
        </div>

        <a href="{{ route('stock-adjustments.create') }}" class="btn">
            + Penyesuaian Stok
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
                <h2 style="font-size:17px; margin:0;">Riwayat Penyesuaian</h2>
                <p style="font-size:13px; color:#777; margin:5px 0 0;">
                    Seluruh perubahan stok bahan baku yang tercatat.
                </p>
            </div>

            <input
                type="text"
                id="searchAdjustment"
                placeholder="Cari bahan atau alasan..."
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
                        <th>Jenis</th>
                        <th>Jumlah</th>
                        <th>Alasan</th>
                        <th>Petugas</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="adjustmentTable">
                    @forelse ($stockAdjustments as $stockAdjustment)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td style="white-space:nowrap;">
                                {{ $stockAdjustment->created_at->format('d-m-Y H:i') }}
                            </td>

                            <td>
                                <strong>{{ $stockAdjustment->ingredient->name }}</strong>
                            </td>

                            <td>
                                {{ ucfirst($stockAdjustment->type) }}
                            </td>

                            <td style="white-space:nowrap;">
                                {{ (float) $stockAdjustment->quantity }}
                                {{ $stockAdjustment->ingredient->unit }}
                            </td>

                            <td>
                                {{ $stockAdjustment->reason }}
                            </td>

                            <td>
                                {{ $stockAdjustment->user->name }}
                            </td>

                            <td>
                                <a
                                    href="{{ route('stock-adjustments.show', $stockAdjustment->id) }}"
                                    class="btn"
                                    style="background:white; color:#222; border:1px solid #d9d9d9;"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center; padding:35px; color:#777;">
                                Belum ada penyesuaian stok.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.getElementById('searchAdjustment').addEventListener('input', function () {
            const keyword = this.value.toLowerCase();

            document.querySelectorAll('#adjustmentTable tr').forEach(function (row) {
                row.style.display = row.textContent.toLowerCase().includes(keyword)
                    ? ''
                    : 'none';
            });
        });
    </script>
@endsection