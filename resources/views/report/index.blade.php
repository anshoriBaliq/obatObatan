<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - Apotek Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-purple-600 text-white p-4 shadow-lg">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold">📊 Laporan</h1>
            <div class="flex items-center space-x-4">
                <a href="{{ route('dashboard') }}" class="hover:underline">Dashboard</a>
                <span>{{ auth()->user()->name }}</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-700 px-4 py-2 rounded">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mx-auto py-8 px-4">
        <h2 class="text-3xl font-bold mb-8 text-gray-800">Pilih Jenis Laporan</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Sales Report -->
            <a href="{{ route('reports.sales') }}" class="bg-gradient-to-r from-green-500 to-green-700 text-white rounded-lg shadow-lg p-8 hover:shadow-xl transition transform hover:scale-105">
                <div class="text-center">
                    <div class="text-6xl mb-4">💰</div>
                    <h3 class="text-2xl font-bold">Laporan Penjualan</h3>
                    <p class="mt-2 text-sm opacity-90">Analisis pendapatan & profit</p>
                </div>
            </a>

            <!-- Purchases Report -->
            <a href="{{ route('reports.purchases') }}" class="bg-gradient-to-r from-blue-500 to-blue-700 text-white rounded-lg shadow-lg p-8 hover:shadow-xl transition transform hover:scale-105">
                <div class="text-center">
                    <div class="text-6xl mb-4">📦</div>
                    <h3 class="text-2xl font-bold">Laporan Pembelian</h3>
                    <p class="mt-2 text-sm opacity-90">Riwayat stok masuk</p>
                </div>
            </a>

            <!-- Stock Report -->
            <a href="{{ route('reports.stock') }}" class="bg-gradient-to-r from-orange-500 to-orange-700 text-white rounded-lg shadow-lg p-8 hover:shadow-xl transition transform hover:scale-105">
                <div class="text-center">
                    <div class="text-6xl mb-4">📊</div>
                    <h3 class="text-2xl font-bold">Laporan Stok</h3>
                    <p class="mt-2 text-sm opacity-90">Monitoring persediaan obat</p>
                </div>
            </a>
        </div>
    </div>
</body>
</html>