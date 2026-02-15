@extends('layouts.kasir')

@section('title', 'Data Pelanggan - Kasir')

@section('content')

<!-- Header -->
<div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">👥 Data Pelanggan</h1>
        <p class="text-gray-600 mt-1">Lihat informasi pelanggan dan riwayat transaksi</p>
    </div>
    <button onclick="showQuickAddModal()" class="bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition transform hover:scale-105">
        ➕ Tambah Pelanggan Cepat
    </button>
</div>

<!-- Alert Messages -->
@if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded mb-6 shadow-md" role="alert">
        <div class="flex items-center">
            <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    </div>
@endif

<!-- Search & Filter -->
<div class="bg-white rounded-lg shadow-md p-4 mb-6">
    <form method="GET" action="{{ route('kasir.customers.index') }}" class="flex flex-col md:flex-row gap-4">
        <div class="flex-1">
            <input
                type="text"
                name="search"
                placeholder="🔍 Cari kode, nama, telepon, atau kota..."
                value="{{ request('search') }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            >
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg">
                Cari
            </button>
            <a href="{{ route('kasir.customers.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded-lg">
                Reset
            </a>
        </div>
    </form>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-semibold uppercase">Total Pelanggan</p>
                <p class="text-3xl font-bold text-blue-600">{{ \App\Models\Customer::count() }}</p>
            </div>
            <div class="text-5xl opacity-50">👥</div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-semibold uppercase">Pelanggan Aktif</p>
                <p class="text-3xl font-bold text-green-600">{{ \App\Models\Customer::has('sales')->count() }}</p>
            </div>
            <div class="text-5xl opacity-50">✅</div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-semibold uppercase">Pelanggan Bulan Ini</p>
                <p class="text-3xl font-bold text-purple-600">{{ \App\Models\Customer::whereMonth('created_at', now()->month)->count() }}</p>
            </div>
            <div class="text-5xl opacity-50">📅</div>
        </div>
    </div>
</div>

<!-- Customers Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gradient-to-r from-blue-500 to-blue-600 text-white">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Kode</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Nama Pelanggan</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Kota</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">No. Telepon</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Total Transaksi</th>
                    <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($customers as $customer)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-mono font-semibold text-blue-600">{{ $customer->kode_pelanggan }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-semibold text-gray-900">{{ $customer->nama_pelanggan }}</div>
                        <div class="text-xs text-gray-500">{{ Str::limit($customer->alamat, 30) }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                            {{ $customer->kota }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">📞 {{ $customer->no_telp }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                            {{ $customer->sales_count }} transaksi
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <a href="{{ route('kasir.customers.show', $customer->id) }}"
                           class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition transform hover:scale-105"
                           title="Detail">
                            <i class="fas fa-eye"></i> Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <i class="fas fa-users text-6xl text-gray-300 mb-4"></i>
                            <p class="text-gray-500 text-lg font-semibold">Belum ada data pelanggan</p>
                            <p class="text-gray-400 text-sm mt-2">Klik tombol "Tambah Pelanggan Cepat" untuk memulai</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($customers->hasPages())
    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
        {{ $customers->links() }}
    </div>
    @endif
</div>

<!-- Quick Add Customer Modal -->
<div id="quickAddModal" class="hidden fixed inset-0 bg-gray-900 bg-opacity-50 z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-2xl max-w-lg w-full max-h-[90vh] overflow-y-auto">
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-green-500 to-green-600 text-white px-6 py-4 rounded-t-lg flex items-center justify-between">
            <h3 class="text-xl font-bold">➕ Tambah Pelanggan Baru</h3>
            <button onclick="hideQuickAddModal()" class="text-white hover:text-gray-200">
                <i class="fas fa-times text-2xl"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <form id="quickAddForm" class="p-6 space-y-4">
            @csrf

            <!-- Nama Pelanggan -->
            <div>
                <label for="quick_nama_pelanggan" class="block text-gray-700 text-sm font-bold mb-2">
                    👤 Nama Pelanggan <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       name="nama_pelanggan"
                       id="quick_nama_pelanggan"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                       placeholder="Contoh: John Doe"
                       required>
            </div>

            <!-- Alamat -->
            <div>
                <label for="quick_alamat" class="block text-gray-700 text-sm font-bold mb-2">
                    📍 Alamat <span class="text-red-500">*</span>
                </label>
                <textarea name="alamat"
                          id="quick_alamat"
                          rows="2"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                          placeholder="Contoh: Jl. Sudirman No. 123"
                          required></textarea>
            </div>

            <!-- Kota -->
            <div>
                <label for="quick_kota" class="block text-gray-700 text-sm font-bold mb-2">
                    🏙️ Kota <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       name="kota"
                       id="quick_kota"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-transparent"
                       placeholder="Contoh: Jakarta"
                       required>
            </div>

            <!-- No. Telepon -->
            <div>
                <label for="quick_no_telp" class="block text-gray-700 text-sm font-bold mb-2">
                    📞 No. Telepon <span class="text-red-500">*</span>
                </label>
                <input type="text"
                       name="no_telp"
                       id="quick_no_telp"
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
                        onclick="hideQuickAddModal()"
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

@endsection

@push('scripts')
<script>
function showQuickAddModal() {
    document.getElementById('quickAddModal').classList.remove('hidden');
}

function hideQuickAddModal() {
    document.getElementById('quickAddModal').classList.add('hidden');
    document.getElementById('quickAddForm').reset();
}

// Handle Quick Add Form Submit
document.getElementById('quickAddForm').addEventListener('submit', async function(e) {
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
            alert('✅ ' + result.message);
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

// Close modal on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        hideQuickAddModal();
    }
});
</script>
@endpush
