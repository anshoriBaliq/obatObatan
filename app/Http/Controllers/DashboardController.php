<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Medicine;
use App\Models\Sale;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Redirect user to their role-specific dashboard
     */
    public function index()
    {
        $user = auth()->user();

        // Redirect berdasarkan role
        return match($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'kasir' => redirect()->route('kasir.dashboard'),
            'owner' => redirect()->route('owner.dashboard'),
            'customer' => redirect()->route('customer.catalog'),
            default => abort(403, 'Role tidak dikenali. Hubungi administrator.'),
        };
    }

    /**
     * Admin Dashboard - Ringkasan Stok dan Total User
     */
    private function adminDashboard()
    {
        $data = [
            // Total Data Master
            'totalUsers' => User::count(),
            'totalMedicines' => Medicine::count(),
            'totalSuppliers' => Supplier::count(),
            'totalCustomers' => Customer::count(),

            // Stok
            'totalStock' => Medicine::sum('stok'),
            'lowStock' => Medicine::where('stok', '<', 10)->count(),
            'outOfStock' => Medicine::where('stok', '=', 0)->count(),

            // Transaksi
            'totalPurchases' => Purchase::count(),
            'totalSales' => Sale::count(),

            // Obat Stok Menipis
            'lowStockMedicines' => Medicine::where('stok', '<', 10)
                ->orderBy('stok', 'asc')
                ->take(5)
                ->get(),

            // Pembelian Terbaru
            'recentPurchases' => Purchase::with('supplier', 'user')
                ->latest()
                ->take(5)
                ->get(),

            // Penjualan Terbaru
            'recentSales' => Sale::with('customer', 'user')
                ->latest()
                ->take(5)
                ->get(),
        ];

        return view('dashboard.admin', $data);
    }

    /**
     * Kasir Dashboard - Transaksi Penjualan Hari Ini
     */
    private function kasirDashboard()
    {
        $data = [
            // Penjualan Hari Ini
            'todaySales' => Sale::whereDate('tgl_nota', today())->count(),
            'todayRevenue' => Sale::whereDate('tgl_nota', today())->sum('total_bayar'),

            // Penjualan Bulan Ini
            'monthlySales' => Sale::whereMonth('tgl_nota', now()->month)
                ->whereYear('tgl_nota', now()->year)
                ->count(),
            'monthlyRevenue' => Sale::whereMonth('tgl_nota', now()->month)
                ->whereYear('tgl_nota', now()->year)
                ->sum('total_bayar'),

            // Obat Tersedia
            'availableMedicines' => Medicine::where('stok', '>', 0)->count(),
            'totalCustomers' => Customer::count(),

            // Penjualan Terbaru (10 terakhir)
            'recentSales' => Sale::with('customer', 'user')
                ->latest()
                ->take(10)
                ->get(),

            // Obat Populer (Best Seller)
            'topMedicines' => DB::table('sale_details')
                ->join('medicines', 'sale_details.medicine_id', '=', 'medicines.id')
                ->select('medicines.nama_obat', 'medicines.stok', DB::raw('SUM(sale_details.jumlah) as total_sold'))
                ->groupBy('medicines.id', 'medicines.nama_obat', 'medicines.stok')
                ->orderByDesc('total_sold')
                ->take(5)
                ->get(),
        ];

        return view('dashboard.kasir', $data);
    }

    /**
     * Owner Dashboard - Laporan Keuangan Sederhana
     */
    private function ownerDashboard()
    {
        // Total Pendapatan & Pengeluaran
        $totalRevenue = Sale::sum('total_bayar');
        $totalDiscount = Sale::sum('diskon');
        $netRevenue = $totalRevenue - $totalDiscount;

        // Hitung Total Pembelian (Pengeluaran)
        $totalPurchaseCost = DB::table('purchase_details')
            ->sum(DB::raw('jumlah * harga_beli_per_satuan'));

        // Estimasi Profit (Revenue - Cost)
        $estimatedProfit = $netRevenue - $totalPurchaseCost;

        $data = [
            // Ringkasan Keuangan
            'totalRevenue' => $totalRevenue,
            'totalDiscount' => $totalDiscount,
            'netRevenue' => $netRevenue,
            'totalPurchaseCost' => $totalPurchaseCost,
            'estimatedProfit' => $estimatedProfit,
            'profitMargin' => $totalRevenue > 0 ? ($estimatedProfit / $totalRevenue) * 100 : 0,

            // Statistik
            'totalSales' => Sale::count(),
            'totalPurchases' => Purchase::count(),
            'totalMedicines' => Medicine::count(),
            'totalCustomers' => Customer::count(),

            // Penjualan Bulan Ini
            'monthlySales' => Sale::whereMonth('tgl_nota', now()->month)
                ->whereYear('tgl_nota', now()->year)
                ->count(),
            'monthlyRevenue' => Sale::whereMonth('tgl_nota', now()->month)
                ->whereYear('tgl_nota', now()->year)
                ->sum('total_bayar'),

            // Penjualan 6 Bulan Terakhir (untuk chart)
            'monthlySalesChart' => Sale::selectRaw('MONTH(tgl_nota) as month, YEAR(tgl_nota) as year, COUNT(*) as total, SUM(total_bayar) as revenue')
                ->where('tgl_nota', '>=', now()->subMonths(6))
                ->groupBy('year', 'month')
                ->orderBy('year', 'asc')
                ->orderBy('month', 'asc')
                ->get(),

            // Top 5 Obat Terlaris
            'topMedicines' => DB::table('sale_details')
                ->join('medicines', 'sale_details.medicine_id', '=', 'medicines.id')
                ->select(
                    'medicines.nama_obat',
                    DB::raw('SUM(sale_details.jumlah) as total_sold'),
                    DB::raw('SUM(sale_details.subtotal) as total_revenue')
                )
                ->groupBy('medicines.id', 'medicines.nama_obat')
                ->orderByDesc('total_sold')
                ->take(5)
                ->get(),

            // Top 5 Customer
            'topCustomers' => DB::table('sales')
                ->join('customers', 'sales.customer_id', '=', 'customers.id')
                ->select(
                    'customers.nama_pelanggan',
                    DB::raw('COUNT(sales.id) as total_transactions'),
                    DB::raw('SUM(sales.total_bayar) as total_spent')
                )
                ->groupBy('customers.id', 'customers.nama_pelanggan')
                ->orderByDesc('total_spent')
                ->take(5)
                ->get(),

            // Stok Menipis
            'lowStockMedicines' => Medicine::where('stok', '<', 10)
                ->orderBy('stok', 'asc')
                ->take(5)
                ->get(),
        ];

        return view('dashboard.owner', $data);
    }
}
