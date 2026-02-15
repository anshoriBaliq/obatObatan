@extends('layouts.main')

@section('title', 'Katalog Obat - Apotek Sehat')

@section('content')

<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">
            <i class="fas fa-shopping-cart text-primary-600"></i> Katalog Obat
        </h1>
        <p class="text-gray-600">Belanja obat berkualitas dengan mudah dan aman</p>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded mb-6 shadow-md" role="alert">
            <div class="flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded mb-6 shadow-md" role="alert">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Cart Button (Sticky) -->
    <a href="{{ route('customer.cart') }}" class="fixed bottom-8 right-8 bg-primary-600 hover:bg-primary-700 text-white rounded-full p-4 shadow-2xl z-50 transform transition hover:scale-110">
        <i class="fas fa-shopping-cart text-2xl"></i>
        @if($cartCount > 0)
            <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold rounded-full h-6 w-6 flex items-center justify-center">
                {{ $cartCount }}
            </span>
        @endif
    </a>

    <!-- Search & Filter -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <form method="GET" action="{{ route('customer.catalog') }}" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input
                    type="text"
                    name="search"
                    placeholder="🔍 Cari nama obat..."
                    value="{{ request('search') }}"
                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                >
            </div>
            <div>
                <select name="jenis" class="px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                    <option value="">Semua Jenis</option>
                    <option value="Tablet" {{ request('jenis') == 'Tablet' ? 'selected' : '' }}>Tablet</option>
                    <option value="Kapsul" {{ request('jenis') == 'Kapsul' ? 'selected' : '' }}>Kapsul</option>
                    <option value="Sirup" {{ request('jenis') == 'Sirup' ? 'selected' : '' }}>Sirup</option>
                    <option value="Salep" {{ request('jenis') == 'Salep' ? 'selected' : '' }}>Salep</option>
                    <option value="Injeksi" {{ request('jenis') == 'Injeksi' ? 'selected' : '' }}>Injeksi</option>
                    <option value="Drops" {{ request('jenis') == 'Drops' ? 'selected' : '' }}>Drops</option>
                    <option value="Lainnya" {{ request('jenis') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                </select>
            </div>
            <div class="flex gap-2">
                <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white font-bold py-3 px-6 rounded-lg transition">
                    <i class="fas fa-search mr-1"></i> Cari
                </button>
                <a href="{{ route('customer.catalog') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-3 px-6 rounded-lg transition">
                    <i class="fas fa-redo mr-1"></i> Reset
                </a>
            </div>
        </form>
    </div>

    <!-- Products Grid -->
    @if($medicines->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
            @foreach($medicines as $medicine)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition duration-300 transform hover:-translate-y-1">
                    <!-- Image Placeholder -->
                    <div class="bg-gradient-to-br from-primary-100 to-primary-200 h-48 flex items-center justify-center">
                        <i class="fas fa-pills text-6xl text-primary-600 opacity-50"></i>
                    </div>

                    <!-- Content -->
                    <div class="p-5">
                        <!-- Badge Jenis -->
                        <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full mb-2">
                            {{ $medicine->jenis }}
                        </span>

                        <!-- Nama Obat -->
                        <h3 class="text-lg font-bold text-gray-800 mb-2 line-clamp-2">{{ $medicine->nama_obat }}</h3>

                        <!-- Detail -->
                        @if($medicine->detail_obat)
                            <p class="text-sm text-gray-600 mb-3 line-clamp-2">{{ Str::limit($medicine->detail_obat, 80) }}</p>
                        @endif

                        <!-- Stock -->
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-sm text-gray-500">
                                <i class="fas fa-box mr-1"></i> Stok: <strong>{{ $medicine->stok }}</strong>
                            </span>
                        </div>

                        <!-- Price -->
                        <div class="mb-4">
                            <span class="text-2xl font-bold text-primary-600">
                                Rp {{ number_format($medicine->harga_jual, 0, ',', '.') }}
                            </span>
                        </div>

                        <!-- Add to Cart Form -->
                        <form action="{{ route('customer.cart.add', $medicine->id) }}" method="POST" class="space-y-3">
                            @csrf
                            <div class="flex items-center space-x-2">
                                <label class="text-sm font-medium text-gray-700">Jumlah:</label>
                                <input type="number" name="quantity" value="1" min="1" max="{{ $medicine->stok }}"
                                       class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                            </div>
                            <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-bold py-3 px-4 rounded-lg transition transform hover:scale-105 shadow-md">
                                <i class="fas fa-cart-plus mr-2"></i> Tambah ke Keranjang
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="flex justify-center">
            {{ $medicines->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <div class="text-8xl mb-6 opacity-50">
                <i class="fas fa-search"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-700 mb-2">Tidak Ada Obat Ditemukan</h3>
            <p class="text-gray-500 mb-4">Coba kata kunci pencarian yang berbeda</p>
            <a href="{{ route('customer.catalog') }}" class="inline-block bg-primary-600 hover:bg-primary-700 text-white font-bold py-3 px-6 rounded-lg transition">
                <i class="fas fa-redo mr-2"></i> Reset Pencarian
            </a>
        </div>
    @endif
</div>

@endsection
