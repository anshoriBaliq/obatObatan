@extends('layouts.main')

@section('title', 'Checkout - Apotek Sehat')

@section('content')

<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">
            <i class="fas fa-credit-card text-primary-600"></i> Checkout
        </h1>
        <p class="text-gray-600">Lengkapi informasi pengiriman Anda</p>
    </div>

    <!-- Alert Messages -->
    @if(session('error'))
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded mb-6 shadow-md" role="alert">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <span>{{ session('error') }}</span>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded mb-6 shadow-md">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('customer.order.process') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Left: Form -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-shipping-fast text-primary-600 mr-2"></i> Informasi Pengiriman
                    </h3>

                    <div class="space-y-4">
                        <!-- Nama -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2" for="nama">
                                Nama Lengkap <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="nama"
                                type="text"
                                value="{{ auth()->user()->name }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100"
                                readonly
                            >
                        </div>

                        <!-- No Telp -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2" for="no_telp">
                                Nomor Telepon <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="no_telp"
                                type="text"
                                name="no_telp"
                                value="{{ old('no_telp') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                                placeholder="08xxxxxxxxxx"
                                required
                            >
                        </div>

                        <!-- Alamat -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2" for="alamat_pengiriman">
                                Alamat Lengkap <span class="text-red-500">*</span>
                            </label>
                            <textarea
                                id="alamat_pengiriman"
                                name="alamat_pengiriman"
                                rows="4"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                                placeholder="Masukkan alamat lengkap untuk pengiriman"
                                required
                            >{{ old('alamat_pengiriman') }}</textarea>
                        </div>

                        <!-- Kota -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2" for="kota">
                                Kota <span class="text-red-500">*</span>
                            </label>
                            <input
                                id="kota"
                                type="text"
                                name="kota"
                                value="{{ old('kota') }}"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                                placeholder="Nama kota"
                                required
                            >
                        </div>

                        <!-- Catatan -->
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2" for="catatan">
                                Catatan (Opsional)
                            </label>
                            <textarea
                                id="catatan"
                                name="catatan"
                                rows="3"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                                placeholder="Tambahkan catatan untuk pesanan Anda"
                            >{{ old('catatan') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Info -->
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                    <p class="text-sm text-blue-700">
                        <i class="fas fa-info-circle mr-1"></i>
                        <strong>Catatan:</strong> Pesanan Anda akan diproses oleh tim kami. Anda akan menerima konfirmasi melalui kontak yang terdaftar.
                    </p>
                </div>
            </div>

            <!-- Right: Order Summary -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                    <h3 class="text-xl font-bold text-gray-800 mb-4">
                        <i class="fas fa-file-invoice text-primary-600 mr-2"></i> Ringkasan Pesanan
                    </h3>

                    <!-- Cart Items -->
                    <div class="space-y-3 mb-6 max-h-64 overflow-y-auto">
                        @foreach($carts as $cart)
                            <div class="flex items-center justify-between text-sm">
                                <div class="flex-1 min-w-0 mr-2">
                                    <p class="font-semibold text-gray-800 truncate">{{ $cart->medicine->nama_obat }}</p>
                                    <p class="text-gray-500">{{ $cart->quantity }} x Rp {{ number_format($cart->price, 0, ',', '.') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold text-gray-800">Rp {{ number_format($cart->subtotal, 0, ',', '.') }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-gray-200 pt-4 space-y-3 mb-6">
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
                                <span class="text-lg font-bold text-gray-800">Total Bayar:</span>
                                <span class="text-2xl font-bold text-primary-600">
                                    Rp {{ number_format($total, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-bold py-4 px-6 rounded-lg transition transform hover:scale-105 shadow-lg">
                        <i class="fas fa-check-circle mr-2"></i> Buat Pesanan
                    </button>

                    <a href="{{ route('customer.cart') }}" class="block w-full mt-3 bg-gray-200 hover:bg-gray-300 text-gray-700 font-bold py-3 px-6 rounded-lg text-center transition">
                        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Keranjang
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection
