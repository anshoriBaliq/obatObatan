@extends('layouts.kasir')

@section('title', 'Transaksi Penjualan - POS')
@section('breadcrumb', 'Point of Sales')

@section('content')

<div x-data="posSystem()" x-init="init()" class="h-full">

    <!-- Header -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 flex items-center">
                <i class="fas fa-cash-register text-primary-600 mr-3"></i>
                Point of Sales
            </h1>
            <p class="text-gray-600 mt-1">Transaksi Penjualan Obat</p>
        </div>
        <div class="flex items-center space-x-3">
            <div class="bg-white px-4 py-2 rounded-lg shadow-md border border-gray-200">
                <p class="text-xs text-gray-500">Kasir</p>
                <p class="font-bold text-gray-800">{{ auth()->user()->name }}</p>
            </div>
            <div class="bg-white px-4 py-2 rounded-lg shadow-md border border-gray-200">
                <p class="text-xs text-gray-500">Tanggal</p>
                <p class="font-bold text-gray-800" x-text="currentDate"></p>
            </div>
        </div>
    </div>

    <!-- Main Layout: 2 Columns -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 h-[calc(100vh-180px)]">

        <!-- LEFT COLUMN (70%) - Katalog Obat -->
        <div class="lg:col-span-2 flex flex-col">

            <!-- Search Bar -->
            <div class="bg-white rounded-xl shadow-lg p-4 mb-4">
                <div class="relative">
                    <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400 text-lg"></i>
                    <input
                        type="text"
                        x-model="searchQuery"
                        @input="filterMedicines()"
                        placeholder="🔍 Cari nama obat, kode, atau jenis..."
                        class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition text-lg"
                        autofocus
                    >
                    <button
                        x-show="searchQuery.length > 0"
                        @click="searchQuery = ''; filterMedicines();"
                        class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            </div>

            <!-- Medicines Grid (Scrollable) -->
            <div class="flex-1 overflow-y-auto bg-white rounded-xl shadow-lg p-4">
                <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">

                    <template x-for="medicine in filteredMedicines" :key="medicine.id">
                        <div
                            @click="addToCart(medicine)"
                            class="group relative bg-gradient-to-br from-white to-gray-50 rounded-xl shadow-md hover:shadow-2xl transition-all duration-300 cursor-pointer border-2 border-transparent hover:border-primary-500 transform hover:scale-105"
                            :class="medicine.stok == 0 ? 'opacity-50 cursor-not-allowed grayscale' : ''">

                            <!-- Stock Badge -->
                            <div class="absolute top-2 right-2 z-10">
                                <span
                                    x-show="medicine.stok > 0"
                                    class="px-2 py-1 text-xs font-bold rounded-full"
                                    :class="medicine.stok < 10 ? 'bg-yellow-100 text-yellow-800' : 'bg-green-100 text-green-800'">
                                    <i class="fas fa-boxes mr-1"></i>
                                    <span x-text="medicine.stok"></span>
                                </span>
                                <span
                                    x-show="medicine.stok == 0"
                                    class="px-2 py-1 text-xs font-bold bg-red-100 text-red-800 rounded-full">
                                    HABIS
                                </span>
                            </div>

                            <!-- Image Placeholder -->
                            <div class="bg-gradient-to-br from-primary-100 to-primary-200 p-6 rounded-t-xl flex items-center justify-center h-32">
                                <i class="fas fa-pills text-5xl text-primary-600 group-hover:scale-110 transition-transform"></i>
                            </div>

                            <!-- Medicine Info -->
                            <div class="p-4">
                                <p class="text-xs text-gray-500 font-mono mb-1" x-text="medicine.kode_obat"></p>
                                <h3 class="font-bold text-gray-800 text-sm mb-2 line-clamp-2 min-h-[2.5rem]" x-text="medicine.nama_obat"></h3>

                                <div class="flex items-center justify-between mb-2">
                                    <span class="text-xs bg-gray-100 text-gray-700 px-2 py-1 rounded font-semibold" x-text="medicine.jenis"></span>
                                    <span class="text-xs text-gray-500" x-text="medicine.satuan || 'PCS'"></span>
                                </div>

                                <div class="border-t border-gray-200 pt-3">
                                    <p class="text-2xl font-bold text-primary-600">
                                        Rp <span x-text="formatRupiah(medicine.harga_jual)"></span>
                                    </p>
                                </div>

                                <!-- Hover Effect -->
                                <div class="mt-3 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button
                                        :disabled="medicine.stok == 0"
                                        class="w-full bg-primary-500 hover:bg-primary-600 text-white py-2 rounded-lg font-semibold text-sm flex items-center justify-center disabled:bg-gray-300 disabled:cursor-not-allowed">
                                        <i class="fas fa-plus-circle mr-2"></i>
                                        <span x-text="medicine.stok == 0 ? 'Stok Habis' : 'Tambah'"></span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- Empty State -->
                    <div x-show="filteredMedicines.length === 0" class="col-span-full text-center py-16">
                        <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500 text-lg font-semibold">Obat tidak ditemukan</p>
                        <p class="text-gray-400 text-sm mt-2">Coba cari dengan kata kunci lain</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN (30%) - Keranjang / Struk -->
        <div class="lg:col-span-1 flex flex-col">
            <div class="bg-white rounded-xl shadow-2xl flex flex-col h-full overflow-hidden">

                <!-- Header Keranjang -->
                <div class="bg-gradient-to-r from-primary-500 to-primary-600 px-6 py-4 text-white">
                    <div class="flex items-center justify-between mb-2">
                        <h2 class="text-xl font-bold flex items-center">
                            <i class="fas fa-shopping-cart mr-2"></i>
                            Keranjang
                        </h2>
                        <button
                            x-show="cart.length > 0"
                            @click="clearCart()"
                            class="text-white hover:text-red-200 text-sm font-semibold">
                            <i class="fas fa-trash mr-1"></i>Hapus Semua
                        </button>
                    </div>
                    <p class="text-primary-100 text-sm">
                        <span x-text="cart.length"></span> item •
                        <span x-text="cart.reduce((sum, item) => sum + item.qty, 0)"></span> pcs •
                        Rp <span x-text="formatRupiah(subtotal)"></span>
                    </p>
                </div>

                <!-- Customer Selection -->
                <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
                    <div class="flex items-center justify-between mb-2">
                        <label class="block text-sm font-semibold text-gray-700">
                            <i class="fas fa-user text-primary-600 mr-1"></i>Pilih Pelanggan
                        </label>
                        <button type="button" onclick="showQuickAddCustomer()" class="text-xs bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-lg transition">
                            <i class="fas fa-plus"></i> Tambah Baru
                        </button>
                    </div>
                    <select
                        x-model="selectedCustomer"
                        class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition">
                        <option value="">-- Pilih Pelanggan --</option>
                        @foreach($customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->nama_pelanggan }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Cart Items (Scrollable) -->
                <div class="flex-1 overflow-y-auto px-6 py-4 space-y-3">

                    <!-- Empty Cart -->
                    <div x-show="cart.length === 0" class="flex flex-col items-center justify-center h-full text-center py-12">
                        <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
                        <p class="text-gray-500 font-semibold">Keranjang Kosong</p>
                        <p class="text-gray-400 text-sm mt-2">Pilih obat dari katalog untuk memulai transaksi</p>
                    </div>

                    <!-- Cart Items -->
                    <template x-for="(item, index) in cart" :key="index">
                        <div class="bg-gray-50 rounded-lg p-4 border-2 border-gray-200 hover:border-primary-300 transition">

                            <!-- Item Header -->
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex-1 pr-2">
                                    <h4 class="font-bold text-gray-800 text-sm leading-tight" x-text="item.nama_obat"></h4>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Rp <span x-text="formatRupiah(item.harga_jual)"></span> / <span x-text="item.satuan || 'PCS'"></span>
                                    </p>
                                </div>
                                <button
                                    @click="removeFromCart(index)"
                                    class="text-red-500 hover:text-red-700 hover:bg-red-50 w-8 h-8 rounded-lg flex items-center justify-center transition">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>

                            <!-- Quantity Controls -->
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2 bg-white rounded-lg border-2 border-gray-200">
                                    <button
                                        @click="decreaseQty(index)"
                                        type="button"
                                        class="w-9 h-9 flex items-center justify-center text-gray-600 hover:bg-gray-100 rounded-l-lg transition">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <div class="w-16 text-center font-bold text-gray-800 py-2" x-text="item.qty"></div>
                                    <button
                                        @click="increaseQty(index)"
                                        type="button"
                                        :disabled="item.qty >= item.stok"
                                        class="w-9 h-9 flex items-center justify-center text-gray-600 hover:bg-gray-100 rounded-r-lg transition disabled:opacity-50 disabled:cursor-not-allowed">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                <div class="text-right">
                                    <p class="text-xs text-gray-500">Subtotal</p>
                                    <p class="font-bold text-primary-600">
                                        Rp <span x-text="formatRupiah(item.subtotal)"></span>
                                    </p>
                                </div>
                            </div>

                            <!-- Stock Warning -->
                            <p x-show="item.qty >= item.stok" class="text-xs text-red-600 mt-2 flex items-center">
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                Stok maksimal: <span x-text="item.stok"></span>
                            </p>

                            <!-- Stock Info -->
                            <p class="text-xs text-gray-500 mt-2">
                                Stok tersedia: <span class="font-semibold" x-text="item.stok"></span>
                            </p>
                        </div>
                    </template>
                </div>

                <!-- Summary & Checkout -->
                <div class="border-t-4 border-gray-200 bg-gray-50 p-6 space-y-4">

                    <!-- Discount Input -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-percent text-primary-600 mr-1"></i>Diskon (Rp)
                        </label>
                        <input
                            type="number"
                            x-model.number="discount"
                            @input="calculateTotal()"
                            min="0"
                            :max="subtotal"
                            class="w-full px-4 py-2 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition">
                    </div>

                    <!-- Summary Details -->
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between text-gray-600">
                            <span>Total Item</span>
                            <span class="font-semibold"><span x-text="cart.length"></span> item (<span x-text="cart.reduce((sum, item) => sum + item.qty, 0)"></span> pcs)</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal</span>
                            <span class="font-semibold">Rp <span x-text="formatRupiah(subtotal)"></span></span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Diskon</span>
                            <span class="font-semibold text-red-600">- Rp <span x-text="formatRupiah(discount)"></span></span>
                        </div>
                        <div class="border-t-2 border-dashed border-gray-300 pt-2 flex justify-between items-center">
                            <span class="text-lg font-bold text-gray-800">TOTAL</span>
                            <span class="text-3xl font-bold text-primary-600">
                                Rp <span x-text="formatRupiah(total)"></span>
                            </span>
                        </div>
                    </div>

                    <!-- Checkout Button -->
                    <button
                        @click="processCheckout()"
                        type="button"
                        :disabled="cart.length === 0 || !selectedCustomer || loading"
                        class="w-full bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-bold py-4 rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 transform hover:scale-105 disabled:opacity-50 disabled:cursor-not-allowed disabled:transform-none text-lg flex items-center justify-center space-x-3">
                        <i class="fas fa-check-circle text-2xl"></i>
                        <span x-text="loading ? 'Memproses...' : 'PROSES BAYAR'"></span>
                    </button>

                    <button
                        @click="clearCart()"
                        type="button"
                        :disabled="cart.length === 0"
                        class="w-full bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-3 rounded-xl transition disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="fas fa-trash mr-2"></i>Kosongkan Keranjang
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div x-show="loading" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" style="display: none;">
        <div class="bg-white rounded-xl p-8 text-center">
            <i class="fas fa-spinner fa-spin text-6xl text-primary-600 mb-4"></i>
            <p class="text-xl font-bold text-gray-800">Memproses Transaksi...</p>
        </div>
    </div>

    <!-- Quick Add Customer Modal -->
    <div id="quickAddCustomerModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg shadow-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto">
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-4 rounded-t-lg flex items-center justify-between">
                <h3 class="text-xl font-bold">➕ Tambah Pelanggan Baru</h3>
                <button onclick="hideQuickAddCustomer()" class="text-white hover:text-gray-200">
                    <i class="fas fa-times text-2xl"></i>
                </button>
            </div>

            <!-- Modal Body -->
            <form id="quickAddCustomerForm" class="p-6 space-y-4">
                @csrf

                <!-- Nama Pelanggan -->
                <div>
                    <label for="qa_nama_pelanggan" class="block text-gray-700 text-sm font-bold mb-2">
                        👤 Nama Pelanggan <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="nama_pelanggan"
                           id="qa_nama_pelanggan"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                           placeholder="Contoh: John Doe"
                           required>
                </div>

                <!-- Alamat -->
                <div>
                    <label for="qa_alamat" class="block text-gray-700 text-sm font-bold mb-2">
                        📍 Alamat <span class="text-red-500">*</span>
                    </label>
                    <textarea name="alamat"
                              id="qa_alamat"
                              rows="2"
                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                              placeholder="Contoh: Jl. Sudirman No. 123"
                              required></textarea>
                </div>

                <!-- Kota -->
                <div>
                    <label for="qa_kota" class="block text-gray-700 text-sm font-bold mb-2">
                        🏙️ Kota <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="kota"
                           id="qa_kota"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                           placeholder="Contoh: Jakarta"
                           required>
                </div>

                <!-- No. Telepon -->
                <div>
                    <label for="qa_no_telp" class="block text-gray-700 text-sm font-bold mb-2">
                        📞 No. Telepon <span class="text-red-500">*</span>
                    </label>
                    <input type="text"
                           name="no_telp"
                           id="qa_no_telp"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                           placeholder="Contoh: 081234567890"
                           required>
                </div>

                <!-- Info -->
                <div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-3 rounded text-sm">
                    <i class="fas fa-info-circle"></i> Kode pelanggan akan di-generate otomatis
                </div>

                <!-- Buttons -->
                <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-200">
                    <button type="button"
                            onclick="hideQuickAddCustomer()"
                            class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded-lg">
                        Batal
                    </button>
                    <button type="submit"
                            class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-6 rounded-lg">
                        ✅ Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function posSystem() {
    return {
        medicines: @json($medicines),
        filteredMedicines: [],
        searchQuery: '',
        cart: [],
        selectedCustomer: '',
        discount: 0,
        subtotal: 0,
        total: 0,
        loading: false,
        currentDate: '',

        init() {
            this.filteredMedicines = this.medicines;
            this.currentDate = new Date().toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });
        },

        filterMedicines() {
            const query = this.searchQuery.toLowerCase();
            this.filteredMedicines = this.medicines.filter(medicine => {
                return medicine.nama_obat.toLowerCase().includes(query) ||
                       medicine.kode_obat.toLowerCase().includes(query) ||
                       (medicine.jenis && medicine.jenis.toLowerCase().includes(query));
            });
        },

        addToCart(medicine) {
            if (medicine.stok == 0) {
                alert('❌ Stok obat habis!');
                return;
            }

            const existingItem = this.cart.find(item => item.id === medicine.id);

            if (existingItem) {
                if (existingItem.qty < medicine.stok) {
                    existingItem.qty++;
                    existingItem.subtotal = existingItem.qty * existingItem.harga_jual;
                } else {
                    alert(`⚠️ Stok maksimal: ${medicine.stok}`);
                }
            } else {
                this.cart.push({
                    id: medicine.id,
                    kode_obat: medicine.kode_obat,
                    nama_obat: medicine.nama_obat,
                    harga_jual: medicine.harga_jual,
                    satuan: medicine.satuan || 'PCS',
                    stok: medicine.stok,
                    qty: 1,
                    subtotal: medicine.harga_jual
                });
            }

            this.calculateTotal();
        },

        removeFromCart(index) {
            this.cart.splice(index, 1);
            this.calculateTotal();
        },

        clearCart() {
            if (confirm('🗑️ Hapus semua item dari keranjang?')) {
                this.cart = [];
                this.calculateTotal();
            }
        },

        increaseQty(index) {
            if (this.cart[index].qty < this.cart[index].stok) {
                this.cart[index].qty++;
                this.updateSubtotal(index);
            } else {
                alert(`⚠️ Stok maksimal: ${this.cart[index].stok}`);
            }
        },

        decreaseQty(index) {
            if (this.cart[index].qty > 1) {
                this.cart[index].qty--;
                this.updateSubtotal(index);
            } else {
                if (confirm('🗑️ Hapus item ini dari keranjang?')) {
                    this.removeFromCart(index);
                }
            }
        },

        updateQty(index) {
            const item = this.cart[index];
            if (item.qty > item.stok) {
                item.qty = item.stok;
                alert(`⚠️ Stok maksimal: ${item.stok}`);
            }
            if (item.qty < 1) {
                item.qty = 1;
            }
            this.updateSubtotal(index);
        },

        updateSubtotal(index) {
            this.cart[index].subtotal = this.cart[index].qty * this.cart[index].harga_jual;
            this.calculateTotal();
        },

        calculateTotal() {
            this.subtotal = this.cart.reduce((sum, item) => sum + item.subtotal, 0);
            this.total = Math.max(0, this.subtotal - this.discount);
        },

        formatRupiah(amount) {
            return new Intl.NumberFormat('id-ID').format(amount);
        },

        async processCheckout() {
            if (this.cart.length === 0) {
                alert('❌ Keranjang masih kosong!');
                return;
            }

            if (!this.selectedCustomer) {
                alert('❌ Pilih pelanggan terlebih dahulu!');
                return;
            }

            // Validate stock again before checkout
            for (let item of this.cart) {
                if (item.qty > item.stok) {
                    alert(`❌ Qty ${item.nama_obat} melebihi stok (maksimal: ${item.stok})`);
                    return;
                }
            }

            if (!confirm(`✅ Proses transaksi dengan total Rp ${this.formatRupiah(this.total)}?`)) {
                return;
            }

            this.loading = true;

            const formData = {
                customer_id: this.selectedCustomer,
                tgl_nota: new Date().toISOString().split('T')[0],
                diskon: this.discount,
                total_bayar: this.total,
                items: this.cart.map(item => ({
                    medicine_id: item.id,
                    jumlah: item.qty,
                    harga_jual: item.harga_jual,
                    subtotal: item.subtotal
                }))
            };

            try {
                const response = await fetch('{{ route("kasir.sales.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });

                const result = await response.json();

                if (response.ok && result.success) {
                    alert('✅ Transaksi Berhasil!\n\nNo. Nota: ' + (result.no_nota || '-') + '\nTotal: Rp ' + this.formatRupiah(this.total));

                    // Reset form
                    this.cart = [];
                    this.selectedCustomer = '';
                    this.discount = 0;
                    this.calculateTotal();
                    this.loading = false;

                    // Redirect to sales index or show
                    if (result.sale_id) {
                        window.location.href = '{{ url("kasir/sales") }}/' + result.sale_id;
                    } else {
                        window.location.href = '{{ route("kasir.sales.index") }}';
                    }
                } else {
                    alert('❌ Error: ' + (result.message || 'Transaksi gagal'));
                    this.loading = false;
                }
            } catch (error) {
                console.error('Checkout error:', error);
                alert('❌ Terjadi kesalahan: ' + error.message);
                this.loading = false;
            }
        }
    }
}

// Quick Add Customer Functions
function showQuickAddCustomer() {
    document.getElementById('quickAddCustomerModal').classList.remove('hidden');
}

function hideQuickAddCustomer() {
    document.getElementById('quickAddCustomerModal').classList.add('hidden');
    document.getElementById('quickAddCustomerForm').reset();
}

// Handle Quick Add Customer Form Submit
document.addEventListener('DOMContentLoaded', function() {
    document.getElementById('quickAddCustomerForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';

        try {
            const response = await fetch('{{ route("kasir.customers.store") }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json',
                },
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                alert('✅ ' + result.message + '\nKode: ' + result.customer.kode_pelanggan);
                // Reload page to update customer list
                window.location.reload();
            } else {
                alert('❌ Gagal menambahkan pelanggan');
            }
        } catch (error) {
            alert('❌ Terjadi kesalahan: ' + error.message);
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '✅ Simpan';
        }
    });
});
</script>
@endpush

@endsection
