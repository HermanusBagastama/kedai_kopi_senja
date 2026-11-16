@extends('layouts.app')

@section('title', 'Daftar Bahan Baku')

@section('content')

    <div class="card">

        <h1>Daftar Bahan Baku</h1>
        <p>Kelola seluruh persediaan bahan baku Kafe Senja.</p>

        <a href="{{ route('ingredients.create') }}" class="btn">
            + Tambah Bahan Baku
        </a>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Bahan</th>
                    <th>Stok Saat Ini</th>
                    <th>Batas Min.</th>
                    <th>Satuan</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($ingredients as $ingredient)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $ingredient->name }}</td>
                        {{-- Ubah stock jadi current_stock --}}
                        <td>{{ (float) $ingredient->current_stock }}</td>
                        {{-- Tambah minimum_stock --}}
                        <td>{{ (float) $ingredient->minimum_stock }}</td>
                        <td>{{ $ingredient->unit }}</td>
                        <td>
                            <a href="{{ route('ingredients.show', $ingredient->id) }}"
                               class="btn">
                                Detail
                            </a>

                            <a href="{{ route('ingredients.edit', $ingredient->id) }}"
                               class="btn">
                                Edit
                            </a>

                            <form action="{{ route('ingredients.destroy', $ingredient->id) }}"
                                  method="POST"
                                  style="display: inline;"
                                  onsubmit="return confirm('Yakin ingin menghapus bahan baku ini?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn"
                                        style="background: #b42318;">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center;">
                            Belum ada data bahan baku.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

@endsection