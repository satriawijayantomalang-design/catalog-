<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Warehouse;

class WarehouseSeeder extends Seeder
{
    public function run(): void
    {
        Warehouse::create([
            'name' => 'Gudang Utama',
            'location' => 'Balangan',
            'manager' => 'Satria',
            'status' => 'Aktif'
        ]);

        Warehouse::create([
            'name' => 'Gudang Tambahan',
            'location' => 'Batu Piring',
            'manager' => 'Wijaya',
            'status' => 'Siap Digunakan'
        ]);
    }
}