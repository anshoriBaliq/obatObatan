@extends('layouts.kasir')

@section('title', 'Cek Stok Obat - Kasir')
@section('breadcrumb', 'Cek Stok Obat')

@section('content')

<!-- Header -->
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">📦 Cek Stok Obat</h1>
    <p class="text-gray-600 mt-1">Pantau ketersediaan stok obat secara real-time</p>
</div>

<!-- Search & Filter -->
<div class="bg-white rounded-lg shadow-md p-4 mb-6">
    <form method="GET" action="{{ route('kasir.stock.check') }}" class="flex flex-col md:flex-row gap-4">
        <div class="flex-1">
            <input
                type="text"
                name="search"
                placeholder="🔍 Cari kode atau nama obat..."
                value="{{ request('search') }}"
                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            >
        </div>
        <div>
            <select
                name="status"
                class="w-full md:w-48 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="">Semua Status</option>
                <option value="available" {{ request('status') == 'available' ? 'selected' : '' }}>Stok Aman (≥ 10)</option>
                <option value="low" {{ request('status') == 'low' ? 'selected' : '' }}>Stok Menipis (< 10)</option>
                <option value="empty" {{ request('status') == 'empty' ? 'selected' : '' }}>Habis (0)</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg">
                Cari
            </button>
            <a href="{{ route('kasir.stock.check') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded-lg">
                Reset
            </a>
        </div>
    </form>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-semibold uppercase">Stok Aman</p>
                <p class="text-3xl font-bold text-green-600">{{ \App\Models\Medicine::where('stok', '>=', 10)->count() }}</p>
            </div>
            <div class="text-5xl opacity-50">✅</div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-semibold uppercase">Stok Menipis</p>
                <p class="text-3xl font-bold text-yellow-600">{{ \App\Models\Medicine::where('stok', '>', 0)->where('stok', '<', 10)->count() }}</p>
            </div>
            <div class="text-5xl opacity-50">⚠️</div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-semibold uppercase">Stok Habis</p>
                <p class="text-3xl font-bold text-red-600">{{ \App\Models\Medicine::where('stok', '=', 0)->count() }}</p>
            </div>
            <div class="text-5xl opacity-50">❌</div>
        </div>
    </div>
</div>

<!-- Medicines Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gradient-to-r from-blue-500 to-blue-600 text-white">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Kode</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Nama Obat</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Jenis</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Harga Jual</th>
                    <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider">Stok</th>
                    <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider">Status</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($medicines as $medicine)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-mono font-semibold text-blue-600">{{ $medicine->kode_obat }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-semibold text-gray-900">{{ $medicine->nama_obat }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                            {{ $medicine->jenis }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-bold text-green-600">Rp {{ number_format($medicine->harga_jual, 0, ',', '.') }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <span class="text-2xl font-bold {{ $medicine->stok == 0 ? 'text-red-600' : ($medicine->stok < 10 ? 'text-yellow-600' : 'text-green-600') }}">
                            {{ $medicine->stok }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        @if($medicine->stok == 0)
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-red-100 text-red-800">
                                ❌ HABIS
                            </span>
                        @elseif($medicine->stok < 10)
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-yellow-100 text-yellow-800">
                                ⚠️ MENIPIS
                            </span>
                        @else
                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-green-100 text-green-800">
                                ✅ AMAN
                            </span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-12 text-center">
                        <div class="flex flex-col items-center justify-center">
                            <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
                            <p class="text-gray-500 text-lg font-semibold">Obat tidak ditemukan</p>
                            <p class="text-gray-400 text-sm mt-2">Coba ubah filter atau kata kunci pencarian</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($medicines->hasPages())
    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
        {{ $medicines->links() }}
    </div>
    @endif
</div>

<!-- Info Box -->
<div class="mt-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
    <div class="flex items-center">
        <i class="fas fa-info-circle text-blue-500 text-2xl mr-3"></i>
        <div>
            <p class="text-sm text-blue-700 font-semibold">Informasi Stok</p>
            <p class="text-sm text-blue-600 mt-1">
                <strong>Stok Aman:</strong> ≥ 10 unit |
                <strong>Stok Menipis:</strong> 1-9 unit |
                <strong>Habis:</strong> 0 unit
            </p>
        </div>
    </div>
</div>

@endsection
