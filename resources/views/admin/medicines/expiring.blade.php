@extends('layouts.admin')

@section('title', 'Obat Hampir Kadaluarsa - Admin')
@section('breadcrumb', 'Obat Hampir Kadaluarsa')

@section('content')

<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">⏰ Obat Hampir Kadaluarsa</h1>
            <p class="text-gray-600 mt-1">Monitoring Tanggal Kadaluarsa Obat (FEFO System)</p>
            <a href="{{ route('admin.medicines.index') }}" class="text-blue-600 hover:underline mt-2 inline-block">
                ← Kembali ke Daftar Obat
            </a>
        </div>
    </div>

    <!-- Alert Warning -->
    <div class="bg-orange-100 border-l-4 border-orange-500 text-orange-700 p-4 rounded mb-6 shadow-md" role="alert">
        <div class="flex items-center">
            <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <div>
                <p class="font-semibold">Peringatan!</p>
                <p class="text-sm">Daftar obat dengan tanggal kadaluarsa dalam <strong>{{ $days }} hari ke depan</strong>. Segera lakukan penjualan atau pengelolaan stok.</p>
            </div>
        </div>
    </div>

    <!-- Filter Days -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6">
        <form method="GET" action="{{ route('admin.medicines.expiring') }}" class="flex flex-col md:flex-row gap-4 items-end">
            <div class="flex-1">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Filter Periode Kadaluarsa</label>
                <select name="days" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-orange-500 focus:border-transparent">
                    <option value="7" {{ $days == 7 ? 'selected' : '' }}>7 Hari Ke Depan</option>
                    <option value="14" {{ $days == 14 ? 'selected' : '' }}>14 Hari Ke Depan</option>
                    <option value="30" {{ $days == 30 ? 'selected' : '' }}>30 Hari Ke Depan (1 Bulan)</option>
                    <option value="60" {{ $days == 60 ? 'selected' : '' }}>60 Hari Ke Depan (2 Bulan)</option>
                    <option value="90" {{ $days == 90 ? 'selected' : '' }}>90 Hari Ke Depan (3 Bulan)</option>
                    <option value="180" {{ $days == 180 ? 'selected' : '' }}>180 Hari Ke Depan (6 Bulan)</option>
                </select>
            </div>
            <div>
                <button type="submit" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-2 px-6 rounded-lg">
                    🔍 Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold uppercase">Total Obat Kritis</p>
                    <p class="text-3xl font-bold text-red-600">{{ $medicines->count() }}</p>
                </div>
                <div class="text-5xl opacity-50">⚠️</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold uppercase">Total Batch</p>
                    <p class="text-3xl font-bold text-orange-600">{{ $medicines->sum(function($m) { return $m->purchaseDetails->count(); }) }}</p>
                </div>
                <div class="text-5xl opacity-50">📦</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold uppercase">Total Stok Terancam</p>
                    <p class="text-3xl font-bold text-yellow-600">{{ $medicines->sum(function($m) { return $m->purchaseDetails->sum('stok_tersisa'); }) }}</p>
                </div>
                <div class="text-5xl opacity-50">🔢</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold uppercase">Nilai Stok (Beli)</p>
                    <p class="text-2xl font-bold text-purple-600">
                        Rp {{ number_format($medicines->sum(function($m) { 
                            return $m->purchaseDetails->sum(function($pd) { 
                                return $pd->stok_tersisa * $pd->harga_beli_per_satuan; 
                            }); 
                        }), 0, ',', '.') }}
                    </p>
                </div>
                <div class="text-5xl opacity-50">💰</div>
            </div>
        </div>
    </div>

    <!-- Medicines List -->
    @if($medicines->count() > 0)
        <div class="space-y-6">
            @foreach($medicines as $medicine)
                <div class="bg-white rounded-lg shadow-md overflow-hidden border-l-4 border-orange-500">
                    <!-- Medicine Header -->
                    <div class="bg-gradient-to-r from-orange-50 to-red-50 p-6 border-b border-orange-200">
                        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-800">{{ $medicine->nama_obat }}</h2>
                                <div class="flex items-center gap-4 mt-2">
                                    <span class="px-3 py-1 bg-gray-600 text-white text-xs font-mono rounded-full">{{ $medicine->kode_obat }}</span>
                                    <span class="px-3 py-1 bg-blue-500 text-white text-xs rounded-full">{{ $medicine->jenis }}</span>
                                    <span class="px-3 py-1 bg-green-500 text-white text-xs font-bold rounded-full">Stok Total: {{ $medicine->stok }}</span>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <a href="{{ route('admin.medicines.show', $medicine->id) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg">
                                    👁️ Detail
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Batches Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-100 border-b">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Batch Number</th>
                                    <th class="px-6 py-3 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Tanggal Kadaluarsa</th>
                                    <th class="px-6 py-3 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Sisa Waktu</th>
                                    <th class="px-6 py-3 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Stok Tersisa</th>
                                    <th class="px-6 py-3 text-right text-xs font-bold text-gray-600 uppercase tracking-wider">Harga Beli/Unit</th>
                                    <th class="px-6 py-3 text-right text-xs font-bold text-gray-600 uppercase tracking-wider">Total Nilai</th>
                                    <th class="px-6 py-3 text-center text-xs font-bold text-gray-600 uppercase tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($medicine->purchaseDetails as $batch)
                                    @php
                                        $expiryDate = \Carbon\Carbon::parse($batch->tgl_kadaluarsa);
                                        $daysUntilExpiry = now()->diffInDays($expiryDate, false);
                                        $isExpired = $daysUntilExpiry < 0;
                                        $isCritical = $daysUntilExpiry <= 7 && $daysUntilExpiry >= 0;
                                        $isWarning = $daysUntilExpiry > 7 && $daysUntilExpiry <= 30;
                                    @endphp
                                    <tr class="hover:bg-orange-50 {{ $isExpired ? 'bg-red-50' : ($isCritical ? 'bg-orange-50' : '') }}">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="text-sm font-mono font-semibold text-gray-900">
                                                {{ $batch->batch_number ?? 'N/A' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            <div class="text-sm font-semibold text-gray-900">{{ $expiryDate->format('d M Y') }}</div>
                                            <div class="text-xs text-gray-500">{{ $expiryDate->format('l') }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            @if($isExpired)
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-red-100 text-red-800">
                                                    ❌ KADALUARSA ({{ abs($daysUntilExpiry) }} hari lalu)
                                                </span>
                                            @elseif($isCritical)
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-red-100 text-red-800">
                                                    🚨 {{ $daysUntilExpiry }} hari lagi
                                                </span>
                                            @elseif($isWarning)
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-orange-100 text-orange-800">
                                                    ⚠️ {{ $daysUntilExpiry }} hari lagi
                                                </span>
                                            @else
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-yellow-100 text-yellow-800">
                                                    ⏰ {{ $daysUntilExpiry }} hari lagi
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
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-bold text-red-600">
                                            Rp {{ number_format($batch->stok_tersisa * $batch->harga_beli_per_satuan, 0, ',', '.') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-center">
                                            @if($isExpired)
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-black text-white">
                                                    💀 EXPIRED
                                                </span>
                                            @elseif($isCritical)
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-red-500 text-white animate-pulse">
                                                    🚨 KRITIS
                                                </span>
                                            @elseif($isWarning)
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-orange-500 text-white">
                                                    ⚠️ WARNING
                                                </span>
                                            @else
                                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-yellow-500 text-white">
                                                    ⏰ PERHATIAN
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Info Footer -->
        <div class="mt-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
            <p class="text-sm text-blue-700">
                <span class="font-semibold">💡 Info FEFO (First Expired First Out):</span>
                Sistem akan otomatis menggunakan batch dengan tanggal kadaluarsa terdekat saat penjualan dilakukan. Prioritaskan penjualan obat dengan status KRITIS dan WARNING.
            </p>
        </div>
    @else
        <div class="bg-white rounded-lg shadow-md p-12 text-center">
            <div class="text-8xl mb-6">🎉</div>
            <h3 class="text-2xl font-bold text-gray-700 mb-2">Tidak Ada Obat yang Akan Kadaluarsa</h3>
            <p class="text-gray-500">
                Dalam periode <strong>{{ $days }} hari</strong> ke depan, tidak ada obat yang akan kadaluarsa.
            </p>
            <a href="{{ route('admin.medicines.index') }}" class="mt-6 inline-block bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg">
                ← Kembali ke Daftar Obat
            </a>
        </div>
    @endif
</div>

@endsection
