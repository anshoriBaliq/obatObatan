@extends('layouts.main')

@section('title', 'Keranjang Belanja - Apotek Sehat')

@section('content')

<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">
            <i class="fas fa-shopping-cart text-primary-600"></i> Keranjang Belanja
        </h1>
        <p class="text-gray-600">Review pesanan Anda sebelum checkout</p>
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

    @if($carts->count() > 0)
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2 space-y-4">
                @foreach($carts as $cart)
                    <div class="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition">
                        <div class="flex items-center space-x-6">
                            <!-- Image Placeholder -->
                            <div class="bg-gradient-to-br from-primary-100 to-primary-200 h-24 w-24 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-pills text-3xl text-primary-600"></i>
                            </div>

                            <!-- Details -->
                            <div class="flex-1 min-w-0">
                                <div class="flex items-start justify-between mb-2">
                                    <div>
                                        <h3 class="text-lg font-bold text-gray-800">{{ $cart->medicine->nama_obat }}</h3>
                                        <span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full mt-1">
                                            {{ $cart->medicine->jenis }}
                                        </span>
                                    </div>
                                    <!-- Remove Button -->
                                    <form action="{{ route('customer.cart.remove', $cart->id) }}" method="POST" onsubmit="return confirm('Hapus item ini dari keranjang?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500 hover:text-red-700 transition">
                                            <i class="fas fa-trash-alt text-xl"></i>
                                        </button>
                                    </form>
                                </div>

                                <!-- Price -->
                                <div class="mb-3">
                                    <span class="text-xl font-bold text-primary-600">
                                        Rp {{ number_format($cart->price, 0, ',', '.') }}
                                    </span>
                                    <span class="text-sm text-gray-500">/ item</span>
                                </div>

                                <!-- Quantity Update -->
                                <form action="{{ route('customer.cart.update', $cart->id) }}" method="POST" class="flex items-center space-x-3">
                                    @csrf
                                    @method('PATCH')
                                    <label class="text-sm font-medium text-gray-700">Jumlah:</label>
                                    <input type="number" name="quantity" value="{{ $cart->quantity }}" min="1" max="{{ $cart->medicine->stok }}"
                                           class="w-20 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent">
                                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition">
                                        <i class="fas fa-sync-alt mr-1"></i> Update
                                    </button>
                                    <span class="text-sm text-gray-500">
                                        Stok: {{ $cart->medicine->stok }}
                                    </span>
                                </form>

                                <!-- Subtotal -->
                                <div class="mt-3 pt-3 border-t border-gray-200">
                                    <span class="text-sm text-gray-600">Subtotal: </span>
                                    <span class="text-lg font-bold text-gray-800">
                                        Rp {{ number_format($cart->subtotal, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-file-invoice text-primary-600 mr-2"></i> Ringkasan Pesanan
                    </h3>

                    <div class="space-y-3 mb-6">
                        <div class="flex justify-between text-gray-600">
                            <span>Total Item:</span>
                            <span class="font-semibold">{{ $carts->sum('quantity') }} item</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal:</span>
                            <span class="font-semibold">Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="pt-3 border-t border-gray-200">
                            <div class="flex justify-between items-center">
                                <span class="text-lg font-bold text-gray-800">Total:</span>
                                <span class="text-2xl font-bold text-primary-600">
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('customer.checkout') }}" class="block w-full bg-primary-600 hover:bg-primary-700 text-white font-bold py-4 px-6 rounded-lg text-center transition transform hover:scale-105 shadow-lg">
                        <i class="fas fa-check-circle mr-2"></i> Lanjut ke Checkout
                    </a>

                    <a href="{{ route('customer.catalog') }}" class="block w-full mt-3 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-3 px-6 rounded-lg text-center transition">
                        <i class="fas fa-arrow-left mr-2"></i> Lanjut Belanja
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <div class="text-8xl mb-6 opacity-50">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-700 mb-2">Keranjang Belanja Kosong</h3>
            <p class="text-gray-500 mb-6">Belum ada produk di keranjang Anda</p>
            <a href="{{ route('customer.catalog') }}" class="inline-block bg-primary-600 hover:bg-primary-700 text-white font-bold py-3 px-6 rounded-lg transition transform hover:scale-105">
                <i class="fas fa-shopping-bag mr-2"></i> Mulai Belanja
            </a>
        </div>
    @endif
</div>

@endsection
