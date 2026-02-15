<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Medicine;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Display the kasir dashboard.
     */
    public function index()
    {
        $user = Auth::user();

        // Statistics untuk hari ini
        $todaySales = Sale::whereDate('tgl_nota', today())
            ->where('user_id', $user->id)
            ->get();

        $totalTransaksiHariIni = $todaySales->count();
        $totalPendapatanHariIni = $todaySales->sum('total_bayar');
        $totalItemTerjual = $todaySales->sum(function($sale) {
            return $sale->saleDetails->sum('jumlah');
        });

        // Statistics untuk bulan ini
        $monthSales = Sale::whereMonth('tgl_nota', now()->month)
            ->whereYear('tgl_nota', now()->year)
            ->where('user_id', $user->id)
            ->get();

        $totalTransaksiBulanIni = $monthSales->count();
        $totalPendapatanBulanIni = $monthSales->sum('total_bayar');

        // Recent transactions (5 terakhir)
        $recentSales = Sale::with(['customer', 'saleDetails'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        // Top selling medicines (bulan ini)
        $topMedicines = DB::table('sale_details')
            ->join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->join('medicines', 'sale_details.medicine_id', '=', 'medicines.id')
            ->where('sales.user_id', $user->id)
            ->whereMonth('sales.tgl_nota', now()->month)
            ->whereYear('sales.tgl_nota', now()->year)
            ->select(
                'medicines.nama_obat',
                'medicines.kode_obat',
                'medicines.jenis',
                DB::raw('SUM(sale_details.jumlah) as total_terjual'),
                DB::raw('SUM(sale_details.subtotal) as total_pendapatan')
            )
            ->groupBy('medicines.id', 'medicines.nama_obat', 'medicines.kode_obat', 'medicines.jenis')
            ->orderBy('total_terjual', 'desc')
            ->limit(5)
            ->get();

        // Low stock medicines
        $lowStockMedicines = Medicine::where('stok', '>', 0)
            ->where('stok', '<', 10)
            ->orderBy('stok', 'asc')
            ->limit(5)
            ->get();

        return view('kasir.dashboard', compact(
            'totalTransaksiHariIni',
            'totalPendapatanHariIni',
            'totalItemTerjual',
            'totalTransaksiBulanIni',
            'totalPendapatanBulanIni',
            'recentSales',
            'topMedicines',
            'lowStockMedicines'
        ));
    }

    /**
     * Display stock check page.
     */
    public function stockCheck()
    {
        $medicines = Medicine::query();

        // Filter by search
        if (request('search')) {
            $search = request('search');
            $medicines->where(function($q) use ($search) {
                $q->where('kode_obat', 'like', "%{$search}%")
                  ->orWhere('nama_obat', 'like', "%{$search}%")
                  ->orWhere('jenis', 'like', "%{$search}%");
            });
        }

        // Filter by stock status
        if (request('status') == 'low') {
            $medicines->where('stok', '>', 0)->where('stok', '<', 10);
        } elseif (request('status') == 'empty') {
            $medicines->where('stok', '=', 0);
        } elseif (request('status') == 'available') {
            $medicines->where('stok', '>=', 10);
        }

        $medicines = $medicines->orderBy('nama_obat', 'asc')->paginate(20);

        return view('kasir.stock-check', compact('medicines'));
    }

    /**
     * Display profile page.
     */
    public function profile()
    {
        $user = Auth::user();

        // Get user's sales statistics
        $totalTransaksi = Sale::where('user_id', $user->id)->count();
        $totalPendapatan = Sale::where('user_id', $user->id)->sum('total_bayar');

        return view('kasir.profile', compact('user', 'totalTransaksi', 'totalPendapatan'));
    }
}
