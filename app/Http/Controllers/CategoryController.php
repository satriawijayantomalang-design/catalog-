<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Menampilkan halaman utama kategori (Form + Tabel)
    public function index(Request $request)
    {
        $search = $request->get('search');
        
        // Mengambil kategori sekalian menghitung jumlah produk di dalamnya secara otomatis
        $categories = Category::withCount('products')
            ->when($search, function($query) use ($search) {
                return $query->where('name', 'like', "%{$search}%");
            })
            ->get();

        // Deteksi mode edit jika ada parameter URL ?edit=ID
        $editCategory = null;
        if ($request->has('edit')) {
            $editCategory = Category::find($request->edit);
        }

        return view('categories.index', compact('categories', 'editCategory'));
    }

    // Menyimpan kategori baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:Aktif,Nonaktif'
        ]);

        Category::create($request->all());

        return redirect()->route('categories.index')->with('success', 'Kategori baru berhasil ditambahkan!');
    }

    // Memperbarui data kategori
    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:Aktif,Nonaktif'
        ]);

        $category->update($request->all());

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    // Menghapus kategori
    public function destroy(Category $category)
    {
        // Proteksi sistem: Jangan izinkan hapus jika masih ada produk yang memakai kategori ini
        if ($category->products()->count() > 0) {
            return redirect()->route('categories.index')->with('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh produk!');
        }

        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus!');
    }
}