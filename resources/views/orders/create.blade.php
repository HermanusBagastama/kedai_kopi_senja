@extends('layouts.app')

@section('title', 'Buat Pesanan')

@section('content')

<style>
    .create-order {
        max-width: 1000px;
    }

    .order-intro {
        margin-bottom: 25px;
    }

    .order-intro h2 {
        font-size: 20px;
        margin: 0 0 7px;
    }

    .order-intro p {
        color: #777;
        margin: 0;
    }

    .order-form-card {
        border: 1px solid #aaa;
        padding: 24px;
        border-radius: 7px;
        margin-bottom: 22px;
    }

    .section-title {
        font-size: 16px;
        font-weight: 700;
        padding-bottom: 15px;
        border-bottom: 1px solid #ddd;
        margin: 0 0 20px;
    }

    .order-item-row {
        display: grid;
        grid-template-columns: minmax(0, 2fr) minmax(100px, 1fr) auto;
        gap: 15px;
        align-items: end;
        padding: 15px 0;
        border-bottom: 1px solid #eee;
    }

    .order-item-row:first-child {
        padding-top: 0;
    }

    .order-item-row:last-child {
        border-bottom: none;
    }

    .field label {
        font-size: 13px;
        margin-bottom: 8px;
    }

    .field select,
    .field input {
        width: 100%;
        height: 42px;
        border: 1px solid #888;
        border-radius: 6px;
        padding: 9px 11px;
        background: white;
    }

    .remove-item {
        height: 42px;
        padding: 0 14px;
        background: white;
        color: #000;
        border: 1px solid #000;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 700;
    }

    .remove-item:hover {
        background: #000;
        color: white;
    }

    .add-item {
        padding: 10px 15px;
        background: white;
        color: #000;
        border: 1px solid #000;
        border-radius: 6px;
        font-weight: 700;
        cursor: pointer;
        margin-top: 15px;
    }

    .add-item:hover {
        background: #eee;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 20px;
    }

    .cancel-btn {
        display: inline-block;
        padding: 10px 16px;
        border: 1px solid #000;
        border-radius: 7px;
        background: white;
        color: black;
        text-decoration: none;
        font-weight: 700;
    }

    .submit-btn {
        padding: 10px 20px;
        border: 1px solid #000;
        border-radius: 7px;
        background: #000;
        color: white;
        font-weight: 700;
        cursor: pointer;
    }

    .submit-btn:hover {
        background: #333;
    }

    .empty-menu {
        padding: 18px;
        border: 1px dashed #999;
        border-radius: 6px;
        color: #666;
        font-size: 13px;
    }

    .validation-error {
        color: #b42318;
        font-size: 13px;
        margin-top: 7px;
    }

    @media (max-width: 650px) {
        .order-item-row {
            grid-template-columns: 1fr;
            gap: 10px;
        }

        .remove-item {
            width: fit-content;
        }

        .order-form-card {
            padding: 16px;
        }
    }
</style>

<div class="create-order">

    <div class="order-intro">
        <h2>Buat Pesanan Baru</h2>
        <p>Pilih menu dan masukkan jumlah pesanan pelanggan.</p>
    </div>

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @php
        $availableMenus = $menus->filter(function ($menu) {
            return $menu->is_active
                && $menu->availability_status === 'Tersedia';
        });
    @endphp

    <form action="{{ route('orders.store') }}" method="POST">
        @csrf

        <div class="order-form-card">
            <h3 class="section-title">Daftar Item Pesanan</h3>

            @if ($availableMenus->isEmpty())
                <div class="empty-menu">
                    Belum ada menu yang tersedia untuk dipesan.
                </div>
            @else
                <div id="orderItems">

                    <div class="order-item-row">
                        <div class="field">
                            <label>Menu</label>

                            <select name="items[0][menu_id]" required>
                                <option value="">Pilih menu</option>

                                @foreach ($availableMenus as $menu)
                                    <option
                                        value="{{ $menu->id }}"
                                        {{ old('items.0.menu_id') == $menu->id ? 'selected' : '' }}
                                    >
                                        {{ $menu->name }} -
                                        Rp{{ number_format((float) $menu->price, 0, ',', '.') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label>Jumlah</label>

                            <input
                                type="number"
                                name="items[0][quantity]"
                                min="1"
                                max="999999"
                                value="{{ old('items.0.quantity', 1) }}"
                                required
                            >
                        </div>

                        <button
                            type="button"
                            class="remove-item"
                            disabled
                            style="opacity:.35; cursor:not-allowed;"
                        >
                            Hapus
                        </button>
                    </div>

                </div>

                <button type="button" class="add-item" id="addItem">
                    + Tambah Menu
                </button>
            @endif
        </div>

        <div class="form-actions">
            <a href="{{ route('orders.index') }}" class="cancel-btn">
                Batal
            </a>

            @if ($availableMenus->isNotEmpty())
                <button type="submit" class="submit-btn">
                    Buat Pesanan
                </button>
            @endif
        </div>
    </form>

</div>

@if ($availableMenus->isNotEmpty())
    <template id="menuOptions">
        <option value="">Pilih menu</option>

        @foreach ($availableMenus as $menu)
            <option value="{{ $menu->id }}">
                {{ $menu->name }} -
                Rp{{ number_format((float) $menu->price, 0, ',', '.') }}
            </option>
        @endforeach
    </template>

    <script>
        const orderItems = document.getElementById('orderItems');
        const addItemButton = document.getElementById('addItem');
        const menuOptions = document.getElementById('menuOptions');

        let itemIndex = 1;

        function updateRemoveButtons() {
            const rows = orderItems.querySelectorAll('.order-item-row');

            rows.forEach(row => {
                const button = row.querySelector('.remove-item');

                button.disabled = rows.length === 1;
                button.style.opacity = rows.length === 1 ? '.35' : '1';
                button.style.cursor = rows.length === 1
                    ? 'not-allowed'
                    : 'pointer';
            });
        }

        addItemButton.addEventListener('click', function () {
            const row = document.createElement('div');

            row.className = 'order-item-row';

            row.innerHTML = `
                <div class="field">
                    <label>Menu</label>
                    <select name="items[${itemIndex}][menu_id]" required>
                        ${menuOptions.innerHTML}
                    </select>
                </div>

                <div class="field">
                    <label>Jumlah</label>
                    <input
                        type="number"
                        name="items[${itemIndex}][quantity]"
                        min="1"
                        max="999999"
                        value="1"
                        required
                    >
                </div>

                <button type="button" class="remove-item">
                    Hapus
                </button>
            `;

            orderItems.appendChild(row);

            itemIndex++;

            updateRemoveButtons();
        });

        orderItems.addEventListener('click', function (event) {
            if (event.target.classList.contains('remove-item')) {
                const rows = orderItems.querySelectorAll('.order-item-row');

                if (rows.length > 1) {
                    event.target.closest('.order-item-row').remove();
                    updateRemoveButtons();
                }
            }
        });

        updateRemoveButtons();
    </script>
@endif

@endsection
