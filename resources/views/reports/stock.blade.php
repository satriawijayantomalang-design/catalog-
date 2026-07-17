<x-app-layout>
    <x-slot name="header">Laporan Stok</x-slot>

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-gray-800 tracking-tight">Laporan Stok</h2>
            <p class="text-gray-500 text-sm font-medium mt-1">Laporan lengkap stok produk</p>
        </div>
        <a href="{{ route('reports.stock.export') }}"class="bg-indigo-600 text-white px-5 py-2.5 rounded-lg text-sm font-bold hover:bg-indigo-700 transition shadow-sm flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
            Export Excel
        </a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6 text-center">
        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
            <div class="text-2xl font-black text-indigo-800">{{ $totalItem }}</div>
            <div class="text-xs font-bold text-gray-400 mt-1">Total Item</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
            <div class="text-2xl font-black text-indigo-600">{{ number_format($totalKuantitas, 0, ',', '.') }}</div>
            <div class="text-xs font-bold text-gray-400 mt-1">Total Kuantitas</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
            <div class="text-2xl font-black text-amber-600">{{ $stokRendah }}</div>
            <div class="text-xs font-bold text-gray-400 mt-1">Stok Rendah</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
            <div class="text-2xl font-black text-red-600">{{ $stokHabis }}</div>
            <div class="text-xs font-bold text-gray-400 mt-1">Stok Habis</div>
        </div>
    </div>

    <div class="bg-white border border-gray-200/80 rounded-xl shadow-sm overflow-hidden">
        
        <div class="p-4 border-b border-gray-100 bg-gray-50/50 flex flex-wrap gap-4">
            <select class="w-full sm:w-48 px-4 py-2 rounded-lg border border-gray-200 text-sm font-medium text-gray-600 focus:ring-1 focus:ring-indigo-500 bg-white">
                <option value="">Semua Gudang</option>
                @foreach($warehouses as $wh) <option value="{{ $wh->id }}">{{ $wh->name }}</option> @endforeach
            </select>
            <select class="w-full sm:w-48 px-4 py-2 rounded-lg border border-gray-200 text-sm font-medium text-gray-600 focus:ring-1 focus:ring-indigo-500 bg-white">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat) <option value="{{ $cat->id }}">{{ $cat->name }}</option> @endforeach
            </select>
            <select class="w-full sm:w-48 px-4 py-2 rounded-lg border border-gray-200 text-sm font-medium text-gray-600 focus:ring-1 focus:ring-indigo-500 bg-white">
                <option value="">Semua Stok</option>
                <option value="rendah">Stok Rendah</option>
                <option value="habis">Stok Habis</option>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-gray-800 text-[11px] font-bold uppercase tracking-wider border-b border-gray-200 bg-white">
                        <th class="px-5 py-4">SKU</th>
                        <th class="px-5 py-4">Produk</th>
                        <th class="px-5 py-4">Kategori</th>
                        <th class="px-5 py-4">Gudang</th>
                        <th class="px-5 py-4 text-right">Stok</th>
                        <th class="px-5 py-4 text-right">Min. Stok</th>
                        <th class="px-5 py-4 text-center">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($products as $product)
                        @php
                            $minStock = 10; // Asumsi batas minimal 10 unit
                            $rowClass = 'bg-white hover:bg-gray-50/80';
                            $statusText = 'Normal';
                            $statusBadge = 'bg-emerald-50 text-emerald-600 border border-emerald-200';
                            
                            if($product->stock <= 0) {
                                $rowClass = 'bg-red-50/40 hover:bg-red-50/60';
                                $statusText = 'Habis';
                                $statusBadge = 'bg-red-100 text-red-700 border border-red-200';
                            } elseif($product->stock <= $minStock) {
                                $rowClass = 'bg-amber-50/40 hover:bg-amber-50/60'; // Warna baris kuning/krem
                                $statusText = 'Rendah';
                                $statusBadge = 'bg-amber-100 text-amber-700 border border-amber-200';
                            }
                        @endphp
                    <tr class="{{ $rowClass }} transition-colors text-xs text-gray-700">
                        <td class="px-5 py-4 font-black text-gray-800">{{ $product->sku }}</td>
                        <td class="px-5 py-4 font-bold text-gray-800">{{ $product->name }}</td>
                        <td class="px-5 py-4 text-gray-500 font-medium">{{ $product->category->name ?? '-' }}</td>
                        <td class="px-5 py-4 text-gray-500 font-medium">{{ $product->warehouse->name ?? '-' }}</td>
                        <td class="px-5 py-4 text-right font-bold text-gray-800">{{ number_format($product->stock, 0) }} {{ $product->unit ?? 'unit' }}</td>
                        <td class="px-5 py-4 text-right text-gray-500">{{ $minStock }}</td>
                        <td class="px-5 py-4 text-center">
                            <span class="px-2.5 py-1 rounded text-[10px] font-bold {{ $statusBadge }}">{{ $statusText }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-12 text-gray-400 font-medium">Belum ada data stok produk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>