@extends('layouts.admin')

@section('title', 'Detail Pembelian - ' . $purchase->no_nota)
@section('breadcrumb', 'Detail Pembelian')

@section('content')

<div class="max-w-6xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">📄 Detail Transaksi Pembelian</h1>
        <p class="text-sm text-gray-600 mt-1">Informasi lengkap pembelian obat dari supplier</p>
        <a href="{{ route('admin.purchases.index') }}" class="text-blue-600 hover:underline">
            ← Kembali ke Daftar Pembelian
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Main Info Card -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Left Column -->
            <div class="space-y-4">
                <div class="border-b pb-3">
                    <h3 class="text-sm font-semibold text-gray-600 mb-1">No. Nota</h3>
                    <p class="text-lg font-mono font-bold text-blue-600">{{ $purchase->no_nota }}</p>
                </div>
                <div class="border-b pb-3">
                    <h3 class="text-sm font-semibold text-gray-600 mb-1">Tanggal Pembelian</h3>
                    <p class="text-lg font-semibold text-gray-800">{{ $purchase->tgl_nota->format('d F Y') }}</p>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-4">
                <div class="border-b pb-3">
                    <h3 class="text-sm font-semibold text-gray-600 mb-1">Supplier</h3>
                    <p class="text-lg font-semibold text-gray-800">{{ $purchase->supplier->nama_supplier }}</p>
                    {{-- <p class="text-sm text-gray-500">{{ $purchase->supplier->kode_supplier }}</p> --}}
                </div>
                <div class="border-b pb-3">
                    <h3 class="text-sm font-semibold text-gray-600 mb-1">Diinput Oleh</h3>
                    <p class="text-lg font-semibold text-gray-800">{{ $purchase->user->name }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-blue-100 text-sm">Total Item</p>
                    <p class="text-3xl font-bold">{{ $purchase->purchaseDetails->count() }}</p>
                </div>
                <div class="text-blue-200 text-4xl">📦</div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-green-100 text-sm">Subtotal</p>
                    <p class="text-2xl font-bold">Rp {{ number_format($purchase->purchaseDetails->sum('total_harga'), 0, ',', '.') }}</p>
                </div>
                <div class="text-green-200 text-4xl">💰</div>
            </div>
        </div>

        <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-100 text-sm">Diskon</p>
                    <p class="text-2xl font-bold">Rp {{ number_format($purchase->diskon, 0, ',', '.') }}</p>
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Harga</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tgl Kadaluarsa</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($purchase->purchaseDetails as $index => $detail)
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
                            Rp {{ number_format($detail->harga_beli_per_satuan, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                            Rp {{ number_format($detail->total_harga, 0, ',', '.') }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            @if($detail->tgl_kadaluarsa)
                                <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs">
                                    {{ $detail->tgl_kadaluarsa->format('d/m/Y') }}
                                </span>
                            @else
                                <span class="text-gray-400">-</span>
                            @endif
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
                    <span class="font-semibold">Rp {{ number_format($purchase->purchaseDetails->sum('total_harga'), 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between py-2 border-b">
                    <span class="text-gray-600">Diskon:</span>
                    <span class="font-semibold text-red-600">- Rp {{ number_format($purchase->diskon, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between py-3 border-t-2 border-gray-300">
                    <span class="text-lg font-bold text-gray-800">Total Akhir:</span>
                    <span class="text-lg font-bold text-green-600">
                        Rp {{ number_format($purchase->purchaseDetails->sum('total_harga') - $purchase->diskon, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.purchases.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
            ← Kembali
        </a>
        <div class="space-x-2">
            <a href="{{ route('admin.purchases.edit', $purchase->id) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                ✏️ Edit
            </a>
            <form action="{{ route('admin.purchases.destroy', $purchase->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Yakin ingin menghapus transaksi ini? Stok obat akan dikurangi!')" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    🗑️ Hapus
                </button>
            </form>
        </div>
    </div>
</div>

@endsection
