<?php

namespace App\Http\Controllers;

use App\Models\WarehouseTransfer;
use App\Models\WarehouseTransferItem;
use App\Models\Warehouse;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WarehouseTransferController extends Controller
{
    public function index()
    {
        $transfers = WarehouseTransfer::with(['fromWarehouse', 'toWarehouse', 'user'])
                        ->withCount('items')
                        ->orderBy('created_at', 'desc')
                        ->get();

        return view('warehouse_transfers.index', compact('transfers'));
    }

    public function create()
    {
        $warehouses = Warehouse::where('status', 'Aktif')->get();
        $products = Product::all();
        
        $dateStr = now()->format('Ymd');
        $count = WarehouseTransfer::whereDate('created_at', now()->today())->count() + 1;
        $nextNumber = 'TRF-' . $dateStr . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);

        return view('warehouse_transfers.create', compact('warehouses', 'products', 'nextNumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'transfer_number' => 'required|unique:warehouse_transfers',
            'date' => 'required|date',
            'from_warehouse_id' => 'required|exists:warehouses,id',
            'to_warehouse_id' => 'required|exists:warehouses,id|different:from_warehouse_id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            // 1. Simpan Dokumen Transfer
            $transfer = WarehouseTransfer::create([
                'transfer_number' => $request->transfer_number,
                'date' => $request->date,
                'from_warehouse_id' => $request->from_warehouse_id,
                'to_warehouse_id' => $request->to_warehouse_id,
                'notes' => $request->notes,
                'user_id' => auth()->id(),
                'status' => 'Selesai'
            ]);

            // 2. Proses Setiap Barang
            foreach ($request->items as $item) {
                $sourceProduct = Product::findOrFail($item['product_id']);
                $transferQty = (int)$item['quantity'];

                // Pastikan stok cukup
                if ($sourceProduct->stock < $transferQty) {
                    throw new \Exception("Stok {$sourceProduct->name} tidak mencukupi untuk transfer.");
                }

                // Catat Detail Transfer
                WarehouseTransferItem::create([
                    'warehouse_transfer_id' => $transfer->id,
                    'product_id' => $sourceProduct->id,
                    'quantity' => $transferQty
                ]);

                // Kurangi stok di gudang asal
                $sourceProduct->stock -= $transferQty;
                $sourceProduct->save();

                // Cek apakah produk ini sudah ada di gudang tujuan
                $destProduct = Product::where('sku', $sourceProduct->sku)
                                      ->where('warehouse_id', $request->to_warehouse_id)
                                      ->first();

                if ($destProduct) {
                    // Jika ada, tambahkan stoknya
                    $destProduct->stock += $transferQty;
                    $destProduct->save();
                } else {
                    // Jika tidak ada, duplikasi (clone) datanya untuk gudang baru
                    $newProduct = $sourceProduct->replicate();
                    $newProduct->warehouse_id = $request->to_warehouse_id;
                    $newProduct->stock = $transferQty;
                    $newProduct->save();
                }
            }

            DB::commit();
            return redirect()->route('warehouse-transfers.index')->with('success', 'Transfer barang antar gudang berhasil diproses!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }
}