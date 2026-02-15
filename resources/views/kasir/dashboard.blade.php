@extends('layouts.kasir')

@section('title', 'Dashboard Kasir')
@section('breadcrumb', 'Dashboard')

@section('content')

<!-- Welcome Header -->
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">👋 Selamat Datang, {{ auth()->user()->name }}!</h1>
    <p class="text-gray-600 mt-1">Berikut adalah ringkasan aktivitas penjualan Anda</p>
</div>

<!-- Today's Statistics -->
<div class="mb-6">
    <h2 class="text-xl font-bold text-gray-800 mb-4">📊 Statistik Hari Ini</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm font-semibold uppercase">Transaksi Hari Ini</p>
                    <p class="text-4xl font-bold mt-2">{{ $totalTransaksiHariIni }}</p>
                </div>
                <div class="text-6xl opacity-50">🧾</div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm font-semibold uppercase">Pendapatan Hari Ini</p>
                    <p class="text-3xl font-bold mt-2">Rp {{ number_format($totalPendapatanHariIni, 0, ',', '.') }}</p>
                </div>
                <div class="text-6xl opacity-50">💰</div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-lg shadow-lg p-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm font-semibold uppercase">Item Terjual</p>
                    <p class="text-4xl font-bold mt-2">{{ $totalItemTerjual }}</p>
                </div>
                <div class="text-6xl opacity-50">📦</div>
            </div>
        </div>
    </div>
</div>

<!-- Monthly Statistics -->
<div class="mb-6">
    <h2 class="text-xl font-bold text-gray-800 mb-4">📅 Statistik Bulan Ini</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-indigo-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold uppercase">Total Transaksi</p>
                    <p class="text-3xl font-bold text-indigo-600 mt-2">{{ $totalTransaksiBulanIni }}</p>
                </div>
                <div class="text-5xl opacity-50">📈</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-emerald-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold uppercase">Total Pendapatan</p>
                    <p class="text-2xl font-bold text-emerald-600 mt-2">Rp {{ number_format($totalPendapatanBulanIni, 0, ',', '.') }}</p>
                </div>
                <div class="text-5xl opacity-50">💵</div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="mb-6">
    <h2 class="text-xl font-bold text-gray-800 mb-4">⚡ Aksi Cepat</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <a href="{{ route('kasir.sales.create') }}" class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-bold py-4 px-6 rounded-lg shadow-lg transition transform hover:scale-105 flex items-center justify-center space-x-3">
            <i class="fas fa-cash-register text-2xl"></i>
            <span class="text-lg">Transaksi Baru</span>
        </a>

        <a href="{{ route('kasir.sales.index') }}" class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-bold py-4 px-6 rounded-lg shadow-lg transition transform hover:scale-105 flex items-center justify-center space-x-3">
            <i class="fas fa-list text-2xl"></i>
            <span class="text-lg">Riwayat Transaksi</span>
        </a>

        
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Recent Transactions -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
            <h3 class="text-xl font-bold text-white flex items-center">
                <i class="fas fa-history mr-2"></i>
                Transaksi Terakhir
            </h3>
        </div>
        <div class="p-6">
            @forelse($recentSales as $sale)
            <div class="mb-4 pb-4 border-b border-gray-200 last:border-b-0">
                <div class="flex justify-between items-start mb-2">
                    <div>
                        <p class="font-mono font-semibold text-blue-600">{{ $sale->no_nota }}</p>
                        <p class="text-sm text-gray-600">{{ $sale->customer->nama_pelanggan }}</p>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-green-600">Rp {{ number_format($sale->total_bayar, 0, ',', '.') }}</p>
                        <p class="text-xs text-gray-500">{{ $sale->tgl_nota->diffForHumans() }}</p>
                    </div>
                </div>
                <div class="flex items-center text-xs text-gray-500">
                    <i class="fas fa-shopping-bag mr-1"></i>
                    <span>{{ $sale->saleDetails->count() }} item</span>
                </div>
            </div>
            @empty
            <div class="text-center py-8">
                <i class="fas fa-inbox text-4xl text-gray-300 mb-2"></i>
                <p class="text-gray-500">Belum ada transaksi</p>
            </div>
            @endforelse

            @if($recentSales->count() > 0)
            <a href="{{ route('kasir.sales.index') }}" class="block text-center text-blue-600 hover:text-blue-800 font-semibold mt-4">
                Lihat Semua →
            </a>
            @endif
        </div>
    </div>

    <!-- Top Selling & Low Stock -->
    <div class="space-y-6">
        <!-- Top Selling -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-purple-500 to-purple-600 px-6 py-4">
                <h3 class="text-xl font-bold text-white flex items-center">
                    <i class="fas fa-trophy mr-2"></i>
                    Obat Terlaris Bulan Ini
                </h3>
            </div>
            <div class="p-6">
                @forelse($topMedicines as $medicine)
                <div class="mb-4 pb-4 border-b border-gray-200 last:border-b-0">
                    <div class="flex justify-between items-center">
                        <div class="flex-1">
                            <p class="font-semibold text-gray-800">{{ $medicine->nama_obat }}</p>
                            <p class="text-xs text-gray-500">{{ $medicine->kode_obat }} • {{ $medicine->jenis }}</p>
                        </div>
                        <div class="text-right ml-4">
                            <p class="font-bold text-purple-600">{{ $medicine->total_terjual }}</p>
                            <p class="text-xs text-gray-500">Terjual</p>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-4">
                    <p class="text-gray-500 text-sm">Belum ada data penjualan</p>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Low Stock Alert -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 px-6 py-4">
                <h3 class="text-xl font-bold text-white flex items-center">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    Stok Menipis
                </h3>
            </div>
            <div class="p-6">
                @forelse($lowStockMedicines as $medicine)
                <div class="mb-4 pb-4 border-b border-gray-200 last:border-b-0">
                    <div class="flex justify-between items-center">
                        <div class="flex-1">
                            <p class="font-semibold text-gray-800">{{ $medicine->nama_obat }}</p>
                            <p class="text-xs text-gray-500">{{ $medicine->kode_obat }}</p>
                        </div>
                        <div class="text-right ml-4">
                            <span class="px-3 py-1 text-xs font-bold rounded-full {{ $medicine->stok == 0 ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800' }}">
                                Stok: {{ $medicine->stok }}
                            </span>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-4">
                    <i class="fas fa-check-circle text-3xl text-green-400 mb-2"></i>
                    <p class="text-gray-500 text-sm">Semua stok aman!</p>
                </div>
                @endforelse

                @if($lowStockMedicines->count() > 0)
                <a href="{{ route('kasir.stock.check') }}?status=low" class="block text-center text-yellow-600 hover:text-yellow-800 font-semibold mt-4">
                    Lihat Semua →
                </a>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
