<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Apotek Sehat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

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
                            500: '#10b981',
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

    <style>
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .animate-float {
            animation: float 3s ease-in-out infinite;
        }
        @keyframes pulse-slow {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }
        .animate-pulse-slow {
            animation: pulse-slow 3s ease-in-out infinite;
        }
    </style>
</head>
<body class="min-h-screen bg-gray-50">
    <div class="flex min-h-screen">

        <!-- Left Side - Image Section (50%) -->
        <div class="hidden lg:flex lg:w-1/2 relative bg-gradient-to-br from-primary-600 to-primary-800 overflow-hidden">

            <!-- Background Pattern -->
            <div class="absolute inset-0 opacity-10">
                <div class="absolute top-0 left-0 w-96 h-96 bg-white rounded-full mix-blend-overlay filter blur-3xl animate-pulse-slow"></div>
                <div class="absolute bottom-0 right-0 w-96 h-96 bg-white rounded-full mix-blend-overlay filter blur-3xl animate-pulse-slow" style="animation-delay: 1s;"></div>
            </div>

            <!-- Content -->
            <div class="relative z-10 flex flex-col justify-center items-center w-full px-12 text-white">

                <!-- Floating Illustration -->
                <div class="mb-8 animate-float">
                    <div class="relative">
                        <!-- Main Circle Background -->
                        <div class="w-80 h-80 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center shadow-2xl">
                            <div class="w-72 h-72 bg-white/30 backdrop-blur-md rounded-full flex items-center justify-center">
                                <!-- Icon/Illustration -->
                                <div class="text-center">
                                    <i class="fas fa-pills text-9xl text-white drop-shadow-2xl mb-4"></i>
                                    <div class="flex items-center justify-center space-x-2 mt-4">
                                        <i class="fas fa-capsules text-4xl text-white/80"></i>
                                        <i class="fas fa-syringe text-4xl text-white/80"></i>
                                        <i class="fas fa-prescription-bottle-alt text-4xl text-white/80"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Floating Elements -->
                        <div class="absolute -top-4 -right-4 bg-white/30 backdrop-blur-sm w-20 h-20 rounded-2xl flex items-center justify-center shadow-xl animate-pulse">
                            <i class="fas fa-heartbeat text-3xl text-white"></i>
                        </div>
                        <div class="absolute -bottom-4 -left-4 bg-white/30 backdrop-blur-sm w-20 h-20 rounded-2xl flex items-center justify-center shadow-xl animate-pulse" style="animation-delay: 0.5s;">
                            <i class="fas fa-user-md text-3xl text-white"></i>
                        </div>
                    </div>
                </div>

                <!-- Welcome Text -->
                <div class="text-center">
                    <h1 class="text-5xl font-bold mb-4 drop-shadow-lg">
                        Selamat Datang Kembali!
                    </h1>
                    <p class="text-xl text-white/90 mb-6 max-w-md leading-relaxed">
                        Masuk ke sistem manajemen apotek dan kelola kesehatan dengan lebih baik
                    </p>

                    <!-- Features -->
                    <div class="space-y-3 mt-8">
                        <div class="flex items-center justify-center space-x-3 text-white/90">
                            <i class="fas fa-check-circle text-2xl"></i>
                            <span class="text-lg">Manajemen Stok Obat</span>
                        </div>
                        <div class="flex items-center justify-center space-x-3 text-white/90">
                            <i class="fas fa-check-circle text-2xl"></i>
                            <span class="text-lg">Transaksi Cepat & Aman</span>
                        </div>
                        <div class="flex items-center justify-center space-x-3 text-white/90">
                            <i class="fas fa-check-circle text-2xl"></i>
                            <span class="text-lg">Laporan Real-time</span>
                        </div>
                    </div>
                </div>

                <!-- Footer Info -->
                <div class="absolute bottom-8 left-0 right-0 text-center">
                    <p class="text-white/70 text-sm">
                        © {{ date('Y') }} Apotek Sehat. All rights reserved.
                    </p>
                </div>
            </div>
        </div>

        <!-- Right Side - Login Form (50%) -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 bg-white">
            <div class="w-full max-w-md">

                <!-- Logo & Header -->
                <div class="text-center mb-8">
                    <div class="inline-flex items-center justify-center bg-gradient-to-br from-primary-500 to-primary-600 w-20 h-20 rounded-2xl shadow-lg mb-4">
                        <i class="fas fa-pills text-white text-4xl"></i>
                    </div>
                    <h2 class="text-3xl font-bold text-gray-800 mb-2">
                        <span class="text-primary-600">Apotek</span> Sehat
                    </h2>
                    <p class="text-gray-600">Silakan masuk untuk melanjutkan</p>
                </div>

                <!-- Alert Messages -->
                @if(session('success'))
                    <div class="bg-green-50 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 flex items-start" role="alert">
                        <i class="fas fa-check-circle text-green-500 mr-3 mt-0.5"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6 flex items-start" role="alert">
                        <i class="fas fa-exclamation-circle text-red-500 mr-3 mt-0.5"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-4 rounded-lg mb-6" role="alert">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-circle text-red-500 mr-3 mt-0.5"></i>
                            <div>
                                <p class="font-semibold mb-1">Terjadi kesalahan:</p>
                                <ul class="list-disc list-inside text-sm">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Email Input -->
                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-envelope text-primary-600 mr-2"></i>Email
                        </label>
                        <div class="relative">
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition duration-300 @error('email') border-red-500 @enderror"
                                placeholder="contoh@email.com"
                                required
                                autofocus
                            >
                            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400"></i>
                            </div>
                        </div>
                        @error('email')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password Input -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                            <i class="fas fa-lock text-primary-600 mr-2"></i>Password
                        </label>
                        <div class="relative">
                            <input
                                id="password"
                                type="password"
                                name="password"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-primary-500 focus:ring-2 focus:ring-primary-200 transition duration-300 @error('password') border-red-500 @enderror"
                                placeholder="••••••••"
                                required
                            >
                            <button
                                type="button"
                                onclick="togglePassword()"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                <i class="fas fa-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center cursor-pointer group">
                            <input
                                type="checkbox"
                                name="remember"
                                class="w-4 h-4 text-primary-600 border-gray-300 rounded focus:ring-primary-500 cursor-pointer"
                            >
                            <span class="ml-2 text-sm text-gray-700 group-hover:text-primary-600 transition">
                                Ingat Saya
                            </span>
                        </label>
                        <a href="{{ route('password.request') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium transition">
                            Lupa Password?
                        </a>
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="w-full bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white font-bold py-3 px-4 rounded-xl shadow-lg hover:shadow-xl transition duration-300 transform hover:scale-[1.02] flex items-center justify-center"
                    >
                        <i class="fas fa-sign-in-alt mr-2"></i>
                        Masuk
                    </button>

                    <!-- Divider -->
                    <div class="relative my-6">
                        <div class="absolute inset-0 flex items-center">
                            <div class="w-full border-t border-gray-200"></div>
                        </div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-4 bg-white text-gray-500">Belum punya akun?</span>
                        </div>
                    </div>

                    <!-- Register Link -->
                    <div class="text-center">
                        <a href="{{ route('register') }}" class="inline-flex items-center justify-center w-full border-2 border-primary-500 text-primary-600 hover:bg-primary-50 font-semibold py-3 px-4 rounded-xl transition duration-300">
                            <i class="fas fa-user-plus mr-2"></i>
                            Daftar Akun Baru
                        </a>
                    </div>
                </form>

                <!-- Demo Accounts Info -->
                <div class="mt-8 p-4 bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl border border-gray-200">
                    <div class="flex items-center mb-2">
                        <i class="fas fa-info-circle text-primary-600 mr-2"></i>
                        <p class="text-xs font-bold text-gray-700">Demo Accounts (Testing)</p>
                    </div>
                    <div class="space-y-1 text-xs text-gray-600">
                        <div class="flex items-center">
                            <i class="fas fa-user-shield text-blue-500 w-5"></i>
                            <span><strong>Admin:</strong> admin@apotek.com</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-cash-register text-green-500 w-5"></i>
                            <span><strong>Kasir:</strong> kasir@apotek.com</span>
                        </div>
                        <div class="flex items-center">
                            <i class="fas fa-crown text-yellow-500 w-5"></i>
                            <span><strong>Owner:</strong> owner@apotek.com</span>
                        </div>
                        <p class="text-gray-500 italic mt-2">
                            <i class="fas fa-key mr-1"></i>Password: <strong>password</strong>
                        </p>
                    </div>
                </div>

                <!-- Back to Home -->
                <div class="mt-6 text-center">
                    <a href="{{ route('home') }}" class="text-sm text-gray-600 hover:text-primary-600 transition inline-flex items-center">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali ke Beranda
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Password Toggle Script -->
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                toggleIcon.classList.remove('fa-eye');
                toggleIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                toggleIcon.classList.remove('fa-eye-slash');
                toggleIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
