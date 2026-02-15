@extends('layouts.main')

@section('title', 'Katalog Obat - Apotek Sehat')

@section('content')

<!-- Page Header with Animated Background -->
<section class="relative bg-gradient-to-r from-emerald-600 via-green-600 to-teal-600 py-20 overflow-hidden">
    <!-- Animated Decorations -->
    <div class="absolute top-0 left-0 w-64 h-64 bg-white/10 rounded-full blur-3xl animate-pulse"></div>
    <div class="absolute bottom-0 right-0 w-96 h-96 bg-white/10 rounded-full blur-3xl animate-pulse animation-delay-1000"></div>

    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center text-white">
            <!-- Breadcrumb -->
            <div class="flex items-center justify-center space-x-2 text-sm mb-4 opacity-90">
                <a href="{{ route('home') }}" class="hover:underline">Beranda</a>
                <i class="fas fa-chevron-right text-xs"></i>
                <span class="font-semibold">Katalog Obat</span>
            </div>

            <h1 class="text-5xl md:text-6xl font-bold mb-4 animate-fade-in-down">
                <i class="fas fa-capsules mr-3"></i>Katalog Obat
            </h1>
            <p class="text-xl opacity-90 max-w-2xl mx-auto animate-fade-in-up">
                Temukan obat yang Anda butuhkan dari <span class="font-bold">{{ \App\Models\Medicine::count() }}+</span> pilihan berkualitas
            </p>
        </div>
    </div>
</section>

<!-- Clean Search & Filter Section - TIDAK STICKY -->
<section class="bg-white shadow-md border-b">
    <div class="container mx-auto px-4 py-6">
        <form action="{{ route('catalog') }}" method="GET" id="searchForm">
            <!-- Main Search Row -->
            <div class="flex flex-col lg:flex-row gap-4 mb-4">
                <!-- Search Input with Icon -->
                <div class="flex-1 relative group">
                    <div class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400">
                        <i class="fas fa-search"></i>
                    </div>
                    <input
                        type="text"
                        name="search"
                        placeholder="Cari nama obat, kode obat, atau kategori..."
                        value="{{ request('search') }}"
                        class="w-full pl-12 pr-12 py-3.5 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all text-gray-700 placeholder-gray-400"
                        autocomplete="off"
                    >
                    @if(request('search'))
                        <button
                            type="button"
                            onclick="document.querySelector('input[name=search]').value=''; document.getElementById('searchForm').submit();"
                            class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-red-500 transition">
                            <i class="fas fa-times-circle"></i>
                        </button>
                    @endif
                </div>

                <!-- Search Button -->
                <button
                    type="submit"
                    class="bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white px-8 py-3.5 rounded-lg font-semibold transition shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                    <i class="fas fa-search"></i>
                    <span>Cari Obat</span>
                </button>
            </div>

            <!-- Advanced Filters Row -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Category Filter -->
                <div class="relative">
                    <select name="category" class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all text-gray-700 appearance-none cursor-pointer">
                        <option value="">Semua Kategori</option>
                        <option value="Obat Bebas" {{ request('category') == 'Obat Bebas' ? 'selected' : '' }}>Obat Bebas</option>
                        <option value="Vitamin" {{ request('category') == 'Vitamin' ? 'selected' : '' }}>Vitamin & Suplemen</option>
                        <option value="Antibiotik" {{ request('category') == 'Antibiotik' ? 'selected' : '' }}>Antibiotik</option>
                        <option value="Obat Batuk" {{ request('category') == 'Obat Batuk' ? 'selected' : '' }}>Obat Batuk</option>
                        <option value="Obat Maag" {{ request('category') == 'Obat Maag' ? 'selected' : '' }}>Obat Maag</option>
                        <option value="Diabetes" {{ request('category') == 'Diabetes' ? 'selected' : '' }}>Diabetes</option>
                        <option value="Hipertensi" {{ request('category') == 'Hipertensi' ? 'selected' : '' }}>Hipertensi</option>
                    </select>
                    <i class="fas fa-chevron-down absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                </div>

                <!-- Stock Filter -->
                <div class="relative">
                    <select name="stock" class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all text-gray-700 appearance-none cursor-pointer">
                        <option value="">Semua Stok</option>
                        <option value="available" {{ request('stock') == 'available' ? 'selected' : '' }}>Tersedia</option>
                        <option value="low" {{ request('stock') == 'low' ? 'selected' : '' }}>Stok Menipis</option>
                        <option value="empty" {{ request('stock') == 'empty' ? 'selected' : '' }}>Habis</option>
                    </select>
                    <i class="fas fa-chevron-down absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                </div>

                <!-- Sort -->
                <div class="relative">
                    <select name="sort" class="w-full px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 transition-all text-gray-700 appearance-none cursor-pointer">
                        <option value="">Urutkan</option>
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Nama A-Z</option>
                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Nama Z-A</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                        <option value="stock_asc" {{ request('sort') == 'stock_asc' ? 'selected' : '' }}>Stok Terendah</option>
                        <option value="stock_desc" {{ request('sort') == 'stock_desc' ? 'selected' : '' }}>Stok Tertinggi</option>
                    </select>
                    <i class="fas fa-chevron-down absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 pointer-events-none"></i>
                </div>

                <!-- Reset Button -->
                @if(request()->anyFilled(['search', 'category', 'stock', 'sort']))
                    <a href="{{ route('catalog') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-lg font-semibold transition flex items-center justify-center gap-2">
                        <i class="fas fa-redo"></i>
                        <span>Reset</span>
                    </a>
                @endif
            </div>

            <!-- Active Filters Tags -->
            @if(request()->anyFilled(['search', 'category', 'stock', 'sort']))
                <div class="mt-4 flex flex-wrap gap-2 items-center">
                    <span class="text-sm text-gray-600 font-medium">Filter aktif:</span>

                    @if(request('search'))
                        <span class="inline-flex items-center bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-sm font-medium">
                            <i class="fas fa-search mr-1 text-xs"></i>
                            "{{ request('search') }}"
                            <button type="button" onclick="document.querySelector('input[name=search]').value=''; document.getElementById('searchForm').submit();" class="ml-2 hover:text-emerald-900">
                                <i class="fas fa-times text-xs"></i>
                            </button>
                        </span>
                    @endif

                    @if(request('category'))
                        <span class="inline-flex items-center bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-medium">
                            {{ request('category') }}
                        </span>
                    @endif

                    @if(request('stock'))
                        <span class="inline-flex items-center bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm font-medium">
                            {{ ucfirst(request('stock')) }}
                        </span>
                    @endif

                    @if(request('sort'))
                        <span class="inline-flex items-center bg-orange-100 text-orange-700 px-3 py-1 rounded-full text-sm font-medium">
                            Sorted
                        </span>
                    @endif
                </div>
            @endif
        </form>
    </div>
</section>

<!-- Results Info Bar - Simple -->
<section class="bg-gray-50 py-3 border-b">
    <div class="container mx-auto px-4">
        <div class="flex flex-col md:flex-row justify-between items-center text-sm text-gray-600">
            <div>
                Menampilkan <span class="font-semibold text-emerald-600">{{ $medicines->firstItem() ?? 0 }}</span>
                - <span class="font-semibold text-emerald-600">{{ $medicines->lastItem() ?? 0 }}</span>
                dari <span class="font-semibold text-emerald-600">{{ $medicines->total() }}</span> obat
                @if(request('search'))
                    untuk <span class="font-semibold text-emerald-600">"{{ request('search') }}"</span>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Medicines Grid - Clean White Background -->
<section class="py-12 bg-gray-50" x-data="{ openModal: false, selectedMedicine: {} }">
    <div class="container mx-auto px-4">
        @if($medicines->count() > 0)
            <!-- Grid Layout -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
                @foreach($medicines as $medicine)
                    <div class="group bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-200 {{ $medicine->stok == 0 ? 'opacity-60' : '' }}">

                        <!-- Image Container - Simple - CLICKABLE -->
                        <div class="relative overflow-hidden bg-gray-50 p-8 h-48 cursor-pointer"
                             @click="openModal = true; selectedMedicine = {
                                 kode_obat: {{ json_encode($medicine->kode_obat) }},
                                 nama_obat: {{ json_encode($medicine->nama_obat) }},
                                 jenis: {{ json_encode($medicine->jenis) }},
                                 detail_obat: {{ json_encode($medicine->detail_obat ?? 'Tidak ada detail obat tersedia.') }},
                                 harga_jual: 'Rp {{ number_format($medicine->harga_jual, 0, ',', '.') }}',
                                 stok: '{{ $medicine->stok }} {{ $medicine->satuan ?? 'unit' }}',
                                 kategori: {{ json_encode($medicine->jenis) }}
                             }">
                            <div class="w-full h-full flex items-center justify-center">
                                <i class="fas fa-pills text-6xl text-emerald-500 group-hover:scale-110 transition-transform duration-300"></i>
                            </div>
                            <!-- Click Overlay Hint -->
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition-all duration-300 flex items-center justify-center">
                                <div class="opacity-0 group-hover:opacity-100 transition-opacity duration-300 bg-white rounded-full px-4 py-2 shadow-lg">
                                    <span class="text-sm font-semibold text-emerald-600">
                                        <i class="fas fa-info-circle mr-1"></i>Lihat Detail
                                    </span>
                                </div>
                            </div>

                            <!-- Stock Badge - Minimalis -->
                            @if($medicine->stok > 0)
                                <div class="absolute top-3 right-3">
                                    <span class="bg-green-500 text-white px-2.5 py-1 rounded-full text-xs font-semibold">
                                        <i class="fas fa-check mr-1"></i>Ready
                                    </span>
                                </div>
                            @else
                                <div class="absolute top-3 right-3">
                                    <span class="bg-red-500 text-white px-2.5 py-1 rounded-full text-xs font-semibold">
                                        Habis
                                    </span>
                                </div>
                            @endif

                            <!-- Category Badge - Top Left -->
                            <div class="absolute top-3 left-3">
                                <span class="bg-emerald-600 text-white px-2.5 py-1 rounded-lg text-xs font-semibold">
                                    {{ $medicine->jenis }}
                                </span>
                            </div>
                        </div>

                        <!-- Card Content - Clean -->
                        <div class="p-5">
                            <!-- Medicine Code -->
                            <div class="text-xs text-gray-500 mb-2">
                                <i class="fas fa-barcode mr-1"></i>{{ $medicine->kode_obat }}
                            </div>

                            <!-- Medicine Name -->
                            <h3 class="text-lg font-bold text-gray-800 mb-3 line-clamp-2 group-hover:text-emerald-600 transition min-h-[3.5rem]">
                                {{ $medicine->nama_obat }}
                            </h3>

                            <!-- Stock Info -->
                            <div class="flex items-center justify-between mb-3 text-sm">
                                <span class="text-gray-600">
                                    <i class="fas fa-boxes mr-1"></i>Stok
                                </span>
                                @if($medicine->stok > 0)
                                    <span class="font-semibold {{ $medicine->stok < 10 ? 'text-yellow-600' : 'text-green-600' }}">
                                        {{ $medicine->stok }} {{ $medicine->satuan }}
                                        @if($medicine->stok < 10)
                                            <i class="fas fa-exclamation-triangle text-xs ml-1"></i>
                                        @endif
                                    </span>
                                @else
                                    <span class="font-semibold text-red-600">Habis</span>
                                @endif
                            </div>

                            <!-- Price Section -->
                            <div class="border-t pt-3">
                                <div class="flex items-end justify-between">
                                    <div>
                                        <div class="text-xs text-gray-500 mb-1">Harga</div>
                                        <div class="text-2xl font-bold text-emerald-600">
                                            Rp {{ number_format($medicine->harga_jual, 0, ',', '.') }}
                                        </div>
                                        <div class="text-xs text-gray-400 mt-0.5">per {{ $medicine->satuan }}</div>
                                    </div>

                                    <!-- Action Button -->
                                    @if($medicine->stok > 0)
                                        <button @click="openModal = true; selectedMedicine = {
                                                kode_obat: {{ json_encode($medicine->kode_obat) }},
                                                nama_obat: {{ json_encode($medicine->nama_obat) }},
                                                jenis: {{ json_encode($medicine->jenis) }},
                                                detail_obat: {{ json_encode($medicine->detail_obat ?? 'Tidak ada detail obat tersedia.') }},
                                                harga_jual: 'Rp {{ number_format($medicine->harga_jual, 0, ',', '.') }}',
                                                stok: '{{ $medicine->stok }} {{ $medicine->satuan ?? 'unit' }}',
                                                kategori: {{ json_encode($medicine->jenis) }}
                                            }"
                                            class="bg-emerald-600 hover:bg-emerald-700 text-white w-11 h-11 rounded-full flex items-center justify-center transition shadow-md hover:shadow-lg">
                                            <i class="fas fa-info"></i>
                                        </button>
                                    @else
                                        <button disabled class="bg-gray-300 text-gray-500 w-11 h-11 rounded-full flex items-center justify-center cursor-not-allowed">
                                            <i class="fas fa-ban"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Simple Pagination -->
            <div class="mt-8">
                {{ $medicines->appends(request()->query())->links('pagination::tailwind') }}
            </div>

        @else
            <!-- Empty State - Clean -->
            <div class="text-center py-16 bg-white rounded-xl shadow-md">
                <div class="text-6xl text-gray-300 mb-4">
                    <i class="fas fa-search"></i>
                </div>
                <h3 class="text-2xl font-bold text-gray-700 mb-2">Obat Tidak Ditemukan</h3>
                <p class="text-gray-500 mb-6">
                    Tidak ada obat yang sesuai dengan pencarian Anda.
                </p>
                <a href="{{ route('catalog') }}" class="inline-flex items-center bg-emerald-600 hover:bg-emerald-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                    <i class="fas fa-redo mr-2"></i>Reset Pencarian
                </a>
            </div>
        @endif

        <!-- Modal Detail Obat -->
        <div x-show="openModal"
             x-cloak
             @click.away="openModal = false"
             class="fixed inset-0 z-50 overflow-y-auto"
             style="display: none;">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" @click="openModal = false"></div>

            <!-- Modal Content -->
            <div class="flex items-center justify-center min-h-screen p-4">
                <div class="relative bg-white rounded-2xl shadow-2xl max-w-2xl w-full transform transition-all"
                     @click.stop>

                    <!-- Modal Header -->
                    <div class="bg-gradient-to-r from-emerald-600 to-green-600 text-white px-6 py-4 rounded-t-2xl">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="bg-white bg-opacity-20 p-2 rounded-lg">
                                    <i class="fas fa-pills text-2xl"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-bold" x-text="selectedMedicine.nama_obat"></h3>
                                    <p class="text-sm opacity-90" x-text="selectedMedicine.kode_obat"></p>
                                </div>
                            </div>
                            <button @click="openModal = false"
                                    class="text-white hover:bg-white hover:bg-opacity-20 rounded-full p-2 transition">
                                <i class="fas fa-times text-xl"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Modal Body -->
                    <div class="p-6 max-h-[60vh] overflow-y-auto">
                        <!-- Info Grid -->
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div class="bg-blue-50 rounded-lg p-4">
                                <p class="text-xs text-blue-600 font-semibold uppercase mb-1">Jenis Obat</p>
                                <p class="text-lg font-bold text-gray-800" x-text="selectedMedicine.jenis"></p>
                            </div>
                            <div class="bg-purple-50 rounded-lg p-4">
                                <p class="text-xs text-purple-600 font-semibold uppercase mb-1">Kategori</p>
                                <p class="text-lg font-bold text-gray-800" x-text="selectedMedicine.kategori"></p>
                            </div>
                            <div class="bg-green-50 rounded-lg p-4">
                                <p class="text-xs text-green-600 font-semibold uppercase mb-1">Harga</p>
                                <p class="text-lg font-bold text-emerald-600" x-text="selectedMedicine.harga_jual"></p>
                            </div>
                            <div class="bg-yellow-50 rounded-lg p-4">
                                <p class="text-xs text-yellow-600 font-semibold uppercase mb-1">Stok Tersedia</p>
                                <p class="text-lg font-bold text-gray-800" x-text="selectedMedicine.stok"></p>
                            </div>
                        </div>

                        <!-- Detail Obat Section -->
                        <div class="bg-gradient-to-br from-emerald-50 to-green-50 rounded-xl p-5 border-l-4 border-emerald-500">
                            <div class="flex items-start space-x-3 mb-3">
                                <div class="bg-emerald-500 text-white p-2 rounded-lg">
                                    <i class="fas fa-info-circle"></i>
                                </div>
                                <div class="flex-1">
                                    <h4 class="text-lg font-bold text-gray-800 mb-2">Detail & Keterangan Obat</h4>
                                    <div class="prose prose-sm max-w-none">
                                        <p class="text-gray-700 leading-relaxed whitespace-pre-line"
                                           x-text="selectedMedicine.detail_obat"></p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Warning Note -->
                        <div class="mt-4 bg-orange-50 border-l-4 border-orange-500 p-4 rounded">
                            <div class="flex items-start">
                                <i class="fas fa-exclamation-triangle text-orange-500 mt-1 mr-3"></i>
                                <div class="text-sm text-orange-800">
                                    <p class="font-semibold mb-1">Perhatian</p>
                                    <p>Gunakan obat sesuai resep dokter. Konsultasikan dengan apoteker atau tenaga kesehatan profesional sebelum mengonsumsi obat.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="bg-gray-50 px-6 py-4 rounded-b-2xl flex justify-between items-center">
                        <button @click="openModal = false"
                                class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-6 py-2.5 rounded-lg font-semibold transition">
                            <i class="fas fa-times mr-2"></i>Tutup
                        </button>
                        <button class="bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white px-6 py-2.5 rounded-lg font-semibold transition shadow-md hover:shadow-lg">
                            <i class="fas fa-phone-alt mr-2"></i>Hubungi Apotek
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Quick Access - Hijau Section -->
<section class="py-16 bg-gradient-to-br from-emerald-600 via-green-600 to-teal-600">
    <div class="container mx-auto px-4">
        <div class="text-center mb-10">
            <h2 class="text-3xl font-bold text-white mb-2">
                <i class="fas fa-layer-group mr-2"></i>Kategori Populer
            </h2>
            <p class="text-white opacity-90">Jelajahi obat berdasarkan kategori</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
            <!-- Obat Bebas -->
            <a href="{{ route('catalog', ['category' => 'Obat Bebas']) }}" class="group bg-white/95 hover:bg-white rounded-xl p-5 text-center transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <div class="bg-emerald-100 w-16 h-16 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition">
                    <i class="fas fa-pills text-3xl text-emerald-600"></i>
                </div>
                <h3 class="font-bold text-gray-800 text-sm">Obat Bebas</h3>
            </a>

            <!-- Vitamin -->
            <a href="{{ route('catalog', ['category' => 'Vitamin']) }}" class="group bg-white/95 hover:bg-white rounded-xl p-5 text-center transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <div class="bg-blue-100 w-16 h-16 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition">
                    <i class="fas fa-capsules text-3xl text-blue-600"></i>
                </div>
                <h3 class="font-bold text-gray-800 text-sm">Vitamin</h3>
            </a>

            <!-- Antibiotik -->
            <a href="{{ route('catalog', ['category' => 'Antibiotik']) }}" class="group bg-white/95 hover:bg-white rounded-xl p-5 text-center transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <div class="bg-purple-100 w-16 h-16 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition">
                    <i class="fas fa-syringe text-3xl text-purple-600"></i>
                </div>
                <h3 class="font-bold text-gray-800 text-sm">Antibiotik</h3>
            </a>

            <!-- Obat Batuk -->
            <a href="{{ route('catalog', ['category' => 'Obat Batuk']) }}" class="group bg-white/95 hover:bg-white rounded-xl p-5 text-center transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <div class="bg-orange-100 w-16 h-16 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition">
                    <i class="fas fa-prescription-bottle text-3xl text-orange-600"></i>
                </div>
                <h3 class="font-bold text-gray-800 text-sm">Obat Batuk</h3>
            </a>

            <!-- Obat Maag -->
            <a href="{{ route('catalog', ['category' => 'Obat Maag']) }}" class="group bg-white/95 hover:bg-white rounded-xl p-5 text-center transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <div class="bg-red-100 w-16 h-16 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition">
                    <i class="fas fa-tablets text-3xl text-red-600"></i>
                </div>
                <h3 class="font-bold text-gray-800 text-sm">Obat Maag</h3>
            </a>

            <!-- Diabetes -->
            <a href="{{ route('catalog', ['category' => 'Diabetes']) }}" class="group bg-white/95 hover:bg-white rounded-xl p-5 text-center transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <div class="bg-teal-100 w-16 h-16 rounded-xl flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition">
                    <i class="fas fa-heartbeat text-3xl text-teal-600"></i>
                </div>
                <h3 class="font-bold text-gray-800 text-sm">Diabetes</h3>
            </a>
        </div>
    </div>
</section>

<!-- Custom Styles -->
<style>
    [x-cloak] {
        display: none !important;
    }

    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .animation-delay-1000 {
        animation-delay: 1s;
    }

    @keyframes fade-in-down {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fade-in-up {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fade-in-down {
        animation: fade-in-down 0.6s ease-out;
    }

    .animate-fade-in-up {
        animation: fade-in-up 0.6s ease-out;
    }

    select {
        background-image: none;
    }

    html {
        scroll-behavior: smooth;
    }
</style>

@endsection
