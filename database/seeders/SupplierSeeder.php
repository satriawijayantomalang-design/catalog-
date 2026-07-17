<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        Supplier::create([
            'code' => 'SUP-001',
            'company_name' => 'PT. Maju Jaya',
            'contact_person' => 'Ahmad Hidayat',
            'phone' => '0812-3456-7890',
            'email' => 'ahmad@majujaya.com',
            'city' => 'Barabai',
            'terms' => 30,
            'status' => 'Aktif'
        ]);

        Supplier::create([
            'code' => 'SUP-002',
            'company_name' => 'CV. Berkah Sentosa',
            'contact_person' => 'Dewi Lestari',
            'phone' => '0821-9876-5432',
            'email' => 'dewi@berkahsentosa.com',
            'city' => 'Surabaya',
            'terms' => 14,
            'status' => 'Aktif'
        ]);

        Supplier::create([
            'code' => 'SUP-003',
            'company_name' => 'PT. Sumber Makmur',
            'contact_person' => 'Rudi Hartono',
            'phone' => '0813-5555-1234',
            'email' => 'rudi@sumbermakmur.com',
            'city' => 'Banjarmasin',
            'terms' => 45,
            'status' => 'Aktif'
        ]);
    }
}