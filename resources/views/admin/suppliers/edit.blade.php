@extends('layouts.admin')

@section('title', 'Edit Supplier - Admin')
@section('breadcrumb', 'Edit Supplier')

@section('content')

<div class="max-w-2xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">✏️ Edit Supplier: {{ $supplier->nama_supplier }}</h1>
        <a href="{{ route('admin.suppliers.index') }}" class="text-blue-600 hover:underline">
            ← Kembali ke Daftar Supplier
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

    <!-- Form -->
    <div class="bg-white rounded-lg shadow-md p-8">
        <form method="POST" action="{{ route('admin.suppliers.update', $supplier->id) }}">
            @csrf
            @method('PUT')

            <!-- Kode Supplier (Read Only) -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="kode_supplier">
                    Kode Supplier
                </label>
                <input
                    id="kode_supplier"
                    type="text"
                    value="{{ $supplier->kode_supplier }}"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight bg-gray-100"
                    readonly
                    disabled
                >
                <p class="text-gray-600 text-xs mt-1">Kode supplier tidak dapat diubah</p>
            </div>

            <!-- Nama Supplier -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="nama_supplier">
                    Nama Supplier <span class="text-red-500">*</span>
                </label>
                <input
                    id="nama_supplier"
                    type="text"
                    name="nama_supplier"
                    value="{{ old('nama_supplier', $supplier->nama_supplier) }}"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('nama_supplier') border-red-500 @enderror"
                    required
                >
            </div>

            <!-- Alamat -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="alamat">
                    Alamat <span class="text-red-500">*</span>
                </label>
                <textarea
                    id="alamat"
                    name="alamat"
                    rows="3"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('alamat') border-red-500 @enderror"
                    required
                >{{ old('alamat', $supplier->alamat) }}</textarea>
            </div>

            <!-- Kota -->
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="kota">
                    Kota <span class="text-red-500">*</span>
                </label>
                <input
                    id="kota"
                    type="text"
                    name="kota"
                    value="{{ old('kota', $supplier->kota) }}"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('kota') border-red-500 @enderror"
                    required
                >
            </div>

            <!-- No. Telp -->
            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="no_telp">
                    No. Telepon <span class="text-red-500">*</span>
                </label>
                <input
                    id="no_telp"
                    type="text"
                    name="no_telp"
                    value="{{ old('no_telp', $supplier->no_telp) }}"
                    class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('no_telp') border-red-500 @enderror"
                    required
                >
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-end space-x-4">
                <a href="{{ route('admin.suppliers.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Batal
                </a>
                <button
                    type="submit"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
                >
                    ✅ Update Supplier
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
