@extends('layouts.admin')

@section('title', 'Tambah Obat - Admin')
@section('breadcrumb', 'Tambah Obat')

@section('content')

<div class="max-w-3xl mx-auto">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">💊 Tambah Obat Baru</h1>
        <a href="{{ route('admin.medicines.index') }}" class="text-blue-600 hover:underline">
            ← Kembali ke Daftar Obat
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
        <form method="POST" action="{{ route('admin.medicines.store') }}">
            @csrf

            <div class="grid grid-cols-1 gap-6">
                <!-- Nama Obat -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="nama_obat">
                        Nama Obat <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="nama_obat"
                        type="text"
                        name="nama_obat"
                        value="{{ old('nama_obat') }}"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('nama_obat') border-red-500 @enderror"
                        placeholder="Paracetamol 500mg"
                        required
                    >
                </div>

                <!-- Jenis -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="jenis">
                        Jenis Obat <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="jenis"
                        name="jenis"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('jenis') border-red-500 @enderror"
                        required
                    >
                        <option value="">Pilih Jenis</option>
                        <option value="Tablet" {{ old('jenis') == 'Tablet' ? 'selected' : '' }}>Tablet</option>
                        <option value="Kapsul" {{ old('jenis') == 'Kapsul' ? 'selected' : '' }}>Kapsul</option>
                        <option value="Sirup" {{ old('jenis') == 'Sirup' ? 'selected' : '' }}>Sirup</option>
                        <option value="Salep" {{ old('jenis') == 'Salep' ? 'selected' : '' }}>Salep</option>
                        <option value="Injeksi" {{ old('jenis') == 'Injeksi' ? 'selected' : '' }}>Injeksi</option>
                        <option value="Drops" {{ old('jenis') == 'Drops' ? 'selected' : '' }}>Drops</option>
                        <option value="Lainnya" {{ old('jenis') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <!-- Detail Obat -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="detail_obat">
                        Detail / Keterangan Obat
                    </label>
                    <textarea
                        id="detail_obat"
                        name="detail_obat"
                        rows="4"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('detail_obat') border-red-500 @enderror"
                        placeholder="Contoh: Digunakan untuk menurunkan demam dan meredakan nyeri ringan hingga sedang. Komposisi: Paracetamol 500mg. Indikasi: Analgesik dan antipiretik."
                    >{{ old('detail_obat') }}</textarea>
                    <p class="text-gray-600 text-xs mt-1">Isi dengan kegunaan obat, komposisi, indikasi, atau informasi penting lainnya</p>
                </div>

                <!-- Harga Jual -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="harga_jual">
                        Harga Jual (Rp) <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="harga_jual"
                        type="number"
                        name="harga_jual"
                        value="{{ old('harga_jual') }}"
                        min="0"
                        step="0.01"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('harga_jual') border-red-500 @enderror"
                        placeholder="15000"
                        required
                    >
                    <p class="text-gray-600 text-xs mt-1">Harga jual obat kepada customer</p>
                </div>

                <!-- Status -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="status">
                        Status Obat <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="status"
                        name="status"
                        class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline @error('status') border-red-500 @enderror"
                        required
                    >
                        <option value="aktif" {{ old('status', 'aktif') == 'aktif' ? 'selected' : '' }}>Aktif (Tersedia untuk dijual)</option>
                        <option value="nonaktif" {{ old('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif (Tidak ditampilkan)</option>
                    </select>
                    <p class="text-gray-600 text-xs mt-1">Obat dengan status aktif akan ditampilkan di katalog public</p>
                </div>
            </div>

            <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded">
                <p class="text-sm text-blue-700">
                    ℹ️ Kode obat akan di-generate otomatis dengan format OBT-XXXXXX
                </p>
            </div>

            <!-- Submit Button -->
            <div class="flex items-center justify-end space-x-4 mt-6">
                <a href="{{ route('admin.medicines.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Batal
                </a>
                <button
                    type="submit"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
                >
                    ✅ Simpan Obat
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
