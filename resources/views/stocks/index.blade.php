<x-app-layout>
    <x-slot name="header">Daftar Stok</x-slot>

    <div class="mb-6">
        <h2 class="text-2xl font-extrabold text-gray-800 tracking-tight">Stok</h2>
        <p class="text-gray-500 text-sm font-medium mt-1">Monitor stok produk di semua gudang</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-xl border border-gray-200/80 shadow-sm p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shadow-inner">📦</div>
            <div>
                <h3 class="text-2xl font-black text-gray-800">{{ number_format($totalStock, 0, ',', '.') }}</h3>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">Total Stok</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200/80 shadow-sm p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-yellow-50 text-yellow-600 flex items-center justify-center text-xl shadow-inner">⚠️</div>
            <div>
                <h3 class="text-2xl font-black text-gray-800">{{ $lowStockCount }}</h3>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">Stok Rendah</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200/80 shadow-sm p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-red-50 text-red-600 flex items-center justify-center text-xl shadow-inner">🎯</div>
            <div>
                <h3 class="text-2xl font-black text-gray-800">{{ $outOfStockCount }}</h3>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">Stok Habis</p>
            </div>
        </div>
    </div>

    <div class="bg-white border border-gray-200/80 rounded-xl shadow-sm overflow-hidden">
        
        <div class="p-4 border-b border-gray-100 bg-gray-50/50">
            <form action="{{ route('stocks.index') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..." class="w-full pl-9 pr-4 py-2.5 border border-gray-200 rounded-lg text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-gray-700">
                </div>
                <select name="warehouse_id" onchange="this.form.submit()" class="w-full sm:w-48 px-4 py-2.5 rounded-lg border border-gray-200 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 bg-white font-medium text-gray-600">
                    <option value="">Semua Gudang</option>
                    @foreach($warehouses as $gudang)
                        <option value="{{ $gudang->id }}" {{ request('warehouse_id') == $gudang->id ? 'selected' : '' }}>{{ $gudang->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="hidden sm:block px-4 py-2.5 bg-gray-800 text-white rounded-lg text-sm font-bold hover:bg-gray-900 transition">Filter</button>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-gray-500 text-[11px] font-bold uppercase tracking-wider border-b border-gray-100 bg-white">
                        <th class="px-5 py-4">SKU</th>
                        <th class="px-5 py-4">Produk</th>
                        <th class="px-5 py-4">Gudang</th>
                        <th class="px-5 py-4 text-center">Stok</th>
                        <th class="px-5 py-4 text-center">Min. Stok</th>
                        <th class="px-5 py-4 text-center">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($stocks as $item)
                        @php
                            $rowClass = 'hover:bg-gray-50 transition-colors';
                            $statusText = 'Aman';
                            $statusBadge = 'bg-emerald-50 text-emerald-600 border-emerald-200';
                            
                            if($item->stock == 0) {
                                $rowClass = 'bg-red-50/40 hover:bg-red-50/60 transition-colors';
                                $statusText = 'Habis';
                                $statusBadge = 'bg-red-100 text-red-700 border-red-300';
                            } elseif($item->stock <= $item->min_stock) {
                                $rowClass = 'bg-amber-50/50 hover:bg-amber-50/80 transition-colors';
                                $statusText = 'Rendah';
                                $statusBadge = 'bg-amber-100 text-amber-700 border-amber-300';
                            }
                        @endphp
                    <tr class="{{ $rowClass }}">
                        <td class="px-5 py-4 text-xs font-black text-gray-700">{{ $item->sku }}</td>
                        <td class="px-5 py-4">
                            <div class="text-xs font-bold text-gray-800">{{ $item->name }}</div>
                            <div class="text-[10px] font-medium text-gray-500 mt-0.5">{{ $item->category->name ?? $item->category }}</div>
                        </td>
                        <td class="px-5 py-4">
                            <span class="text-xs font-bold text-gray-600 bg-gray-100 px-2 py-1 rounded border border-gray-200">{{ $item->warehouse->name ?? '-' }}</span>
                        </td>
                        <td class="px-5 py-4 text-center text-xs font-bold {{ $item->stock <= $item->min_stock ? ($item->stock == 0 ? 'text-red-600' : 'text-amber-600') : 'text-emerald-600' }}">
                            {{ $item->stock }} <span class="font-normal text-gray-400 ml-0.5">{{ $item->unit }}</span>
                        </td>
                        <td class="px-5 py-4 text-center text-xs font-medium text-gray-500">
                            {{ $item->min_stock }}
                        </td>
                        <td class="px-5 py-4 text-center">
                            <span class="px-2.5 py-1 rounded-md text-[10px] font-bold border {{ $statusBadge }}">{{ $statusText }}</span>
                        </td>
                        <td class="px-5 py-4 text-center">
                            <button class="text-gray-400 hover:text-gray-800 transition" title="Riwayat Stok">
                                <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-8 text-sm text-gray-400 font-medium">Data stok tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>