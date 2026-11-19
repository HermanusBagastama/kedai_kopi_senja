<?php

namespace App\Services;

use App\Models\Ingredient;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\ConnectionException;
use RuntimeException;

class SupplierPriceService
{
    public function sync(): array
    {
        $baseUrl = rtrim(
            (string) config('services.layanan.url'),
            '/'
        );

        $apiKey = config('services.layanan.api_key');

        if ($baseUrl === '' || empty($apiKey)) {
            throw new RuntimeException(
                'Konfigurasi Supplier API belum lengkap.'
            );
        }

        try {
            $response = Http::acceptJson()
                ->withHeaders([
                    'X-API-Key' => $apiKey,
                ])
                ->connectTimeout(5)
                ->timeout(15)
                ->get($baseUrl . '/harga-bahan');
        } catch (ConnectionException $e) {
            throw new RuntimeException(
                'Supplier API tidak dapat dihubungi.'
            );
        }

        if (!$response->successful()) {
            throw new RuntimeException(
                'Supplier API tidak tersedia. Harga terakhir tetap digunakan.'
            );
        }

        $payload = $response->json();

        if (
            !is_array($payload) ||
            !isset($payload['diperbarui'], $payload['data']) ||
            !is_string($payload['diperbarui']) ||
            !is_array($payload['data'])
        ) {
            throw new RuntimeException(
                'Format respons Supplier API tidak valid.'
            );
        }

        try {
            $sourceUpdatedAt = Carbon::parse(
                $payload['diperbarui']
            )->toDateString();
        } catch (\Throwable $e) {
            throw new RuntimeException(
                'Tanggal pembaruan dari Supplier API tidak valid.'
            );
        }

        return DB::transaction(function () use (
            $payload,
            $sourceUpdatedAt
        ) {
            $updated = 0;
            $unmatched = 0;
            $skipped = 0;

            foreach ($payload['data'] as $item) {
                if (
                    !is_array($item) ||
                    empty($item['kode']) ||
                    !isset(
                        $item['satuan_dasar'],
                        $item['harga_per_satuan']
                    ) ||
                    !is_numeric($item['harga_per_satuan']) ||
                    (float) $item['harga_per_satuan'] < 0 ||
                    !in_array(
                        $item['satuan_dasar'],
                        ['g', 'ml', 'pcs'],
                        true
                    )
                ) {
                    $skipped++;
                    continue;
                }

                $ingredient = Ingredient::where(
                    'code',
                    trim($item['kode'])
                )->lockForUpdate()->first();

                if (!$ingredient) {
                    $unmatched++;
                    continue;
                }

                if ($ingredient->unit !== $item['satuan_dasar']) {
                    $skipped++;
                    continue;
                }

                $ingredient->update([
                    'unit_cost' => $item['harga_per_satuan'],
                ]);

                $updated++;
            }

            DB::table('supplier_price_syncs')->insert([
                'source_updated_at' => $sourceUpdatedAt,
                'synced_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return [
                'updated' => $updated,
                'unmatched' => $unmatched,
                'skipped' => $skipped,
                'source_updated_at' => $sourceUpdatedAt,
            ];
        });
    }
}
