<?php

namespace Database\Seeders;

use App\Models\MenuCategory;
use Illuminate\Database\Seeder;

class MenuCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'code' => 'DRINK',
                'name' => 'Minuman',
            ],
            [
                'code' => 'FOOD',
                'name' => 'Makanan',
            ],
        ];

        foreach ($categories as $category) {
            MenuCategory::updateOrCreate(
                ['code' => $category['code']],
                ['name' => $category['name']]
            );
        }
    }
}
