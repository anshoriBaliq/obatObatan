@extends('layouts.admin')

@section('title', 'Detail Penjualan - ' . $sale->no_nota)
@section('breadcrumb', 'Detail Penjualan')

@section('content')

<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">💰 Detail Transaksi Penjualan</h1>
        <p class="text-sm text-gray-600 mt-1">Informasi lengkap penjualan kepada customer</p>
        <a href="{{ route('admin.sales.index') }}" class="text-blue-600 hover:underline">
            ← Kembali ke Daftar Penjualan
        </a>
    </div>

    <!-- Main Info Card -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Left Column -->
            <div class="space-y-4">
                <div class="border-b pb-3">
                    <h3 class="text-sm font-semibold text-gray-600 mb-1">No. Nota</h3>
                    <p class="text-lg font-mono font-bold text-blue-600">{{ $sale->no_nota }}</p>
                </div>
                <div class="border-b pb-3">
                    <h3 class="text-sm font-semibold text-gray-600 mb-1">Tanggal Penjualan</h3>
                    <p class="text-lg font-semibold text-gray-800">{{ $sale->tgl_nota->format('d F Y') }}</p>
                </div>
                <div class="border-b pb-3">
                    <h3 class="text-sm font-semibold text-gray-600 mb-1">Customer</h3>
                    <p class="text-lg font-semibold text-gray-800">{{ $sale->customer->nama_pelanggan }}</p>
                    <p class="text-sm text-gray-500">{{ $sale->customer->alamat }}</p>
                    <p class="text-sm text-gray-500">📞 {{ $sale->customer->no_telp }}</p>
                    @if($sale->customer->user_id)
                        <div class="mt-2 inline-flex items-center px-2 py-1 bg-green-100 text-green-800 text-xs font-semibold rounded-full">
                            <i class="fas fa-user-check mr-1"></i>
                            Akun Terdaftar: {{ $sale->customer->user->email ?? '-' }}
                        </div>
                    @else
                        <div class="mt-2 inline-flex items-center px-2 py-1 bg-gray-100 text-gray-600 text-xs font-semibold rounded-full">
                            <i class="fas fa-user mr-1"></i>
                            Pelanggan Walk-in
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-4">
                <div class="border-b pb-3">
                    <h3 class="text-sm font-semibold text-gray-600 mb-1">Kasir</h3>
                    <p class="text-lg font-semibold text-gray-800">{{ $sale->user->name }}</p>
                    <p class="text-sm text-gray-500">{{ $sale->user->email }}</p>
                </div>
                <div class="border-b pb-3">
                    <h3 class="text-sm font-semibold text-gray-600 mb-1">Total Bayar</h3>
                    <p class="text-2xl font-bold text-green-600">Rp {{ number_format($sale->total_bayar, 0, ',', '.') }}</p>
                </div>
                <div class="border-b pb-3">
                    <h3 class="text-sm font-semibold text-gray-600 mb-1">Waktu Transaksi</h3>
                    <p class="text-sm text-gray-700">{{ $sale->created_at->format('d/m/Y H:i:s') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm">Total Item</p>
                    <p class="text-3xl font-bold">{{ $sale->saleDetails->count() }}</p>
                </div>
                <div class="text-blue-200 text-4xl">📦</div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm">Diskon</p>
                    <p class="text-3xl font-bold">Rp {{ number_format($sale->diskon, 0, ',', '.') }}</p>
                </div>
                <div class="text-purple-200 text-4xl">🎫</div>
            </div>
        </div>
    </div>

    <!-- Items Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-6">
        <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
            <h2 class="text-xl font-bold text-gray-800">Detail Barang</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Obat</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Satuan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($sale->saleDetails as $index => $detail)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $index + 1 }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            <div class="font-semibold">{{ $detail->medicine->nama_obat }}</div>
                            <div class="text-gray-500 text-xs">{{ $detail->medicine->kode_obat }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <span class="px-2 py-1 bg-blue-100 text-blue-800 rounded font-semibold">{{ $detail->jumlah }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            Rp {{ number_format($detail->harga_jual_per_satuan, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                            Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Total Summary -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex justify-end">
            <div class="w-full md:w-1/2 space-y-3">
                <div class="flex justify-between py-2 border-b">
                    <span class="text-gray-600">Subtotal:</span>
                    <span class="font-semibold">Rp {{ number_format($sale->saleDetails->sum('subtotal'), 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between py-2 border-b">
                    <span class="text-gray-600">Diskon:</span>
                    <span class="font-semibold text-red-600">- Rp {{ number_format($sale->diskon, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between py-3 border-t-2 border-gray-300">
                    <span class="text-lg font-bold text-gray-800">Total Bayar:</span>
                    <span class="text-lg font-bold text-green-600">
                        Rp {{ number_format($sale->total_bayar, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Button -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.sales.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
            ← Kembali
        </a>
        <button onclick="window.print()" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
            🖨️ Cetak Struk
        </button>
    </div>
</div>

@endsection
