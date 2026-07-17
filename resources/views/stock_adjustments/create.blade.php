<x-app-layout>
    <x-slot name="header">Buat Penyesuaian Stok</x-slot>

    <div class="mb-6">
        <a href="{{ route('stock-adjustments.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-800">← Kembali ke Daftar</a>
        <h2 class="text-2xl font-extrabold text-gray-800 tracking-tight mt-2">Formulir Penyesuaian Baru</h2>
    </div>

    @if(session('error'))
        <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm font-bold">⚠️ {{ session('error') }}</div>
    @endif

    <form action="{{ route('stock-adjustments.store') }}" method="POST" class="space-y-6">
        @csrf
        
        <div class="bg-white border border-gray-200/80 shadow-sm rounded-xl p-5">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">No. Penyesuaian</label>
                    <input type="text" name="adjustment_number" value="{{ $nextNumber }}" readonly required class="w-full px-4 py-2.5 rounded-lg border border-gray-200 bg-gray-50 text-gray-500 font-mono text-xs font-bold cursor-not-allowed">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Tanggal Berkas</label>
                    <input type="date" name="date" value="{{ date('y-m-d') }}" required class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-xs">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Lokasi Gudang Asal</label>
                    <select name="warehouse_id" id="warehouse_id" onchange="warehouseChanged()" required class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-xs bg-white font-medium text-gray-700">
                        <option value="">-- Pilih Lokasi Gudang --</option>
                        @foreach($warehouses as $wh)
                            <option value="{{ $wh->id }}">{{ $wh->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Alasan Penyesuaian</label>
                    <select name="reason" required class="w-full px-4 py-2.5 rounded-lg border border-gray-200 text-xs bg-white font-medium text-gray-700">
                        <option value="Stock Opname Rutin">Stock Opname Rutin</option>
                        <option value="Barang Rusak / Kadaluarsa">Barang Rusak / Kadaluarsa</option>
                        <option value="Selisih Hitungan / Hilang">Selisih Hitungan / Hilang</option>
                        <option value="Lain-lain">Lain-lain</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-200/80 shadow-sm rounded-xl overflow-hidden p-5">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-sm font-bold text-gray-800">Detail Item / Produk</h3>
                <button type="button" onclick="addItemRow()" class="bg-indigo-600 text-white text-xs font-bold px-3 py-2 rounded-lg hover:bg-indigo-700 transition">+ Tambah Baris</button>
            </div>

            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-gray-400 text-[10px] font-bold uppercase tracking-wider border-b border-gray-100">
                        <th class="p-3 w-1/2">Nama Produk / Barang</th>
                        <th class="p-3 text-center">Stok Sistem</th>
                        <th class="p-3 text-center">Stok Fisik Asli</th>
                        <th class="p-3 text-center">Selisih</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="item-tbody" class="divide-y divide-gray-100">
                    </tbody>
            </table>
        </div>

        <div class="flex justify-end gap-3">
            <a href="{{ route('stock-adjustments.index') }}" class="px-5 py-2.5 border border-gray-200 text-gray-600 rounded-lg text-xs font-bold bg-white">Batal</a>
            <button type="submit" class="px-5 py-2.5 bg-indigo-600 text-white rounded-lg text-xs font-bold hover:bg-indigo-700 transition shadow-sm">Simpan & Eksekusi Kuantitas</button>
        </div>
    </form>

    <script>
        let rowCount = 0;
        // Parsing objek data produk dari database agar siap dibaca JavaScript
        const allProducts = @json($products);

        function warehouseChanged() {
            // Jika lokasi gudang diubah, kosongkan seluruh isi tabel baris barang sebelumnya agar tidak salah input
            document.getElementById('item-tbody').innerHTML = '';
        }

        function addItemRow() {
            const warehouseId = document.getElementById('warehouse_id').value;
            if (!warehouseId) {
                alert('Silakan pilih Lokasi Gudang Asal terlebih dahulu!');
                return;
            }

            // Filter produk hanya yang berada di gudang pilihan
            const filteredProducts = allProducts.filter(p => p.warehouse_id == warehouseId);

            if (filteredProducts.length === 0) {
                alert('Gudang ini tidak memiliki produk terdaftar!');
                return;
            }

            let options = '<option value="">-- Pilih Produk --</option>';
            filteredProducts.forEach(p => {
                options += `<option value="${p.id}">${p.name} (${p.sku})</option>`;
            });

            const tbody = document.getElementById('item-tbody');
            const tr = document.createElement('tr');
            tr.id = `row-${rowCount}`;
            tr.className = "hover:bg-gray-50/50 transition-colors";
            
            tr.innerHTML = `
                <td class="p-3">
                    <select name="items[${rowCount}][product_id]" onchange="productSelected(${rowCount}, this.value)" required class="w-full rounded-lg border-gray-200 text-xs bg-white focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 font-medium">
                        ${options}
                    </select>
                </td>
                <td class="p-3 text-center">
                    <input type="number" id="sys-stock-${rowCount}" readonly class="w-24 text-center bg-gray-50 border-gray-200 rounded-lg text-xs font-bold text-gray-400 cursor-not-allowed">
                    <span id="unit-label-${rowCount}" class="text-[10px] text-gray-400 ml-1"></span>
                </td>
                <td class="p-3 text-center">
                    <input type="number" name="items[${rowCount}][actual_stock]" id="act-stock-${rowCount}" oninput="calculateDifference(${rowCount})" required min="0" class="w-24 text-center border-gray-200 rounded-lg text-xs focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 font-bold text-gray-800">
                </td>
                <td class="p-3 text-center">
                    <input type="text" id="diff-${rowCount}" readonly value="0" class="w-24 text-center bg-gray-50 border-gray-200 rounded-lg text-xs font-black cursor-not-allowed">
                </td>
                <td class="p-3 text-center">
                    <button type="button" onclick="removeRow(${rowCount})" class="text-sm hover:scale-110 transition" title="Hapus Baris">🗑️</button>
                </td>
            `;
            tbody.appendChild(tr);
            rowCount++;
        }

        function productSelected(index, productId) {
            const sysInput = document.getElementById(`sys-stock-${index}`);
            const unitLabel = document.getElementById(`unit-label-${index}`);
            
            if (!productId) {
                sysInput.value = '';
                unitLabel.innerText = '';
                return;
            }

            const product = allProducts.find(p => p.id == productId);
            if (product) {
                sysInput.value = product.stock;
                unitLabel.innerText = product.unit ?? 'pcs';
                calculateDifference(index);
            }
        }

        function calculateDifference(index) {
            const sysStock = parseInt(document.getElementById(`sys-stock-${index}`).value) || 0;
            const actStock = parseInt(document.getElementById(`act-stock-${index}`).value) || 0;
            const diffInput = document.getElementById(`diff-${index}`);
            
            const difference = actStock - sysStock;
            diffInput.value = difference;

            // Warnai kotak input selisih berdasarkan nilainya agar interaktif
            if (difference < 0) {
                diffInput.className = "w-24 text-center bg-red-50 border-red-200 rounded-lg text-xs font-black text-red-600";
            } else if (difference > 0) {
                diffInput.className = "w-24 text-center bg-green-50 border-green-200 rounded-lg text-xs font-black text-green-600";
            } else {
                diffInput.className = "w-24 text-center bg-gray-50 border-gray-200 rounded-lg text-xs font-black text-gray-400";
            }
        }

        function removeRow(index) {
            document.getElementById(`row-${index}`).remove();
        }
    </script>
</x-app-layout>