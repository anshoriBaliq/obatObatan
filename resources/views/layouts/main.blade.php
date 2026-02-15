<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Apotek Sehat - Solusi Kesehatan Terpercaya">
    <title>@yield('title', 'Apotek Sehat - Solusi Kesehatan Terpercaya')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Custom Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            300: '#86efac',
                            400: '#4ade80',
                            500: '#10b981', // Emerald Green
                            600: '#059669',
                            700: '#047857',
                            800: '#065f46',
                            900: '#064e3b',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js for Dropdown -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: #10b981;
            border-radius: 5px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #059669;
        }
    </style>

    @stack('styles')
</head>
<body class="bg-gray-50 font-sans antialiased">

    <!-- Navbar -->
    <nav x-data="{ open: false, userMenuOpen: false }" class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">

                <!-- Logo -->
                <div class="flex items-center space-x-3">
                    <div class="bg-gradient-to-br from-primary-500 to-primary-600 p-2 rounded-lg">
                        <i class="fas fa-pills text-white text-2xl"></i>
                    </div>
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-gray-800 hover:text-primary-600 transition">
                        <span class="text-primary-600">Apotek</span> Sehat
                    </a>
                </div>

                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-primary-600 font-medium transition duration-300 {{ request()->routeIs('home') ? 'text-primary-600 border-b-2 border-primary-600' : '' }}">
                        <i class="fas fa-home mr-1"></i> Beranda
                    </a>
                    <a href="{{ route('catalog') }}" class="text-gray-700 hover:text-primary-600 font-medium transition duration-300 {{ request()->routeIs('catalog') ? 'text-primary-600 border-b-2 border-primary-600' : '' }}">
                        <i class="fas fa-capsules mr-1"></i> Katalog
                    </a>
                    <a href="{{ route('check-stock') }}" class="text-gray-700 hover:text-primary-600 font-medium transition duration-300 {{ request()->routeIs('check-stock') ? 'text-primary-600 border-b-2 border-primary-600' : '' }}">
                        <i class="fas fa-boxes mr-1"></i> Cek Stok
                    </a>
                </div>

                <!-- Auth Buttons (Desktop) -->
                <div class="hidden md:flex items-center space-x-4">
                    @auth
                        <!-- User Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2 bg-primary-500 hover:bg-primary-600 text-white px-4 py-2 rounded-full font-medium transition duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                                <i class="fas fa-user-circle text-xl"></i>
                                <span>{{ auth()->user()->name }}</span>
                                <i class="fas fa-chevron-down text-sm" :class="{'rotate-180': open}"></i>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="open"
                                 @click.away="open = false"
                                 x-transition:enter="transition ease-out duration-200"
                                 x-transition:enter-start="opacity-0 transform scale-95"
                                 x-transition:enter-end="opacity-100 transform scale-100"
                                 x-transition:leave="transition ease-in duration-150"
                                 x-transition:leave-start="opacity-100 transform scale-100"
                                 x-transition:leave-end="opacity-0 transform scale-95"
                                 class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-xl py-2 border border-gray-100"
                                 style="display: none;">

                                <!-- User Info -->
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p class="text-sm text-gray-500">Masuk sebagai</p>
                                    <p class="text-sm font-bold text-gray-800 truncate">{{ auth()->user()->email }}</p>
                                    <p class="text-xs text-primary-600 font-semibold mt-1 uppercase">
                                        <i class="fas fa-shield-alt mr-1"></i>{{ auth()->user()->role }}
                                    </p>
                                </div>

                                <!-- Menu Items -->
                                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-primary-50 hover:text-primary-700 transition">
                                    <i class="fas fa-tachometer-alt w-5"></i>
                                    <span class="ml-3">Dashboard</span>
                                </a>

                                {{-- Profile Link Berdasarkan Role --}}
                                @if(auth()->user()->role === 'admin')
                                    <a href="{{ route('admin.profile') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-primary-50 hover:text-primary-700 transition">
                                        <i class="fas fa-user w-5"></i>
                                        <span class="ml-3">Profil Saya</span>
                                    </a>
                                @elseif(auth()->user()->role === 'kasir')
                                    <a href="{{ route('kasir.profile') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-primary-50 hover:text-primary-700 transition">
                                        <i class="fas fa-user w-5"></i>
                                        <span class="ml-3">Profil Saya</span>
                                    </a>
                                @elseif(auth()->user()->role === 'owner')
                                    <a href="{{ route('owner.profile') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-primary-50 hover:text-primary-700 transition">
                                        <i class="fas fa-user w-5"></i>
                                        <span class="ml-3">Profil Saya</span>
                                    </a>
                                @endif

                                <div class="border-t border-gray-100 my-2"></div>

                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="flex items-center w-full px-4 py-3 text-red-600 hover:bg-red-50 transition">
                                        <i class="fas fa-sign-out-alt w-5"></i>
                                        <span class="ml-3 font-medium">Keluar</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <!-- Login Button -->
                        <a href="{{ route('login') }}" class="bg-primary-500 hover:bg-primary-600 text-white px-6 py-2.5 rounded-full font-semibold transition duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                            <i class="fas fa-sign-in-alt mr-2"></i> Masuk
                        </a>
                        <a href="{{ route('register') }}" class="border-2 border-primary-500 text-primary-600 hover:bg-primary-500 hover:text-white px-6 py-2.5 rounded-full font-semibold transition duration-300">
                            <i class="fas fa-user-plus mr-2"></i> Daftar
                        </a>
                    @endauth
                </div>

                <!-- Hamburger Menu (Mobile) -->
                <button @click="open = !open" class="md:hidden text-gray-700 hover:text-primary-600 focus:outline-none">
                    <i class="fas fa-bars text-2xl" x-show="!open"></i>
                    <i class="fas fa-times text-2xl" x-show="open" style="display: none;"></i>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div x-show="open"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 transform -translate-y-4"
                 x-transition:enter-end="opacity-100 transform translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 transform translate-y-0"
                 x-transition:leave-end="opacity-0 transform -translate-y-4"
                 class="md:hidden pb-4 border-t border-gray-100 mt-2"
                 style="display: none;">

                <div class="flex flex-col space-y-2 mt-4">
                    <a href="{{ route('home') }}" class="px-4 py-3 text-gray-700 hover:bg-primary-50 hover:text-primary-600 rounded-lg transition {{ request()->routeIs('home') ? 'bg-primary-50 text-primary-600' : '' }}">
                        <i class="fas fa-home mr-2"></i> Beranda
                    </a>
                    <a href="{{ route('catalog') }}" class="px-4 py-3 text-gray-700 hover:bg-primary-50 hover:text-primary-600 rounded-lg transition {{ request()->routeIs('catalog') ? 'bg-primary-50 text-primary-600' : '' }}">
                        <i class="fas fa-capsules mr-2"></i> Katalog
                    </a>
                    <a href="{{ route('check-stock') }}" class="px-4 py-3 text-gray-700 hover:bg-primary-50 hover:text-primary-600 rounded-lg transition {{ request()->routeIs('check-stock') ? 'bg-primary-50 text-primary-600' : '' }}">
                        <i class="fas fa-boxes mr-2"></i> Cek Stok
                    </a>

                    @auth
                        <div class="border-t border-gray-200 my-2"></div>
                        <div class="px-4 py-2">
                            <p class="text-sm text-gray-500">Masuk sebagai</p>
                            <p class="text-sm font-bold text-gray-800">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-primary-600 font-semibold uppercase mt-1">
                                <i class="fas fa-shield-alt mr-1"></i>{{ auth()->user()->role }}
                            </p>
                        </div>
                        <a href="{{ route('dashboard') }}" class="px-4 py-3 text-gray-700 hover:bg-primary-50 hover:text-primary-600 rounded-lg transition">
                            <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                        </a>

                        @php
                            $profileRoute = match(auth()->user()->role) {
                                'admin' => 'admin.profile',
                                'kasir' => 'kasir.profile',
                                'owner' => 'owner.profile',
                                default => null,
                            };
                        @endphp

                        @if($profileRoute)
                            <a href="{{ route($profileRoute) }}" class="px-4 py-3 text-gray-700 hover:bg-primary-50 hover:text-primary-600 rounded-lg transition">
                                <i class="fas fa-user mr-2"></i> Profil Saya
                            </a>
                        @endif

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-3 text-red-600 hover:bg-red-50 rounded-lg transition">
                                <i class="fas fa-sign-out-alt mr-2"></i> Keluar
                            </button>
                        </form>
                    @else
                        <div class="border-t border-gray-200 my-2"></div>
                        <a href="{{ route('login') }}" class="mx-4 text-center bg-primary-500 hover:bg-primary-600 text-white px-6 py-3 rounded-full font-semibold transition shadow-lg">
                            <i class="fas fa-sign-in-alt mr-2"></i> Masuk
                        </a>
                        <a href="{{ route('register') }}" class="mx-4 text-center border-2 border-primary-500 text-primary-600 hover:bg-primary-500 hover:text-white px-6 py-3 rounded-full font-semibold transition">
                            <i class="fas fa-user-plus mr-2"></i> Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="min-h-screen">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-900 text-gray-300 py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">

                <!-- About -->
                <div class="col-span-1 md:col-span-2">
                    <div class="flex items-center space-x-3 mb-4">
                        <div class="bg-gradient-to-br from-primary-500 to-primary-600 p-2 rounded-lg">
                            <i class="fas fa-pills text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white">
                            <span class="text-primary-500">Apotek</span> Sehat
                        </h3>
                    </div>
                    <p class="text-gray-400 leading-relaxed mb-4">
                        Solusi kesehatan terpercaya untuk keluarga Indonesia. Menyediakan obat-obatan berkualitas dengan harga terjangkau dan pelayanan profesional.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="bg-gray-800 hover:bg-primary-600 w-10 h-10 rounded-full flex items-center justify-center transition duration-300">
                            <i class="fab fa-facebook-f text-white"></i>
                        </a>
                        <a href="#" class="bg-gray-800 hover:bg-primary-600 w-10 h-10 rounded-full flex items-center justify-center transition duration-300">
                            <i class="fab fa-instagram text-white"></i>
                        </a>
                        <a href="#" class="bg-gray-800 hover:bg-primary-600 w-10 h-10 rounded-full flex items-center justify-center transition duration-300">
                            <i class="fab fa-whatsapp text-white"></i>
                        </a>
                        <a href="#" class="bg-gray-800 hover:bg-primary-600 w-10 h-10 rounded-full flex items-center justify-center transition duration-300">
                            <i class="fab fa-twitter text-white"></i>
                        </a>
                    </div>
                </div>

                <!-- Quick Links -->
                <div>
                    <h4 class="text-white font-bold mb-4 text-lg">Menu Cepat</h4>
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('home') }}" class="hover:text-primary-500 transition flex items-center">
                                <i class="fas fa-chevron-right text-primary-500 mr-2 text-xs"></i> Beranda
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('catalog') }}" class="hover:text-primary-500 transition flex items-center">
                                <i class="fas fa-chevron-right text-primary-500 mr-2 text-xs"></i> Katalog Obat
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('check-stock') }}" class="hover:text-primary-500 transition flex items-center">
                                <i class="fas fa-chevron-right text-primary-500 mr-2 text-xs"></i> Cek Stok
                            </a>
                        </li>
                        <li>
                            <a href="#" class="hover:text-primary-500 transition flex items-center">
                                <i class="fas fa-chevron-right text-primary-500 mr-2 text-xs"></i> Tentang Kami
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Contact Info -->
                <div>
                    <h4 class="text-white font-bold mb-4 text-lg">Hubungi Kami</h4>
                    <ul class="space-y-3">
                        <li class="flex items-start">
                            <i class="fas fa-map-marker-alt text-primary-500 mr-3 mt-1"></i>
                            <span class="text-gray-400">Jl. Sehat Sejahtera No. 123<br>Jakarta Pusat, 10110</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-phone text-primary-500 mr-3"></i>
                            <span class="text-gray-400">(021) 1234-5678</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-envelope text-primary-500 mr-3"></i>
                            <span class="text-gray-400">info@apoteksehat.com</span>
                        </li>
                        <li class="flex items-center">
                            <i class="fas fa-clock text-primary-500 mr-3"></i>
                            <span class="text-gray-400">Senin - Minggu: 08:00 - 22:00</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Copyright -->
            <div class="border-t border-gray-800 pt-8 text-center">
                <p class="text-gray-400">
                    &copy; {{ date('Y') }} <span class="text-primary-500 font-semibold">Apotek Sehat</span>.
                    All rights reserved. | Powered by <span class="text-primary-500">Laravel</span>
                </p>
            </div>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <button onclick="window.scrollTo({top: 0, behavior: 'smooth'})"
            id="scrollTopBtn"
            class="fixed bottom-8 right-8 bg-primary-600 hover:bg-primary-700 text-white p-4 rounded-full shadow-2xl transition transform hover:scale-110 hidden z-50">
        <i class="fas fa-arrow-up text-xl"></i>
    </button>

    <!-- Scroll to Top Logic -->
    <script>
        window.onscroll = function() {
            let scrollTopBtn = document.getElementById('scrollTopBtn');
            if (document.body.scrollTop > 300 || document.documentElement.scrollTop > 300) {
                scrollTopBtn.classList.remove('hidden');
            } else {
                scrollTopBtn.classList.add('hidden');
            }
        };
    </script>

    @stack('scripts')
</body>
</html>