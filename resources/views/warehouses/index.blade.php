<x-app-layout>
    <x-slot name="header">
        Gudang
    </x-slot>

    @if(session('success'))
        <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm font-bold">
            ✅ {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm font-bold">
            🛑 {{ session('error') }}
        </div>
    @endif

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-gray-800 tracking-tight">Gudang</h2>
            <p class="text-gray-500 text-sm font-medium mt-1">Kelola lokasi gudang inventori</p>
        </div>
        <a href="{{ route('warehouses.create') }}" class="bg-indigo-600 text-white px-5 py-2.5 rounded-lg text-sm font-bold hover:bg-indigo-700 transition shadow-sm flex items-center gap-2">
            + Tambah Gudang
        </a>
    </div>

    <div class="bg-white p-4 rounded-xl border border-gray-200/80 shadow-sm mb-6">
        <div class="relative w-full sm:max-w-md">
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
            <input type="text" placeholder="Cari gudang..." class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-gray-700 placeholder-gray-400 bg-gray-50/50">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($warehouses as $index => $gudang)
        <div class="bg-white border border-gray-200/80 rounded-xl p-6 shadow-sm relative hover:shadow-md transition">
            
            @if($index == 0)
            <span class="absolute top-4 right-4 bg-emerald-100 text-emerald-700 text-[10px] px-2.5 py-1 rounded-md font-bold tracking-wide">Default</span>
            @endif

            <div class="flex items-center gap-4 mb-6">
                <div class="w-12 h-12 bg-indigo-50 border border-indigo-100 text-indigo-500 rounded-xl flex items-center justify-center text-xl flex-shrink-0 shadow-inner">
                    🏢
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800">{{ $gudang->name }}</h3>
                    <p class="text-xs text-gray-400 font-mono mt-0.5">GDG-0{{ $gudang->id }}</p>
                </div>
            </div>

            <div class="space-y-3 mb-6 text-sm">
                <div class="flex justify-between border-b border-gray-50 pb-2">
                    <span class="text-gray-500 font-medium">Kota</span>
                    <span class="font-bold text-gray-800">{{ $gudang->location }}</span>
                </div>
                <div class="flex justify-between border-b border-gray-50 pb-2">
                    <span class="text-gray-500 font-medium">Manager</span>
                    <span class="font-bold text-gray-800">{{ $gudang->manager }}</span> 
                </div>
                <div class="flex justify-between border-b border-gray-50 pb-2">
                    <span class="text-gray-500 font-medium">Total Item</span>
                    <span class="font-bold text-gray-800">{{ $gudang->products->count() }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500 font-medium">Total Kuantitas</span>
                    <span class="font-bold text-indigo-700 text-base">{{ $gudang->products->sum('stock') }}</span>
                </div>
            </div>

            <div class="flex justify-between items-center pt-4 border-t border-gray-100">
                <span class="bg-emerald-50 text-emerald-600 px-3 py-1 rounded-md text-xs font-bold border border-emerald-200/60">
                    {{ $gudang->status }}
                </span>
                <div class="flex items-center gap-3.5 text-gray-400">
                    <a href="{{ route('warehouses.edit', $gudang->id) }}" class="hover:text-indigo-600 transition text-sm" title="Edit">✏️</a>
                    
                    <form action="{{ route('warehouses.destroy', $gudang->id) }}" method="POST" onsubmit="return confirm('Hapus gudang ini? Pastikan gudang sudah kosong.');" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="hover:text-red-600 transition text-sm" title="Hapus">🗑️</button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full bg-white p-8 rounded-xl text-center border border-gray-200">
            <p class="text-gray-500 font-medium">Belum ada data gudang terdaftar.</p>
        </div>
        @endforelse
    </div>
</x-app-layout>