<x-app-layout>
    <x-slot name="header">
        Tambah Produk Baru
    </x-slot>

    <div class="mb-6">
        <a href="{{ route('products.index') }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-800">← Kembali ke Manajemen Stok</a>
        <h2 class="text-2xl font-extrabold text-gray-800 tracking-tight mt-2">Formulir Produk</h2>
    </div>

    <div class="max-w-2xl bg-white border border-gray-200/80 rounded-xl shadow-sm p-6">
        <form action="{{ route('products.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Kode SKU</label>
                <input type="text" name="sku" value="{{ old('sku') }}" required placeholder="Contoh: ATK-006" 
                       class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                <x-input-error :messages="$errors->get('sku')" class="mt-2" />
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Nama Produk</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama lengkap barang" 
                       class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Kategori</label>
                    <select name="category_id" required class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 bg-white font-medium text-gray-700">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Lokasi Gudang</label>
                    <select name="warehouse_id" required class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 bg-white font-medium text-gray-700">
                        <option value="">-- Pilih Gudang --</option>
                        @foreach($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}" {{ old('warehouse_id') == $warehouse->id ? 'selected' : '' }}>{{ $warehouse->name }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('warehouse_id')" class="mt-2" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Harga Satuan (Rp)</label>
                    <input type="number" name="price" value="{{ old('price') }}" required placeholder="Contoh: 50000" 
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                    <x-input-error :messages="$errors->get('price')" class="mt-2" />
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Stok Awal (Pcs)</label>
                    <input type="number" name="stock" value="{{ old('stock') }}" required placeholder="Jumlah kuantitas" 
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                    <x-input-error :messages="$errors->get('stock')" class="mt-2" />
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t border-gray-50">
                <a href="{{ route('products.index') }}" class="px-5 py-2.5 border border-gray-200 text-gray-600 rounded-lg text-sm font-bold hover:bg-gray-50 transition bg-white">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white rounded-lg text-sm font-bold hover:bg-indigo-700 shadow-sm transition">Simpan Barang</button>
            </div>
        </form>
    </div>
</x-app-layout>