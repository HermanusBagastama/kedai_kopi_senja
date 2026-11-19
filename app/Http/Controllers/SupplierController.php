<?php

namespace App\Http\Controllers;

use App\Services\SupplierPriceService;
use Illuminate\Http\RedirectResponse;
use Throwable;

class SupplierController extends Controller
{
    public function sync(SupplierPriceService $supplierPriceService): RedirectResponse
    {
        try {
            $result = $supplierPriceService->sync();

            return back()->with(
                'success',
                "Sinkronisasi berhasil. {$result['updated']} harga diperbarui, " .
                "{$result['unmatched']} bahan tidak ditemukan, dan " .
                "{$result['skipped']} data dilewati."
            );
        } catch (Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Sinkronisasi gagal. Harga terakhir tetap digunakan. Periksa konfigurasi atau koneksi Supplier API.'
            );
        }
    }
}