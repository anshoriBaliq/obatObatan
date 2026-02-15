@extends('layouts.admin')

@section('title', 'Detail Supplier - Admin')
@section('breadcrumb', 'Detail Supplier')

@section('content')

<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">🏢 Detail Supplier</h1>
        <a href="{{ route('admin.suppliers.index') }}" class="text-blue-600 hover:underline">
            ← Kembali ke Daftar Supplier
        </a>
    </div>

    <!-- Supplier Info Card -->
    <div class="bg-white rounded-lg shadow-md p-8 mb-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-gray-600 text-sm font-semibold uppercase">Kode Supplier</p>
                <p class="text-gray-900 text-lg font-mono">{{ $supplier->kode_supplier }}</p>
            </div>

            <div>
                <p class="text-gray-600 text-sm font-semibold uppercase">Nama Supplier</p>
                <p class="text-gray-900 text-lg font-semibold">{{ $supplier->nama_supplier }}</p>
            </div>

            <div class="md:col-span-2">
                <p class="text-gray-600 text-sm font-semibold uppercase">Alamat</p>
                <p class="text-gray-900 text-lg">{{ $supplier->alamat }}</p>
            </div>

            <div>
                <p class="text-gray-600 text-sm font-semibold uppercase">Kota</p>
                <span class="px-3 py-1 inline-flex text-sm font-semibold rounded-full bg-blue-100 text-blue-800">
                    {{ $supplier->kota }}
                </span>
            </div>

            <div>
                <p class="text-gray-600 text-sm font-semibold uppercase">No. Telepon</p>
                <p class="text-gray-900 text-lg">{{ $supplier->no_telp }}</p>
            </div>

            <div>
                <p class="text-gray-600 text-sm font-semibold uppercase">Terdaftar Sejak</p>
                <p class="text-gray-900 text-lg">{{ $supplier->created_at->format('d F Y, H:i') }}</p>
            </div>

            <div>
                <p class="text-gray-600 text-sm font-semibold uppercase">Terakhir Diupdate</p>
                <p class="text-gray-900 text-lg">{{ $supplier->updated_at->format('d F Y, H:i') }}</p>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mt-8 flex space-x-4">
            <a href="{{ route('admin.suppliers.edit', $supplier->id) }}" class="bg-yellow-500 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded">
                ✏️ Edit Supplier
            </a>

            <form action="{{ route('admin.suppliers.destroy', $supplier->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                    🗑️ Hapus Supplier
                </button>
            </form>
        </div>
    </div>

    <!-- Statistik -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold uppercase">Total Pembelian</p>
                    <p class="text-3xl font-bold text-green-600">{{ $supplier->purchases->count() }}</p>
                    <p class="text-gray-500 text-xs mt-1">Transaksi</p>
                </div>
                <div class="text-5xl opacity-50">📦</div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-semibold uppercase">Total Obat</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $supplier->medicines->count() }}</p>
                    <p class="text-gray-500 text-xs mt-1">Jenis obat</p>
                </div>
                <div class="text-5xl opacity-50">💊</div>
            </div>
        </div>
    </div>
</div>

@endsection
