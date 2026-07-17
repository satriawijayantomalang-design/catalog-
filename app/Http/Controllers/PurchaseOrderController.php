<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\PurchaseOrderItem;
use App\Models\Supplier;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        $purchaseOrders = PurchaseOrder::with(['supplier', 'user'])->orderBy('created_at', 'desc')->get();
        return view('purchase_orders.index', compact('purchaseOrders'));
    }

    public function create()
    {
        $suppliers = Supplier::where('status', 'Aktif')->get();
        $products = Product::all();
        
        $dateStr = now()->format('Ymd');
        $count = PurchaseOrder::whereDate('created_at', now()->today())->count() + 1;
        $nextNumber = 'PO-' . $dateStr . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);

        return view('purchase_orders.create', compact('suppliers', 'products', 'nextNumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'po_number' => 'required|unique:purchase_orders',
            'date' => 'required|date',
            'supplier_id' => 'required|exists:suppliers,id',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $po = PurchaseOrder::create([
                'po_number' => $request->po_number,
                'date' => $request->date,
                'supplier_id' => $request->supplier_id,
                'notes' => $request->notes,
                'user_id' => auth()->id(),
                'status' => 'Pending' // Status awal
            ]);

            $grandTotal = 0;

            foreach ($request->items as $item) {
                $subtotal = $item['quantity'] * $item['unit_price'];
                $grandTotal += $subtotal;

                PurchaseOrderItem::create([
                    'purchase_order_id' => $po->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $subtotal
                ]);
            }

            // Update Total PO
            $po->update(['total_amount' => $grandTotal]);

            DB::commit();
            return redirect()->route('purchase-orders.index')->with('success', 'Purchase Order berhasil dibuat! Menunggu penerimaan barang.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }
}