<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Warehouse;
use App\Models\Supplier;
use App\Models\Category;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // ========================================================
    // BAGIAN 1: FITUR UTAMA PRODUK (STOK & BARANG)
    // ========================================================

    public function index()
    {
        // Mengambil produk sekaligus memuat relasi kategori dan gudang agar efisien
        $products = Product::with(['category', 'warehouse'])->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        // Mengambil data master kategori dan gudang yang berstatus Aktif untuk dropdown
        $categories = Category::where('status', 'Aktif')->get();
        $warehouses = Warehouse::where('status', 'Aktif')->get();

        return view('products.create', compact('categories', 'warehouses'));
    }

    public function store(Request $request)
    {
        // Validasi input data dengan memastikan ID kategori dan gudang benar-benar ada di DB
        $request->validate([
            'sku' => 'required|unique:products,sku',
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'warehouse_id' => 'required|exists:warehouses,id'
        ]);

        Product::create($request->all());

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(Product $product)
    {
        // Mengambil data master untuk form edit barang
        $categories = Category::where('status', 'Aktif')->get();
        $warehouses = Warehouse::where('status', 'Aktif')->get();
        $suppliers = Supplier::where('status', 'Aktif')->get();

        return view('products.edit', compact('product', 'categories', 'warehouses', 'suppliers'));
    }

    public function update(Request $request, Product $product)
    {
        // Validasi pembaruan data produk
        $request->validate([
            'sku' => 'required|unique:products,sku,'.$product->id,
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'warehouse_id' => 'required|exists:warehouses,id'
        ]);

        $product->update($request->all());

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(Product $product)
    {
        // Memicu Soft Delete (Masuk ke Tong Sampah)
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Produk dipindahkan ke tong sampah!');
    }

    // ========================================================
    // BAGIAN 2: FITUR TONG SAMPAH GABUNGAN
    // ========================================================

    public function trash()
    {
        $trashedProducts = Product::onlyTrashed()->get();
        $trashedWarehouses = Warehouse::onlyTrashed()->get();
        $trashedSuppliers = Supplier::onlyTrashed()->get();

        return view('products.trash', compact('trashedProducts', 'trashedWarehouses', 'trashedSuppliers'));
    }

    public function restore(Request $request, $id)
    {
        $type = $request->query('type', 'product');

        if ($type === 'warehouse') {
            Warehouse::onlyTrashed()->findOrFail($id)->restore();
            return redirect()->route('products.trash')->with('success', 'Data Gudang berhasil dikembalikan!');
        } elseif ($type === 'supplier') {
            Supplier::onlyTrashed()->findOrFail($id)->restore();
            return redirect()->route('products.trash')->with('success', 'Data Supplier berhasil dikembalikan!');
        }

        Product::onlyTrashed()->findOrFail($id)->restore();
        return redirect()->route('products.trash')->with('success', 'Data Produk berhasil dikembalikan!');
    }

    public function forceDelete(Request $request, $id)
    {
        $type = $request->query('type', 'product');

        if ($type === 'warehouse') {
            Warehouse::onlyTrashed()->findOrFail($id)->forceDelete();
            return redirect()->route('products.trash')->with('success', 'Gudang berhasil dimusnahkan secara permanen!');
        } elseif ($type === 'supplier') {
            Supplier::onlyTrashed()->findOrFail($id)->forceDelete();
            return redirect()->route('products.trash')->with('success', 'Supplier berhasil dimusnahkan secara permanen!');
        }

        Product::onlyTrashed()->findOrFail($id)->forceDelete();
        return redirect()->route('products.trash')->with('success', 'Produk berhasil dimusnahkan secara permanen!');
    }
}