@extends('layouts.admin')

@section('title', 'Transaksi Pembelian - Admin')
@section('breadcrumb', 'Transaksi Pembelian')

@section('content')

<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">📦 Transaksi Pembelian Baru (Stok Masuk)</h1>
        <a href="{{ route('admin.purchases.index') }}" class="text-blue-600 hover:underline">
            ← Kembali ke Daftar Pembelian
        </a>
    </div>

    <!-- Alert Messages -->
    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <!-- Form -->
    <div class="bg-white rounded-lg shadow-md p-8">
        <form action="{{ route('admin.purchases.store') }}" method="POST" id="purchaseForm">
            @csrf

            <!-- Header Transaksi -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <!-- Tanggal Nota (Moved first for sequence generation) -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="tgl_nota">
                        Tanggal Nota <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="tgl_nota"
                        type="date"
                        name="tgl_nota"
                        value="{{ old('tgl_nota', date('Y-m-d')) }}"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        required
                        onchange="generateNoNota()"
                    >
                </div>

                <!-- No. Nota (Auto-generated) -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="no_nota">
                        No. Nota <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="no_nota"
                        type="text"
                        name="no_nota"
                        value="{{ old('no_nota') }}"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 bg-gray-100 leading-tight focus:outline-none focus:shadow-outline"
                        readonly
                        required
                    >
                    <p class="text-xs text-gray-500 mt-1">📝 Auto-generate berdasarkan tanggal & urutan</p>
                </div>

                <!-- Supplier -->
                <div class="md:col-span-2">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="supplier_id">
                        Supplier <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="supplier_id"
                        name="supplier_id"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        required
                    >
                        <option value="">Pilih Supplier</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->nama_supplier }} ({{ $supplier->kode_supplier }})
                            </option>
                        @endforeach
                    </select>
                    <p class="text-xs text-gray-500 mt-1">💼 Pilih supplier untuk transaksi ini</p>
                </div>
            </div>

            <!-- Items Section -->
            <div class="border-t border-gray-300 pt-6 mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-xl font-bold text-gray-800">Detail Barang</h3>
                    <button
                        type="button"
                        onclick="addItem()"
                        class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded"
                    >
                        Tambah Item
                    </button>
                </div>

                <div id="items-container" class="space-y-4"></div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-end space-x-4 mt-6 pt-6 border-t border-gray-300">
                <a href="{{ route('admin.purchases.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Batal
                </a>
                <button
                    type="submit"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
                >
                    Simpan Transaksi
                </button>
            </div>
        </form>
    </div>

</div>

@endsection

@push('scripts')
<script>
    let itemIndex = 0;
    const medicines = @json($medicines);

    // Generate No Nota based on date
    async function generateNoNota() {
        const date = document.getElementById('tgl_nota').value;
        if (!date) return;

        try {
            const response = await fetch(`/admin/purchases/get-next-number/${date}`);
            const data = await response.json();
            if (data.no_nota) {
                document.getElementById('no_nota').value = data.no_nota;
            }
        } catch (error) {
            console.error('Error generating no nota:', error);
        }
    }

    // Add first item on page load and generate no nota
    document.addEventListener('DOMContentLoaded', function() {
        generateNoNota();
        addItem();
    });

    function addItem() {
        const container = document.getElementById('items-container');
        const itemDiv = document.createElement('div');
        itemDiv.className = 'item-row bg-gray-50 p-4 rounded-lg border border-gray-200';

        let medicineOptions = '<option value="">Pilih Obat</option>';
        medicines.forEach(medicine => {
            medicineOptions += `<option value="${medicine.id}">${medicine.nama_obat} - Stok: ${medicine.stok}</option>`;
        });

        itemDiv.innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-6 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-gray-700 text-xs font-bold mb-1">Obat <span class="text-red-500">*</span></label>
                    <select name="items[${itemIndex}][medicine_id]" class="medicine-select shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 text-sm leading-tight focus:outline-none focus:shadow-outline" required>
                        ${medicineOptions}
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 text-xs font-bold mb-1">Jumlah <span class="text-red-500">*</span></label>
                    <input type="number" name="items[${itemIndex}][jumlah]" placeholder="0" min="1" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 text-sm leading-tight focus:outline-none focus:shadow-outline" required>
                </div>
                <div>
                    <label class="block text-gray-700 text-xs font-bold mb-1">Harga Beli <span class="text-red-500">*</span></label>
                    <input type="number" name="items[${itemIndex}][harga_beli_per_satuan]" placeholder="0" min="0" step="0.01" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 text-sm leading-tight focus:outline-none focus:shadow-outline" required>
                </div>
                <div>
                    <label class="block text-gray-700 text-xs font-bold mb-1">Diskon (Rp)</label>
                    <input type="number" name="items[${itemIndex}][diskon]" placeholder="0" min="0" step="0.01" value="0" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 text-sm leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div>
                    <label class="block text-gray-700 text-xs font-bold mb-1">Tgl Exp</label>
                    <input type="date" name="items[${itemIndex}][tgl_kadaluarsa]" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 text-sm leading-tight focus:outline-none focus:shadow-outline">
                </div>
                <div class="flex items-end">
                    <button type="button" onclick="removeItem(this)" class="w-full bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline text-sm">
                        🗑️
                    </button>
                </div>
            </div>
        `;

        container.appendChild(itemDiv);
        itemIndex++;
    }

    function removeItem(button) {
        const row = button.closest('.item-row');
        const container = document.getElementById('items-container');

        if (container.children.length > 1) {
            row.remove();
        } else {
            alert('Minimal harus ada 1 item!');
        }
    }
</script>
@endpush
