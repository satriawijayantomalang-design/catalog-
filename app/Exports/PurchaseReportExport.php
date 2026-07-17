<?php

namespace App\Exports;

use App\Models\PurchaseOrder;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Carbon\Carbon;

class PurchaseReportExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        // Ambil data PO beserta nama suppliernya, urutkan dari yang terbaru
        return PurchaseOrder::with('supplier')->orderBy('date', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'No. PO',
            'Tanggal Order',
            'Nama Supplier',
            'Total Nilai (Rp)',
            'Status'
        ];
    }

    public function map($po): array
    {
        return [
            $po->po_number,
            Carbon::parse($po->date)->format('d M Y'),
            $po->supplier->company_name ?? 'Tanpa Supplier',
            $po->total_amount, // Dibiarkan angka murni agar bisa dijumlahkan otomatis di Excel
            $po->status
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Mewarnai baris pertama (Header) dengan warna ungu indigo khas aplikasimu
            1 => ['font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']], 'fill' => ['fillType' => 'solid', 'color' => ['argb' => 'FF4F46E5']]],
        ];
    }
}