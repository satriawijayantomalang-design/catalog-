<x-app-layout>
    <x-slot name="header">Laporan Pembelian</x-slot>

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-gray-800 tracking-tight">Laporan Pembelian</h2>
            <p class="text-gray-500 text-sm font-medium mt-1">Laporan Purchase Order dan analisis pembelian</p>
        </div>
        <a  href="{{ route('reports.purchase.export') }}" class="bg-indigo-600 text-white px-5 py-2.5 rounded-lg text-sm font-bold hover:bg-indigo-700 transition shadow-sm flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
            Export Excel
        </a>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6 text-center">
        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
            <div class="text-2xl font-black text-indigo-800">{{ $totalPO }}</div>
            <div class="text-xs font-bold text-gray-400 mt-1">Total PO</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
            <div class="text-2xl font-black text-indigo-700">
                {{ $totalNilai >= 1000000 ? 'Rp ' . number_format($totalNilai / 1000000, 1, ',', '.') . 'jt' : 'Rp ' . number_format($totalNilai, 0, ',', '.') }}
            </div>
            <div class="text-xs font-bold text-gray-400 mt-1">Total Nilai</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
            <div class="text-2xl font-black text-emerald-600">{{ $selesai }}</div>
            <div class="text-xs font-bold text-gray-400 mt-1">Selesai</div>
        </div>
        <div class="bg-white rounded-xl border border-gray-100 p-5 shadow-sm">
            <div class="text-2xl font-black text-amber-600">{{ $pending }}</div>
            <div class="text-xs font-bold text-gray-400 mt-1">Pending</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        
        <div class="lg:col-span-2 space-y-4">
            
            <div class="bg-white border border-gray-200/80 rounded-xl shadow-sm p-4 flex flex-wrap gap-4">
                <select class="w-full sm:flex-1 px-4 py-2 rounded-lg border border-gray-200 text-sm font-medium text-gray-600 focus:ring-1 focus:ring-indigo-500 bg-white">
                    <option value="">Semua Supplier</option>
                    @foreach($suppliers as $sup) <option value="{{ $sup->id }}">{{ $sup->company_name }}</option> @endforeach
                </select>
                <select class="w-full sm:flex-1 px-4 py-2 rounded-lg border border-gray-200 text-sm font-medium text-gray-600 focus:ring-1 focus:ring-indigo-500 bg-white">
                    <option value="">Semua Status</option>
                    <option value="Pending">Pending</option>
                    <option value="Disetujui">Disetujui / Selesai</option>
                </select>
                <input type="date" class="w-full sm:flex-1 px-4 py-2 rounded-lg border border-gray-200 text-sm font-medium text-gray-600">
                <input type="date" class="w-full sm:flex-1 px-4 py-2 rounded-lg border border-gray-200 text-sm font-medium text-gray-600">
            </div>

            <div class="bg-white border border-gray-200/80 rounded-xl shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse whitespace-nowrap">
                        <thead>
                            <tr class="text-gray-800 text-[11px] font-bold uppercase tracking-wider border-b border-gray-200 bg-white">
                                <th class="px-5 py-4">No. PO</th>
                                <th class="px-5 py-4">Tanggal</th>
                                <th class="px-5 py-4">Supplier</th>
                                <th class="px-5 py-4 text-right">Total</th>
                                <th class="px-5 py-4 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($purchaseOrders as $po)
                            <tr class="hover:bg-gray-50/80 transition-colors text-xs text-gray-700 bg-white">
                                <td class="px-5 py-4 font-black text-gray-600">{{ $po->po_number }}</td>
                                <td class="px-5 py-4 font-medium text-gray-700">{{ \Carbon\Carbon::parse($po->date)->format('d M Y') }}</td>
                                <td class="px-5 py-4 text-gray-500 font-medium">{{ $po->supplier->company_name ?? '-' }}</td>
                                <td class="px-5 py-4 text-right font-bold text-gray-900">Rp {{ number_format($po->total_amount, 0, ',', '.') }}</td>
                                <td class="px-5 py-4 text-center">
                                    @if($po->status == 'Pending')
                                        <span class="bg-amber-50 text-amber-600 border border-amber-200 px-2.5 py-1 rounded text-[10px] font-bold">Pending</span>
                                    @else
                                        <span class="bg-indigo-50 text-indigo-600 border border-indigo-200 px-2.5 py-1 rounded text-[10px] font-bold">{{ $po->status }}</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-12 text-gray-400 font-medium">Belum ada data Purchase Order.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-200/80 rounded-xl shadow-sm p-5">
            <h3 class="font-extrabold text-gray-800 text-sm mb-5">Top 5 Supplier</h3>
            
            <div class="space-y-4">
                @forelse($topSuppliers as $index => $sup)
                <div class="flex items-center gap-4 border-b border-gray-100 pb-4 last:border-0 last:pb-0">
                    <div class="w-8 h-8 rounded-full bg-yellow-50 text-yellow-600 font-black text-sm flex items-center justify-center border border-yellow-100 flex-shrink-0">
                        {{ $index + 1 }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="font-bold text-gray-800 text-sm truncate">{{ $sup->company_name }}</div>
                        <div class="text-[10px] font-bold text-gray-400 mt-0.5">{{ $sup->purchase_orders_count }} PO</div>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <div class="font-black text-indigo-700 text-sm">
                            {{ $sup->total_value >= 1000000 ? 'Rp ' . number_format($sup->total_value / 1000000, 1, ',', '.') . 'jt' : 'Rp ' . number_format($sup->total_value, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-6 text-xs text-gray-400 font-medium">
                    Belum ada data transaksi supplier.
                </div>
                @endforelse
            </div>
        </div>

    </div>
</x-app-layout>