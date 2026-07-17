<x-app-layout>
    <x-slot name="header">Buat Transfer Gudang</x-slot>

    <div class="mb-6">
        <a href="{{ route('warehouse-transfers.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">← Kembali</a>
        <h2 class="text-2xl font-extrabold text-gray-800 tracking-tight mt-2">Form Transfer Barang</h2>
    </div>

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm font-bold">⚠️ {{ session('error') }}</div>
    @endif

    <form action="{{ route('warehouse-transfers.store') }}" method="POST" class="space-y-6">
        @csrf
        <div class="bg-white border border-gray-200/80 shadow-sm rounded-xl p-5 grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-500 mb-2">No. Transfer</label>
                <input type="text" name="transfer_number" value="{{ $nextNumber }}" readonly class="w-full px-4 py-2.5 rounded-lg border border-gray-200 bg-gray-50 text-gray-500 font-mono text-xs font-bold">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 mb-2">Tanggal</label>
                <input type="date" name="date" value="{{ date('Y-m-d') }}" required class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-xs">
            </div>
            <div>
                <label class="block text-xs font-bold text-red-500 mb-2">Gudang Asal (Dari)</label>
                <select name="from_warehouse_id" id="from_warehouse" onchange="warehouseChanged()" required class="w-full px-4 py-2.5 rounded-lg border-red-200 bg-red-50 text-xs font-bold text-red-700 focus:border-red-500 focus:ring-1 focus:ring-red-500">
                    <option value="">-- Pilih Asal --</option>
                    @foreach($warehouses as $wh) <option value="{{ $wh->id }}">{{ $wh->name }}</option> @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-emerald-500 mb-2">Gudang Tujuan (Ke)</label>
                <select name="to_warehouse_id" id="to_warehouse" required class="w-full px-4 py-2.5 rounded-lg border-emerald-200 bg-emerald-50 text-xs font-bold text-emerald-700 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500">
                    <option value="">-- Pilih Tujuan --</option>
                    @foreach($warehouses as $wh) <option value="{{ $wh->id }}">{{ $wh->name }}</option> @endforeach
                </select>
            </div>
        </div>

        <div class="bg-white border border-gray-200/80 shadow-sm rounded-xl p-5">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-sm font-bold text-gray-800">Barang yang Ditransfer</h3>
                <button type="button" onclick="addItemRow()" class="bg-indigo-600 text-white text-xs font-bold px-3 py-2 rounded-lg hover:bg-indigo-700 transition">+ Tambah Barang</button>
            </div>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-gray-400 text-[10px] font-bold uppercase border-b border-gray-100">
                        <th class="p-3 w-1/2">Produk</th>
                        <th class="p-3 text-center">Stok Tersedia</th>
                        <th class="p-3 text-center">Jml. Transfer</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="item-tbody" class="divide-y divide-gray-100"></tbody>
            </table>
        </div>

        <div class="flex justify-end gap-3">
            <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white rounded-lg text-xs font-bold hover:bg-indigo-700 shadow-sm">Proses Transfer</button>
        </div>
    </form>

    <script>
        let rowCount = 0;
        const allProducts = @json($products);

        function warehouseChanged() {
            document.getElementById('item-tbody').innerHTML = '';
        }

        function addItemRow() {
            const fromWh = document.getElementById('from_warehouse').value;
            const toWh = document.getElementById('to_warehouse').value;
            
            if (!fromWh || !toWh) return alert('Pilih Gudang Asal dan Tujuan dahulu!');
            if (fromWh === toWh) return alert('Gudang Asal dan Tujuan tidak boleh sama!');

            const filteredProducts = allProducts.filter(p => p.warehouse_id == fromWh && p.stock > 0);
            if (filteredProducts.length === 0) return alert('Gudang asal kosong atau stok habis!');

            let options = '<option value="">-- Pilih Produk --</option>';
            filteredProducts.forEach(p => options += `<option value="${p.id}">${p.name} (Stok: ${p.stock})</option>`);

            const tbody = document.getElementById('item-tbody');
            const tr = document.createElement('tr');
            tr.id = `row-${rowCount}`;
            
            tr.innerHTML = `
                <td class="p-3"><select name="items[${rowCount}][product_id]" onchange="productSelected(${rowCount}, this.value)" required class="w-full rounded-lg border-gray-200 text-xs">${options}</select></td>
                <td class="p-3 text-center"><input type="number" id="avail-stock-${rowCount}" readonly class="w-24 text-center bg-gray-50 border-gray-200 rounded-lg text-xs font-bold text-gray-400"></td>
                <td class="p-3 text-center"><input type="number" name="items[${rowCount}][quantity]" id="qty-${rowCount}" required min="1" class="w-24 text-center border-gray-200 rounded-lg text-xs font-bold text-indigo-600"></td>
                <td class="p-3 text-center"><button type="button" onclick="document.getElementById('row-${rowCount}').remove()" class="text-sm">🗑️</button></td>
            `;
            tbody.appendChild(tr);
            rowCount++;
        }

        function productSelected(index, productId) {
            const product = allProducts.find(p => p.id == productId);
            if (product) {
                document.getElementById(`avail-stock-${index}`).value = product.stock;
                document.getElementById(`qty-${index}`).max = product.stock; // Batasi input max sejumlah stok tersedia
            }
        }
    </script>
</x-app-layout>