@extends('layouts.app')

@section('title', 'Bahan Baku')

@section('content')

<style>
    .ingredient-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 25px;
    }

    .ingredient-heading h2 {
        margin: 0 0 7px;
        font-size: 20px;
    }

    .ingredient-heading p {
        margin: 0;
        color: #777;
        font-size: 13px;
    }

    .ingredient-summary {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 15px;
        margin-bottom: 22px;
    }

    .ingredient-summary-card {
        padding: 18px;
        border: 1px solid #ccc;
        border-radius: 9px;
        background: #fff;
    }

    .ingredient-summary-card p {
        margin: 0 0 10px;
        color: #777;
        font-size: 12px;
    }

    .ingredient-summary-card h3 {
        margin: 0;
        font-size: 25px;
    }

    .ingredient-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 18px;
    }

    .ingredient-search {
        width: 280px;
        max-width: 100%;
    }

    .ingredient-search input {
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #777;
        border-radius: 7px;
    }

    .ingredient-table-wrapper {
        overflow-x: auto;
    }

    .ingredient-table {
        min-width: 750px;
        border: 1px solid #777;
        font-size: 13px;
    }

    .ingredient-table th {
        padding: 14px 12px;
        white-space: nowrap;
    }

    .ingredient-table td {
        padding: 14px 12px;
        vertical-align: middle;
    }

    .ingredient-name {
        font-weight: 700;
    }

    .ingredient-stock {
        font-weight: 700;
    }

    .ingredient-badge {
        display: inline-block;
        padding: 5px 11px;
        border: 1px solid #aaa;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .ingredient-badge.safe {
        background: #000;
        color: #fff;
        border-color: #000;
    }

    .ingredient-badge.low {
        background: #eee;
        color: #333;
    }

    .ingredient-actions {
        display: flex;
        gap: 7px;
        white-space: nowrap;
    }

    .ingredient-action {
        display: inline-block;
        padding: 7px 12px;
        border: 1px solid #000;
        border-radius: 6px;
        color: #000;
        background: #fff;
        text-decoration: none;
        font-size: 11px;
        font-weight: 700;
    }

    .ingredient-action.primary {
        color: #fff;
        background: #000;
    }

    .ingredient-action:hover {
        background: #eee;
        color: #000;
    }

    .ingredient-empty {
        padding: 30px;
        text-align: center;
        color: #777;
    }

    .ingredient-result {
        margin-top: 14px;
        color: #777;
        font-size: 12px;
    }

    @media (max-width: 650px) {
        .ingredient-summary {
            grid-template-columns: 1fr;
        }

        .ingredient-search {
            width: 100%;
        }
    }
</style>

@php
    $totalIngredients = $ingredients->count();

    $lowStockIngredients = $ingredients->filter(function ($ingredient) {
        return (float) $ingredient->current_stock <= (float) $ingredient->minimum_stock;
    })->count();

    $normalStockIngredients = $totalIngredients - $lowStockIngredients;
@endphp

<div class="ingredient-heading">
    <div>
        <h2>Daftar Bahan Baku</h2>
        <p>Kelola persediaan dan pantau kondisi stok bahan baku kafe.</p>
    </div>

    <a href="{{ route('ingredients.create') }}" class="btn">
        + Tambah Bahan Baku
    </a>
</div>

<div class="ingredient-summary">

    <div class="ingredient-summary-card">
        <p>Total Bahan Baku</p>
        <h3>{{ $totalIngredients }}</h3>
    </div>

    <div class="ingredient-summary-card">
        <p>Stok Normal</p>
        <h3>{{ $normalStockIngredients }}</h3>
    </div>

    <div class="ingredient-summary-card">
        <p>Perlu Perhatian</p>
        <h3>{{ $lowStockIngredients }}</h3>
    </div>

</div>

<div class="ingredient-toolbar">
    <div>
        <strong style="font-size: 14px;">Data Persediaan</strong>
    </div>

    <div class="ingredient-search">
        <input
            type="text"
            id="ingredientSearch"
            placeholder="Cari nama bahan baku..."
            autocomplete="off"
        >
    </div>
</div>

<div class="ingredient-table-wrapper">
    <table class="ingredient-table">
        <thead>
            <tr>
                <th>No.</th>
                <th>Nama Bahan</th>
                <th>Stok Saat Ini</th>
                <th>Batas Minimum</th>
                <th>Satuan</th>
                <th>Status Stok</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody id="ingredientTableBody">

            @forelse ($ingredients as $ingredient)
                @php
                    $isLowStock = (float) $ingredient->current_stock
                        <= (float) $ingredient->minimum_stock;
                @endphp

                <tr
                    class="ingredient-row"
                    data-search="{{ strtolower($ingredient->name) }}"
                >
                    <td>{{ $loop->iteration }}</td>

                    <td class="ingredient-name">
                        {{ $ingredient->name }}
                    </td>

                    <td class="ingredient-stock">
                        {{ (float) $ingredient->current_stock }}
                    </td>

                    <td>
                        {{ (float) $ingredient->minimum_stock }}
                    </td>

                    <td>
                        {{ $ingredient->unit }}
                    </td>

                    <td>
                        @if ($isLowStock)
                            <span class="ingredient-badge low">
                                Stok Menipis
                            </span>
                        @else
                            <span class="ingredient-badge safe">
                                Normal
                            </span>
                        @endif
                    </td>

                    <td>
                        <div class="ingredient-actions">
                            <a
                                href="{{ route('ingredients.show', $ingredient->id) }}"
                                class="ingredient-action primary"
                            >
                                Detail
                            </a>

                            <a
                                href="{{ route('ingredients.edit', $ingredient->id) }}"
                                class="ingredient-action"
                            >
                                Edit
                            </a>
                        </div>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="7" class="ingredient-empty">
                        Belum ada data bahan baku.
                    </td>
                </tr>
            @endforelse

            <tr id="ingredientNoResult" style="display: none;">
                <td colspan="7" class="ingredient-empty">
                    Bahan baku tidak ditemukan.
                </td>
            </tr>

        </tbody>
    </table>
</div>

<div class="ingredient-result" id="ingredientResult">
    Menampilkan {{ $totalIngredients }} bahan baku.
</div>

<script>
    const ingredientSearch = document.getElementById('ingredientSearch');
    const ingredientRows = document.querySelectorAll('.ingredient-row');
    const ingredientNoResult = document.getElementById('ingredientNoResult');
    const ingredientResult = document.getElementById('ingredientResult');

    ingredientSearch.addEventListener('input', function () {
        const keyword = this.value.toLowerCase().trim();
        let visibleCount = 0;

        ingredientRows.forEach(row => {
            const matches = row.dataset.search.includes(keyword);

            row.style.display = matches ? '' : 'none';

            if (matches) {
                visibleCount++;
            }
        });

        ingredientNoResult.style.display =
            visibleCount === 0 ? '' : 'none';

        ingredientResult.textContent =
            `Menampilkan ${visibleCount} bahan baku.`;
    });
</script>

@endsection
