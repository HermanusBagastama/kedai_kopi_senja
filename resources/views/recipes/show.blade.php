@extends('layouts.app')

@section('title', 'Detail Resep')

@section('content')
    <div class="page-heading">
        <div>
            <h1>Detail Resep</h1>
            <p>Informasi komposisi bahan baku untuk menu.</p>
        </div>
    </div>

    <div class="card" style="max-width:760px;">
        <div style="margin-bottom:24px;">
            <span style="font-size:12px; color:#777; text-transform:uppercase; letter-spacing:1px;">
                Menu
            </span>
            <h2 style="margin:8px 0 0;">
                {{ $recipe->menu->name ?? '-' }}
            </h2>
        </div>

        <div style="border-top:1px solid #eee; padding-top:20px;">
            <div class="form-group">
                <label>Bahan Baku</label>
                <p style="margin:8px 0 0; font-size:16px;">
                    {{ $recipe->ingredient->name ?? '-' }}
                </p>
            </div>

            <div class="form-group">
                <label>Jumlah Kebutuhan</label>
                <p style="margin:8px 0 0; font-size:16px; font-weight:600;">
                    {{ number_format((float) $recipe->quantity, 2, ',', '.') }}
                    {{ $recipe->ingredient->unit ?? '' }}
                </p>
            </div>
        </div>

        <div style="display:flex; gap:10px; margin-top:28px;">
            <a href="{{ route('recipes.edit', $recipe->id) }}" class="btn">
                Edit Resep
            </a>

            <a
                href="{{ route('recipes.index') }}"
                class="btn"
                style="background:white; color:#222; border:1px solid #d9d9d9;"
            >
                Kembali
            </a>
        </div>
    </div>
@endsection
