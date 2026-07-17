<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\WarehouseController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\StockController; // Kumpulan Controller di bagian atas
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\WarehouseTransferController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\GoodsReceiptController;
use App\Http\Controllers\SupplierDebtController;
use App\Http\Controllers\StockReportController;
use App\Http\Controllers\PurchaseReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Depan (Landing Page)
Route::get('/', function () {
    return view('welcome');
});

// Halaman Dashboard Utama
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Kelompok Rute yang Dilindungi (Harus Login)
Route::middleware('auth')->group(function () {
    
    // 1. Rute Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // 2. Rute Tong Sampah Terpusat (Produk, Gudang, Supplier)
    Route::get('/products/trash', [ProductController::class, 'trash'])->name('products.trash');
    Route::post('/products/{id}/restore', [ProductController::class, 'restore'])->name('products.restore');
    Route::delete('/products/{id}/force-delete', [ProductController::class, 'forceDelete'])->name('products.forceDelete');
    
    // 3. Rute CRUD Utama Sistem Inventoris
    Route::resource('products', ProductController::class);
    Route::resource('warehouses', WarehouseController::class);
    Route::resource('suppliers', SupplierController::class);
    
    // 4. Rute CRUD Kategori (Terintegrasi Penuh)
    Route::resource('categories', CategoryController::class);

    // 5. di dalam middleware auth group:
    Route::get('/stocks', [StockController::class, 'index'])->name('stocks.index');

    // 6 di dalam middleware auth ...
    Route::resource('stock-adjustments', StockAdjustmentController::class);
    Route::resource('warehouse-transfers', WarehouseTransferController::class);
    Route::resource('purchase-orders', PurchaseOrderController::class);
    Route::resource('goods-receipts', GoodsReceiptController::class);
    Route::resource('supplier-debts', SupplierDebtController::class);
    Route::get('/reports/stock', [StockReportController::class, 'index'])->name('reports.stock');
    Route::get('/reports/stock/export', [StockReportController::class, 'exportExcel'])->name('reports.stock.export');
    Route::get('/reports/purchase', [PurchaseReportController::class, 'index'])->name('reports.purchase');
    Route::get('/reports/purchase/export', [PurchaseReportController::class, 'exportExcel'])->name('reports.purchase.export');

});

require __DIR__.'/auth.php';