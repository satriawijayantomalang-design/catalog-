<x-app-layout>
    <x-slot name="header">{{ $supplier->exists ? 'Ubah Supplier' : 'Tambah Supplier Baru' }}</x-slot>

    <div class="max-w-3xl bg-white border border-gray-200/80 shadow-sm rounded-xl p-6">
        <h3 class="text-xl font-bold text-gray-800 mb-6">{{ $supplier->exists ? 'Pembaruan Data Supplier' : 'Form Pendaftaran Supplier' }}</h3>
        
        <form action="{{ $supplier->exists ? route('suppliers.update', $supplier->id) : route('suppliers.store') }}" method="POST" class="space-y-4">
            @csrf
            @if($supplier->exists) @method('PUT') @endif
            
            <div class="grid grid-cols-2 gap-4">
               <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Kode Supplier</label>
                    <input type="text" name="code" value="{{ old('code', $supplier->code) }}" required placeholder="Contoh: SUP-001" 
                           class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 {{ $supplier->exists ? 'bg-gray-100 text-gray-500 cursor-not-allowed' : '' }}" 
                           {{ $supplier->exists ? 'readonly' : '' }}>
                    
                    @if($supplier->exists)
                        <p class="text-[10px] text-red-500 mt-1.5 font-medium">*Kode supplier permanen dan tidak dapat diubah.</p>
                    @endif
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2">Nama Perusahaan</label>
                    <input type="text" name="company_name" value="{{ old('company_name', $supplier->company_name) }}" required class="w-full rounded-lg border-gray-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2">Kontak Person (PIC)</label>
                    <input type="text" name="contact_person" value="{{ old('contact_person', $supplier->contact_person) }}" required class="w-full rounded-lg border-gray-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2">Telepon / WhatsApp</label>
                    <input type="text" name="phone" value="{{ old('phone', $supplier->phone) }}" required class="w-full rounded-lg border-gray-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email', $supplier->email) }}" required class="w-full rounded-lg border-gray-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2">Kota</label>
                    <input type="text" name="city" value="{{ old('city', $supplier->city) }}" required class="w-full rounded-lg border-gray-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2">Term of Payment (Hari)</label>
                    <input type="number" name="terms" value="{{ old('terms', $supplier->terms) }}" required class="w-full rounded-lg border-gray-200 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2">Status</label>
                    <select name="status" class="w-full rounded-lg border-gray-200 text-sm">
                        <option value="Aktif" {{ old('status', $supplier->status) == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Nonaktif" {{ old('status', $supplier->status) == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="flex gap-3 pt-4 border-t border-gray-100 justify-end mt-4">
                <a href="{{ route('suppliers.index') }}" class="px-5 py-2.5 border border-gray-200 text-gray-600 rounded-lg text-sm font-bold bg-white">Batal</a>
                <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white rounded-lg text-sm font-bold">{{ $supplier->exists ? 'Perbarui Data' : 'Simpan Supplier' }}</button>
            </div>
        </form>
    </div>
</x-app-layout>