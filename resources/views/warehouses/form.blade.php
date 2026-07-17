<x-app-layout>
    <x-slot name="header">
        {{ $warehouse->exists ? 'Ubah Data Gudang' : 'Tambah Gudang Baru' }}
    </x-slot>

    <div class="max-w-2xl bg-white border border-gray-200/80 shadow-sm rounded-xl overflow-hidden p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-6">
            {{ $warehouse->exists ? 'Formulir Pembaruan Gudang' : 'Formulir Pendaftaran Gudang' }}
        </h3>
        
        <form action="{{ $warehouse->exists ? route('warehouses.update', $warehouse->id) : route('warehouses.store') }}" method="POST" class="space-y-5">
            @csrf
            
            @if($warehouse->exists)
                @method('PUT')
            @endif
            
            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Nama Gudang</label>
                <input type="text" name="name" value="{{ old('name', $warehouse->name) }}" required placeholder="Contoh: Gudang Utama" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Lokasi / Kota</label>
                <input type="text" name="location" value="{{ old('location', $warehouse->location) }}" required placeholder="Contoh: Jakarta" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
            </div>
            
             <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Nama Manager</label>
                <input type="text" name="manager" value="{{ old('manager', $warehouse->manager) }}" required placeholder="Contoh: Budi Santoso" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Status Operasional</label>
                <select name="status" class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 bg-white">
                    <option value="Aktif" {{ old('status', $warehouse->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="Siap Digunakan" {{ old('status', $warehouse->status) == 'Siap Digunakan' ? 'selected' : '' }}>Siap Digunakan</option>
                    <option value="Nonaktif" {{ old('status', $warehouse->status) == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <div class="flex gap-3 pt-4 border-t border-gray-100 justify-end">
                <a href="{{ route('warehouses.index') }}" class="px-5 py-2.5 border border-gray-200 text-gray-600 rounded-lg text-sm font-bold bg-white hover:bg-gray-50 transition">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white rounded-lg text-sm font-bold hover:bg-indigo-700 shadow-sm transition">
                    {{ $warehouse->exists ? 'Perbarui Gudang' : 'Simpan Gudang' }}
                </button>
            </div>
        </form>
    </div>
</x-app-layout>