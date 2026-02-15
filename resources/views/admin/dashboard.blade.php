@extends('layouts.admin')

@section('title', 'Dashboard Admin - Apotek Sehat')
@section('breadcrumb', 'Dashboard')

@section('content')

<!-- Page Header -->
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800 mb-2">Dashboard Admin</h1>
    <p class="text-gray-600">Selamat datang kembali, <span class="font-semibold text-primary-600">{{ auth()->user()->name }}</span>!</p>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    <!-- Total Penjualan -->
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-blue-100 text-sm font-semibold mb-1">Total Penjualan</p>
                <h3 class="text-3xl font-bold">Rp {{ number_format($totalSales, 0, ',', '.') }}</h3>
                <p class="text-blue-100 text-xs mt-2">
                    <i class="fas fa-arrow-up mr-1"></i>+12% dari bulan lalu
                </p>
            </div>
            <div class="bg-white/20 backdrop-blur-sm w-16 h-16 rounded-full flex items-center justify-center">
                <i class="fas fa-chart-line text-4xl"></i>
            </div>
        </div>
    </div>

    <!-- Total Obat -->
    <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-green-100 text-sm font-semibold mb-1">Total Obat</p>
                <h3 class="text-3xl font-bold">{{ $totalMedicines }}</h3>
                <p class="text-green-100 text-xs mt-2">
                    <i class="fas fa-check-circle mr-1"></i>Jenis obat tersedia
                </p>
            </div>
            <div class="bg-white/20 backdrop-blur-sm w-16 h-16 rounded-full flex items-center justify-center">
                <i class="fas fa-pills text-4xl"></i>
            </div>
        </div>
    </div>

    <!-- Stok Menipis -->
    <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-red-100 text-sm font-semibold mb-1">Stok Menipis</p>
                <h3 class="text-3xl font-bold">{{ $lowStockCount }}</h3>
                <p class="text-red-100 text-xs mt-2">
                    <i class="fas fa-exclamation-triangle mr-1"></i>Perlu segera diisi
                </p>
            </div>
            <div class="bg-white/20 backdrop-blur-sm w-16 h-16 rounded-full flex items-center justify-center">
                <i class="fas fa-box-open text-4xl"></i>
            </div>
        </div>
    </div>

    <!-- Total User -->
    <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition duration-300">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-yellow-100 text-sm font-semibold mb-1">Total User</p>
                <h3 class="text-3xl font-bold">{{ $totalUsers }}</h3>
                <p class="text-yellow-100 text-xs mt-2">
                    <i class="fas fa-user-friends mr-1"></i>Pengguna terdaftar
                </p>
            </div>
            <div class="bg-white/20 backdrop-blur-sm w-16 h-16 rounded-full flex items-center justify-center">
                <i class="fas fa-users text-4xl"></i>
            </div>
        </div>
    </div>
</div>

<!-- Main Content Grid -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Stok Menipis Table -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4 flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-white flex items-center">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Stok Menipis
                    </h2>
                    <p class="text-red-100 text-sm mt-1">Obat yang perlu segera diisi ulang</p>
                </div>
                <a href="{{ route('admin.medicines.index', ['filter' => 'low_stock']) }}" class="bg-white text-red-600 px-4 py-2 rounded-lg text-sm font-semibold hover:bg-red-50 transition">
                    Lihat Semua
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Kode</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Nama Obat</th>
                            <th class="px-6 py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Stok</th>
                            <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Kategori</th>
                            <th class="px-6 py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($lowStockMedicines as $medicine)
                        <tr class="hover:bg-gray-50 transition {{ $loop->even ? 'bg-gray-50' : 'bg-white' }}">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-xs font-mono text-gray-600">{{ $medicine->kode_obat }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $medicine->nama_obat }}</div>
                            </td>
                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $medicine->stok == 0 ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    <i class="fas fa-{{ $medicine->stok == 0 ? 'times' : 'exclamation' }}-circle mr-1"></i>
                                    {{ $medicine->stok }} {{ $medicine->satuan }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-medium bg-gray-100 text-gray-700 rounded">
                                    {{ $medicine->kategori }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center">
                                @if($medicine->stok == 0)
                                    <span class="inline-flex items-center px-2 py-1 rounded text-xs font-bold bg-red-100 text-red-800">
                                        Habis
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2 py-1 rounded text-xs font-bold bg-yellow-100 text-yellow-800">
                                        Menipis
                                    </span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center">
                                <div class="flex flex-col items-center">
                                    <i class="fas fa-check-circle text-5xl text-green-500 mb-3"></i>
                                    <p class="text-gray-600 font-semibold">Semua stok aman!</p>
                                    <p class="text-gray-400 text-sm mt-1">Tidak ada obat dengan stok menipis</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent Activities & Quick Actions -->
    <div class="space-y-6">

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-bolt text-yellow-500 mr-2"></i>
                Quick Actions
            </h3>
            <div class="space-y-3">
                <a href="{{ route('admin.medicines.create') }}" class="flex items-center p-3 bg-primary-50 hover:bg-primary-100 rounded-lg transition group">
                    <div class="bg-primary-500 w-10 h-10 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition">
                        <i class="fas fa-plus text-white"></i>
                    </div>
                    <span class="text-sm font-semibold text-gray-700">Tambah Obat Baru</span>
                </a>

                <a href="{{ route('admin.purchases.create') }}" class="flex items-center p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition group">
                    <div class="bg-blue-500 w-10 h-10 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition">
                        <i class="fas fa-box text-white"></i>
                    </div>
                    <span class="text-sm font-semibold text-gray-700">Input Stok Masuk</span>
                </a>

                <a href="{{ route('admin.users.create') }}" class="flex items-center p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition group">
                    <div class="bg-purple-500 w-10 h-10 rounded-lg flex items-center justify-center mr-3 group-hover:scale-110 transition">
                        <i class="fas fa-user-plus text-white"></i>
                    </div>
                    <span class="text-sm font-semibold text-gray-700">Tambah User</span>
                </a>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-clock text-blue-500 mr-2"></i>
                Aktivitas Terbaru
            </h3>
            <div class="space-y-4">
                @foreach($recentActivities as $activity)
                <div class="flex items-start space-x-3">
                    <div class="bg-{{ $activity['color'] }}-100 w-8 h-8 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-{{ $activity['icon'] }} text-{{ $activity['color'] }}-600 text-xs"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm text-gray-700">{{ $activity['message'] }}</p>
                        <p class="text-xs text-gray-400 mt-1">{{ $activity['time'] }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@endsection