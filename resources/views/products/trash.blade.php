<x-app-layout>
    <x-slot name="header">Tong Sampah Sistem</x-slot>

    <div class="mb-6">
        <a href="{{ route('products.index') }}" class="text-sm font-bold text-indigo-600 hover:text-indigo-800">← Kembali ke Manajemen Stok</a>
        <h2 class="text-2xl font-extrabold text-gray-800 mt-2">Daftar Data Terhapus</h2>
    </div>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm font-bold">✅ {{ session('success') }}</div>
    @endif

    <div class="space-y-8">
        <div class="bg-white border border-gray-200/80 rounded-xl shadow-sm overflow-hidden">
            <div class="p-4 bg-gray-50 border-b border-gray-100 font-bold text-gray-700 text-sm">📦 Produk Terhapus</div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap text-xs">
                    <thead>
                        <tr class="text-gray-500 font-bold uppercase border-b border-gray-100 bg-white">
                            <th class="px-5 py-3">Nama Produk</th>
                            <th class="px-5 py-3">SKU</th>
                            <th class="px-5 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($trashedProducts as $product)
                        <tr>
                            <td class="px-5 py-3 font-bold text-gray-800">{{ $product->name }}</td>
                            <td class="px-5 py-3 font-mono text-gray-500">{{ $product->sku }}</td>
                            <td class="px-5 py-3 text-center">
                                <div class="flex justify-center gap-4">
                                    <form action="{{ route('products.restore', $product->id) }}?type=product" method="POST">@csrf
                                        <button type="submit" class="text-indigo-600 font-bold hover:underline">Restore</button>
                                    </form>
                                    <form action="{{ route('products.forceDelete', $product->id) }}?type=product" method="POST" onsubmit="return confirm('Hapus permanen produk ini?');">@csrf @class(['inline']) @method('DELETE')
                                        <button type="submit" class="text-red-500 font-bold hover:underline">Hapus Permanen</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center py-4 text-gray-400">Tidak ada produk di tong sampah.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white border border-gray-200/80 rounded-xl shadow-sm overflow-hidden">
            <div class="p-4 bg-gray-50 border-b border-gray-100 font-bold text-gray-700 text-sm">🏢 Gudang Terhapus</div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap text-xs">
                    <thead>
                        <tr class="text-gray-500 font-bold uppercase border-b border-gray-100 bg-white">
                            <th class="px-5 py-3">Nama Gudang</th>
                            <th class="px-5 py-3">Lokasi</th>
                            <th class="px-5 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($trashedWarehouses as $gudang)
                        <tr>
                            <td class="px-5 py-3 font-bold text-gray-800">{{ $gudang->name }}</td>
                            <td class="px-5 py-3 text-gray-500">{{ $gudang->location }}</td>
                            <td class="px-5 py-3 text-center">
                                <div class="flex justify-center gap-4">
                                    <form action="{{ route('products.restore', $gudang->id) }}?type=warehouse" method="POST">@csrf
                                        <button type="submit" class="text-indigo-600 font-bold hover:underline">Restore</button>
                                    </form>
                                    <form action="{{ route('products.forceDelete', $gudang->id) }}?type=warehouse" method="POST" onsubmit="return confirm('Hapus permanen gudang ini?');">@csrf @method('DELETE')
                                        <button type="submit" class="text-red-500 font-bold hover:underline">Hapus Permanen</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center py-4 text-gray-400">Tidak ada gudang di tong sampah.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white border border-gray-200/80 rounded-xl shadow-sm overflow-hidden">
            <div class="p-4 bg-gray-50 border-b border-gray-100 font-bold text-gray-700 text-sm">🤝 Supplier Terhapus</div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse whitespace-nowrap text-xs">
                    <thead>
                        <tr class="text-gray-500 font-bold uppercase border-b border-gray-100 bg-white">
                            <th class="px-5 py-3">Kode</th>
                            <th class="px-5 py-3">Nama Supplier</th>
                            <th class="px-5 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($trashedSuppliers as $supplier)
                        <tr>
                            <td class="px-5 py-3 font-mono font-bold text-gray-700">{{ $supplier->code }}</td>
                            <td class="px-5 py-3 text-gray-800 font-bold">{{ $supplier->company_name }}</td>
                            <td class="px-5 py-3 text-center">
                                <div class="flex justify-center gap-4">
                                    <form action="{{ route('products.restore', $supplier->id) }}?type=supplier" method="POST">@csrf
                                        <button type="submit" class="text-indigo-600 font-bold hover:underline">Restore</button>
                                    </form>
                                    <form action="{{ route('products.forceDelete', $supplier->id) }}?type=supplier" method="POST" onsubmit="return confirm('Hapus permanen supplier ini?');">@csrf @method('DELETE')
                                        <button type="submit" class="text-red-500 font-bold hover:underline">Hapus Permanen</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="3" class="text-center py-4 text-gray-400">Tidak ada supplier di tong sampah.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>