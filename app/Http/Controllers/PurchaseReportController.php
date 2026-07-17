<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\Supplier;
use Illuminate\Http\Request;
use App\Exports\PurchaseReportExport;
use Maatwebsite\Excel\Facades\Excel;

class PurchaseReportController extends Controller
{
    // Ini adalah method index() yang dicari oleh Laravel
    public function index(Request $request)
    {
        // 1. Ambil data utama PO
        $purchaseOrders = PurchaseOrder::with('supplier')->orderBy('date', 'desc')->get();

        // 2. Kalkulasi 4 Kartu Metrik
        $totalPO = $purchaseOrders->count();
        $totalNilai = $purchaseOrders->sum('total_amount');
        
        // Menghitung status yang dianggap sudah beres
        $selesai = $purchaseOrders->whereIn('status', ['Selesai', 'Diterima', 'Disetujui'])->count();
        $pending = $purchaseOrders->where('status', 'Pending')->count();

        // 3. Analitik Top 5 Supplier berdasarkan Nilai Transaksi
        $topSuppliers = Supplier::withCount('purchaseOrders')
            ->withSum('purchaseOrders as total_value', 'total_amount')
            ->having('purchase_orders_count', '>', 0)
            ->orderByDesc('total_value')
            ->take(5)
            ->get();

        $suppliers = Supplier::all(); // Untuk dropdown filter

        return view('reports.purchase', compact(
            'purchaseOrders', 'totalPO', 'totalNilai', 'selesai', 'pending', 'topSuppliers', 'suppliers'
        ));
    }
    public function exportExcel()
    {
        $namaFile = 'Laporan_Pembelian_InventoriKu_' . date('Y-m-d') . '.xlsx';
        return Excel::download(new PurchaseReportExport, $namaFile);
    }
}