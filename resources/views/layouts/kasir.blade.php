<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Kasir - Apotek Sehat')</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Custom Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>

    <style>
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>

    @stack('styles')
</head>
<body class="bg-gray-100 font-sans antialiased" x-data="{ sidebarOpen: true }">

    <div class="flex h-screen overflow-hidden">

        <!-- Sidebar -->
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-blue-900 to-blue-800 text-white transform transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0">

            <!-- Logo -->
            <div class="flex items-center justify-between h-16 px-6 bg-blue-950 border-b border-blue-700">
                <div class="flex items-center space-x-3">
                    <div class="bg-gradient-to-br from-blue-500 to-blue-600 p-2 rounded-lg shadow-lg">
                        <i class="fas fa-cash-register text-white text-xl"></i>
                    </div>
                    <span class="text-xl font-bold">
                        <span class="text-blue-300">Kasir</span> POS
                    </span>
                </div>
                <button @click="sidebarOpen = false" class="lg:hidden text-blue-300 hover:text-white">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">

                <!-- Dashboard -->
                <a href="{{ route('kasir.dashboard') }}" class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group {{ request()->routeIs('kasir.dashboard') ? 'bg-blue-600 text-white shadow-lg' : 'text-blue-100 hover:bg-blue-700 hover:text-white' }}">
                    <i class="fas fa-home w-5 text-center mr-3 {{ request()->routeIs('kasir.dashboard') ? 'text-white' : 'text-blue-300' }}"></i>
                    <span class="font-medium">Dashboard</span>
                </a>

                <!-- Transaksi Baru (POS) -->
                <a href="{{ route('kasir.sales.create') }}" class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group {{ request()->routeIs('kasir.sales.create') ? 'bg-green-600 text-white shadow-lg' : 'text-blue-100 hover:bg-green-600 hover:text-white' }}">
                    <i class="fas fa-cash-register w-5 text-center mr-3 {{ request()->routeIs('kasir.sales.create') ? 'text-white' : 'text-green-300' }}"></i>
                    <span class="font-medium">Transaksi Baru</span>
                    <span class="ml-auto bg-green-500 text-white text-xs font-bold px-2 py-1 rounded-full">POS</span>
                </a>

                <!-- Riwayat Transaksi -->
                <a href="{{ route('kasir.sales.index') }}" class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group {{ request()->routeIs('kasir.sales.index') || request()->routeIs('kasir.sales.show') ? 'bg-blue-600 text-white shadow-lg' : 'text-blue-100 hover:bg-blue-700 hover:text-white' }}">
                    <i class="fas fa-list w-5 text-center mr-3 {{ request()->routeIs('kasir.sales.index') || request()->routeIs('kasir.sales.show') ? 'text-white' : 'text-blue-300' }}"></i>
                    <span class="font-medium">Riwayat Transaksi</span>
                </a>

                <!-- Pesanan Online Pending -->
                <a href="{{ route('kasir.sales.pending') }}" class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group {{ request()->routeIs('kasir.sales.pending') ? 'bg-yellow-600 text-white shadow-lg' : 'text-blue-100 hover:bg-yellow-600 hover:text-white' }}">
                    <i class="fas fa-clock w-5 text-center mr-3 {{ request()->routeIs('kasir.sales.pending') ? 'text-white' : 'text-yellow-300' }}"></i>
                    <span class="font-medium">Pesanan Pending</span>
                    @php
                        $pendingCount = \App\Models\Sale::where('status', 'pending')->count();
                    @endphp
                    @if($pendingCount > 0)
                        <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full animate-pulse">{{ $pendingCount }}</span>
                    @endif
                </a>

                <!-- Data Pelanggan -->
                <a href="{{ route('kasir.customers.index') }}" class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group {{ request()->routeIs('kasir.customers.*') ? 'bg-blue-600 text-white shadow-lg' : 'text-blue-100 hover:bg-blue-700 hover:text-white' }}">
                    <i class="fas fa-users w-5 text-center mr-3 {{ request()->routeIs('kasir.customers.*') ? 'text-white' : 'text-blue-300' }}"></i>
                    <span class="font-medium">Data Pelanggan</span>
                </a>

                <!-- Kelola Obat -->
                <a href="{{ route('kasir.medicines.index') }}" class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group {{ request()->routeIs('kasir.medicines.index') || request()->routeIs('kasir.medicines.show') || request()->routeIs('kasir.medicines.create') || request()->routeIs('kasir.medicines.edit') ? 'bg-blue-600 text-white shadow-lg' : 'text-blue-100 hover:bg-blue-700 hover:text-white' }}">
                    <i class="fas fa-pills w-5 text-center mr-3 {{ request()->routeIs('kasir.medicines.*') ? 'text-white' : 'text-blue-300' }}"></i>
                    <span class="font-medium">Kelola Obat</span>
                </a>

                <!-- Divider -->
                <div class="my-4 border-t border-blue-700"></div>

                <!-- Profil -->
                <a href="{{ route('kasir.profile') }}" class="flex items-center px-4 py-3 rounded-lg transition-all duration-200 group {{ request()->routeIs('kasir.profile') ? 'bg-blue-600 text-white shadow-lg' : 'text-blue-100 hover:bg-blue-700 hover:text-white' }}">
                    <i class="fas fa-user w-5 text-center mr-3 {{ request()->routeIs('kasir.profile') ? 'text-white' : 'text-blue-300' }}"></i>
                    <span class="font-medium">Profil Saya</span>
                </a>

            </nav>

            <!-- User Info -->
            <div class="p-4 border-t border-blue-700">
                <div class="flex items-center space-x-3 px-4 py-3 bg-blue-950 rounded-lg">
                    <div class="relative">
                        <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=3b82f6&color=fff&size=40" alt="{{ auth()->user()->name }}" class="w-10 h-10 rounded-full ring-2 ring-blue-500">
                        <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-blue-950 rounded-full"></span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-blue-300 capitalize">{{ auth()->user()->role }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">

            <!-- Top Bar -->
            <header class="bg-white shadow-sm border-b border-gray-200 z-10">
                <div class="flex items-center justify-between h-16 px-6">

                    <!-- Mobile Menu Button & Breadcrumb -->
                    <div class="flex items-center space-x-4">
                        <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-gray-600 hover:text-gray-900 focus:outline-none">
                            <i class="fas fa-bars text-xl"></i>
                        </button>

                        <!-- Breadcrumb -->
                        <div class="flex items-center space-x-2 text-sm">
                            <i class="fas fa-home text-gray-400"></i>
                            <span class="text-gray-400">/</span>
                            <span class="text-gray-700 font-medium">@yield('breadcrumb', 'Dashboard')</span>
                        </div>
                    </div>

                    <!-- Right Side: Clock & Profile -->
                    <div class="flex items-center space-x-4">

                        <!-- Live Clock -->
                        <div class="hidden md:flex items-center space-x-2 px-4 py-2 bg-blue-50 rounded-lg border border-blue-200">
                            <i class="fas fa-clock text-blue-600"></i>
                            <span class="text-sm font-semibold text-blue-900" id="live-clock"></span>
                        </div>

                        <!-- Profile Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-3 p-2 hover:bg-gray-100 rounded-lg transition">
                                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=3b82f6&color=fff&size=40" alt="{{ auth()->user()->name }}" class="w-10 h-10 rounded-full ring-2 ring-gray-200">
                                <div class="hidden md:block text-left">
                                    <p class="text-sm font-semibold text-gray-700">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-500 capitalize">{{ auth()->user()->role }}</p>
                                </div>
                                <i class="fas fa-chevron-down text-gray-400 text-sm" :class="{'rotate-180': open}"></i>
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

                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p class="text-sm text-gray-500">Masuk sebagai</p>
                                    <p class="text-sm font-bold text-gray-800 truncate">{{ auth()->user()->email }}</p>
                                </div>

                                <a href="{{ route('kasir.profile') }}" class="flex items-center px-4 py-3 text-gray-700 hover:bg-blue-50 hover:text-blue-700 transition">
                                    <i class="fas fa-user w-5"></i>
                                    <span class="ml-3">Profil Saya</span>
                                </a>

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
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 overflow-y-auto bg-gray-100 p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div x-show="sidebarOpen"
         @click="sidebarOpen = false"
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-40 bg-black bg-opacity-50 lg:hidden"
         style="display: none;">
    </div>

    <!-- Live Clock Script -->
    <script>
        function updateClock() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            const clockElement = document.getElementById('live-clock');
            if (clockElement) {
                clockElement.textContent = `${hours}:${minutes}:${seconds}`;
            }
        }

        // Update clock immediately and then every second
        updateClock();
        setInterval(updateClock, 1000);
    </script>

    @stack('scripts')
</body>
</html>
