@extends('layouts.app')

@section('title', 'Daftar Pesanan')

@section('content')

<style>
    .order-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
        margin-bottom: 24px;
    }

    .order-filters {
        display: flex;
        gap: 7px;
        flex-wrap: wrap;
    }

    .filter-btn {
        padding: 10px 22px;
        border: 1px solid #000;
        border-radius: 30px;
        background: #fff;
        color: #000;
        font-weight: 700;
        cursor: pointer;
    }

    .filter-btn.active {
        background: #000;
        color: #fff;
    }

    .order-search {
        width: 280px;
        max-width: 100%;
        position: relative;
    }

    .order-search input {
        width: 100%;
        padding: 11px 14px;
        border: 1px solid #000;
        border-radius: 7px;
    }

    .order-table-wrapper {
        width: 100%;
        overflow-x: auto;
    }

    .order-table {
        min-width: 850px;
        margin-top: 0;
        border: 1px solid #777;
        font-size: 13px;
    }

    .order-table th {
        padding: 13px 11px;
        white-space: nowrap;
    }

    .order-table td {
        padding: 14px 11px;
        border-color: #ddd;
        vertical-align: middle;
    }

    .order-number {
        font-weight: 700;
    }

    .order-status {
        display: inline-block;
        padding: 5px 13px;
        border-radius: 20px;
        background: #000;
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .order-status.diproses {
        background: #fff;
        color: #000;
        border: 1px solid #000;
    }

    .order-status.selesai {
        background: #d1d1d1;
        color: #000;
    }

    .order-status.dibatalkan {
        background: #eee;
        color: #555;
    }

    .order-actions {
        display: flex;
        gap: 6px;
        align-items: center;
        white-space: nowrap;
    }

    .order-action {
        display: inline-block;
        padding: 7px 13px;
        border: 1px solid #000;
        border-radius: 7px;
        background: #fff;
        color: #000;
        text-decoration: none;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
    }

    .order-action.primary {
        background: #000;
        color: #fff;
    }

    .order-action:hover {
        background: #333;
        color: #fff;
    }

    .order-action:disabled {
        opacity: .35;
        cursor: not-allowed;
    }

    .order-actions form {
        margin: 0;
    }

    .order-note {
        margin-top: 22px;
        padding: 12px;
        border: 1px dashed #999;
        border-radius: 7px;
        color: #555;
        font-size: 11px;
        line-height: 1.6;
    }

    .empty-orders {
        padding: 30px;
        text-align: center;
        color: #777;
    }

    @media (max-width: 700px) {
        .order-toolbar {
            align-items: stretch;
        }

        .order-search {
            width: 100%;
        }
    }
</style>

<div class="order-toolbar">

    <div class="order-filters">
        <button type="button" class="filter-btn active" data-filter="Semua">
            Semua ({{ $orders->count() }})
        </button>

        <button type="button" class="filter-btn" data-filter="Baru">
            Baru ({{ $orders->where('status', 'Baru')->count() }})
        </button>

        <button type="button" class="filter-btn" data-filter="Diproses">
            Diproses ({{ $orders->where('status', 'Diproses')->count() }})
        </button>

        <button type="button" class="filter-btn" data-filter="Selesai">
            Selesai ({{ $orders->where('status', 'Selesai')->count() }})
        </button>
    </div>

    <div class="order-search">
        <input
            type="text"
            id="orderSearch"
            placeholder="Cari no. pesanan..."
            autocomplete="off"
        >
    </div>

</div>

<div class="order-table-wrapper">
    <table class="order-table">
        <thead>
            <tr>
                <th>No. Pesanan</th>
                <th>Waktu</th>
                <th>Kasir</th>
                <th>Item</th>
                <th>Total</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody id="orderTableBody">

            @forelse ($orders as $order)
                <tr
                    class="order-row"
                    data-status="{{ $order->status }}"
                    data-search="{{ $order->id }}"
                >
                    <td class="order-number">
                        #{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}
                    </td>

                    <td>
                        {{ $order->created_at->format('H:i') }}
                    </td>

                    <td>
                        {{ $order->user->name ?? '-' }}
                    </td>

                    <td>
                        @foreach ($order->items as $item)
                            {{ $item->menu->name ?? 'Menu tidak ditemukan' }}
                            ×{{ $item->quantity }}@if (!$loop->last), @endif
                        @endforeach
                    </td>

                    <td>
                        Rp{{ number_format((float) $order->total_amount, 0, ',', '.') }}
                    </td>

                    <td>
                        <span class="order-status {{ strtolower($order->status) }}">
                            {{ $order->status }}
                        </span>
                    </td>

                    <td>
                        <div class="order-actions">

                            <a
                                href="{{ route('orders.show', $order->id) }}"
                                class="order-action"
                            >
                                Detail
                            </a>

                            @if ($order->status === 'Baru')
                                <form
                                    action="{{ route('orders.update', $order->id) }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="status" value="Diproses">

                                    <button type="submit" class="order-action primary">
                                        Proses
                                    </button>
                                </form>

                                <form
                                    action="{{ route('orders.update', $order->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Batalkan pesanan ini?')"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="status" value="Dibatalkan">

                                    <button type="submit" class="order-action">
                                        Batalkan
                                    </button>
                                </form>

                            @elseif ($order->status === 'Diproses')
                                <form
                                    action="{{ route('orders.update', $order->id) }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <input type="hidden" name="status" value="Selesai">

                                    <button type="submit" class="order-action primary">
                                        Selesaikan
                                    </button>
                                </form>
                            @endif

                        </div>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="7" class="empty-orders">
                        Belum ada pesanan.
                    </td>
                </tr>
            @endforelse

            <tr id="noOrderResult" style="display: none;">
                <td colspan="7" class="empty-orders">
                    Pesanan tidak ditemukan.
                </td>
            </tr>

        </tbody>
    </table>
</div>

<div class="order-note">
    Status berjenjang: Baru → Diproses → Selesai (tidak boleh loncat).<br>
    Batalkan hanya aktif saat Baru; stok bahan dikembalikan. Setelah Diproses, pembatalan tidak diperbolehkan.
</div>

<script>
    const filterButtons = document.querySelectorAll('.filter-btn');
    const orderRows = document.querySelectorAll('.order-row');
    const searchInput = document.getElementById('orderSearch');
    const noResult = document.getElementById('noOrderResult');

    let activeFilter = 'Semua';

    function filterOrders() {
        const keyword = searchInput.value.toLowerCase().trim();
        let visibleCount = 0;

        orderRows.forEach(row => {
            const status = row.dataset.status;
            const orderNumber = row.dataset.search;

            const matchesStatus =
                activeFilter === 'Semua' || status === activeFilter;

            const matchesSearch =
                orderNumber.includes(keyword);

            const visible = matchesStatus && matchesSearch;

            row.style.display = visible ? '' : 'none';

            if (visible) {
                visibleCount++;
            }
        });

        noResult.style.display = visibleCount === 0 ? '' : 'none';
    }

    filterButtons.forEach(button => {
        button.addEventListener('click', function () {
            filterButtons.forEach(item => item.classList.remove('active'));

            this.classList.add('active');
            activeFilter = this.dataset.filter;

            filterOrders();
        });
    });

    searchInput.addEventListener('input', filterOrders);
</script>

@endsection
