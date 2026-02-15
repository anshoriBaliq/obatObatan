@extends('layouts.admin')

@section('title', 'Tambah Pelanggan - Admin')
@section('breadcrumb', 'Tambah Pelanggan')

@section('content')

<!-- Header -->
<div class="flex items-center mb-6">
    <a href="{{ route('admin.customers.index') }}" class="text-blue-500 hover:text-blue-700 mr-4">
        <i class="fas fa-arrow-left text-2xl"></i>
    </a>
    <div>
        <h1 class="text-3xl font-bold text-gray-800">➕ Tambah Pelanggan Baru</h1>
        <p class="text-gray-600 mt-1">Isi form untuk menambahkan pelanggan baru</p>
    </div>
</div>

<!-- Info Box -->
<div class="bg-blue-50 border-l-4 border-blue-500 text-blue-700 p-4 rounded mb-6 shadow-md" role="alert">
    <div class="flex items-start">
        <svg class="w-6 h-6 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
        </svg>
        <div>
            <p class="font-bold">Kode Pelanggan Otomatis</p>
            <p class="text-sm">Kode pelanggan akan di-generate otomatis dengan format <span class="font-mono font-semibold">PLG-XXXXXX</span> setelah Anda menyimpan data.</p>
        </div>
    </div>
</div>

<!-- Form Card -->
<div class="bg-white rounded-lg shadow-md p-8">
    <form method="POST" action="{{ route('admin.customers.store') }}">
        @csrf

        <!-- Nama Pelanggan -->
        <div class="mb-6">
            <label for="nama_pelanggan" class="block text-gray-700 text-sm font-bold mb-2">
                👤 Nama Pelanggan <span class="text-red-500">*</span>
            </label>
            <input type="text"
                   name="nama_pelanggan"
                   id="nama_pelanggan"
                   value="{{ old('nama_pelanggan') }}"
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
                      required>{{ old('alamat') }}</textarea>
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
                   value="{{ old('kota') }}"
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
                   value="{{ old('no_telp') }}"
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
                    class="bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-lg shadow-lg transition transform hover:scale-105">
                ✅ Simpan Pelanggan
            </button>
        </div>
    </form>
</div>

<!-- Tips Box -->
<div class="bg-yellow-50 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded mt-6 shadow-md">
    <div class="flex items-start">
        <svg class="w-6 h-6 mr-3 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
        </svg>
        <div>
            <p class="font-bold">💡 Tips</p>
            <ul class="text-sm mt-1 list-disc list-inside space-y-1">
                <li>Pastikan nomor telepon aktif dan bisa dihubungi</li>
                <li>Alamat yang lengkap memudahkan pengiriman produk</li>
                <li>Data pelanggan dapat diubah sewaktu-waktu</li>
            </ul>
        </div>
    </div>
</div>

@endsection
