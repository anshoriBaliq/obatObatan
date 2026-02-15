<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\User;
use App\Models\Sale;
use App\Models\Purchase;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard
     */
    public function index()
    {
        // Statistics
        $totalSales = Sale::sum('total_bayar');
        $totalMedicines = Medicine::count();
        $lowStockCount = Medicine::where('stok', '<', 10)->count();
        $totalUsers = User::count();

        // Low Stock Medicines (stok < 10)
        $lowStockMedicines = Medicine::where('stok', '<', 10)
            ->orderBy('stok', 'asc')
            ->take(10)
            ->get();

        // Recent Purchases (5 terakhir)
        $recentPurchases = Purchase::with('supplier')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Recent Activities (contoh data - bisa diganti dengan data real)
        $recentActivities = [
            [
                'message' => 'Pembelian obat dari PT Kimia Farma',
                'time' => '2 jam yang lalu',
                'icon' => 'box',
                'color' => 'blue'
            ],
            [
                'message' => 'User kasir baru ditambahkan',
                'time' => '5 jam yang lalu',
                'icon' => 'user-plus',
                'color' => 'green'
            ],
            [
                'message' => 'Stok Paracetamol menipis',
                'time' => '1 hari yang lalu',
                'icon' => 'exclamation-triangle',
                'color' => 'red'
            ],
            [
                'message' => 'Laporan penjualan bulan ini selesai',
                'time' => '2 hari yang lalu',
                'icon' => 'chart-line',
                'color' => 'purple'
            ],
        ];

        return view('admin.dashboard', compact(
            'totalSales',
            'totalMedicines',
            'lowStockCount',
            'totalUsers',
            'lowStockMedicines',
            'recentPurchases',
            'recentActivities'
        ));
    }

    /**
     * Show settings page
     */
    public function settings()
    {
        return view('admin.settings');
    }

    /**
     * Show profile page
     */
    public function profile()
    {
        $user = auth()->user();
        return view('admin.profile', compact('user'));
    }

    /**
     * Update profile
     */
    public function updateProfile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|min:8|confirmed',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if ($request->filled('password')) {
            $user->password = bcrypt($validated['password']);
        }

        $user->save();

        return redirect()->route('admin.profile')->with('success', 'Profil berhasil diupdate!');
    }
}