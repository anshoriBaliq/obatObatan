@extends('layouts.admin')

@section('title', 'Detail Pelanggan - Admin')
@section('breadcrumb', 'Detail Pelanggan')

@section('content')

<!-- Header -->
<div class="flex items-center justify-between mb-6">
    <div class="flex items-center">
        <a href="{{ route('admin.customers.index') }}" class="text-blue-500 hover:text-blue-700 mr-4">
            <i class="fas fa-arrow-left text-2xl"></i>
        </a>
        <div>
            <h1 class="text-3xl font-bold text-gray-800">👤 Detail Pelanggan</h1>
            <p class="text-gray-600 mt-1">Informasi lengkap pelanggan dan riwayat transaksi</p>
        </div>
    </div>
    <div class="flex space-x-2">
        <a href="{{ route('admin.customers.edit', $customer->id) }}"
           class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-6 rounded-lg transition transform hover:scale-105">
            <i class="fas fa-edit"></i> Edit
        </a>
        <form action="{{ route('admin.customers.destroy', $customer->id) }}"
              method="POST"
              onsubmit="return confirm('⚠️ Yakin ingin menghapus pelanggan ini?')"
              class="inline">
            @csrf
            @method('DELETE')
            <button type="submit"
                    class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-6 rounded-lg transition transform hover:scale-105">
                <i class="fas fa-trash"></i> Hapus
            </button>
        </form>
    </div>
</div>

<!-- Customer Info Card -->
<div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg shadow-lg p-8 mb-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <p class="text-blue-100 text-sm font-semibold uppercase mb-1">Kode Pelanggan</p>
            <p class="text-2xl font-bold font-mono mb-4">{{ $customer->kode_pelanggan }}</p>

            <p class="text-blue-100 text-sm font-semibold uppercase mb-1">Nama Pelanggan</p>
            <p class="text-xl font-semibold mb-4">{{ $customer->nama_pelanggan }}</p>

            <p class="text-blue-100 text-sm font-semibold uppercase mb-1">No. Telepon</p>
            <p class="text-lg">📞 {{ $customer->no_telp }}</p>
        </div>
        <div>
            <p class="text-blue-100 text-sm font-semibold uppercase mb-1">Alamat</p>
            <p class="text-lg mb-4">{{ $customer->alamat }}</p>

            <p class="text-blue-100 text-sm font-semibold uppercase mb-1">Kota</p>
            <p class="text-lg">🏙️ {{ $customer->kota }}</p>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    @php
        $totalTransaksi = $customer->sales->count();
        $totalBelanja = $customer->sales->sum('total_harga');
        $transaksiTerakhir = $customer->sales->sortByDesc('tanggal_penjualan')->first();
        $itemTerbeli = $customer->sales->sum(function($sale) {
            return $sale->saleDetails->sum('jumlah');
        });
    @endphp

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-semibold uppercase">Total Transaksi</p>
                <p class="text-3xl font-bold text-green-600">{{ $totalTransaksi }}</p>
            </div>
            <div class="text-4xl opacity-50">🛒</div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-semibold uppercase">Total Belanja</p>
                <p class="text-2xl font-bold text-blue-600">Rp {{ number_format($totalBelanja, 0, ',', '.') }}</p>
            </div>
            <div class="text-4xl opacity-50">💰</div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-semibold uppercase">Item Terbeli</p>
                <p class="text-3xl font-bold text-purple-600">{{ $itemTerbeli }}</p>
            </div>
            <div class="text-4xl opacity-50">📦</div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm font-semibold uppercase">Terakhir Belanja</p>
                <p class="text-sm font-bold text-orange-600">
                    @if($transaksiTerakhir)
                        {{ \Carbon\Carbon::parse($transaksiTerakhir->tanggal_penjualan)->format('d M Y') }}
                    @else
                        -
                    @endif
                </p>
            </div>
            <div class="text-4xl opacity-50">📅</div>
        </div>
    </div>
</div>

<!-- Transaction History -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
        <h2 class="text-xl font-bold text-white">📋 Riwayat Transaksi</h2>
    </div>

    @if($customer->sales->count() > 0)
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">No. Faktur</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Kasir</th>
                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Item</th>
                    <th class="px-6 py-3 text-right text-xs font-bold text-gray-700 uppercase tracking-wider">Total Harga</th>
                    <th class="px-6 py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($customer->sales->sortByDesc('tanggal_penjualan') as $sale)
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="text-sm font-mono font-semibold text-blue-600">{{ $sale->no_faktur }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">
                            {{ \Carbon\Carbon::parse($sale->tanggal_penjualan)->format('d M Y') }}
                        </div>
                        <div class="text-xs text-gray-500">
                            {{ \Carbon\Carbon::parse($sale->tanggal_penjualan)->format('H:i') }}
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $sale->user->name ?? 'N/A' }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-purple-100 text-purple-800">
                            {{ $sale->saleDetails->sum('jumlah') }} item
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right">
                        <div class="text-sm font-bold text-green-600">
                            Rp {{ number_format($sale->total_harga, 0, ',', '.') }}
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center">
                        <button onclick="toggleDetails({{ $sale->id }})"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded text-sm transition">
                            <i class="fas fa-eye"></i> Detail
                        </button>
                    </td>
                </tr>
                <!-- Detail Row (Hidden by default) -->
                <tr id="detail-{{ $sale->id }}" class="hidden bg-gray-50">
                    <td colspan="6" class="px-6 py-4">
                        <div class="bg-white rounded-lg p-4 shadow-inner">
                            <h4 class="font-bold text-gray-700 mb-3 border-b pb-2">📦 Detail Item Transaksi</h4>
                            <table class="min-w-full">
                                <thead>
                                    <tr class="border-b">
                                        <th class="text-left py-2 text-sm font-semibold text-gray-600">Kode Obat</th>
                                        <th class="text-left py-2 text-sm font-semibold text-gray-600">Nama Obat</th>
                                        <th class="text-center py-2 text-sm font-semibold text-gray-600">Jumlah</th>
                                        <th class="text-right py-2 text-sm font-semibold text-gray-600">Harga Satuan</th>
                                        <th class="text-right py-2 text-sm font-semibold text-gray-600">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($sale->saleDetails as $detail)
                                    <tr class="border-b">
                                        <td class="py-2 text-sm">
                                            <span class="font-mono text-blue-600">{{ $detail->medicine->kode_obat }}</span>
                                        </td>
                                        <td class="py-2 text-sm">{{ $detail->medicine->nama_obat }}</td>
                                        <td class="py-2 text-sm text-center">{{ $detail->jumlah }}</td>
                                        <td class="py-2 text-sm text-right">Rp {{ number_format($detail->harga_jual, 0, ',', '.') }}</td>
                                        <td class="py-2 text-sm text-right font-semibold">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="bg-blue-50">
                                        <td colspan="4" class="py-2 text-sm font-bold text-right">Total:</td>
                                        <td class="py-2 text-sm font-bold text-right text-green-600">
                                            Rp {{ number_format($sale->total_harga, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="px-6 py-12 text-center">
        <div class="flex flex-col items-center justify-center">
            <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg font-semibold">Belum ada riwayat transaksi</p>
            <p class="text-gray-400 text-sm mt-2">Pelanggan ini belum pernah melakukan transaksi</p>
        </div>
    </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
function toggleDetails(saleId) {
    const detailRow = document.getElementById(`detail-${saleId}`);
    if (detailRow.classList.contains('hidden')) {
        detailRow.classList.remove('hidden');
    } else {
        detailRow.classList.add('hidden');
    }
}
</script>
@endpush
