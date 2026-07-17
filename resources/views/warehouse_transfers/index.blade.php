<x-app-layout>
    <x-slot name="header">Transfer Gudang</x-slot>

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-gray-800 tracking-tight">Transfer Gudang</h2>
            <p class="text-gray-500 text-sm font-medium mt-1">Kelola transfer stok antar gudang</p>
        </div>
        <a href="{{ route('warehouse-transfers.create') }}" class="bg-indigo-600 text-white px-5 py-2.5 rounded-lg text-sm font-bold hover:bg-indigo-700 transition shadow-sm flex items-center gap-2">
            + Buat Transfer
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
                <input type="text" placeholder="Cari nomor transfer..." class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-700">
            </div>
            <select class="w-full sm:w-48 px-4 py-2 rounded-lg border border-gray-200 text-sm bg-white font-medium text-gray-600">
                <option value="">Semua Status</option>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-gray-500 text-[11px] font-bold uppercase tracking-wider border-b border-gray-100 bg-white">
                        <th class="px-5 py-4">No. Transfer</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Dari</th>
                        <th class="px-5 py-4">Ke</th>
                        <th class="px-5 py-4 text-center">Item</th>
                        <th class="px-5 py-4 text-center">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($transfers as $trf)
                    <tr class="hover:bg-gray-50/80 transition-colors text-xs text-gray-700">
                        <td class="px-5 py-4 font-bold text-gray-800">{{ $trf->transfer_number }}</td>
                        <td class="px-5 py-4">{{ \Carbon\Carbon::parse($trf->date)->format('d M Y') }}</td>
                        <td class="px-5 py-4"><span class="bg-red-50 text-red-600 px-2 py-1 rounded border border-red-100 font-bold">{{ $trf->fromWarehouse->name }}</span></td>
                        <td class="px-5 py-4"><span class="bg-emerald-50 text-emerald-600 px-2 py-1 rounded border border-emerald-100 font-bold">{{ $trf->toWarehouse->name }}</span></td>
                        <td class="px-5 py-4 text-center font-bold text-indigo-600">{{ $trf->items_count }} item</td>
                        <td class="px-5 py-4 text-center">
                            <span class="bg-indigo-50 text-indigo-600 px-2.5 py-1 rounded-md text-[10px] font-bold border border-indigo-200/60">{{ $trf->status }}</span>
                        </td>
                        <td class="px-5 py-4 text-center">🔒</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-16">
                            <div class="flex flex-col items-center justify-center text-gray-300">
                                <svg class="w-12 h-12 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path></svg>
                                <p class="text-sm font-bold text-gray-400">Belum ada transfer gudang</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>