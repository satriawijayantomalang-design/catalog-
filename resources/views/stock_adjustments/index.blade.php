<x-app-layout>
    <x-slot name="header">Penyesuaian Stok</x-slot>

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-gray-800 tracking-tight">Penyesuaian Stok</h2>
            <p class="text-gray-500 text-sm font-medium mt-1">Kelola penyesuaian stok dengan workflow persetujuan</p>
        </div>
        <a href="{{ route('stock-adjustments.create') }}" class="bg-indigo-600 text-white px-5 py-2.5 rounded-lg text-sm font-bold hover:bg-indigo-700 transition shadow-sm flex items-center gap-2">
            + Buat Penyesuaian
        </a>
    </div>

    @if(session('success'))
        <div class="mb-5 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm font-bold">✅ {{ session('success') }}</div>
    @endif

    <div class="bg-white border border-gray-200/80 rounded-xl shadow-sm overflow-hidden">
        
        <div class="p-4 border-b border-gray-100 bg-gray-50/50 flex flex-col sm:flex-row gap-4">
            <div class="relative flex-1 sm:max-w-md">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" placeholder="Cari nomor penyesuaian..." class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-700 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-gray-500 text-[11px] font-bold uppercase tracking-wider border-b border-gray-100 bg-white">
                        <th class="px-5 py-4">No. Penyesuaian</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Gudang</th>
                        <th class="px-5 py-4">Alasan</th>
                        <th class="px-5 py-4 text-center">Item</th>
                        <th class="px-5 py-4">Dibuat Oleh</th>
                        <th class="px-5 py-4 text-center">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($adjustments as $adj)
                    <tr class="hover:bg-gray-50/80 transition-colors text-xs text-gray-700">
                        <td class="px-5 py-4 font-bold text-gray-800">{{ $adj->adjustment_number }}</td>
                        <td class="px-5 py-4">{{ \Carbon\Carbon::parse($adj->date)->format('d M Y') }}</td>
                        <td class="px-5 py-4"><span class="bg-gray-100 px-2 py-1 rounded border border-gray-200 font-bold text-gray-600">{{ $adj->warehouse->name }}</span></td>
                        <td class="px-5 py-4 font-medium text-gray-600">{{ $adj->reason }}</td>
                        <td class="px-5 py-4 text-center font-bold text-indigo-600 bg-indigo-50/30">{{ $adj->items_count }} item</td>
                        <td class="px-5 py-4 text-gray-500 font-medium">{{ $adj->user->name ?? '-' }}</td>
                        <td class="px-5 py-4 text-center">
                            <span class="bg-emerald-50 text-emerald-600 px-2.5 py-1 rounded-md text-[10px] font-bold border border-emerald-200/60">Approved</span>
                        </td>
                        <td class="px-5 py-4 text-center">
                            <span class="text-gray-400 font-bold cursor-not-allowed" title="Sudah Berstatus Approved / Terkunci">🔒</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-16">
                            <div class="flex flex-col items-center justify-center">
                                <svg class="w-12 h-12 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                                <p class="text-sm font-bold text-gray-400">Belum ada dokumen penyesuaian stok</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>