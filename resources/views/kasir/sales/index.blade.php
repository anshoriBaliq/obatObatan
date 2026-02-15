@extends('layouts.kasir')

@section('title', 'Riwayat Transaksi - Kasir')
@section('breadcrumb', 'Riwayat Transaksi')

@section('content')

<!-- Header -->
<div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">📋 Riwayat Transaksi</h1>
        <p class="text-gray-600 mt-1">Daftar transaksi penjualan hari ini</p>
    </div>
    <a href="{{ route('kasir.sales.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition transform hover:scale-105">
        ➕ Transaksi Baru
    </a>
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
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-semibold uppercase">Total Transaksi</p>
                <p class="text-3xl font-bold text-blue-600">{{ $sales->total() }}</p>
            </div>
            <div class="text-5xl opacity-50">🧾</div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-semibold uppercase">Total Penjualan</p>
                <p class="text-2xl font-bold text-green-600">Rp {{ number_format($sales->sum('total_bayar'), 0, ',', '.') }}</p>
            </div>
            <div class="text-5xl opacity-50">💰</div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-semibold uppercase">Hari Ini</p>
                <p class="text-3xl font-bold text-purple-600">{{ $sales->where('tgl_nota', today())->count() }}</p>
            </div>
            <div class="text-5xl opacity-50">📅</div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-semibold uppercase">Rata-rata</p>
                <p class="text-xl font-bold text-yellow-600">Rp {{ number_format($sales->avg('total_bayar'), 0, ',', '.') }}</p>
            </div>
            <div class="text-5xl opacity-50">📊</div>
        </div>
    </div>
</div>

<!-- Transactions Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gradient-to-r from-blue-500 to-blue-600 text-white">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">No. Nota</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Pelanggan</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Kasir</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Item</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Diskon</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Total Bayar</th>
                    <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($sales as $sale)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-mono font-semibold text-blue-600">{{ $sale->no_nota }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $sale->tgl_nota->format('d M Y') }}</div>
                        <div class="text-xs text-gray-500">{{ $sale->tgl_nota->format('H:i') }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-semibold text-gray-900">{{ $sale->customer->nama_pelanggan }}</div>
                        <div class="text-xs text-gray-500">{{ $sale->customer->alamat ?? '-' }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="flex-shrink-0 h-8 w-8 bg-blue-100 rounded-full flex items-center justify-center">
                                <span class="text-blue-600 font-bold text-sm">{{ substr($sale->user->name, 0, 1) }}</span>
                            </div>
                            <div class="ml-3">
                                <div class="text-sm font-medium text-gray-900">{{ $sale->user->name }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 inline-flex text-sm leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                            {{ $sale->saleDetails->count() }} item
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-red-600 font-semibold">
                            @if($sale->diskon > 0)
                                - Rp {{ number_format($sale->diskon, 0, ',', '.') }}
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-bold text-green-600">Rp {{ number_format($sale->total_bayar, 0, ',', '.') }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <div class="flex items-center justify-center space-x-2">
                            <a href="{{ route('kasir.sales.show', $sale->id) }}"
                               class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg transition transform hover:scale-105"
                               title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <form action="{{ route('kasir.sales.destroy', $sale->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('⚠️ Yakin ingin menghapus transaksi ini? Stok akan dikembalikan.')"
                                  class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded-lg transition transform hover:scale-105"
                                        title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <i class="fas fa-inbox text-6xl text-gray-300 mb-4"></i>
                            <p class="text-gray-500 text-lg font-semibold">Belum ada transaksi</p>
                            <p class="text-gray-400 text-sm mt-2">Klik tombol "Transaksi Baru" untuk memulai</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($sales->hasPages())
    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
        {{ $sales->links() }}
    </div>
    @endif
</div>

@endsection
