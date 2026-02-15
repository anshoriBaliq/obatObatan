@extends('layouts.admin')

@section('title', 'Edit Pelanggan - Admin')
@section('breadcrumb', 'Edit Pelanggan')

@section('content')

<!-- Header -->
<div class="flex items-center mb-6">
    <a href="{{ route('admin.customers.index') }}" class="text-blue-500 hover:text-blue-700 mr-4">
        <i class="fas fa-arrow-left text-2xl"></i>
    </a>
    <div>
        <h1 class="text-3xl font-bold text-gray-800">✏️ Edit Pelanggan</h1>
        <p class="text-gray-600 mt-1">Perbarui informasi pelanggan</p>
    </div>
</div>

<!-- Kode Pelanggan Box -->
<div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-lg shadow-lg p-6 mb-6">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-blue-100 text-sm font-semibold uppercase">Kode Pelanggan</p>
            <p class="text-3xl font-bold font-mono mt-1">{{ $customer->kode_pelanggan }}</p>
        </div>
        <div class="text-6xl opacity-50">
            <i class="fas fa-id-card"></i>
        </div>
    </div>
    <p class="text-blue-100 text-sm mt-2">
        <i class="fas fa-info-circle"></i> Kode pelanggan tidak dapat diubah
    </p>
</div>

<!-- Form Card -->
<div class="bg-white rounded-lg shadow-md p-8">
    <form method="POST" action="{{ route('admin.customers.update', $customer->id) }}">
        @csrf
        @method('PUT')

        <!-- Nama Pelanggan -->
        <div class="mb-6">
            <label for="nama_pelanggan" class="block text-gray-700 text-sm font-bold mb-2">
                👤 Nama Pelanggan <span class="text-red-500">*</span>
            </label>
            <input type="text"
                   name="nama_pelanggan"
                   id="nama_pelanggan"
                   value="{{ old('nama_pelanggan', $customer->nama_pelanggan) }}"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('nama_pelanggan') border-red-500 @enderror"
                   placeholder="Contoh: John Doe"
                   required>
            @error('nama_pelanggan')
                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <!-- Alamat -->
        <div class="mb-6">
            <label for="alamat" class="block text-gray-700 text-sm font-bold mb-2">
                📍 Alamat Lengkap <span class="text-red-500">*</span>
            </label>
            <textarea name="alamat"
                      id="alamat"
                      rows="3"
                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('alamat') border-red-500 @enderror"
                      placeholder="Contoh: Jl. Sudirman No. 123, RT 01 RW 02"
                      required>{{ old('alamat', $customer->alamat) }}</textarea>
            @error('alamat')
                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <!-- Kota -->
        <div class="mb-6">
            <label for="kota" class="block text-gray-700 text-sm font-bold mb-2">
                🏙️ Kota <span class="text-red-500">*</span>
            </label>
            <input type="text"
                   name="kota"
                   id="kota"
                   value="{{ old('kota', $customer->kota) }}"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('kota') border-red-500 @enderror"
                   placeholder="Contoh: Jakarta"
                   required>
            @error('kota')
                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
            @enderror
        </div>

        <!-- No. Telepon -->
        <div class="mb-6">
            <label for="no_telp" class="block text-gray-700 text-sm font-bold mb-2">
                📞 No. Telepon <span class="text-red-500">*</span>
            </label>
            <input type="text"
                   name="no_telp"
                   id="no_telp"
                   value="{{ old('no_telp', $customer->no_telp) }}"
                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('no_telp') border-red-500 @enderror"
                   placeholder="Contoh: 081234567890"
                   required>
            @error('no_telp')
                <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
            @enderror
            <p class="text-gray-500 text-sm mt-1">
                <i class="fas fa-info-circle"></i> Masukkan nomor telepon yang bisa dihubungi
            </p>
        </div>

        <!-- Action Buttons -->
        <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
            <a href="{{ route('admin.customers.index') }}"
               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-3 px-8 rounded-lg transition transform hover:scale-105">
                ❌ Batal
            </a>
            <button type="submit"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition transform hover:scale-105">
                💾 Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<!-- Customer History Info -->
@if($customer->sales()->count() > 0)
<div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded mt-6 shadow-md">
    <div class="flex items-start">
        <svg class="w-6 h-6 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
        </svg>
        <div>
            <p class="font-bold">📊 Riwayat Transaksi</p>
            <p class="text-sm mt-1">
                Pelanggan ini memiliki <span class="font-semibold">{{ $customer->sales()->count() }} transaksi</span>.
                <a href="{{ route('admin.customers.show', $customer->id) }}" class="underline hover:text-green-900">Lihat detail →</a>
            </p>
        </div>
    </div>
</div>
@else
<div class="bg-yellow-50 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded mt-6 shadow-md">
    <div class="flex items-start">
        <svg class="w-6 h-6 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
        </svg>
        <div>
            <p class="font-bold">⚠️ Info</p>
            <p class="text-sm mt-1">Pelanggan ini belum memiliki riwayat transaksi.</p>
        </div>
    </div>
</div>
@endif

@endsection
