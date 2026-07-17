<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Warehouse;
use App\Exports\StockReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class StockReportController extends Controller
{
    public function index(Request $request)
    {
        // Ambil relasi yang dibutuhkan
        $products = Product::with(['category', 'warehouse'])->get();

        // Kalkulasi 4 Kartu Metrik
        $totalItem = $products->count();
        $totalKuantitas = $products->sum('stock');
        
        // Kita asumsikan batas stok rendah adalah di bawah 11 (1-10)
        $stokRendah = $products->where('stock', '>', 0)->where('stock', '<=', 10)->count(); 
        $stokHabis = $products->where('stock', '<=', 0)->count();

        // Data untuk Filter Dropdown
        $categories = Category::all();
        $warehouses = Warehouse::all();

        return view('reports.stock', compact(
            'products', 'totalItem', 'totalKuantitas', 'stokRendah', 'stokHabis', 'categories', 'warehouses'
        ));
    }
    public function exportExcel()
    {
        $namaFile = 'Laporan_Stok_InventoriKu_' . date('Y-m-d') . '.xlsx';
        return Excel::download(new StockReportExport, $namaFile);
    }
}