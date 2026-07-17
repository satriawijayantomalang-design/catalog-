<?php

namespace App\Http\Controllers;

use App\Models\SupplierDebt;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SupplierDebtController extends Controller
{
    public function index()
    {
        // 1. Ambil Data Utama
        $debts = SupplierDebt::with(['purchaseOrder', 'supplier'])
                    ->orderBy('due_date', 'asc')
                    ->get();

        // 2. Kalkulasi Data Kartu Metrik
        $activeDebts = $debts->where('status', '!=', 'Lunas');
        
        // Menghitung Sisa Hutang (Total - Dibayar)
        $totalHutang = $activeDebts->sum(function($debt) {
            return $debt->total_amount - $debt->paid_amount;
        });

        // Menghitung yang sudah lewat / hari H jatuh tempo
        $jatuhTempoCount = $activeDebts->filter(function($debt) {
            return Carbon::parse($debt->due_date)->isPast() || Carbon::parse($debt->due_date)->isToday();
        })->count();

        // Menghitung yang akan jatuh tempo dalam 7 hari ke depan
        $segeraJatuhTempoCount = $activeDebts->filter(function($debt) {
            return Carbon::parse($debt->due_date)->isFuture() && Carbon::parse($debt->due_date)->diffInDays(now()) <= 7;
        })->count();

        // 3. Update otomatis status jika sudah lewat tanggal (Auto-Flagging)
        foreach($activeDebts as $debt) {
            if (Carbon::parse($debt->due_date)->isPast() && $debt->status != 'Jatuh Tempo') {
                $debt->update(['status' => 'Jatuh Tempo']);
            }
        }

        return view('supplier_debts.index', compact('debts', 'totalHutang', 'jatuhTempoCount', 'segeraJatuhTempoCount'));
    }
}