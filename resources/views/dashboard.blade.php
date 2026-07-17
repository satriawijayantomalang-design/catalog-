<x-app-layout>
    <x-slot name="header">Dashboard</x-slot>

    @php
        // 1. Data Statistik Utama Bawaan
        $totalProduk = \App\Models\Product::count();
        $totalStok = \App\Models\Product::sum('stock');
        $totalSupplier = \App\Models\Supplier::where('status', 'Aktif')->count();
        
        // 2. Data Live Baru Hasil Integrasi Modul Pembelian & Hutang
        $poPendingCount = \App\Models\PurchaseOrder::where('status', 'Pending')->count();
        $totalHutang = \App\Models\SupplierDebt::where('status', '!=', 'Lunas')
            ->get()
            ->sum(function($debt) {
                return $debt->total_amount - $debt->paid_amount;
            });

        // 3. Query Peringatan Stok Minim
        $lowStockProducts = \App\Models\Product::with('warehouse', 'supplier')
            ->where('stock', '<', 10)
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get();

        // 4. Query Pembagian Kuantitas per Gudang
        $warehouses = \App\Models\Warehouse::withCount('products')
            ->withSum('products', 'stock')
            ->get();
    @endphp

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 mt-4 pb-12">
        
        <div class="mb-6">
            <p class="text-slate-600 font-medium text-sm">Selamat datang di InventoriKu, <span class="font-bold text-slate-900">{{ Auth::user()->name }}</span></p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-8">
            <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm p-4 flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600 flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <div>
                    <div class="text-xl font-black text-slate-800 leading-none">{{ $totalProduk }}</div>
                    <div class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-wider">PRODUK</div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm p-4 flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600 flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <div>
                    <div class="text-xl font-black text-slate-800 leading-none">{{ number_format($totalStok, 0, ',', '.') }}</div>
                    <div class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-wider">TOTAL STOK</div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm p-4 flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600 flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5"/></svg>
                </div>
                <div>
                    <div class="text-xl font-black text-slate-800 leading-none">{{ $totalSupplier }}</div>
                    <div class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-wider">SUPPLIER</div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm p-4 flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg bg-fuchsia-50 flex items-center justify-center text-fuchsia-600 flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </div>
                <div>
                    <div class="text-xl font-black text-slate-800 leading-none">{{ $poPendingCount }}</div>
                    <div class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-wider">PO PENDING</div>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm p-4 flex items-center gap-4">
                <div class="w-12 h-12 rounded-lg bg-red-50 flex items-center justify-center text-red-600 flex-shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div>
                    <div class="text-xl font-black text-red-600 leading-none">
                        {{ $totalHutang >= 1000000 ? number_format($totalHutang / 1000000, 1, ',', '.') . ' Jt' : 'Rp ' . number_format($totalHutang, 0, ',', '.') }}
                    </div>
                    <div class="text-[10px] font-bold text-slate-400 mt-1 uppercase tracking-wider">HUTANG</div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
            
            <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200/60 shadow-sm p-6">
                <div class="flex justify-between items-center mb-6">
                    <div class="flex items-center gap-2">
                        <span class="text-lg">⚠️</span>
                        <h3 class="font-extrabold text-slate-800 text-base">Peringatan Stok Minim</h3>
                    </div>
                    <a href="{{ route('stocks.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800 transition-colors">Lihat Semua</a>
                </div>

                <div class="space-y-4">
                    @forelse($lowStockProducts as $product)
                    <div class="p-4 border border-slate-100 rounded-xl flex flex-col sm:flex-row justify-between sm:items-center gap-4 bg-slate-50/30">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap">
                                <h4 class="font-bold text-slate-800 text-sm">{{ $product->name }}</h4>
                                <span class="bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded text-[10px] font-bold border border-indigo-100">{{ $product->warehouse->name ?? 'Gudang Utama' }}</span>
                            </div>
                            <div class="text-[11px] text-slate-400 mt-1.5">
                                SKU: <span class="font-mono font-bold text-slate-600">{{ $product->sku }}</span>
                                <span class="mx-2">|</span>
                                Stok: <span class="text-red-600 font-bold">{{ number_format($product->stock, 0) }} / 10 unit</span>
                            </div>
                            <div class="text-xs font-bold text-amber-600 mt-2">
                                Kurang: {{ 10 - $product->stock }} unit
                            </div>
                        </div>
                        
                        @if($product->supplier)
                        <div class="sm:text-right border-t sm:border-t-0 pt-2 sm:pt-0 border-slate-100/70">
                            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Rekomendasi Supplier:</div>
                            <div class="text-xs font-bold text-indigo-600 mt-0.5">✓ {{ $product->supplier->company_name }}</div>
                            <div class="text-[11px] text-slate-500 font-medium mt-0.5">Harga terbaik (Rp {{ number_format($product->price ?? 0, 0, ',', '.') }})</div>
                        </div>
                        @else
                        <div class="sm:text-right text-[11px] text-slate-400 italic pt-2 sm:pt-0">
                            Belum terikat rekomendasi supplier
                        </div>
                        @endif
                    </div>
                    @empty
                    <div class="text-center py-10 text-sm text-slate-400 font-medium bg-slate-50/50 rounded-xl border border-dashed border-slate-200">
                        ✅ Semua stok produk dalam kondisi aman di atas batas minimum.
                    </div>
                    @endforelse
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm p-6">
                    <h3 class="font-extrabold text-slate-800 text-base mb-4">Stok per Gudang</h3>
                    <div class="space-y-4">
                        @foreach($warehouses as $wh)
                        <div class="border-b border-slate-100 last:border-none pb-3 last:pb-0">
                            <div class="flex justify-between items-center mb-1">
                                <h4 class="font-bold text-slate-700 text-sm">{{ $wh->name }}</h4>
                                <span class="bg-slate-100 text-slate-600 px-2 py-0.5 rounded text-[10px] font-bold border border-slate-200">{{ $wh->products_count }} item</span>
                            </div>
                            <div class="text-2xl font-black text-indigo-600 leading-none">
                                {{ number_format($wh->products_sum_stock ?? 0, 0, ',', '.') }}
                            </div>
                            <div class="text-[9px] font-bold text-slate-400 uppercase tracking-wider mt-1.5">TOTAL KUANTITAS</div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white rounded-xl border border-slate-200/60 shadow-sm p-6 bg-slate-50/30">
                    <div class="flex items-center gap-2 mb-4">
                        <span class="text-base text-slate-500">⚙️</span>
                        <h3 class="font-extrabold text-slate-800 text-sm">Sistem Lingkungan</h3>
                    </div>
                    <div class="space-y-2.5 text-xs">
                        <div class="flex justify-between border-b border-slate-100/80 pb-2">
                            <span class="text-slate-400 font-medium">Laravel Version</span>
                            <strong class="text-slate-700 font-mono">{{ app()->version() }}</strong>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400 font-medium">Server Engine</span>
                            <strong class="text-slate-700 font-mono">Laragon / PHP {{ phpversion() }}</strong>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>
</x-app-layout>