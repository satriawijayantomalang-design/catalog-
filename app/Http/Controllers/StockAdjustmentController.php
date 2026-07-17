<?php

namespace App\Http\Controllers;

use App\Models\StockAdjustment;
use App\Models\StockAdjustmentItem;
use App\Models\Warehouse;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockAdjustmentController extends Controller
{
    // 1. Halaman Utama Ringkasan Penyesuaian
    public function index(Request $request)
    {
        $adjustments = StockAdjustment::with(['warehouse', 'user'])
                        ->withCount('items')
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('stock_adjustments.index', compact('adjustments'));
    }

    // 2. Halaman Formulir Pembuatan Penyesuaian Baru
    public function create()
    {
        $warehouses = Warehouse::all();
        $products = Product::all(); // Mengambil data produk untuk diolah di JavaScript
        
        // Generate Otomatis Kode Nomor Penyesuaian: ADJ-YYYYMMDD-XXX
        $dateStr = now()->format('Ymd');
        $count = StockAdjustment::whereDate('created_at', now()->today())->count() + 1;
        $nextNumber = 'ADJ-' . $dateStr . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);

        return view('stock_adjustments.create', compact('warehouses', 'products', 'nextNumber'));
    }

    // 3. Menyimpan dan Mengeksekusi Perubahan Stok Produk
    public function store(Request $request)
    {
        $request->validate([
            'adjustment_number' => 'required|unique:stock_adjustments,adjustment_number',
            'date' => 'required|date',
            'warehouse_id' => 'required|exists:warehouses,id',
            'reason' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.actual_stock' => 'required|integer|min:0',
        ]);

        // Menggunakan Database Transaction demi keamanan data berlapis
        DB::beginTransaction();
        try {
            // A. Simpan data dokumen induk (Header)
            $adjustment = StockAdjustment::create([
                'adjustment_number' => $request->adjustment_number,
                'date' => $request->date,
                'warehouse_id' => $request->warehouse_id,
                'reason' => $request->reason,
                'user_id' => auth()->id(),
                'status' => 'Approved' // Otomatis disetujui agar stok langsung berubah
            ]);

            // B. Iterasi penyimpanan barang dan kalkulasi selisih
            foreach ($request->items as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);
                
                $systemStock = $product->stock;
                $actualStock = (int)$itemData['actual_stock'];
                $difference = $actualStock - $systemStock;

                // Simpan detail item
                StockAdjustmentItem::create([
                    'stock_adjustment_id' => $adjustment->id,
                    'product_id' => $product->id,
                    'system_stock' => $systemStock,
                    'actual_stock' => $actualStock,
                    'difference' => $difference,
                ]);

                // C. SINKRONISASI AKTUAL: Update langsung kuantitas stok di tabel produk utama
                $product->stock = $actualStock;
                $product->save();
            }

            DB::commit();
            return redirect()->route('stock-adjustments.index')->with('success', 'Penyesuaian stok berhasil diproses! Kuantitas stok produk telah diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal memproses penyesuaian: ' . $e->getMessage())->withInput();
        }
    }
}