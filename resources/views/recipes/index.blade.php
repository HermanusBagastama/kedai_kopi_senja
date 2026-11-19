@extends('layouts.app')

@section('title', 'Daftar Resep')

@section('content')
    <div class="page-heading" style="display:flex; justify-content:space-between; align-items:center; gap:16px; flex-wrap:wrap;">
        <div>
            <h1>Daftar Resep</h1>
            <p>Kelola komposisi bahan baku untuk setiap menu Kafe Senja.</p>
        </div>

        <a href="{{ route('recipes.create') }}" class="btn">
            + Tambah Resep
        </a>
    </div>

    <div class="card">
        <div style="margin-bottom:20px;">
            <input
                type="text"
                id="recipeSearch"
                placeholder="Cari nama menu atau bahan baku..."
                style="max-width:320px;"
            >
        </div>

        <div style="overflow-x:auto;">
            <table id="recipeTable">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Menu</th>
                        <th>Bahan Baku</th>
                        <th>Jumlah Kebutuhan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($recipes as $recipe)
                        <tr data-search="{{ strtolower(($recipe->menu->name ?? '') . ' ' . ($recipe->ingredient->name ?? '')) }}">
                            <td>{{ $loop->iteration }}</td>

                            <td>
                                <strong>{{ $recipe->menu->name ?? '-' }}</strong>
                            </td>

                            <td>{{ $recipe->ingredient->name ?? '-' }}</td>

                            <td>
                                {{ number_format((float) $recipe->quantity, 2, ',', '.') }}
                                {{ $recipe->ingredient->unit ?? '' }}
                            </td>

                            <td style="white-space:nowrap;">
                                <a href="{{ route('recipes.show', $recipe->id) }}" class="btn">
                                    Detail
                                </a>

                                <a href="{{ route('recipes.edit', $recipe->id) }}" class="btn">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; padding:28px; color:#777;">
                                Belum ada data resep.
                            </td>
                        </tr>
                    @endforelse

                    <tr id="emptyRecipeSearch" style="display:none;">
                        <td colspan="5" style="text-align:center; padding:24px; color:#777;">
                            Tidak ada resep yang cocok dengan pencarian.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const search = document.getElementById('recipeSearch');
            const rows = document.querySelectorAll('#recipeTable tbody tr[data-search]');
            const emptyMessage = document.getElementById('emptyRecipeSearch');

            search.addEventListener('input', function () {
                const keyword = this.value.toLowerCase().trim();
                let visibleCount = 0;

                rows.forEach(row => {
                    const visible = row.dataset.search.includes(keyword);
                    row.style.display = visible ? '' : 'none';

                    if (visible) visibleCount++;
                });

                emptyMessage.style.display =
                    rows.length > 0 && visibleCount === 0 ? '' : 'none';
            });
        });
    </script>
@endsection
