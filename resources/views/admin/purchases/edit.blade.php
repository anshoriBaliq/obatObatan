@extends('layouts.admin')

@section('title', 'Edit Pembelian - Admin')
@section('breadcrumb', 'Edit Pembelian')

@section('content')

<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">✏️ Edit Transaksi Pembelian</h1>
        <p class="text-sm text-gray-600 mt-1">No. Nota: <span class="font-mono font-semibold">{{ $purchase->no_nota }}</span></p>
        <a href="{{ route('admin.purchases.index') }}" class="text-blue-600 hover:underline">
            ← Kembali ke Daftar Pembelian
        </a>
    </div>

    <!-- Alert Messages -->
    @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    <!-- Form -->
    <div class="bg-white rounded-lg shadow-md p-8">
        <form action="{{ route('admin.purchases.update', $purchase->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Supplier -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="supplier_id">
                        Supplier <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="supplier_id"
                        name="supplier_id"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        required
                    >
                        <option value="">Pilih Supplier</option>
                        @foreach($suppliers as $supplier)
                            <option value="{{ $supplier->id }}" {{ old('supplier_id', $purchase->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                {{ $supplier->nama_supplier }} ({{ $supplier->kode_supplier }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- No. Nota -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="no_nota">
                        No. Nota <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="no_nota"
                        type="text"
                        name="no_nota"
                        value="{{ old('no_nota', $purchase->no_nota) }}"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        required
                    >
                </div>

                <!-- Tanggal Nota -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="tgl_nota">
                        Tanggal Nota <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="tgl_nota"
                        type="date"
                        name="tgl_nota"
                        value="{{ old('tgl_nota', $purchase->tgl_nota->format('Y-m-d')) }}"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                        required
                    >
                </div>

                <!-- Diskon -->
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="diskon">
                        Diskon (Rp)
                    </label>
                    <input
                        id="diskon"
                        type="number"
                        name="diskon"
                        value="{{ old('diskon', $purchase->diskon) }}"
                        min="0"
                        step="0.01"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                    >
                </div>
            </div>

            <!-- Info Note -->
            <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mt-6">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-yellow-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm text-yellow-700">
                            <strong>Catatan:</strong> Untuk mengubah detail barang yang dibeli, silakan lihat detail transaksi. Edit ini hanya untuk informasi header transaksi.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-end space-x-4 mt-6">
                <a href="{{ route('admin.purchases.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Batal
                </a>
                <button
                    type="submit"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
                >
                    ✅ Update Transaksi
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
