<x-app-layout>
    <x-slot name="header">
        Produk & Inventori
    </x-slot>

    @php
        $totalItem = $products->count();
        $totalStok = $products->sum('stock');
        $daftarGudang = \App\Models\Warehouse::with(['products'])->get();
        $daftarSupplier = \App\Models\Supplier::where('status', 'Aktif')->take(3)->get();
    @endphp

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-gray-800 tracking-tight">Manajemen Stok</h2>
            <p class="text-gray-500 text-sm font-medium mt-1">Pantau stok, lokasi gudang, dan manajemen supplier</p>
        </div>
        <a href="{{ route('products.create') }}" class="bg-indigo-600 text-white px-5 py-2.5 rounded-lg text-sm font-bold hover:bg-indigo-700 transition shadow-sm flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Tambah Produk
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-2 bg-white border border-gray-200/80 rounded-xl shadow-sm overflow-hidden flex flex-col justify-between">
            <div>
                <div class="p-4 border-b border-gray-100 flex flex-col sm:flex-row justify-between gap-4 bg-gray-50/50">
                    <div class="relative w-full sm:max-w-xs">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" placeholder="Cari produk atau SKU..." class="w-full pl-9 pr-4 py-1.5 border border-gray-200 rounded-lg text-xs focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-gray-700 placeholder-gray-400">
                    </div>
                    <div class="flex gap-2">
                        <select class="border border-gray-200 text-gray-500 text-xs rounded-lg py-1.5 pl-3 pr-7 focus:border-indigo-500 bg-white font-medium">
                            <option>Semua Kategori</option>
                        </select>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse whitespace-nowrap">
                        <thead>
                            <tr class="text-gray-500 text-[11px] font-bold uppercase tracking-wider border-b border-gray-100 bg-white">
                                <th class="px-5 py-3.5">Detail Produk</th>
                                <th class="px-5 py-3.5">Kategori</th>
                                <th class="px-5 py-3.5 text-right">Harga</th>
                                <th class="px-5 py-3.5 text-center">Stok</th>
                                <th class="px-5 py-3.5 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($products as $product)
                            <tr class="hover:bg-gray-50/80 transition-colors {{ $product->stock == 0 ? 'bg-red-50/20' : ($product->stock <= 10 ? 'bg-yellow-50/30' : 'bg-white') }}">
                                <td class="px-5 py-3.5">
                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 rounded-lg bg-indigo-50 border border-indigo-100/70 flex items-center justify-center text-indigo-400 flex-shrink-0 text-xs font-bold">📦</div>
                                        <div>
                                            <div class="text-xs font-bold text-gray-800">{{ $product->name }}</div>
                                            <div class="text-[10px] text-gray-400 font-mono mt-0.5">{{ $product->sku }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-3.5 text-xs text-gray-500 font-medium">{{ $product->category->name ?? $product->category }}</td>
                                <td class="px-5 py-3.5 text-xs font-bold text-gray-800 text-right">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td class="px-5 py-3.5 text-center">
                                    @if($product->stock == 0)
                                        <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-[10px] font-extrabold">Habis (0 pcs)</span>
                                    @elseif($product->stock <= 10)
                                        <span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded text-[10px] font-extrabold">Minim ({{ $product->stock }} pcs)</span>
                                    @else
                                        <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-[10px] font-extrabold">{{ $product->stock }} pcs</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <div class="flex items-center justify-center gap-2.5">
                                        <a href="{{ route('products.edit', $product->id) }}" class="text-gray-400 hover:text-indigo-600 transition" title="Edit">✏️</a>
                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline" onsubmit="return confirm('Pindahkan ke tong sampah?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-gray-400 hover:text-red-600 transition" title="Hapus">🗑️</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-xs text-gray-400 font-medium">Belum ada data produk terdaftar.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="space-y-5">
            <div class="bg-white rounded-xl border border-gray-200/80 shadow-sm p-4">
                <div class="flex items-center gap-2 mb-3 border-b border-gray-50 pb-2">
                    <span class="text-base">🏢</span>
                    <h3 class="font-bold text-gray-800 text-sm">Status Lokasi Gudang</h3>
                </div>
                <div class="space-y-2.5">
                    @foreach($daftarGudang as $gudang)
                    <div class="p-3 border {{ $gudang->status == 'Aktif' ? 'border-indigo-100 bg-indigo-50/20' : 'border-gray-100 bg-gray-50/40' }} rounded-lg">
                        <div class="flex justify-between items-center text-xs font-bold {{ $gudang->status == 'Aktif' ? 'text-gray-700' : 'text-gray-400' }}">
                            <span>{{ $gudang->name }}</span>
                            <span class="{{ $gudang->status == 'Aktif' ? 'bg-indigo-100 text-indigo-700' : 'bg-gray-200 text-gray-500' }} px-1.5 py-0.5 rounded text-[9px]">
                                {{ $gudang->products->count() }} Items
                            </span>
                        </div>
                        <div class="mt-2 flex items-baseline gap-1 {{ $gudang->status == 'Aktif' ? 'text-indigo-700' : 'text-gray-300' }}">
                            <span class="text-xl font-black">{{ $gudang->products->sum('stock') }}</span>
                            <span class="text-[10px] font-bold uppercase">Total Pcs</span>
                        </div>
                        <p class="text-[9px] {{ $gudang->status == 'Aktif' ? 'text-green-600' : 'text-gray-400' }} font-semibold mt-1">
                            {{ $gudang->status == 'Aktif' ? '● ' . $gudang->status : '○ ' . $gudang->status }}
                        </p>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200/80 shadow-sm p-4">
                <div class="flex items-center gap-2 mb-3 border-b border-gray-50 pb-2">
                    <span class="text-base">🤝</span>
                    <h3 class="font-bold text-gray-800 text-sm">Supplier Rekomendasi</h3>
                </div>
                <div class="space-y-2 text-xs">
                    @forelse($daftarSupplier as $supplier)
                    <div class="flex justify-between items-center p-2 bg-gray-50 border border-gray-100 rounded-lg">
                        <div>
                            <p class="font-bold text-gray-800">{{ $supplier->company_name }}</p>
                            <p class="text-[9px] text-gray-400 font-medium mt-0.5">PIC: {{ $supplier->contact_person }} ({{ $supplier->city }})</p>
                        </div>
                        <span class="bg-emerald-50 border border-emerald-200 text-emerald-600 text-[9px] px-1.5 py-0.5 rounded-md font-bold">
                            {{ $supplier->terms }} Hari
                        </span>
                    </div>
                    @empty
                    <div class="text-center py-3 text-gray-400 font-medium">Belum ada supplier aktif.</div>
                    @endforelse
                </div>
            </div>

            <div class="bg-white rounded-xl border border-gray-200/80 p-3.5 shadow-sm">
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-xs">⚙️</span>
                    <h4 class="text-xs font-bold text-gray-700">Lingkungan Server</h4>
                </div>
                <div class="text-[10px] text-gray-500 space-y-1 bg-gray-50 p-2 rounded border border-gray-100 font-medium">
                    <div class="flex justify-between">
                        <span>Framework</span>
                        <span class="text-gray-700 font-mono font-bold">Laravel v{{ app()->version() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Web Server</span>
                        <span class="text-green-600 font-bold">Laragon</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Database</span>
                        <span class="text-indigo-600 font-bold">MySQL</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>