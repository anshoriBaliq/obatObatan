@extends('layouts.admin')

@section('title', 'Detail Obat - Admin')
@section('breadcrumb', 'Detail Obat')

@section('content')

<div class="max-w-5xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">💊 Detail Obat</h1>
        <a href="{{ route('admin.medicines.index') }}" class="text-blue-600 hover:underline">
            ← Kembali ke Daftar Obat
        </a>
    </div>

    <!-- Medicine Info Card -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-gray-600 text-sm font-semibold uppercase">Kode Obat</p>
                <p class="text-gray-900 text-lg font-mono">{{ $medicine->kode_obat }}</p>
            </div>

            <div>
                <p class="text-gray-600 text-sm font-semibold uppercase">Nama Obat</p>
                <p class="text-gray-900 text-lg font-semibold">{{ $medicine->nama_obat }}</p>
            </div>

            <div>
                <p class="text-gray-600 text-sm font-semibold uppercase">Jenis</p>
                <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-blue-100 text-blue-800">
                    {{ $medicine->jenis }}
                </span>
            </div>

            {{-- <div>
                <p class="text-gray-600 text-sm font-semibold uppercase">Satuan</p>
                <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-purple-100 text-purple-800">
                    {{ $medicine->satuan }}
                </span>
            </div> --}}

            <div>
                <p class="text-gray-600 text-sm font-semibold uppercase">Stok</p>
                @if($medicine->stok == 0)
                    <span class="px-3 py-1 inline-flex text-lg font-bold rounded-full bg-red-100 text-red-800">
                        {{ $medicine->stok }} ❌ Habis
                    </span>
                @elseif($medicine->stok < 10)
                    <span class="px-3 py-1 inline-flex text-lg font-bold rounded-full bg-yellow-100 text-yellow-800">
                        {{ $medicine->stok }} ⚠️ Menipis
                    </span>
                @else
                    <span class="px-3 py-1 inline-flex text-lg font-bold rounded-full bg-green-100 text-green-800">
                        {{ $medicine->stok }} ✅ Aman
                    </span>
                @endif
            </div>

            <div>
                <p class="text-gray-600 text-sm font-semibold uppercase">Status</p>
                @if($medicine->status === 'aktif')
                    <span class="px-3 py-1 inline-flex text-sm font-bold rounded-full bg-green-100 text-green-800">
                        <i class="fas fa-check-circle mr-1"></i>Aktif
                    </span>
                @else
                    <span class="px-3 py-1 inline-flex text-sm font-bold rounded-full bg-gray-100 text-gray-800">
                        <i class="fas fa-times-circle mr-1"></i>Nonaktif
                    </span>
                @endif
                <p class="text-xs text-gray-500 mt-1">{{ $medicine->status === 'aktif' ? 'Ditampilkan di katalog' : 'Tidak ditampilkan' }}</p>
            </div>

            {{-- <div>
                <p class="text-gray-600 text-sm font-semibold uppercase">Supplier</p>
                <p class="text-gray-900 text-lg">
                    @if($medicine->supplier)
                        {{ $medicine->supplier->nama_supplier }}
                        <span class="text-sm text-gray-500">({{ $medicine->supplier->kode_supplier }})</span>
                    @else
                        <span class="text-gray-500">-</span>
                    @endif
                </p>
            </div> --}}

            <div>
                <p class="text-gray-600 text-sm font-semibold uppercase">Harga Beli</p>
                <p class="text-gray-900 text-lg font-semibold">Rp {{ number_format($medicine->harga_beli, 0, ',', '.') }}</p>
            </div>

            <div>
                <p class="text-gray-600 text-sm font-semibold uppercase">Harga Jual</p>
                <p class="text-green-600 text-lg font-bold">Rp {{ number_format($medicine->harga_jual, 0, ',', '.') }}</p>
            </div>

            <div>
                <p class="text-gray-600 text-sm font-semibold uppercase">Margin Keuntungan</p>
                <p class="text-blue-600 text-lg font-bold">
                    Rp {{ number_format($medicine->harga_jual - $medicine->harga_beli, 0, ',', '.') }}
                    @if($medicine->harga_beli > 0)
                        <span class="text-sm">({{ number_format((($medicine->harga_jual - $medicine->harga_beli) / $medicine->harga_beli) * 100, 1) }}%)</span>
                    @endif
                </p>
            </div>

            <div>
                <p class="text-gray-600 text-sm font-semibold uppercase">Nilai Stok (Harga Beli)</p>
                <p class="text-gray-900 text-lg font-semibold">Rp {{ number_format($medicine->stok * $medicine->harga_beli, 0, ',', '.') }}</p>
            </div>

            <div>
                <p class="text-gray-600 text-sm font-semibold uppercase">Nilai Stok (Harga Jual)</p>
                <p class="text-green-600 text-lg font-bold">Rp {{ number_format($medicine->stok * $medicine->harga_jual, 0, ',', '.') }}</p>
            </div>

            <div>
                <p class="text-gray-600 text-sm font-semibold uppercase">Terdaftar Sejak</p>
                <p class="text-gray-900 text-lg">{{ $medicine->created_at->format('d F Y, H:i') }}</p>
            </div>

            <div>
                <p class="text-gray-600 text-sm font-semibold uppercase">Terakhir Diupdate</p>
                <p class="text-gray-900 text-lg">{{ $medicine->updated_at->format('d F Y, H:i') }}</p>
            </div>
        </div>

        <!-- Detail / Keterangan Obat -->
        @if($medicine->detail_obat)
            <div class="mt-6 pt-6 border-t border-gray-200">
                <p class="text-gray-600 text-sm font-semibold uppercase mb-2">📝 Detail / Keterangan Obat</p>
                <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                    <p class="text-gray-800 text-base leading-relaxed whitespace-pre-line">{{ $medicine->detail_obat }}</p>
                </div>
            </div>
        @endif

        <!-- Action Buttons -->
        <div class="mt-8 flex space-x-4">
            <a href="{{ route('admin.medicines.edit', $medicine->id) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                ✏️ Edit Obat
            </a>

            <form action="{{ route('admin.medicines.destroy', $medicine->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus obat ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                    🗑️ Hapus Obat
                </button>
            </form>
        </div>
    </div>

    <!-- Statistik Transaksi -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold uppercase">Total Pembelian</p>
                    <p class="text-3xl font-bold text-green-600">{{ $medicine->purchaseDetails->sum('jumlah') }}</p>
                    <p class="text-gray-500 text-xs mt-1">{{ $medicine->satuan }}</p>
                </div>
                <div class="text-5xl opacity-50">📦</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold uppercase">Total Penjualan</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $medicine->saleDetails->sum('jumlah') }}</p>
                    <p class="text-gray-500 text-xs mt-1">{{ $medicine->satuan }}</p>
                </div>
                <div class="text-5xl opacity-50">🛒</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold uppercase">Transaksi Penjualan</p>
                    <p class="text-3xl font-bold text-purple-600">{{ $medicine->saleDetails->count() }}</p>
                    <p class="text-gray-500 text-xs mt-1">Transaksi</p>
                </div>
                <div class="text-5xl opacity-50">📊</div>
            </div>
        </div>
    </div>

    <!-- Batch Information (FEFO) -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">📦 Informasi Batch & Tanggal Kadaluarsa (FEFO)</h2>

        @php
            $batches = $medicine->batchesFEFO()->get();
            $totalBatchStock = $batches->sum('stok_tersisa');
        @endphp

        @if($batches->count() > 0)
            <div class="mb-4 p-4 bg-blue-50 border-l-4 border-blue-500 rounded">
                <p class="text-sm text-blue-700">
                    <span class="font-semibold">💡 FEFO (First Expired First Out):</span>
                    Batch dengan tanggal kadaluarsa terdekat akan digunakan terlebih dahulu saat penjualan.
                    Total stok dari semua batch: <strong>{{ number_format($totalBatchStock, 0, ',', '.') }}</strong>
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gradient-to-r from-blue-500 to-blue-600 text-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Prioritas</th>
                            <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Batch Number</th>
                            <th class="px-6 py-3 text-center text-xs font-bold uppercase tracking-wider">Tanggal Kadaluarsa</th>
                            <th class="px-6 py-3 text-center text-xs font-bold uppercase tracking-wider">Sisa Waktu</th>
                            <th class="px-6 py-3 text-center text-xs font-bold uppercase tracking-wider">Stok Tersisa</th>
                            <th class="px-6 py-3 text-right text-xs font-bold uppercase tracking-wider">Harga Beli/Unit</th>
                            <th class="px-6 py-3 text-right text-xs font-bold uppercase tracking-wider">Total Nilai</th>
                            <th class="px-6 py-3 text-left text-xs font-bold uppercase tracking-wider">Tanggal Masuk</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($batches as $index => $batch)
                            @php
                                $expiryDate = \Carbon\Carbon::parse($batch->tgl_kadaluarsa);
                                $daysUntilExpiry = now()->diffInDays($expiryDate, false);
                                $isExpired = $daysUntilExpiry < 0;
                                $isCritical = $daysUntilExpiry <= 30 && $daysUntilExpiry >= 0;
                            @endphp
                            <tr class="hover:bg-blue-50 {{ $isExpired ? 'bg-red-50' : ($isCritical ? 'bg-yellow-50' : '') }}">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($index == 0)
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-green-500 text-white">
                                            🥇 PRIORITAS #1
                                        </span>
                                    @elseif($index == 1)
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-blue-500 text-white">
                                            🥈 PRIORITAS #2
                                        </span>
                                    @elseif($index == 2)
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-orange-500 text-white">
                                            🥉 PRIORITAS #3
                                        </span>
                                    @else
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-200 text-gray-700">
                                            #{{ $index + 1 }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-mono font-semibold text-gray-900">{{ $batch->batch_number ?? 'N/A' }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <div class="text-sm font-semibold text-gray-900">{{ $expiryDate->format('d M Y') }}</div>
                                    <div class="text-xs text-gray-500">{{ $expiryDate->format('l, d F Y') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    @if($isExpired)
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-red-100 text-red-800">
                                            ❌ KADALUARSA ({{ abs($daysUntilExpiry) }} hari lalu)
                                        </span>
                                    @elseif($daysUntilExpiry <= 7)
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-red-100 text-red-800 animate-pulse">
                                            🚨 {{ $daysUntilExpiry }} hari lagi
                                        </span>
                                    @elseif($daysUntilExpiry <= 30)
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-yellow-100 text-yellow-800">
                                            ⚠️ {{ $daysUntilExpiry }} hari lagi
                                        </span>
                                    @elseif($daysUntilExpiry <= 90)
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                            ⏰ {{ $daysUntilExpiry }} hari lagi
                                        </span>
                                    @else
                                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                            ✅ {{ $daysUntilExpiry }} hari lagi
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="px-3 py-1 inline-flex text-sm font-bold rounded-full bg-blue-100 text-blue-800">
                                        {{ number_format($batch->stok_tersisa, 0, ',', '.') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-semibold text-gray-900">
                                    Rp {{ number_format($batch->harga_beli_per_satuan, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-bold text-green-600">
                                    Rp {{ number_format($batch->stok_tersisa * $batch->harga_beli_per_satuan, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $batch->created_at->format('d M Y') }}</div>
                                    <div class="text-xs text-gray-500">{{ $batch->created_at->diffForHumans() }}</div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-100">
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-right font-bold text-gray-700">TOTAL:</td>
                            <td class="px-6 py-4 text-center">
                                <span class="px-4 py-2 inline-flex text-base font-bold rounded-full bg-blue-600 text-white">
                                    {{ number_format($totalBatchStock, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="px-6 py-4"></td>
                            <td class="px-6 py-4 text-right">
                                <span class="text-base font-bold text-green-700">
                                    Rp {{ number_format($batches->sum(function($b) { return $b->stok_tersisa * $b->harga_beli_per_satuan; }), 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="px-6 py-4"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- Expiring Soon Warning -->
            @php
                $expiringSoon = $batches->filter(function($batch) {
                    $daysUntilExpiry = now()->diffInDays(\Carbon\Carbon::parse($batch->tgl_kadaluarsa), false);
                    return $daysUntilExpiry <= 30 && $daysUntilExpiry >= 0;
                });
            @endphp

            @if($expiringSoon->count() > 0)
                <div class="mt-4 p-4 bg-orange-50 border-l-4 border-orange-500 rounded">
                    <p class="text-sm text-orange-700">
                        <span class="font-semibold">⚠️ Peringatan:</span>
                        Ada <strong>{{ $expiringSoon->count() }}</strong> batch yang akan kadaluarsa dalam 30 hari ke depan
                        dengan total stok <strong>{{ number_format($expiringSoon->sum('stok_tersisa'), 0, ',', '.') }}</strong> unit.
                        <a href="{{ route('admin.medicines.expiring') }}" class="underline font-semibold hover:text-orange-900">Lihat semua obat yang akan kadaluarsa →</a>
                    </p>
                </div>
            @endif
        @else
            <div class="text-center py-8 bg-gray-50 rounded">
                <div class="text-6xl mb-4">📭</div>
                <p class="text-gray-500 text-lg">Belum ada batch stok untuk obat ini.</p>
                <p class="text-gray-400 text-sm mt-2">Batch akan dibuat otomatis saat melakukan pembelian.</p>
            </div>
        @endif
    </div>

    <!-- Supplier History -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-4">🏢 Supplier yang Pernah Memasok Obat Ini</h2>

        @if($suppliers->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kode</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Supplier</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontak</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Transaksi</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Quantity</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga Rata-rata</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pembelian Terakhir</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($suppliers as $supplier)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="text-sm font-mono text-gray-900">{{ $supplier->kode_supplier }}</span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $supplier->nama_supplier }}</div>
                                    <div class="text-sm text-gray-500">{{ Str::limit($supplier->alamat, 30) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">📞 {{ $supplier->no_telp }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                        {{ $supplier->total_transaksi }} transaksi
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-green-600">{{ number_format($supplier->total_quantity, 0, ',', '.') }} {{ $medicine->satuan }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-gray-900">Rp {{ number_format($supplier->avg_price, 0, ',', '.') }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ \Carbon\Carbon::parse($supplier->last_purchase_date)->format('d M Y') }}</div>
                                    <div class="text-xs text-gray-500">{{ \Carbon\Carbon::parse($supplier->last_purchase_date)->diffForHumans() }}</div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 p-4 bg-blue-50 border-l-4 border-blue-500 rounded">
                <p class="text-sm text-blue-700">
                    <span class="font-semibold">💡 Info:</span> Data di atas menunjukkan semua supplier yang pernah memasok obat <strong>{{ $medicine->nama_obat }}</strong> berdasarkan riwayat pembelian.
                </p>
            </div>
        @else
            <div class="text-center py-8">
                <div class="text-6xl mb-4">📭</div>
                <p class="text-gray-500 text-lg">Belum ada riwayat pembelian dari supplier untuk obat ini.</p>
                <a href="{{ route('admin.purchases.create') }}" class="mt-4 inline-block bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    ➕ Buat Pembelian Pertama
                </a>
            </div>
        @endif
    </div>
</div>

@endsection
