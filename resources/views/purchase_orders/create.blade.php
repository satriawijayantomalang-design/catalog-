<x-app-layout>
    <x-slot name="header">Buat Purchase Order</x-slot>

    <div class="mb-6">
        <a href="{{ route('purchase-orders.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">← Kembali</a>
        <h2 class="text-2xl font-extrabold text-gray-800 mt-2">Form Purchase Order Baru</h2>
    </div>

    <form action="{{ route('purchase-orders.store') }}" method="POST" class="space-y-6">
        @csrf
        <div class="bg-white border border-gray-200/80 shadow-sm rounded-xl p-5 grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-xs font-bold text-gray-500 mb-2">No. PO</label>
                <input type="text" name="po_number" value="{{ $nextNumber }}" readonly class="w-full px-4 py-2.5 rounded-lg bg-gray-50 text-gray-500 font-mono text-xs font-bold border-gray-200">
            </div>
            <div>
                <label class="block text-xs font-bold text-gray-500 mb-2">Tanggal</label>
                <input type="date" name="date" value="{{ date('Y-m-d') }}" required class="w-full px-4 py-2.5 rounded-lg border-gray-200 text-xs">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-gray-500 mb-2">Supplier</label>
                <select name="supplier_id" required class="w-full px-4 py-2.5 rounded-lg border-gray-200 text-xs font-bold text-gray-700">
                    <option value="">-- Pilih Supplier --</option>
                    @foreach($suppliers as $sup)
                        <option value="{{ $sup->id }}">{{ $sup->company_name }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="bg-white border border-gray-200/80 shadow-sm rounded-xl p-5">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-sm font-bold text-gray-800">Daftar Barang Pesanan</h3>
                <button type="button" onclick="addItemRow()" class="bg-indigo-600 text-white text-xs font-bold px-3 py-2 rounded-lg hover:bg-indigo-700">+ Tambah Barang</button>
            </div>
            
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-gray-400 text-[10px] font-bold uppercase border-b border-gray-100">
                        <th class="p-3 w-5/12">Produk</th>
                        <th class="p-3 w-2/12 text-center">Kuantitas</th>
                        <th class="p-3 w-2/12 text-right">Harga (Rp)</th>
                        <th class="p-3 w-2/12 text-right">Subtotal (Rp)</th>
                        <th class="p-3 w-1/12 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="item-tbody" class="divide-y divide-gray-100"></tbody>
                <tfoot>
                    <tr class="border-t border-gray-200 bg-gray-50/50">
                        <td colspan="3" class="p-4 text-right font-extrabold text-sm text-gray-700">GRAND TOTAL:</td>
                        <td class="p-4 text-right font-black text-lg text-indigo-600">Rp <span id="grand-total-display">0</span></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="flex justify-end"><button type="submit" class="px-6 py-3 bg-indigo-600 text-white rounded-lg text-sm font-bold hover:bg-indigo-700">Simpan PO</button></div>
    </form>

    <script>
        let rowCount = 0;
        const products = @json($products);

        function addItemRow() {
            let options = '<option value="">-- Pilih Produk --</option>';
            products.forEach(p => { options += `<option value="${p.id}" data-price="${p.price}">${p.name}</option>`; });

            const tbody = document.getElementById('item-tbody');
            const tr = document.createElement('tr');
            tr.id = `row-${rowCount}`;
            tr.innerHTML = `
                <td class="p-3"><select name="items[${rowCount}][product_id]" onchange="setPrice(${rowCount}, this)" required class="w-full rounded-lg border-gray-200 text-xs">${options}</select></td>
                <td class="p-3"><input type="number" name="items[${rowCount}][quantity]" id="qty-${rowCount}" oninput="calc(${rowCount})" required min="1" value="1" class="w-full text-center border-gray-200 rounded-lg text-xs font-bold"></td>
                <td class="p-3"><input type="number" name="items[${rowCount}][unit_price]" id="price-${rowCount}" oninput="calc(${rowCount})" required min="0" class="w-full text-right border-gray-200 rounded-lg text-xs font-bold"></td>
                <td class="p-3"><input type="text" id="subtotal-${rowCount}" readonly value="0" class="w-full text-right bg-transparent border-none text-xs font-black text-gray-700"></td>
                <td class="p-3 text-center"><button type="button" onclick="document.getElementById('row-${rowCount}').remove(); calcAll();" class="text-sm">🗑️</button></td>
            `;
            tbody.appendChild(tr);
            rowCount++;
        }

        function setPrice(index, sel) {
            document.getElementById(`price-${index}`).value = sel.options[sel.selectedIndex].getAttribute('data-price') || 0;
            calc(index);
        }

        function calc(index) {
            const sub = (parseFloat(document.getElementById(`qty-${index}`).value) || 0) * (parseFloat(document.getElementById(`price-${index}`).value) || 0);
            document.getElementById(`subtotal-${index}`).value = new Intl.NumberFormat('id-ID').format(sub);
            calcAll();
        }

        function calcAll() {
            let total = 0;
            for(let i=0; i<rowCount; i++) {
                if(document.getElementById(`qty-${i}`)) total += (parseFloat(document.getElementById(`qty-${i}`).value)||0) * (parseFloat(document.getElementById(`price-${i}`).value)||0);
            }
            document.getElementById('grand-total-display').innerText = new Intl.NumberFormat('id-ID').format(total);
        }
        window.onload = addItemRow;
    </script>
</x-app-layout>