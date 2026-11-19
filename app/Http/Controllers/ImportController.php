<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\MenuCategory;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ImportController extends Controller
{
    public function index()
    {
        return view('imports.index');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'bahan' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
            'menu' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
            'resep' => ['required', 'file', 'mimes:csv,txt', 'max:5120'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $expectedHeaders = [
            'bahan' => [
                'kode',
                'nama_bahan',
                'stok_awal',
                'satuan',
                'harga_per_satuan',
            ],
            'menu' => [
                'kode',
                'nama_menu',
                'kategori',
                'harga_jual',
            ],
            'resep' => [
                'kode_menu',
                'nama_bahan',
                'takaran',
                'satuan',
            ],
        ];

        $files = [
            'bahan' => $request->file('bahan'),
            'menu' => $request->file('menu'),
            'resep' => $request->file('resep'),
        ];

        // Validasi seluruh header sebelum memproses data.
        foreach ($files as $type => $file) {
            $handle = fopen($file->getRealPath(), 'r');

            if ($handle === false) {
                return back()->withErrors([
                    $type => 'File tidak dapat dibaca.',
                ]);
            }

            $headers = fgetcsv($handle, 0, ',', '"', '');

            fclose($handle);

            if ($headers === false) {
                return back()->withErrors([
                    $type => 'File CSV kosong.',
                ]);
            }

            $headers[0] = preg_replace(
                '/^\xEF\xBB\xBF/',
                '',
                $headers[0]
            );

            $headers = array_map(
                fn ($header) => trim($header),
                $headers
            );

            if ($headers !== $expectedHeaders[$type]) {
                return back()->withErrors([
                    $type => 'Header CSV tidak sesuai format yang diharapkan.',
                ]);
            }
        }

        $report = [
            'imported' => 0,
            'skipped' => 0,
            'details' => [],
        ];

        // Tahap 1: impor bahan baku.
        $ingredientRows = $this->readCsvRows($files['bahan']);

        foreach ($ingredientRows as $row) {
            if ($row['error'] !== null) {
                $this->skipRow(
                    $report,
                    'bahan',
                    $row['row_number'],
                    $row['error']
                );

                continue;
            }

            try {
                $result = $this->importIngredient($row['data']);

                if ($result['status'] === 'skipped') {
                    $this->skipRow(
                        $report,
                        'bahan',
                        $row['row_number'],
                        $result['reason']
                    );

                    continue;
                }

                $report['imported']++;
            } catch (\Throwable $e) {
                report($e);

                $this->skipRow(
                    $report,
                    'bahan',
                    $row['row_number'],
                    'Terjadi kesalahan saat menyimpan data.'
                );
            }
        }

        // Tahap 2: impor menu.
        $menuRows = $this->readCsvRows($files['menu']);

        foreach ($menuRows as $row) {
            if ($row['error'] !== null) {
                $this->skipRow(
                    $report,
                    'menu',
                    $row['row_number'],
                    $row['error']
                );

                continue;
            }

            try {
                $result = $this->importMenu($row['data']);

                if ($result['status'] === 'skipped') {
                    $this->skipRow(
                        $report,
                        'menu',
                        $row['row_number'],
                        $result['reason']
                    );

                    continue;
                }

                $report['imported']++;
            } catch (\Throwable $e) {
                report($e);

                $this->skipRow(
                    $report,
                    'menu',
                    $row['row_number'],
                    'Terjadi kesalahan saat menyimpan data.'
                );
            }
        }

        // Tahap 3: impor resep.
        $recipeRows = $this->readCsvRows($files['resep']);

        foreach ($recipeRows as $row) {
            if ($row['error'] !== null) {
                $this->skipRow(
                    $report,
                    'resep',
                    $row['row_number'],
                    $row['error']
                );

                continue;
            }

            try {
                $result = $this->importRecipe($row['data']);

                if ($result['status'] === 'skipped') {
                    $this->skipRow(
                        $report,
                        'resep',
                        $row['row_number'],
                        $result['reason']
                    );

                    continue;
                }

                $report['imported']++;
            } catch (\Throwable $e) {
                report($e);

                $this->skipRow(
                    $report,
                    'resep',
                    $row['row_number'],
                    'Terjadi kesalahan saat menyimpan data.'
                );
            }
        }

        return back()->with('import_report', $report);
    }

    private function importIngredient(array $data): array
    {
        $code = trim($data['kode'] ?? '');
        $name = trim($data['nama_bahan'] ?? '');
        $unit = strtolower(trim($data['satuan'] ?? ''));

        $stock = $data['stok_awal'] ?? '';
        $cost = $data['harga_per_satuan'] ?? '';

        if ($code === '' || $name === '') {
            return [
                'status' => 'skipped',
                'reason' => 'Kode atau nama bahan kosong.',
            ];
        }

        if (!is_numeric($stock) || !is_numeric($cost)) {
            return [
                'status' => 'skipped',
                'reason' => 'Stok awal atau harga tidak valid.',
            ];
        }

        $stock = (float) $stock;
        $cost = (float) $cost;

        if ($stock < 0 || $cost < 0) {
            return [
                'status' => 'skipped',
                'reason' => 'Stok dan harga tidak boleh negatif.',
            ];
        }

        // Konversi satuan ke satuan dasar database.
        switch ($unit) {
            case 'kg':
                $unit = 'g';
                $stock *= 1000;
                $cost /= 1000;
                break;

            case 'liter':
                $unit = 'ml';
                $stock *= 1000;
                $cost /= 1000;
                break;

            case 'g':
            case 'ml':
            case 'pcs':
                break;

            default:
                return [
                    'status' => 'skipped',
                    'reason' => 'Satuan tidak dikenal.',
                ];
        }

        return DB::transaction(function () use (
            $code,
            $name,
            $unit,
            $stock,
            $cost
        ) {
            $ingredient = Ingredient::where('code', $code)
                ->lockForUpdate()
                ->first();

            if ($ingredient) {
                $duplicateName = Ingredient::whereRaw(
                    'LOWER(TRIM(name)) = ?',
                    [Str::lower($name)]
                )
                    ->where('id', '!=', $ingredient->id)
                    ->exists();

                if ($duplicateName) {
                    return [
                        'status' => 'skipped',
                        'reason' => 'Nama bahan sudah digunakan oleh bahan lain.',
                    ];
                }

                $ingredient->update([
                    'name' => $name,
                    'unit' => $unit,
                    'unit_cost' => $cost,
                ]);

                // Stok tidak ditimpa saat impor ulang.
                return ['status' => 'updated'];
            }

            $duplicateName = Ingredient::whereRaw(
                'LOWER(TRIM(name)) = ?',
                [Str::lower($name)]
            )->exists();

            if ($duplicateName) {
                return [
                    'status' => 'skipped',
                    'reason' => 'Nama bahan sudah terdaftar dengan kode berbeda.',
                ];
            }

            Ingredient::create([
                'code' => $code,
                'name' => $name,
                'unit' => $unit,
                'current_stock' => $stock,
                'minimum_stock' => 0,
                'unit_cost' => $cost,
            ]);

            return ['status' => 'created'];
        });
    }

    private function importMenu(array $data): array
    {
        $code = trim($data['kode'] ?? '');
        $name = trim($data['nama_menu'] ?? '');
        $categoryName = trim($data['kategori'] ?? '');
        $price = $data['harga_jual'] ?? '';

        if ($code === '' || $name === '' || $categoryName === '') {
            return [
                'status' => 'skipped',
                'reason' => 'Kode, nama menu, atau kategori kosong.',
            ];
        }

        if (!is_numeric($price) || (float) $price < 0) {
            return [
                'status' => 'skipped',
                'reason' => 'Harga jual tidak valid.',
            ];
        }

        $category = MenuCategory::whereRaw(
            'LOWER(TRIM(name)) = ?',
            [Str::lower($categoryName)]
        )->first();

        if (!$category) {
            return [
                'status' => 'skipped',
                'reason' => 'Kategori menu tidak ditemukan.',
            ];
        }

        return DB::transaction(function () use (
            $code,
            $name,
            $category,
            $price
        ) {
            $menu = Menu::where('code', $code)
                ->lockForUpdate()
                ->first();

            if ($menu) {
                $menu->update([
                    'name' => $name,
                    'category_id' => $category->id,
                    'price' => $price,
                ]);

                // Status aktif tidak ditimpa saat impor ulang.
                return ['status' => 'updated'];
            }

            Menu::create([
                'code' => $code,
                'category_id' => $category->id,
                'name' => $name,
                'description' => null,
                'price' => $price,
                'is_active' => true,
            ]);

            return ['status' => 'created'];
        });
    }

    private function importRecipe(array $data): array
    {
        $menuCode = trim($data['kode_menu'] ?? '');
        $ingredientName = trim($data['nama_bahan'] ?? '');
        $quantity = $data['takaran'] ?? '';
        $unit = strtolower(trim($data['satuan'] ?? ''));

        if ($menuCode === '' || $ingredientName === '') {
            return [
                'status' => 'skipped',
                'reason' => 'Kode menu atau nama bahan kosong.',
            ];
        }

        if (!is_numeric($quantity) || (float) $quantity <= 0) {
            return [
                'status' => 'skipped',
                'reason' => 'Takaran harus berupa angka lebih dari nol.',
            ];
        }

        // Pemetaan typo yang sudah diverifikasi.
        $normalizedName = Str::lower($ingredientName);

        $ingredientAliases = [
            'biji kopi arabica' => 'Biji kopi arabika',
        ];

        if (isset($ingredientAliases[$normalizedName])) {
            $ingredientName = $ingredientAliases[$normalizedName];
        }

        $menu = Menu::where('code', $menuCode)->first();

        if (!$menu) {
            return [
                'status' => 'skipped',
                'reason' => 'Kode menu tidak ditemukan.',
            ];
        }

        $ingredient = Ingredient::whereRaw(
            'LOWER(TRIM(name)) = ?',
            [Str::lower($ingredientName)]
        )->first();

        if (!$ingredient) {
            return [
                'status' => 'skipped',
                'reason' => 'Bahan baku tidak ditemukan di data bahan.csv.',
            ];
        }

        if ($unit !== $ingredient->unit) {
            return [
                'status' => 'skipped',
                'reason' => 'Satuan resep tidak cocok dengan satuan dasar bahan.',
            ];
        }

        return DB::transaction(function () use (
            $menu,
            $ingredient,
            $quantity
        ) {
            $recipe = Recipe::where('menu_id', $menu->id)
                ->where('ingredient_id', $ingredient->id)
                ->lockForUpdate()
                ->first();

            if ($recipe) {
                $recipe->update([
                    'quantity' => $quantity,
                ]);

                return ['status' => 'updated'];
            }

            Recipe::create([
                'menu_id' => $menu->id,
                'ingredient_id' => $ingredient->id,
                'quantity' => $quantity,
            ]);

            return ['status' => 'created'];
        });
    }

    private function skipRow(
        array &$report,
        string $type,
        int $rowNumber,
        string $reason
    ): void {
        $report['skipped']++;

        $report['details'][] = [
            'type' => $type,
            'row' => $rowNumber,
            'reason' => $reason,
        ];
    }

    private function readCsvRows($file): array
    {
        $handle = fopen($file->getRealPath(), 'r');

        if ($handle === false) {
            throw new \RuntimeException('File CSV tidak dapat dibaca.');
        }

        $headers = fgetcsv($handle, 0, ',', '"', '');

        if ($headers === false) {
            fclose($handle);
            return [];
        }

        $headers[0] = preg_replace(
            '/^\xEF\xBB\xBF/',
            '',
            $headers[0]
        );

        $headers = array_map(
            fn ($header) => trim($header),
            $headers
        );

        $rows = [];
        $rowNumber = 1;

        while (($values = fgetcsv($handle, 0, ',', '"', '')) !== false) {
            $rowNumber++;

            if (
                count($values) === 1 &&
                ($values[0] === null || trim($values[0]) === '')
            ) {
                continue;
            }

            if (count($values) !== count($headers)) {
                $rows[] = [
                    'row_number' => $rowNumber,
                    'data' => null,
                    'error' => 'Jumlah kolom tidak sesuai dengan header.',
                ];

                continue;
            }

            $data = array_combine($headers, $values);

            $rows[] = [
                'row_number' => $rowNumber,
                'data' => array_map(
                    fn ($value) => is_string($value)
                        ? trim($value)
                        : $value,
                    $data
                ),
                'error' => null,
            ];
        }

        fclose($handle);

        return $rows;
    }
}
