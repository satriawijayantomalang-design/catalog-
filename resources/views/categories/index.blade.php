<x-app-layout>
    <x-slot name="header">
        Kategori Produk
    </x-slot>

    <div class="mb-6">
        <h2 class="text-2xl font-extrabold text-gray-800 tracking-tight">Manajemen Kategori</h2>
        <p class="text-gray-500 text-sm font-medium mt-1">Kelola pengelompokan jenis barang inventori</p>
    </div>

    @if(session('success'))
        <div class="mb-5 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm font-bold">✅ {{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="mb-5 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm font-bold">⚠️ {{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="bg-white border border-gray-200/80 rounded-xl shadow-sm p-5 h-fit">
            <h3 class="text-base font-bold text-gray-800 mb-4 pb-2 border-b border-gray-50">
                {{ $editCategory ? '✏️ Ubah Kategori' : '✨ Tambah Kategori Baru' }}
            </h3>

            <form action="{{ $editCategory ? route('categories.update', $editCategory->id) : route('categories.store') }}" method="POST" class="space-y-4">
                @csrf
                @if($editCategory) @method('PUT') @endif

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Nama Kategori</label>
                    <input type="text" name="name" value="{{ old('name', $editCategory ? $editCategory->name : '') }}" required placeholder="Contoh: Elektronik, Bahan Baku" 
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Status Kategori</label>
                    <select name="status" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 bg-white font-medium">
                        <option value="Aktif" {{ old('status', $editCategory ? $editCategory->status : '') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Nonaktif" {{ old('status', $editCategory ? $editCategory->status : '') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <div class="flex gap-2 pt-2 justify-end">
                    @if($editCategory)
                        <a href="{{ route('categories.index') }}" class="px-4 py-2 border border-gray-200 text-gray-600 rounded-lg text-xs font-bold hover:bg-gray-50 transition bg-white">Batal</a>
                    @endif
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg text-xs font-bold hover:bg-indigo-700 shadow-sm transition">
                        {{ $editCategory ? 'Simpan Perubahan' : 'Simpan Kategori' }}
                    </button>
                </div>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white border border-gray-200/80 rounded-xl shadow-sm overflow-hidden flex flex-col justify-between">
            <div>
                <div class="p-4 border-b border-gray-100 bg-gray-50/50">
                    <form action="{{ route('categories.index') }}" method="GET" class="relative w-full sm:max-w-xs">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kategori..." 
                               class="w-full pl-9 pr-4 py-1.5 border border-gray-200 rounded-lg text-xs focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 text-gray-700">
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse whitespace-nowrap">
                        <thead>
                            <tr class="text-gray-500 text-[11px] font-bold uppercase tracking-wider border-b border-gray-100 bg-white">
                                <th class="px-5 py-3.5">Nama Kategori</th>
                                <th class="px-5 py-3.5">Slug URL</th>
                                <th class="px-5 py-3.5 text-center">Jumlah Produk</th>
                                <th class="px-5 py-3.5 text-center">Status</th>
                                <th class="px-5 py-3.5 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($categories as $category)
                            <tr class="hover:bg-gray-50/80 transition-colors text-xs text-gray-700">
                                <td class="px-5 py-3.5 font-bold text-gray-800">{{ $category->name }}</td>
                                <td class="px-5 py-3.5 font-mono text-gray-400 text-[11px]">{{ $category->slug }}</td>
                                <td class="px-5 py-3.5 text-center font-bold text-indigo-600 bg-indigo-50/30">{{ $category->products_count }} item</td>
                                <td class="px-5 py-3.5 text-center">
                                    @if($category->status == 'Aktif')
                                        <span class="bg-emerald-50 text-emerald-600 px-2.5 py-1 rounded-md text-[10px] font-bold border border-emerald-200/60">Aktif</span>
                                    @else
                                        <span class="bg-red-50 text-red-600 px-2.5 py-1 rounded-md text-[10px] font-bold border border-red-200/60">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-center">
                                    <div class="flex items-center justify-center gap-3">
                                        <a href="{{ route('categories.index', ['edit' => $category->id]) }}" class="text-gray-400 hover:text-indigo-600 transition" title="Edit">✏️</a>
                                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Hapus kategori ini secara permanen?');" class="inline">
                                            @csrf 
                                            @method('DELETE')
                                            <button type="submit" class="text-gray-400 hover:text-red-600 transition" title="Hapus">🗑️</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-xs text-gray-400 font-medium">Belum ada data kategori terdaftar.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</x-app-layout>