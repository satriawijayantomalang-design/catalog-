<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil data Gudang untuk Dropdown Filter
        $warehouses = Warehouse::all();

        // 2. Query Data Produk beserta relasi Gudangnya
        $query = Product::with('warehouse');

        // Fitur Filter: Pencarian
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('sku', 'like', '%' . $request->search . '%');
        }

        // Fitur Filter: Gudang
        if ($request->has('warehouse_id') && $request->warehouse_id != '') {
            $query->where('warehouse_id', $request->warehouse_id);
        }

        $stocks = $query->get();

        // 3. Kalkulasi Metrik Kartu di Atas
        $totalStock = $stocks->sum('stock');
        
        $lowStockCount = $stocks->filter(function($item) {
            return $item->stock > 0 && $item->stock <= $item->min_stock;
        })->count();
        
        $outOfStockCount = $stocks->where('stock', 0)->count();

        return view('stocks.index', compact('stocks', 'warehouses', 'totalStock', 'lowStockCount', 'outOfStockCount'));
    }
}