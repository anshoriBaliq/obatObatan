<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use Illuminate\Http\Request;

class SaleController extends Controller
{
    /**
     * Display a listing of sales.
     */
    public function index(Request $request)
    {
        $query = Sale::with(['customer', 'user', 'saleDetails']);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('no_nota', 'like', "%{$search}%")
                ->orWhereHas('customer', function($q2) use ($search) {
                $q2->where('nama_pelanggan', 'like', "%{$search}%");
                })
                ->orWhereHas('user', function($q2) use ($search) {
                $q2->where('name', 'like', "%{$search}%");
                });
            });
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('tgl_nota', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('tgl_nota', '<=', $request->end_date);
        }

        $sales = $query->orderBy('created_at', 'desc')->paginate(15);

        // Statistics
        $totalSales = Sale::sum('total_bayar');
        $todaySales = Sale::whereDate('tgl_nota', today())->sum('total_bayar');
        $totalTransactions = Sale::count();

        return view('admin.sales.index', compact('sales', 'totalSales', 'todaySales', 'totalTransactions'));
    }

    /**
     * Display the specified sale.
     */
    public function show($id)
    {
        $sale = Sale::with(['customer', 'user', 'saleDetails.medicine'])
            ->findOrFail($id);

        return view('admin.sales.show', compact('sale'));
    }
}
