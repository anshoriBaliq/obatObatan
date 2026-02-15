@extends('layouts.kasir')

@section('title', 'Profil Saya - Kasir')
@section('breadcrumb', 'Profil Saya')

@section('content')

<!-- Header -->
<div class="mb-6">
    <h1 class="text-3xl font-bold text-gray-800">👤 Profil Saya</h1>
    <p class="text-gray-600 mt-1">Informasi akun dan statistik kinerja</p>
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

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Profile Card -->
    <div class="lg:col-span-1">
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-8 text-center">
                <div class="w-24 h-24 bg-white rounded-full mx-auto flex items-center justify-center mb-4">
                    <span class="text-4xl font-bold text-blue-600">{{ strtoupper(substr($user->name, 0, 1)) }}</span>
                </div>
                <h2 class="text-2xl font-bold text-white">{{ $user->name }}</h2>
                <p class="text-blue-100 mt-1">{{ ucfirst($user->role) }}</p>
            </div>

            <div class="p-6 space-y-4">
                <div class="flex items-center">
                    <i class="fas fa-envelope text-gray-400 w-6"></i>
                    <span class="text-gray-700 ml-3">{{ $user->email }}</span>
                </div>

                <div class="flex items-center">
                    <i class="fas fa-calendar text-gray-400 w-6"></i>
                    <span class="text-gray-700 ml-3">Bergabung {{ $user->created_at->format('d M Y') }}</span>
                </div>

                <div class="flex items-center">
                    <i class="fas fa-clock text-gray-400 w-6"></i>
                    <span class="text-gray-700 ml-3">{{ $user->created_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>

        <!-- Statistics Card -->
        <div class="bg-white rounded-lg shadow-md p-6 mt-6">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-chart-bar text-blue-600 mr-2"></i>
                Statistik Kinerja
            </h3>

            <div class="space-y-4">
                <div class="border-l-4 border-blue-500 pl-4">
                    <p class="text-sm text-gray-600">Total Transaksi</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $totalTransaksi }}</p>
                </div>

                <div class="border-l-4 border-green-500 pl-4">
                    <p class="text-sm text-gray-600">Total Pendapatan</p>
                    <p class="text-xl font-bold text-green-600">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                </div>

                <div class="border-l-4 border-purple-500 pl-4">
                    <p class="text-sm text-gray-600">Rata-rata per Transaksi</p>
                    <p class="text-lg font-bold text-purple-600">
                        Rp {{ $totalTransaksi > 0 ? number_format($totalPendapatan / $totalTransaksi, 0, ',', '.') : '0' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Account Information & Settings -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Account Information -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-user-circle text-blue-600 mr-2"></i>
                Informasi Akun
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                    <div class="bg-gray-50 px-4 py-3 rounded-lg border border-gray-200">
                        <p class="text-gray-900 font-medium">{{ $user->name }}</p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                    <div class="bg-gray-50 px-4 py-3 rounded-lg border border-gray-200">
                        <p class="text-gray-900 font-medium">{{ $user->email }}</p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Role</label>
                    <div class="bg-blue-50 px-4 py-3 rounded-lg border border-blue-200">
                        <p class="text-blue-900 font-bold">{{ strtoupper($user->role) }}</p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Status Akun</label>
                    <div class="bg-green-50 px-4 py-3 rounded-lg border border-green-200">
                        <p class="text-green-900 font-bold flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            AKTIF
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Activity Summary -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-history text-purple-600 mr-2"></i>
                Ringkasan Aktivitas
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-lg p-4 border border-blue-200">
                    <div class="text-center">
                        <i class="fas fa-shopping-cart text-3xl text-blue-600 mb-2"></i>
                        <p class="text-2xl font-bold text-blue-900">{{ $totalTransaksi }}</p>
                        <p class="text-sm text-blue-700 font-semibold">Transaksi Selesai</p>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-lg p-4 border border-green-200">
                    <div class="text-center">
                        <i class="fas fa-money-bill-wave text-3xl text-green-600 mb-2"></i>
                        <p class="text-lg font-bold text-green-900">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</p>
                        <p class="text-sm text-green-700 font-semibold">Total Penjualan</p>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-lg p-4 border border-purple-200">
                    <div class="text-center">
                        <i class="fas fa-star text-3xl text-purple-600 mb-2"></i>
                        <p class="text-2xl font-bold text-purple-900">
                            @if($totalTransaksi > 0)
                                {{ $totalTransaksi >= 100 ? 'Expert' : ($totalTransaksi >= 50 ? 'Advanced' : 'Beginner') }}
                            @else
                                Pemula
                            @endif
                        </p>
                        <p class="text-sm text-purple-700 font-semibold">Level Kasir</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                <i class="fas fa-bolt text-yellow-600 mr-2"></i>
                Aksi Cepat
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <a href="{{ route('kasir.sales.create') }}" class="bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition transform hover:scale-105 flex items-center justify-center">
                    <i class="fas fa-cash-register mr-2"></i>
                    Transaksi Baru
                </a>

                <a href="{{ route('kasir.sales.index') }}" class="bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition transform hover:scale-105 flex items-center justify-center">
                    <i class="fas fa-list mr-2"></i>
                    Riwayat Transaksi
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
