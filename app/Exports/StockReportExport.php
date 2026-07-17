<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StockReportExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function collection()
    {
        // Ambil data produk beserta nama kategori dan gudangnya
        return Product::with(['category', 'warehouse'])->get();
    }

    // 1. Mengatur Judul Kolom (Header) di Excel
    public function headings(): array
    {
        return [
            'SKU',
            'Nama Produk / Barang',
            'Kategori',
            'Lokasi Gudang',
            'Kuantitas Stok',
            'Minimal Stok',
            'Status Stok'
        ];
    }

    // 2. Memetakan Data per Baris
    public function map($product): array
    {
        $minStock = 10;
        $status = 'Normal';
        
        if ($product->stock <= 0) {
            $status = 'Habis';
        } elseif ($product->stock <= $minStock) {
            $status = 'Rendah';
        }

        return [
            $product->sku,
            $product->name,
            $product->category->name ?? 'Tanpa Kategori',
            $product->warehouse->name ?? 'Gudang Utama',
            $product->stock . ' ' . ($product->unit ?? 'unit'),
            $minStock,
            $status
        ];
    }

    // 3. Memberikan Gaya (Bolding) pada Baris Pertama (Header)
    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']], 'fill' => ['fillType' => 'solid', 'color' => ['argb' => 'FF4F46E5']]],
        ];
    }
}