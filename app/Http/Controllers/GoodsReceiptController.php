<?php

namespace App\Http\Controllers;

use App\Models\GoodsReceipt;
use App\Models\GoodsReceiptItem;
use App\Models\PurchaseOrder;
use App\Models\Warehouse;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class GoodsReceiptController extends Controller
{
    public function index()
    {
        $receipts = GoodsReceipt::with(['purchaseOrder.supplier', 'warehouse', 'user'])
                        ->withCount('items')
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('goods_receipts.index', compact('receipts'));
    }

    public function create()
    {
        // Ambil hanya PO yang statusnya masih 'Pending' beserta detail barangnya
        $purchaseOrders = PurchaseOrder::with('items.product')->where('status', 'Pending')->get();
        $warehouses = Warehouse::where('status', 'Aktif')->get();
        
        // Generate Nomor Penerimaan Otomatis
        $dateStr = now()->format('Ymd');
        $count = GoodsReceipt::whereDate('created_at', now()->today())->count() + 1;
        $nextNumber = 'REC-' . $dateStr . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);

        return view('goods_receipts.create', compact('purchaseOrders', 'warehouses', 'nextNumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'receipt_number' => 'required|unique:goods_receipts',
            'date' => 'required|date',
            'purchase_order_id' => 'required|exists:purchase_orders,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            // 1. Buat Dokumen Penerimaan
            $receipt = GoodsReceipt::create([
                'receipt_number' => $request->receipt_number,
                'date' => $request->date,
                'purchase_order_id' => $request->purchase_order_id,
                'warehouse_id' => $request->warehouse_id,
                'user_id' => auth()->id()
            ]);

            // 2. Simpan Item & Tambah Stok Produk
            foreach ($request->items as $item) {
                $qtyReceived = (int)$item['quantity'];

                GoodsReceiptItem::create([
                    'goods_receipt_id' => $receipt->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $qtyReceived
                ]);

                // SINKRONISASI STOK: Tambahkan stok fisik ke database utama
                $product = Product::findOrFail($item['product_id']);
                $product->stock += $qtyReceived;
                
                // Opsional: Jika ingin memastikan barang tercatat di gudang penerima
                // $product->warehouse_id = $request->warehouse_id; 
                
                $product->save();
            }

            // 3. Update Status Purchase Order menjadi 'Diterima'
            $po = PurchaseOrder::findOrFail($request->purchase_order_id);
            $po->update(['status' => 'Diterima']);

            DB::commit();
            return redirect()->route('goods-receipts.index')->with('success', 'Barang berhasil diterima! Stok inventori telah otomatis bertambah.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }
}