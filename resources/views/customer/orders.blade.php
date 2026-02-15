@extends('layouts.main')

@section('title', 'Riwayat Pesanan - Apotek Sehat')

@section('content')

<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">
            <i class="fas fa-history text-primary-600"></i> Riwayat Pesanan
        </h1>
        <p class="text-gray-600">Lihat semua pesanan yang pernah Anda buat</p>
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

    @if($sales->count() > 0)
        <div class="space-y-6">
            @foreach($sales as $sale)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                    <div class="bg-gradient-to-r from-primary-50 to-primary-100 p-6 border-b border-primary-200">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                            <div class="flex-1">
                                <div class="flex items-center gap-3 mb-2">
                                    <h3 class="text-xl font-bold text-gray-800">
                                        <i class="fas fa-receipt text-primary-600 mr-2"></i> {{ $sale->no_nota }}
                                    </h3>
                                    @if($sale->status === 'pending')
                                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-bold rounded-full">
                                            <i class="fas fa-clock mr-1"></i> Menunggu Persetujuan
                                        </span>
                                    @elseif($sale->status === 'approved')
                                        <span class="px-3 py-1 bg-green-100 text-green-800 text-xs font-bold rounded-full">
                                            <i class="fas fa-check-circle mr-1"></i> Disetujui
                                        </span>
                                    @elseif($sale->status === 'rejected')
                                        <span class="px-3 py-1 bg-red-100 text-red-800 text-xs font-bold rounded-full">
                                            <i class="fas fa-times-circle mr-1"></i> Ditolak
                                        </span>
                                    @elseif($sale->status === 'completed')
                                        <span class="px-3 py-1 bg-blue-100 text-blue-800 text-xs font-bold rounded-full">
                                            <i class="fas fa-check-double mr-1"></i> Selesai
                                        </span>
                                    @endif
                                </div>
                                <div class="flex flex-wrap gap-3 text-sm text-gray-600">
                                    <span>
                                        <i class="fas fa-calendar mr-1"></i>
                                        {{ $sale->tgl_nota->format('d M Y, H:i') }}
                                    </span>
                                    <span>
                                        <i class="fas fa-box mr-1"></i>
                                        {{ $sale->saleDetails->count() }} item
                                    </span>
                                </div>
                                @if($sale->status === 'rejected' && $sale->rejection_reason)
                                    <div class="mt-2 p-2 bg-red-50 border-l-4 border-red-400 rounded">
                                        <p class="text-sm text-red-800">
                                            <i class="fas fa-info-circle mr-1"></i>
                                            <strong>Alasan:</strong> {{ $sale->rejection_reason }}
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="p-6">
                        <!-- Items Preview -->
                        <div class="mb-4">
                            <h4 class="text-sm font-semibold text-gray-700 mb-3">Item Pesanan:</h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                @foreach($sale->saleDetails->take(4) as $detail)
                                    <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
                                        <div class="bg-primary-100 p-2 rounded">
                                            <i class="fas fa-pills text-primary-600"></i>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-semibold text-gray-800 truncate">{{ $detail->medicine->nama_obat }}</p>
                                            <p class="text-xs text-gray-500">{{ $detail->jumlah }} x Rp {{ number_format($detail->harga_satuan, 0, ',', '.') }}</p>
                                        </div>
                                        <div class="text-right">
                                            <p class="text-sm font-bold text-gray-800">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            @if($sale->saleDetails->count() > 4)
                                <p class="text-sm text-gray-500 mt-2">
                                    <i class="fas fa-ellipsis-h mr-1"></i> +{{ $sale->saleDetails->count() - 4 }} item lainnya
                                </p>
                            @endif
                        </div>

                        <!-- Total & Action -->
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pt-4 border-t border-gray-200">
                            <div>
                                <span class="text-sm text-gray-600">Total Pembayaran</span>
                                <p class="text-2xl font-bold text-primary-600">Rp {{ number_format($sale->total_bayar, 0, ',', '.') }}</p>
                            </div>
                            <a href="{{ route('customer.order.detail', $sale->id) }}" class="inline-block bg-primary-600 hover:bg-primary-700 text-white font-bold py-3 px-6 rounded-lg transition transform hover:scale-105">
                                <i class="fas fa-eye mr-2"></i> Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            {{ $sales->links() }}
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <div class="text-8xl mb-6 opacity-50">
                <i class="fas fa-inbox"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-700 mb-2">Belum Ada Pesanan</h3>
            <p class="text-gray-500 mb-6">Anda belum pernah membuat pesanan</p>
            <a href="{{ route('customer.catalog') }}" class="inline-block bg-primary-600 hover:bg-primary-700 text-white font-bold py-3 px-6 rounded-lg transition transform hover:scale-105">
                <i class="fas fa-shopping-bag mr-2"></i> Mulai Belanja
            </a>
        </div>
    @endif
</div>

@endsection
