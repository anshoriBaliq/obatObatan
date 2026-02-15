@extends('layouts.admin')

@section('title', 'Kelola Pembelian - Admin')
@section('breadcrumb', 'Kelola Pembelian')

@section('content')

<!-- Header -->
<div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">📦 Kelola Pembelian (Stok Masuk)</h1>
        <p class="text-gray-600 mt-1">Manajemen Data Pembelian dan Stok Masuk</p>
    </div>
    <a href="{{ route('admin.purchases.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition transform hover:scale-105">
        ➕ Transaksi Pembelian Baru
    </a>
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

<!-- Statistics Card -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6 border-l-4 border-blue-500">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-gray-500 text-sm font-semibold uppercase">Total Transaksi Pembelian</p>
            <p class="text-3xl font-bold text-blue-600">{{ $purchases->total() }}</p>
        </div>
        <div class="text-5xl opacity-50">📦</div>
    </div>
</div>

<!-- Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gradient-to-r from-blue-500 to-blue-600 text-white">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">No</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">No. Nota</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Supplier</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Total Item</th>
                    <th class="px-6 py-4 text-right text-xs font-bold uppercase tracking-wider">Diskon</th>
                    <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-wider">Diinput Oleh</th>
                    <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($purchases as $index => $purchase)
                <tr class="hover:bg-blue-50 transition duration-200">
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 font-medium">
                        {{ $purchases->firstItem() + $index }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800 font-mono">
                            {{ $purchase->no_nota }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $purchase->tgl_nota->format('d M Y') }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-medium text-gray-900">
                            {{ $purchase->supplier ? $purchase->supplier->nama_supplier : '-' }}
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                            {{ $purchase->purchaseDetails->count() }} item
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm text-gray-900">
                        <span class="font-medium">Rp {{ number_format($purchase->diskon, 0, ',', '.') }}</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">{{ $purchase->user ? $purchase->user->name : '-' }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                        <div class="flex items-center justify-center space-x-2">
                            <!-- View Button -->
                            <a href="{{ route('admin.purchases.show', $purchase->id) }}"
                               class="bg-blue-500 hover:bg-blue-700 text-white px-3 py-2 rounded-lg transition transform hover:scale-105"
                               title="Lihat Detail">
                                👁️
                            </a>

                            <!-- Edit Button -->
                            <a href="{{ route('admin.purchases.edit', $purchase->id) }}"
                               class="bg-yellow-500 hover:bg-yellow-700 text-white px-3 py-2 rounded-lg transition transform hover:scale-105"
                               title="Edit">
                                ✏️
                            </a>

                            <!-- Delete Button -->
                            <form action="{{ route('admin.purchases.destroy', $purchase->id) }}"
                                  method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus transaksi {{ $purchase->no_nota }}? Stok akan dikurangi!')">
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
                            <p class="text-gray-500 text-lg font-semibold">Belum ada transaksi pembelian</p>
                            <p class="text-gray-400 text-sm mt-2">Klik tombol "Transaksi Pembelian Baru" untuk menambahkan</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($purchases->hasPages())
    <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
        <div class="flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="text-sm text-gray-700">
                Menampilkan <span class="font-medium">{{ $purchases->firstItem() }}</span>
                sampai <span class="font-medium">{{ $purchases->lastItem() }}</span>
                dari <span class="font-medium">{{ $purchases->total() }}</span> transaksi
            </div>
            <div>
                {{ $purchases->links() }}
            </div>
        </div>
    </div>
    @endif
</div>

@endsection
