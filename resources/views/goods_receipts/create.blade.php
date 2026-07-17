<x-app-layout>
    <x-slot name="header">Terima Barang (Goods Receipt)</x-slot>

    <div class="mb-6">
        <a href="{{ route('goods-receipts.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">← Kembali ke Daftar Penerimaan</a>
        <h2 class="text-2xl font-extrabold text-gray-800 tracking-tight mt-2">Form Penerimaan Barang Baru</h2>
    </div>

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm font-bold">⚠️ {{ session('error') }}</div>
    @endif

    <form action="{{ route('goods-receipts.store') }}" method="POST" class="space-y-6">
        @csrf
        
        <div class="bg-white border border-gray-200/80 shadow-sm rounded-xl p-5">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2">No. Penerimaan</label>
                    <input type="text" name="receipt_number" value="{{ $nextNumber }}" readonly class="w-full px-4 py-2.5 rounded-lg border border-gray-200 bg-gray-50 text-gray-500 font-mono text-xs font-bold cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2">Tanggal Terima</label>
                    <input type="date" name="date" value="{{ date('Y-m-d') }}" required class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-indigo-600 mb-2">Pilih Dokumen PO</label>
                    <select name="purchase_order_id" id="po_selector" onchange="loadPOItems()" required class="w-full px-4 py-2.5 rounded-lg border-indigo-200 bg-indigo-50 text-xs font-bold text-indigo-700 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                        <option value="">-- Pilih Purchase Order --</option>
                        @foreach($purchaseOrders as $po)
                            <option value="{{ $po->id }}">{{ $po->po_number }} - {{ $po->supplier->company_name ?? 'Supplier' }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 mb-2">Gudang Penyimpanan</label>
                    <select name="warehouse_id" required class="w-full px-4 py-2.5 rounded-lg border-gray-200 text-xs font-bold text-gray-700 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                        <option value="">-- Pilih Gudang Tujuan --</option>
                        @foreach($warehouses as $wh)
                            <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-200/80 shadow-sm rounded-xl overflow-hidden p-5">
            <div class="mb-4 pb-2 border-b border-gray-100">
                <h3 class="text-sm font-bold text-gray-800">Detail Barang Masuk</h3>
                <p class="text-xs text-gray-500 mt-1">Daftar ini dimuat otomatis berdasarkan dokumen PO yang dipilih di atas.</p>
            </div>
            
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-gray-400 text-[10px] font-bold uppercase border-b border-gray-100">
                        <th class="p-3 w-6/12">Nama Produk / Barang</th>
                        <th class="p-3 w-3/12 text-center">Jml. Dipesan (PO)</th>
                        <th class="p-3 w-3/12 text-center">Jml. Fisik Diterima</th>
                    </tr>
                </thead>
                <tbody id="item-tbody" class="divide-y divide-gray-100">
                    <tr>
                        <td colspan="3" class="text-center py-8 text-gray-400 text-xs font-medium">Silakan pilih dokumen Purchase Order (PO) terlebih dahulu.</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('goods-receipts.index') }}" class="px-5 py-2.5 border border-gray-200 text-gray-600 rounded-lg text-xs font-bold bg-white hover:bg-gray-50">Batal</a>
            <button type="submit" class="px-6 py-2.5 bg-indigo-600 text-white rounded-lg text-xs font-bold hover:bg-indigo-700 shadow-sm transition">Terima & Tambah Stok</button>
        </div>
    </form>

    <script>
        // Data PO dilempar dari backend ke frontend JS
        const pendingPOs = @json($purchaseOrders);

        function loadPOItems() {
            const poId = document.getElementById('po_selector').value;
            const tbody = document.getElementById('item-tbody');
            
            // Kosongkan tabel
            tbody.innerHTML = '';

            if (!poId) {
                tbody.innerHTML = '<tr><td colspan="3" class="text-center py-8 text-gray-400 text-xs font-medium">Silakan pilih dokumen Purchase Order (PO) terlebih dahulu.</td></tr>';
                return;
            }

            // Cari PO yang cocok
            const selectedPO = pendingPOs.find(p => p.id == poId);
            
            if (selectedPO && selectedPO.items.length > 0) {
                selectedPO.items.forEach((item, index) => {
                    const productName = item.product ? item.product.name : 'Produk Tidak Ditemukan';
                    const orderedQty = item.quantity;

                    const tr = document.createElement('tr');
                    tr.className = "hover:bg-gray-50/50 transition-colors";
                    tr.innerHTML = `
                        <td class="p-3">
                            <input type="hidden" name="items[${index}][product_id]" value="${item.product_id}">
                            <div class="font-bold text-gray-800 text-xs">${productName}</div>
                            <div class="text-[10px] text-gray-400 font-mono mt-0.5">Sesuai PO</div>
                        </td>
                        <td class="p-3 text-center">
                            <span class="text-gray-500 font-bold text-xs bg-gray-100 px-3 py-1.5 rounded-lg border border-gray-200">${orderedQty}</span>
                        </td>
                        <td class="p-3 text-center">
                            <input type="number" name="items[${index}][quantity]" value="${orderedQty}" required min="0" class="w-24 text-center border-gray-200 rounded-lg text-xs font-black text-emerald-600 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 bg-emerald-50/30">
                        </td>
                    `;
                    tbody.appendChild(tr);
                });
            } else {
                tbody.innerHTML = '<tr><td colspan="3" class="text-center py-8 text-red-400 text-xs font-bold">PO ini tidak memiliki daftar barang!</td></tr>';
            }
        }
    </script>
</x-app-layout>