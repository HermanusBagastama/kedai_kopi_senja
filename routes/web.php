<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\IngredientController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\RecipeController;
use App\Http\Controllers\StockEntryController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ImportController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ReportController;

use App\Models\Ingredient;
use App\Models\Menu;
use App\Models\Recipe;
use App\Models\Order;
use App\Models\StockEntry;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Autentikasi
Route::get('/login', [AuthController::class, 'create'])->name('login');
Route::post('/login', [AuthController::class, 'store']);
Route::post('/logout', [AuthController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Dashboard berdasarkan role
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function (Request $request) {
        if ($request->user()->role === 'manajer') {
            return redirect('/manajer/dashboard');
        }

        return redirect('/kasir/dashboard');
    })->name('dashboard');

    // Khusus Manajer
    Route::middleware('role:manajer')->group(function () {

        // Dashboard Manajer
        Route::get('/manajer/dashboard', function () {
            return view('manajer.dashboard', [
                'totalIngredients' => Ingredient::count(),
                'totalMenus' => Menu::count(),
                'totalRecipes' => Recipe::count(),
                'totalStockEntries' => StockEntry::count(),

                // Sinkronisasi Supplier API terakhir
                'lastSupplierSync' => DB::table('supplier_price_syncs')
                    ->latest('id')
                    ->first(),
            ]);
        })->name('manajer.dashboard');

        // Bahan Baku - tidak boleh dihapus
        Route::resource('ingredients', IngredientController::class)
            ->except(['destroy']);

        // Menu - tidak boleh dihapus, hanya bisa dinonaktifkan
        Route::resource('menus', MenuController::class)
            ->except(['destroy']);

        // Resep - tidak boleh dihapus
        Route::resource('recipes', RecipeController::class)
            ->except(['destroy']);

        // Pencatatan Stok Masuk
        Route::resource('stock-entries', StockEntryController::class)
            ->only(['index', 'create', 'store', 'show']);

        // Penyesuaian Stok (Bonus O3)
        Route::resource('stock-adjustments', StockAdjustmentController::class)
            ->only(['index', 'create', 'store', 'show']);

        // Impor Data CSV
        Route::get('/imports', [ImportController::class, 'index'])
            ->name('imports.index');

        Route::post('/imports', [ImportController::class, 'store'])
            ->name('imports.store');

        // Sinkronisasi Harga Supplier API
        Route::post('/supplier/sync', [SupplierController::class, 'sync'])
            ->name('supplier.sync');

        // Laporan Penjualan
        Route::get('/manajer/laporan', [ReportController::class, 'index'])
            ->name('reports.index');
    });

    // Khusus Kasir
    Route::middleware('role:kasir')->group(function () {

        // Dashboard Kasir
        Route::get('/kasir/dashboard', function () {
            return view('kasir.dashboard', [
                'totalMenus' => Menu::where('is_active', true)->count(),
                'totalOrdersToday' => Order::whereDate(
                    'created_at',
                    today()
                )->count(),
            ]);
        })->name('kasir.dashboard');

        // Daftar menu untuk Kasir (read-only)
        Route::get('/kasir/menus', [MenuController::class, 'cashierIndex'])
            ->name('kasir.menus.index');

        // Pengelolaan Pesanan - tidak boleh dihapus
        Route::resource('orders', OrderController::class)
            ->only(['index', 'create', 'store', 'show', 'update']);
    });
});