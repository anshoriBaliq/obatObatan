@extends('layouts.kasir')

@section('title', 'Detail Transaksi - ' . $sale->no_nota)
@section('breadcrumb', 'Detail Transaksi')

@section('content')

<!-- Header -->
<div class="mb-6">
    <div class="flex items-center justify-between mb-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">🧾 Detail Transaksi</h1>
            <p class="text-gray-600 mt-1">{{ $sale->no_nota }}</p>
        </div>
        <div class="flex space-x-3">
            <a href="{{ route('kasir.sales.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded-lg transition">
                ← Kembali
            </a>
            <button onclick="window.print()" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition">
                <i class="fas fa-print mr-2"></i>Cetak Struk
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded mb-4 shadow-md" role="alert">
            <div class="flex items-center">
                <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        </div>
    @endif
</div>

<!-- Receipt Card -->
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-2xl overflow-hidden print:shadow-none">

        <!-- Header Struk -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 text-white px-8 py-6 print:bg-white print:text-black print:border-b-2 print:border-black">
            <div class="text-center">
                <h2 class="text-3xl font-bold mb-2">APOTEK OBAT-OBATAN</h2>
                <p class="text-blue-100 print:text-gray-600">Jl. Kesehatan No. 123, Kota Sehat</p>
                <p class="text-blue-100 print:text-gray-600">Telp: (021) 12345678</p>
            </div>
        </div>

        <!-- Info Transaksi -->
        <div class="px-8 py-6 border-b-2 border-gray-200 print:border-dashed">
            <div class="grid grid-cols-2 gap-6">
                <div>
                    <p class="text-sm text-gray-500 font-semibold uppercase mb-1">No. Nota</p>
                    <p class="text-lg font-mono font-bold text-gray-900">{{ $sale->no_nota }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500 font-semibold uppercase mb-1">Tanggal</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $sale->tgl_nota->format('d F Y') }}</p>
                    <p class="text-sm text-gray-600">{{ $sale->created_at->format('H:i:s') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 font-semibold uppercase mb-1">Pelanggan</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $sale->customer->nama_pelanggan }}</p>
                    @if($sale->customer->alamat)
                        <p class="text-sm text-gray-600">{{ $sale->customer->alamat }}</p>
                    @endif
                    @if($sale->customer->no_telp)
                        <p class="text-sm text-gray-600">📞 {{ $sale->customer->no_telp }}</p>
                    @endif
                    @if($sale->customer->user_id)
                        <div class="mt-2 inline-flex items-center px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">
                            <i class="fas fa-user-check mr-1"></i>
                            Akun: {{ $sale->customer->user->email ?? '-' }}
                        </div>
                    @else
                        <span class="mt-2 inline-flex items-center px-2 py-1 bg-gray-100 text-gray-600 text-xs font-semibold rounded-full">
                            <i class="fas fa-store mr-1"></i>
                            Walk-in
                        </span>
                    @endif
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500 font-semibold uppercase mb-1">Kasir</p>
                    <p class="text-lg font-semibold text-gray-900">{{ $sale->user->name }}</p>
                </div>
            </div>
        </div>

        <!-- Detail Items -->
        <div class="px-8 py-6">
            <h3 class="text-xl font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-list text-blue-600 mr-2"></i>
                Detail Pembelian
            </h3>

            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="border-b-2 border-gray-300">
                            <th class="text-left py-3 px-2 text-sm font-bold text-gray-700 uppercase">Nama Obat</th>
                            <th class="text-center py-3 px-2 text-sm font-bold text-gray-700 uppercase">Qty</th>
                            <th class="text-right py-3 px-2 text-sm font-bold text-gray-700 uppercase">Harga Satuan</th>
                            <th class="text-right py-3 px-2 text-sm font-bold text-gray-700 uppercase">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($sale->saleDetails as $detail)
                        <tr class="hover:bg-gray-50">
                            <td class="py-4 px-2">
                                <div class="font-semibold text-gray-900">{{ $detail->medicine->nama_obat }}</div>
                                <div class="text-sm text-gray-500">{{ $detail->medicine->kode_obat }}</div>
                                @if($detail->medicine->jenis)
                                    <span class="inline-block mt-1 px-2 py-1 text-xs font-semibold rounded bg-blue-100 text-blue-800">
                                        {{ $detail->medicine->jenis }}
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-2 text-center">
                                <span class="inline-flex items-center justify-center px-3 py-1 text-sm font-bold bg-gray-100 rounded-full">
                                    {{ $detail->jumlah }}
                                </span>
                            </td>
                            <td class="py-4 px-2 text-right text-gray-900">
                                Rp {{ number_format($detail->harga_jual_per_satuan, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-2 text-right font-semibold text-gray-900">
                                Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Summary -->
        <div class="px-8 py-6 bg-gray-50 border-t-2 border-gray-200 print:border-dashed">
            <div class="max-w-md ml-auto space-y-3">
                <!-- Subtotal -->
                <div class="flex justify-between items-center text-lg">
                    <span class="text-gray-700 font-semibold">Subtotal</span>
                    <span class="font-bold text-gray-900">
                        Rp {{ number_format($sale->saleDetails->sum('subtotal'), 0, ',', '.') }}
                    </span>
                </div>

                <!-- Diskon -->
                @if($sale->diskon > 0)
                <div class="flex justify-between items-center text-lg">
                    <span class="text-gray-700 font-semibold">Diskon</span>
                    <span class="font-bold text-red-600">
                        - Rp {{ number_format($sale->diskon, 0, ',', '.') }}
                    </span>
                </div>
                @endif

                <!-- Total -->
                <div class="flex justify-between items-center pt-4 border-t-2 border-dashed border-gray-300">
                    <span class="text-2xl font-bold text-gray-800">TOTAL BAYAR</span>
                    <span class="text-3xl font-bold text-green-600">
                        Rp {{ number_format($sale->total_bayar, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Additional Info (Print Only) -->
        <div class="hidden print:block px-8 py-4 border-t border-gray-200">
            <div class="text-center text-sm text-gray-600">
                <p class="mb-2">Terima kasih atas kunjungan Anda!</p>
                <p>Semoga lekas sembuh 🙏</p>
                <p class="mt-4 text-xs">Struk ini dicetak pada {{ now()->format('d F Y H:i:s') }}</p>
            </div>
        </div>

        <!-- Profit Analysis (Not Printed) -->
        <div class="px-8 py-6 bg-blue-50 border-t-2 border-blue-200 print:hidden">
            <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                <i class="fas fa-chart-line text-green-600 mr-2"></i>
                Analisis Keuntungan
            </h3>

            @php
                $totalHargaBeli = $sale->saleDetails->sum(function($detail) {
                    return $detail->harga_beli_per_satuan * $detail->jumlah;
                });
                $totalHargaJual = $sale->saleDetails->sum('subtotal');
                $keuntunganKotor = $totalHargaJual - $totalHargaBeli;
                $keuntunganBersih = $sale->total_bayar - $totalHargaBeli;
                $marginPersen = $totalHargaBeli > 0 ? ($keuntunganBersih / $totalHargaBeli) * 100 : 0;
            @endphp

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-lg p-4 shadow">
                    <p class="text-sm text-gray-600 mb-1">Total HPP (Harga Beli)</p>
                    <p class="text-xl font-bold text-gray-900">Rp {{ number_format($totalHargaBeli, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-lg p-4 shadow">
                    <p class="text-sm text-gray-600 mb-1">Keuntungan Kotor</p>
                    <p class="text-xl font-bold text-green-600">Rp {{ number_format($keuntunganKotor, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-lg p-4 shadow">
                    <p class="text-sm text-gray-600 mb-1">Keuntungan Bersih</p>
                    <p class="text-xl font-bold text-blue-600">Rp {{ number_format($keuntunganBersih, 0, ',', '.') }}</p>
                </div>
                <div class="bg-white rounded-lg p-4 shadow">
                    <p class="text-sm text-gray-600 mb-1">Margin Keuntungan</p>
                    <p class="text-xl font-bold text-purple-600">{{ number_format($marginPersen, 1) }}%</p>
                </div>
            </div>

            <div class="mt-4 p-3 bg-white rounded border-l-4 border-green-500">
                <p class="text-sm text-gray-700">
                    <span class="font-semibold">💡 Info:</span>
                    Keuntungan kotor = Harga jual - HPP |
                    Keuntungan bersih = Total bayar (setelah diskon) - HPP
                </p>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    @media print {
        body * {
            visibility: hidden;
        }
        .print\:shadow-none,
        .print\:shadow-none * {
            visibility: visible;
        }
        .print\:shadow-none {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
        }
        @page {
            margin: 1cm;
        }
    }
</style>
@endpush

@endsection
