<x-app-layout>
    <x-slot name="header">Hutang Supplier</x-slot>

    <div class="mb-6">
        <h2 class="text-2xl font-extrabold text-gray-800 tracking-tight">Hutang Supplier</h2>
        <p class="text-gray-500 text-sm font-medium mt-1">Kelola pembayaran hutang ke supplier</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-xl border border-gray-200/80 shadow-sm p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-red-50 text-red-600 flex items-center justify-center text-xl shadow-inner">💸</div>
            <div>
                <h3 class="text-2xl font-black text-red-600">Rp {{ number_format($totalHutang, 0, ',', '.') }}</h3>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">Total Hutang</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200/80 shadow-sm p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-yellow-50 text-yellow-600 flex items-center justify-center text-xl shadow-inner">⚠️</div>
            <div>
                <h3 class="text-2xl font-black text-gray-800">{{ $jatuhTempoCount }}</h3>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">Jatuh Tempo</p>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-200/80 shadow-sm p-5 flex items-center gap-4">
            <div class="w-12 h-12 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center text-xl shadow-inner">🕒</div>
            <div>
                <h3 class="text-2xl font-black text-gray-800">{{ $segeraJatuhTempoCount }}</h3>
                <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">Segera Jatuh Tempo</p>
            </div>
        </div>
    </div>

    <div class="bg-white border border-gray-200/80 rounded-xl shadow-sm overflow-hidden">
        
        <div class="p-4 border-b border-gray-100 bg-gray-50/50 flex flex-col sm:flex-row gap-4">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" placeholder="Cari supplier atau no. PO..." class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-700 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
            </div>
            <select class="w-full sm:w-48 px-4 py-2 rounded-lg border border-gray-200 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 bg-white font-medium text-gray-600">
                <option value="">Semua Status</option>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-gray-500 text-[11px] font-bold uppercase tracking-wider border-b border-gray-100 bg-white">
                        <th class="px-5 py-4">Supplier</th>
                        <th class="px-5 py-4">No. PO</th>
                        <th class="px-5 py-4 text-right">Jumlah</th>
                        <th class="px-5 py-4 text-right">Dibayar</th>
                        <th class="px-5 py-4 text-right">Sisa</th>
                        <th class="px-5 py-4">Jatuh Tempo</th>
                        <th class="px-5 py-4 text-center">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($debts as $debt)
                        @php
                            $sisa = $debt->total_amount - $debt->paid_amount;
                            
                            // Pewarnaan baris otomatis sesuai desain
                            $rowClass = 'hover:bg-gray-50/80 bg-white';
                            $statusBadge = 'bg-gray-100 text-gray-600';
                            
                            if($debt->status == 'Jatuh Tempo' || \Carbon\Carbon::parse($debt->due_date)->isPast()) {
                                $rowClass = 'bg-red-50/40 hover:bg-red-50/60';
                                $statusBadge = 'bg-red-100 text-red-700';
                            } elseif($debt->status == 'Belum Bayar') {
                                $rowClass = 'bg-yellow-50/40 hover:bg-yellow-50/60';
                                $statusBadge = 'bg-amber-100 text-amber-700';
                            } elseif($debt->status == 'Lunas') {
                                $statusBadge = 'bg-emerald-100 text-emerald-700';
                            }
                        @endphp
                    <tr class="{{ $rowClass }} transition-colors text-xs text-gray-700 border-b border-gray-100/50">
                        <td class="px-5 py-4">
                            <div class="font-bold text-gray-800">{{ $debt->supplier->company_name }}</div>
                            <div class="text-[10px] text-gray-400 mt-0.5">{{ $debt->supplier->code ?? 'SUP-XXX' }}</div>
                        </td>
                        <td class="px-5 py-4 font-bold text-indigo-600 bg-indigo-50/30 rounded px-2">{{ $debt->purchaseOrder->po_number }}</td>
                        <td class="px-5 py-4 text-right font-black text-gray-800">Rp {{ number_format($debt->total_amount, 0, ',', '.') }}</td>
                        <td class="px-5 py-4 text-right font-bold text-emerald-600">Rp {{ number_format($debt->paid_amount, 0, ',', '.') }}</td>
                        <td class="px-5 py-4 text-right font-black text-red-600">Rp {{ number_format($sisa, 0, ',', '.') }}</td>
                        <td class="px-5 py-4">
                            <div class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($debt->due_date)->format('d M Y') }}</div>
                            <div class="text-[10px] text-gray-500 font-medium">{{ \Carbon\Carbon::parse($debt->due_date)->diffForHumans() }}</div>
                        </td>
                        <td class="px-5 py-4 text-center">
                            <span class="px-2.5 py-1 rounded-md text-[10px] font-bold {{ $statusBadge }}">{{ $debt->status }}</span>
                        </td>
                        <td class="px-5 py-4 text-center text-gray-400 flex justify-center gap-3">
                            <button class="hover:text-indigo-600" title="Lihat Detail">👁️</button>
                            <button class="hover:text-emerald-600" title="Bayar">💵</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-12 text-gray-400 font-medium">Belum ada data hutang supplier.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>