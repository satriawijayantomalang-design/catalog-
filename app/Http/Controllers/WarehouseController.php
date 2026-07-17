<?php

namespace App\Http\Controllers;

use App\Models\Warehouse;
use Illuminate\Http\Request;

class WarehouseController extends Controller
{
    // 1. Menampilkan Semua Gudang (Halaman Kartu)
    public function index()
    {
        $warehouses = Warehouse::with('products')->get();
        return view('warehouses.index', compact('warehouses'));
    }

    // 2. Menampilkan Form Tambah (Mengarah ke file form tunggal)
    public function create()
    {
        $warehouse = new Warehouse(); // Kirim objek kosong agar form tidak error
        return view('warehouses.form', compact('warehouse'));
    }

    // 3. Menyimpan Gudang Baru ke Database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'manager' => 'required|string|max:255',
            'status' => 'required',
        ]);

        Warehouse::create($request->all());

        return redirect()->route('warehouses.index')->with('success', 'Gudang berhasil ditambahkan!');
    }

    // 4. Menampilkan Form Edit (Mengarah ke file form tunggal yang sama)
    public function edit(Warehouse $warehouse)
    {
        return view('warehouses.form', compact('warehouse'));
    }

    // 5. Memperbarui Data Gudang di Database
    public function update(Request $request, Warehouse $warehouse)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'manager' => 'required|string|max:255',
            'status' => 'required',
        ]);

        $warehouse->update($request->all());

        return redirect()->route('warehouses.index')->with('success', 'Data gudang berhasil diperbarui!');
    }

    // 6. Menghapus Gudang dari Database
    public function destroy(Warehouse $warehouse)
    {
        // Pengaman: Jangan izinkan hapus jika gudang masih ada isinya
        if ($warehouse->products()->count() > 0) {
            return redirect()->route('warehouses.index')->with('error', 'Gudang tidak bisa dihapus karena masih berisi produk!');
        }

        $warehouse->delete();

        return redirect()->route('warehouses.index')->with('success', 'Gudang berhasil dihapus!');
    }
}