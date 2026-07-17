<x-app-layout>
    <x-slot name="header">Purchase Order</x-slot>

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-gray-800 tracking-tight">Purchase Order</h2>
            <p class="text-gray-500 text-sm font-medium mt-1">Kelola pembelian ke supplier</p>
        </div>
        <a href="{{ route('purchase-orders.create') }}" class="bg-indigo-600 text-white px-5 py-2.5 rounded-lg text-sm font-bold hover:bg-indigo-700 transition shadow-sm">
            + Buat PO
        </a>
    </div>

    @if(session('success'))
        <div class="mb-5 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm font-bold">✅ {{ session('success') }}</div>
    @endif

    <div class="bg-white border border-gray-200/80 rounded-xl shadow-sm overflow-hidden">
        <div class="p-4 border-b border-gray-100 bg-gray-50/50 flex flex-col sm:flex-row gap-4">
            <div class="relative flex-1">
                <input type="text" placeholder="Cari nomor PO..." class="w-full pl-4 pr-4 py-2 border border-gray-200 rounded-lg text-sm">
            </div>
            <select class="w-full sm:w-48 px-4 py-2 rounded-lg border border-gray-200 text-sm bg-white font-medium">
                <option value="">Semua Supplier</option>
            </select>
            <select class="w-full sm:w-48 px-4 py-2 rounded-lg border border-gray-200 text-sm bg-white font-medium">
                <option value="">Semua Status</option>
            </select>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-gray-500 text-[11px] font-bold uppercase tracking-wider border-b border-gray-100 bg-white">
                        <th class="px-5 py-4">No. PO</th>
                        <th class="px-5 py-4">Tanggal</th>
                        <th class="px-5 py-4">Supplier</th>
                        <th class="px-5 py-4 text-center">Item</th>
                        <th class="px-5 py-4 text-right">Total</th>
                        <th class="px-5 py-4 text-center">Status</th>
                        <th class="px-5 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($purchaseOrders as $po)
                    <tr class="hover:bg-gray-50/80 transition-colors text-xs text-gray-700">
                        <td class="px-5 py-4 font-bold text-gray-800">{{ $po->po_number }}</td>
                        <td class="px-5 py-4">{{ \Carbon\Carbon::parse($po->date)->format('d M Y') }}</td>
                        <td class="px-5 py-4 font-bold text-gray-800">{{ $po->supplier->company_name }}</td>
                        <td class="px-5 py-4 text-center font-bold text-gray-600">{{ $po->items_count }} item</td>
                        <td class="px-5 py-4 text-right font-black text-gray-800">Rp {{ number_format($po->total_amount, 0, ',', '.') }}</td>
                        <td class="px-5 py-4 text-center">
                            @if($po->status == 'Pending')
                                <span class="bg-amber-50 text-amber-600 border border-amber-200 px-2.5 py-1 rounded-md text-[10px] font-bold">Menunggu</span>
                            @else
                                <span class="bg-emerald-50 text-emerald-600 border border-emerald-200 px-2.5 py-1 rounded-md text-[10px] font-bold">{{ $po->status }}</span>
                            @endif
                        </td>
                        <td class="px-5 py-4 text-center text-gray-400">👁️</td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-12 text-gray-400">Belum ada Purchase Order.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>