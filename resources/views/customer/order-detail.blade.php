@extends('layouts.main')

@section('title', 'Detail Pesanan - Apotek Sehat')

@section('content')

<div class="container mx-auto px-4 py-8">
    <!-- Back Button -->
    <a href="{{ route('customer.orders') }}" class="inline-flex items-center text-primary-600 hover:text-primary-700 font-semibold mb-6 transition">
        <i class="fas fa-arrow-left mr-2"></i> Kembali ke Riwayat Pesanan
    </a>

    <!-- Header -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-6">
        <div>
            <div class="flex items-center gap-3 mb-2">
                <h1 class="text-3xl font-bold text-gray-800">
                    <i class="fas fa-receipt text-primary-600 mr-2"></i> Detail Pesanan
                </h1>
                @if($sale->status === 'pending')
                    <span class="px-4 py-2 bg-yellow-100 text-yellow-800 text-sm font-bold rounded-full">
                        <i class="fas fa-clock mr-1"></i> Menunggu Persetujuan
                    </span>
                @elseif($sale->status === 'approved')
                    <span class="px-4 py-2 bg-green-100 text-green-800 text-sm font-bold rounded-full">
                        <i class="fas fa-check-circle mr-1"></i> Disetujui
                    </span>
                @elseif($sale->status === 'rejected')
                    <span class="px-4 py-2 bg-red-100 text-red-800 text-sm font-bold rounded-full">
                        <i class="fas fa-times-circle mr-1"></i> Ditolak
                    </span>
                @elseif($sale->status === 'completed')
                    <span class="px-4 py-2 bg-blue-100 text-blue-800 text-sm font-bold rounded-full">
                        <i class="fas fa-check-double mr-1"></i> Selesai
                    </span>
                @endif
            </div>
            <p class="text-lg text-gray-600">{{ $sale->no_nota }}</p>

            @if($sale->status === 'pending')
                <div class="mt-4 p-4 bg-yellow-50 border-l-4 border-yellow-400 rounded">
                    <p class="text-sm text-yellow-800">
                        <i class="fas fa-info-circle mr-1"></i>
                        Pesanan Anda sedang menunggu persetujuan dari kasir. Kami akan memproses segera.
                    </p>
                </div>
            @elseif($sale->status === 'rejected' && $sale->rejection_reason)
                <div class="mt-4 p-4 bg-red-50 border-l-4 border-red-400 rounded">
                    <p class="text-sm text-red-800">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        <strong>Pesanan ditolak:</strong> {{ $sale->rejection_reason }}
                    </p>
                </div>
            @elseif($sale->status === 'approved')
                <div class="mt-4 p-4 bg-green-50 border-l-4 border-green-400 rounded">
                    <p class="text-sm text-green-800">
                        <i class="fas fa-check-circle mr-1"></i>
                        Pesanan Anda telah disetujui dan sedang diproses. Terima kasih!
                    </p>
                </div>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Left: Order Details -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Order Items -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-box text-primary-600 mr-2"></i> Item Pesanan
                </h3>

                <div class="space-y-4">
                    @foreach($sale->saleDetails as $detail)
                        <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                            <div class="bg-gradient-to-br from-primary-100 to-primary-200 h-16 w-16 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-pills text-2xl text-primary-600"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="font-bold text-gray-800">{{ $detail->medicine->nama_obat }}</h4>
                                <p class="text-sm text-gray-500">{{ $detail->medicine->jenis }}</p>
                                <div class="flex items-center space-x-3 mt-2">
                                    <span class="text-sm text-gray-600">
                                        Jumlah: <strong>{{ $detail->jumlah }}</strong>
                                    </span>
                                    <span class="text-sm text-gray-400">×</span>
                                    <span class="text-sm text-gray-600">
                                        Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                            <div class="text-right">
                                <p class="text-lg font-bold text-primary-600">
                                    Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Total -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="flex justify-between items-center">
                        <span class="text-xl font-bold text-gray-800">Total Pembayaran:</span>
                        <span class="text-3xl font-bold text-primary-600">
                            Rp {{ number_format($sale->total_bayar, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Customer Info -->
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-user text-primary-600 mr-2"></i> Informasi Pelanggan
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Nama:</p>
                        <p class="font-semibold text-gray-800">{{ $sale->customer->nama_pelanggan }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Kode Pelanggan:</p>
                        <p class="font-mono font-semibold text-gray-800">{{ $sale->customer->kode_pelanggan }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">No. Telepon:</p>
                        <p class="font-semibold text-gray-800">{{ $sale->customer->no_telp }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Kota:</p>
                        <p class="font-semibold text-gray-800">{{ $sale->customer->kota }}</p>
                    </div>
                    <div class="md:col-span-2">
                        <p class="text-sm text-gray-600 mb-1">Alamat:</p>
                        <p class="font-semibold text-gray-800">{{ $sale->customer->alamat }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Order Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6 sticky top-24">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-info-circle text-primary-600 mr-2"></i> Informasi Pesanan
                </h3>

                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-600 mb-1">Nomor Nota:</p>
                        <p class="font-mono font-bold text-gray-800">{{ $sale->no_nota }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600 mb-1">Tanggal Pesanan:</p>
                        <p class="font-semibold text-gray-800">
                            {{ $sale->tgl_nota->format('d F Y') }}
                        </p>
                        <p class="text-sm text-gray-500">{{ $sale->tgl_nota->format('H:i') }} WIB</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-600 mb-1">Total Item:</p>
                        <p class="font-bold text-gray-800 text-lg">{{ $sale->saleDetails->sum('jumlah') }} item</p>
                    </div>

                    <div class="pt-4 border-t border-gray-200">
                        <p class="text-sm text-gray-600 mb-1">Total Pembayaran:</p>
                        <p class="text-2xl font-bold text-primary-600">
                            Rp {{ number_format($sale->total_bayar, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <div class="mt-6 p-4 bg-blue-50 border-l-4 border-blue-500 rounded">
                    <p class="text-sm text-blue-700">
                        <i class="fas fa-info-circle mr-1"></i>
                        Pesanan Anda telah diterima dan akan segera diproses. Terima kasih telah berbelanja!
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
