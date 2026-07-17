<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // Kategori 1: Alat Tulis
            ['sku' => 'ATK-001', 'name' => 'Spidol Snowman Boardmarker Hitam', 'category_id' => 1, 'price' => 8500, 'stock' => 0, 'warehouse_id' => 1],
            ['sku' => 'ATK-002', 'name' => 'Buku Tulis Kiky 50 Lembar (Pack)', 'category_id' => 1, 'price' => 35000, 'stock' => 3, 'warehouse_id' => 1],
            ['sku' => 'ATK-003', 'name' => 'Pulpen Pilot Ballliner Hitam 0.7mm', 'category_id' => 1, 'price' => 15000, 'stock' => 25, 'warehouse_id' => 1],
            ['sku' => 'ATK-004', 'name' => 'Pensil Faber-Castell 2B (Pack isi 12)', 'category_id' => 1, 'price' => 42000, 'stock' => 8, 'warehouse_id' => 1],
            ['sku' => 'ATK-005', 'name' => 'Stabilo Boss Original Kuning', 'category_id' => 1, 'price' => 12000, 'stock' => 15, 'warehouse_id' => 1],
            
            // Kategori 2: Kertas & HVS
            ['sku' => 'KRT-001', 'name' => 'Kertas HVS A4 Sinar Dunia 80gsm', 'category_id' => 2, 'price' => 55000, 'stock' => 50, 'warehouse_id' => 1],
            ['sku' => 'KRT-002', 'name' => 'Kertas HVS F4 PaperOne 70gsm', 'category_id' => 2, 'price' => 52000, 'stock' => 120, 'warehouse_id' => 1],
            ['sku' => 'KRT-003', 'name' => 'Sticky Notes Post-it 3x3 Kuning', 'category_id' => 2, 'price' => 14000, 'stock' => 45, 'warehouse_id' => 1],

            // Kategori 3: Perlengkapan Kantor
            ['sku' => 'PRL-001', 'name' => 'Stapler Max HD-10', 'category_id' => 3, 'price' => 17500, 'stock' => 12, 'warehouse_id' => 1],
            ['sku' => 'PRL-002', 'name' => 'Isi Stapler Max No.10-1M', 'category_id' => 3, 'price' => 3500, 'stock' => 200, 'warehouse_id' => 1],
            ['sku' => 'PRL-003', 'name' => 'Odner Bantex Folio Biru', 'category_id' => 3, 'price' => 28000, 'stock' => 40, 'warehouse_id' => 1],
            ['sku' => 'PRL-004', 'name' => 'Tinta Printer Epson 003 Hitam', 'category_id' => 3, 'price' => 85000, 'stock' => 10, 'warehouse_id' => 1],
            
            // Kategori 4: Elektronik & IT (BARU)
            ['sku' => 'ELK-001', 'name' => 'Mouse Wireless Logitech M170', 'category_id' => 4, 'price' => 115000, 'stock' => 15, 'warehouse_id' => 1],
            ['sku' => 'ELK-002', 'name' => 'Keyboard Mechanical Fantech Maxfit61', 'category_id' => 4, 'price' => 450000, 'stock' => 5, 'warehouse_id' => 1],
            ['sku' => 'ELK-003', 'name' => 'Flashdisk SanDisk Cruzer Blade 32GB', 'category_id' => 4, 'price' => 65000, 'stock' => 30, 'warehouse_id' => 1],
            ['sku' => 'ELK-004', 'name' => 'Monitor Samsung Essential 24 Inch', 'category_id' => 4, 'price' => 1250000, 'stock' => 0, 'warehouse_id' => 1],
            ['sku' => 'ELK-005', 'name' => 'Kabel HDMI to HDMI 2 Meter UGREEN', 'category_id' => 4, 'price' => 45000, 'stock' => 8, 'warehouse_id' => 1],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}