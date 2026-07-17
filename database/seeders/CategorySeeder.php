<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::create(['name' => 'Alat Tulis', 'status' => 'Aktif']);         // ID = 1
        Category::create(['name' => 'Kertas & HVS', 'status' => 'Aktif']);       // ID = 2
        Category::create(['name' => 'Perlengkapan Kantor', 'status' => 'Aktif']);// ID = 3
        
        // KATEGORI BARU
        Category::create(['name' => 'Elektronik & IT', 'status' => 'Aktif']);    // ID = 4
    }
}