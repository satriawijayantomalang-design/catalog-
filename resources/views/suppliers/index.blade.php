<x-app-layout>
    <x-slot name="header">
        Supplier
    </x-slot>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm font-bold">✅ {{ session('success') }}</div>
    @endif

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-gray-800 tracking-tight">Supplier</h2>
            <p class="text-gray-500 text-sm font-medium mt-1">Kelola data supplier/vendor</p>
        </div>
        <a href="{{ route('suppliers.create') }}" class="bg-indigo-600 text-white px-5 py-2.5 rounded-lg text-sm font-bold hover:bg-indigo-700 transition shadow-sm flex items-center gap-2">
            + Tambah Supplier
        </a>
    </div>

    <div class="bg-white border border-gray-200/80 rounded-xl shadow-sm overflow-hidden">
        
        <div class="p-4 border-b border-gray-100 flex gap-4">
            <div class="relative w-full sm:max-w-md">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" placeholder="Cari supplier..." class="w-full pl-9 pr-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-700">
            </div>
        </div>

        <div class="overflow-x-auto p-4">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-gray-400 text-[11px] font-bold uppercase tracking-wider border-b border-gray-100">
                        <th class="px-4 py-3">Kode</th>
                        <th class="px-4 py-3">Nama Supplier</th>
                        <th class="px-4 py-3">Kontak</th>
                        <th class="px-4 py-3">Kota</th>
                        <th class="px-4 py-3">Terms</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($suppliers as $supplier)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-4 text-xs font-bold text-gray-800">{{ $supplier->code }}</td>
                        <td class="px-4 py-4">
                            <div class="text-xs font-bold text-gray-800">{{ $supplier->company_name }}</div>
                            <div class="text-[10px] text-gray-400 mt-0.5">{{ $supplier->contact_person }}</div>
                        </td>
                        <td class="px-4 py-4">
                            <div class="text-xs font-bold text-gray-600">{{ $supplier->phone }}</div>
                            <div class="text-[10px] text-gray-400 mt-0.5">{{ $supplier->email }}</div>
                        </td>
                        <td class="px-4 py-4 text-xs font-bold text-gray-500">{{ $supplier->city }}</td>
                        <td class="px-4 py-4 text-xs font-bold text-gray-500">{{ $supplier->terms }} hari</td>
                        <td class="px-4 py-4 text-center">
                            @if($supplier->status == 'Aktif')
                                <span class="bg-emerald-50 text-emerald-600 px-2.5 py-1 rounded-md text-[10px] font-bold border border-emerald-200">Aktif</span>
                            @else
                                <span class="bg-red-50 text-red-600 px-2.5 py-1 rounded-md text-[10px] font-bold border border-red-200">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-4 py-4 text-center">
                            <div class="flex items-center justify-center gap-3 text-gray-400">
                                <a href="{{ route('suppliers.edit', $supplier->id) }}" class="hover:text-indigo-600 transition text-sm">✏️</a>
                                <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST" onsubmit="return confirm('Hapus supplier ini?');" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="hover:text-red-600 transition text-sm">🗑️</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center py-8 text-gray-400">Belum ada data supplier.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>