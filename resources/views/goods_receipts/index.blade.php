<x-app-layout>
    <x-slot name="header">Penerimaan Barang</x-slot>

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-gray-800 tracking-tight">Penerimaan Barang</h2>
            <p class="text-gray-500 text-sm font-medium mt-1">Terima barang dari Purchase Order</p>
        </div>
        <a href="{{ route('goods-receipts.create') }}" class="bg-indigo-600 text-white px-5 py-2.5 rounded-lg text-sm font-bold hover:bg-indigo-700 transition shadow-sm flex items-center gap-2">
            + Terima Barang
        </a>
    </div>

    @if(session('success'))
        <div class="mb-5 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm font-bold">✅ {{ session('success') }}</div>
    @endif

    <div class="bg-white border border-gray-200/80 rounded-xl shadow-sm overflow-hidden">
        
        <div class="p-4 border-b border-gray-100 bg-gray-50/50 flex flex-col sm:flex-row gap-4">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" placeholder="Cari nomor penerimaan atau PO..." class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-700 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-gray-500 text-[11px] font-bold uppercase tracking-wider border-b border-gray-100 bg-white">
                        <th class="px-5 py-4">No. Penerimaan</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">No. PO</th>
                        <th class="px-5 py-4">Supplier</th>
                        <th class="px-5 py-4">Gudang</th>
                        <th class="px-5 py-4 text-center">Item</th>
                        <th class="px-5 py-4">Diterima Oleh</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($receipts as $receipt)
                    <tr class="hover:bg-gray-50/80 transition-colors text-xs text-gray-700">
                        <td class="px-5 py-4 font-bold text-gray-800">{{ $receipt->receipt_number }}</td>
                        <td class="px-5 py-4">{{ \Carbon\Carbon::parse($receipt->date)->format('d M Y') }}</td>
                        <td class="px-5 py-4 font-bold text-indigo-600 bg-indigo-50/30 rounded px-2">{{ $receipt->purchaseOrder->po_number ?? '-' }}</td>
                        <td class="px-5 py-4 font-bold text-gray-800">{{ $receipt->purchaseOrder->supplier->company_name ?? '-' }}</td>
                        <td class="px-5 py-4 text-gray-500 font-medium">{{ $receipt->warehouse->name ?? '-' }}</td>
                        <td class="px-5 py-4 text-center">
                            <span class="bg-emerald-50 text-emerald-600 border border-emerald-200 px-2 py-1 rounded text-[10px] font-bold">{{ $receipt->items_count }} Item</span>
                        </td>
                        <td class="px-5 py-4 font-medium text-gray-600">{{ $receipt->user->name ?? 'Administrator' }}</td>
                        <td class="px-5 py-4 text-center text-gray-400">
                            <button class="hover:text-indigo-600" title="Lihat Detail">👁️</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-12 text-gray-400 font-medium">Belum ada data penerimaan barang.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>