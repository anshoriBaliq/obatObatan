@extends('layouts.kasir')

@section('title', 'Pesanan Online Pending - Kasir')
@section('breadcrumb', 'Pesanan Online Pending')

@section('content')

<!-- Header -->
<div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">🛒 Pesanan Online Pending</h1>
        <p class="text-gray-600 mt-1">Persetujuan pesanan dari customer yang butuh approval</p>
    </div>
    <div class="flex gap-3">
        <a href="{{ route('kasir.sales.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition transform hover:scale-105">
            📋 Semua Transaksi
        </a>
        <a href="{{ route('kasir.sales.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition transform hover:scale-105">
            ➕ Transaksi Baru
        </a>
    </div>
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

@if(session('error'))
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded mb-6 shadow-md" role="alert">
        <div class="flex items-center">
            <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
            </svg>
            <span>{{ session('error') }}</span>
        </div>
    </div>
@endif

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-semibold uppercase">Pending Orders</p>
                <p class="text-3xl font-bold text-yellow-600">{{ $sales->total() }}</p>
            </div>
            <div class="text-5xl opacity-50">⏳</div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-semibold uppercase">Total Value</p>
                <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($sales->sum('total_bayar'), 0, ',', '.') }}</p>
            </div>
            <div class="text-5xl opacity-50">💰</div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-semibold uppercase">Order Tertua</p>
                <p class="text-sm font-bold text-purple-600">{{ $sales->first() ? $sales->first()->created_at->diffForHumans() : '-' }}</p>
            </div>
            <div class="text-5xl opacity-50">📅</div>
        </div>
    </div>
</div>

@if($sales->isEmpty())
    <!-- Empty State -->
    <div class="bg-white rounded-lg shadow-md p-12 text-center">
        <div class="text-6xl mb-4">🎉</div>
        <h3 class="text-2xl font-bold text-gray-700 mb-2">Tidak Ada Pesanan Pending</h3>
        <p class="text-gray-500">Semua pesanan online sudah diproses</p>
    </div>
@else
    <!-- Pending Orders List -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-yellow-500 to-yellow-600 text-white">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">No. Nota</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Waktu Order</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Customer</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Akun</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Total Items</th>
                        <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Total</th>
                        <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($sales as $sale)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <span class="text-sm font-bold text-blue-600">{{ $sale->no_nota }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $sale->created_at->format('d M Y, H:i') }}</div>
                            <div class="text-xs text-gray-500">{{ $sale->created_at->diffForHumans() }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-semibold text-gray-900">{{ $sale->customer->nama_pelanggan }}</div>
                            <div class="text-xs text-gray-500">📞 {{ $sale->customer->no_telp }}</div>
                            <div class="text-xs text-gray-500">📍 {{ $sale->customer->alamat }}</div>
                        </td>
                        <td class="px-6 py-4">
                            @if($sale->customer->user_id)
                                <div class="inline-flex items-center px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">
                                    <i class="fas fa-user-check mr-1"></i>
                                    {{ $sale->customer->user->email ?? '-' }}
                                </div>
                            @else
                                <span class="text-xs text-gray-400">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                                {{ $sale->saleDetails->sum('jumlah') }} items
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-bold text-green-600">Rp {{ number_format($sale->total_bayar, 0, ',', '.') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div class="flex justify-center gap-2">
                                <!-- View Button -->
                                <a href="{{ route('kasir.sales.show', $sale->id) }}"
                                   class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition transform hover:scale-105"
                                   title="Lihat Detail">
                                    👁️ Detail
                                </a>

                                <!-- Approve Button -->
                                <form action="{{ route('kasir.sales.approve', $sale->id) }}" method="POST"
                                      onsubmit="return confirm('Setujui pesanan ini? Stok akan dikurangi.')">
                                    @csrf
                                    <button type="submit"
                                            class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded transition transform hover:scale-105"
                                            title="Setujui Pesanan">
                                        ✅ Setujui
                                    </button>
                                </form>

                                <!-- Reject Button -->
                                <button onclick="showRejectModal({{ $sale->id }}, '{{ $sale->no_nota }}')"
                                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded transition transform hover:scale-105"
                                        title="Tolak Pesanan">
                                    ❌ Tolak
                                </button>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $sales->links() }}
    </div>
@endif

<!-- Reject Modal -->
<div id="rejectModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-8 border w-96 shadow-lg rounded-lg bg-white">
        <div class="text-center">
            <div class="text-5xl mb-4">❌</div>
            <h3 class="text-2xl font-bold text-gray-900 mb-4">Tolak Pesanan</h3>
            <p class="text-gray-600 mb-2">Nomor Nota: <span id="rejectNoNota" class="font-bold"></span></p>

            <form id="rejectForm" method="POST" class="mt-4">
                @csrf
                <div class="mb-4">
                    <label class="block text-left text-sm font-bold text-gray-700 mb-2">
                        Alasan Penolakan <span class="text-red-500">*</span>
                    </label>
                    <textarea name="rejection_reason"
                              rows="4"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                              placeholder="Masukkan alasan penolakan..."
                              required></textarea>
                </div>

                <div class="flex gap-3">
                    <button type="button"
                            onclick="closeRejectModal()"
                            class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded-lg">
                        Batal
                    </button>
                    <button type="submit"
                            class="flex-1 bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg">
                        Tolak Pesanan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function showRejectModal(saleId, noNota) {
    document.getElementById('rejectModal').classList.remove('hidden');
    document.getElementById('rejectNoNota').textContent = noNota;
    document.getElementById('rejectForm').action = `/kasir/sales/${saleId}/reject`;
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.add('hidden');
    document.getElementById('rejectForm').reset();
}

// Close modal when clicking outside
document.getElementById('rejectModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeRejectModal();
    }
});
</script>

@endsection
