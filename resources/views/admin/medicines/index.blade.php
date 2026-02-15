@extends('layouts.admin')

@section('title', 'Kelola Obat - Admin')
@section('breadcrumb', 'Kelola Obat')

@section('content')

<!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">💊 Kelola Obat</h1>
                <p class="text-gray-600 mt-1">Manajemen Data Obat dan Stok</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.medicines.expiring') }}" class="bg-orange-500 hover:bg-orange-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition transform hover:scale-105">
                    ⏰ Obat Kadaluarsa
                </a>
                <a href="{{ route('admin.medicines.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition transform hover:scale-105">
                    ➕ Tambah Obat Baru
                </a>
            </div>
        </div>

        <!-- Alert Messages -->
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded mb-6 shadow-md" role="alert">
                <div class="flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded mb-6 shadow-md" role="alert">
                <div class="flex items-center">
                    <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        <!-- Search & Filter -->
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <form method="GET" action="{{ route('admin.medicines.index') }}" class="flex flex-col md:flex-row gap-4">
                <div class="flex-1">
                    <input
                        type="text"
                        name="search"
                        placeholder="🔍 Cari kode atau nama obat..."
                        value="{{ request('search') }}"
                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                    >
                </div>
                <div>
                    <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">Semua Status</option>
                        <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg">
                        Cari
                    </button>
                    <a href="{{ route('admin.medicines.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded-lg">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold uppercase">Total Obat</p>
                        <p class="text-3xl font-bold text-blue-600">{{ $medicines->total() }}</p>
                    </div>
                    <div class="text-5xl opacity-50">💊</div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold uppercase">Stok Aman</p>
                        <p class="text-3xl font-bold text-green-600">{{ $medicines->where('stok', '>=', 10)->count() }}</p>
                    </div>
                    <div class="text-5xl opacity-50">✅</div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-yellow-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold uppercase">Stok Menipis</p>
                        <p class="text-3xl font-bold text-yellow-600">{{ $medicines->where('stok', '<', 10)->where('stok', '>', 0)->count() }}</p>
                    </div>
                    <div class="text-5xl opacity-50">⚠️</div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-red-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm font-semibold uppercase">Habis</p>
                        <p class="text-3xl font-bold text-red-600">{{ $medicines->where('stok', '=', 0)->count() }}</p>
                    </div>
                    <div class="text-5xl opacity-50">❌</div>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gradient-to-r from-blue-500 to-blue-600 text-white">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">No</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Kode Obat</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Nama Obat</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Jenis</th>
                            <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider">Stok</th>
                            <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider">Harga Jual</th>
                            <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($medicines as $index => $medicine)
                        <tr class="hover:bg-blue-50 transition duration-200">
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                                {{ $medicines->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 font-mono">
                                    {{ $medicine->kode_obat }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $medicine->nama_obat }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                    {{ $medicine->jenis }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @if($medicine->status === 'aktif')
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                        <i class="fas fa-check-circle mr-1"></i>Aktif
                                    </span>
                                @else
                                    <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-200 text-gray-700">
                                        <i class="fas fa-times-circle mr-1"></i>Nonaktif
                                    </span>
                                @endif
                            </td>
                            {{-- <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-900">
                                    {{ $medicine->supplier ? $medicine->supplier->nama_supplier : '-' }}
                                </span>
                            </td> --}}
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                @if($medicine->stok == 0)
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-red-100 text-red-800">
                                        {{ $medicine->stok }} ❌
                                    </span>
                                @elseif($medicine->stok < 10)
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-yellow-100 text-yellow-800">
                                        {{ $medicine->stok }} ⚠️
                                    </span>
                                @else
                                    <span class="px-3 py-1 inline-flex text-xs leading-5 font-bold rounded-full bg-green-100 text-green-800">
                                        {{ $medicine->stok }} ✅
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-900">
                                <span class="font-bold text-green-600">Rp {{ number_format($medicine->harga_jual, 0, ',', '.') }}</span>
                            </td>
                            {{-- <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-900">
                                <span class="px-2 py-1 bg-purple-100 text-purple-800 rounded font-semibold">
                                    {{ $medicine->satuan }}
                                </span>
                            </td> --}}
                            <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                                <div class="flex items-center justify-center space-x-2">
                                    <!-- View Button -->
                                    <a href="{{ route('admin.medicines.show', $medicine->id) }}"
                                       class="bg-blue-500 hover:bg-blue-700 text-white px-3 py-2 rounded-lg transition transform hover:scale-105"
                                       title="Lihat Detail">
                                        👁️
                                    </a>

                                    <!-- Edit Button -->
                                    <a href="{{ route('admin.medicines.edit', $medicine->id) }}"
                                       class="bg-yellow-500 hover:bg-yellow-700 text-white px-3 py-2 rounded-lg transition transform hover:scale-105"
                                       title="Edit">
                                        ✏️
                                    </a>

                                    <!-- Delete Button -->
                                    <form action="{{ route('admin.medicines.destroy', $medicine->id) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus obat {{ $medicine->nama_obat }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-500 hover:bg-red-700 text-white px-3 py-2 rounded-lg transition transform hover:scale-105"
                                                title="Hapus">
                                            🗑️
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="text-6xl mb-4 opacity-50">📦</div>
                                    <p class="text-gray-500 text-lg font-semibold">Belum ada data obat</p>
                                    <p class="text-gray-400 text-sm mt-2">Klik tombol "Tambah Obat Baru" untuk menambahkan obat</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($medicines->hasPages())
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                <div class="flex flex-col md:flex-row items-center justify-between gap-4">
                    <div class="text-sm text-gray-700">
                        Menampilkan <span class="font-medium">{{ $medicines->firstItem() }}</span>
                        sampai <span class="font-medium">{{ $medicines->lastItem() }}</span>
                        dari <span class="font-medium">{{ $medicines->total() }}</span> obat
                    </div>
                    <div>
                        {{ $medicines->links() }}
                    </div>
                </div>
            </div>
            @endif
        </div>

        <!-- Quick Stats Footer -->
        <div class="mt-6 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg shadow-lg p-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-center">
                <div>
                    <p class="text-sm opacity-90">Total Nilai Stok (Harga Beli)</p>
                    <p class="text-2xl font-bold">Rp {{ number_format($medicines->sum(function($m) { return $m->stok * $m->harga_beli; }), 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-sm opacity-90">Total Nilai Stok (Harga Jual)</p>
                    <p class="text-2xl font-bold">Rp {{ number_format($medicines->sum(function($m) { return $m->stok * $m->harga_jual; }), 0, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-sm opacity-90">Estimasi Profit Potensial</p>
                    <p class="text-2xl font-bold">Rp {{ number_format($medicines->sum(function($m) { return $m->stok * ($m->harga_jual - $m->harga_beli); }), 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

@endsection
