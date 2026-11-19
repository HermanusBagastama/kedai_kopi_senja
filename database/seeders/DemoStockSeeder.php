<?php

namespace Database\Seeders;

use App\Models\Ingredient;
use Illuminate\Database\Seeder;
use RuntimeException;

class DemoStockSeeder extends Seeder
{
    public function run(): void
    {
        $ingredient = Ingredient::where('code', 'BHN-003')->first();

        if (!$ingredient) {
            throw new RuntimeException(
                'Bahan Susu UHT (BHN-003) belum ditemukan. Import bahan.csv terlebih dahulu.'
            );
        }

        if ($ingredient->unit !== 'ml') {
            throw new RuntimeException(
                'Satuan dasar Susu UHT harus ml.'
            );
        }

        $ingredient->update([
            'current_stock' => 300,
        ]);

        $this->command->info(
            'Stok demo Susu UHT berhasil diatur menjadi 300 ml.'
        );
    }
}