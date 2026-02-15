<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\Purchase;
use App\Models\Medicine;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Display report index page
     */
    public function index()
    {
        return view('reports.index');
    }

    /**
     * Sales Report - Laporan Penjualan
     */
    public function sales(Request $request)
    {
        // Default tanggal: 30 hari terakhir
        $startDate = $request->input('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        // Validasi rentang tanggal
        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        // Query Sales dengan filter tanggal
        $sales = Sale::with(['customer', 'user', 'saleDetails.medicine'])
            ->whereBetween('tgl_nota', [$startDate, $endDate])
            ->orderBy('tgl_nota', 'desc')
            ->get();

        // Hitung Total Pendapatan
        $totalRevenue = $sales->sum('total_bayar'); // Pendapatan Kotor
        $totalDiscount = $sales->sum('diskon');
        $netRevenue = $totalRevenue - $totalDiscount; // Pendapatan Bersih

        // Hitung Total Modal (HPP)
        $totalCost = $sales->sum(function ($sale) {
            return $sale->saleDetails->sum(function ($detail) {
                return $detail->jumlah * ($detail->medicine->harga_beli ?? 0);
            });
        });

        // Estimasi Profit
        $estimatedProfit = $netRevenue - $totalCost;
        $profitMargin = $totalRevenue > 0 ? ($estimatedProfit / $totalRevenue) * 100 : 0;

        // Grouping by Date
        $salesByDate = $sales->groupBy(function ($sale) {
            return $sale->tgl_nota->format('Y-m-d');
        })->map(function ($group) {
            return [
                'date' => $group->first()->tgl_nota->format('d M Y'),
                'total_transactions' => $group->count(),
                'total_revenue' => $group->sum('total_bayar'),
                'total_discount' => $group->sum('diskon'),
                'net_revenue' => $group->sum('total_bayar') - $group->sum('diskon'),
            ];
        });

        // Top 10 Obat Terlaris
        $topMedicines = DB::table('sale_details')
            ->join('medicines', 'sale_details.medicine_id', '=', 'medicines.id')
            ->join('sales', 'sale_details.sale_id', '=', 'sales.id')
            ->whereBetween('sales.tgl_nota', [$startDate, $endDate])
            ->select(
                'medicines.nama_obat',
                'medicines.kode_obat',
                DB::raw('SUM(sale_details.jumlah) as total_sold'),
                DB::raw('SUM(sale_details.subtotal) as total_revenue')
            )
            ->groupBy('medicines.id', 'medicines.nama_obat', 'medicines.kode_obat')
            ->orderByDesc('total_sold')
            ->limit(10)
            ->get();

        // Top 10 Customer
        $topCustomers = DB::table('sales')
            ->join('customers', 'sales.customer_id', '=', 'customers.id')
            ->whereBetween('sales.tgl_nota', [$startDate, $endDate])
            ->select(
                'customers.nama_pelanggan',
                'customers.no_hp',
                DB::raw('COUNT(sales.id) as total_transactions'),
                DB::raw('SUM(sales.total_bayar) as total_spent')
            )
            ->groupBy('customers.id', 'customers.nama_pelanggan', 'customers.no_hp')
            ->orderByDesc('total_spent')
            ->limit(10)
            ->get();

        $data = [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'sales' => $sales,
            'salesByDate' => $salesByDate,
            'totalTransactions' => $sales->count(),
            'totalRevenue' => $totalRevenue,
            'totalDiscount' => $totalDiscount,
            'netRevenue' => $netRevenue,
            'totalCost' => $totalCost,
            'estimatedProfit' => $estimatedProfit,
            'profitMargin' => $profitMargin,
            'topMedicines' => $topMedicines,
            'topCustomers' => $topCustomers,
        ];

        return view('reports.sales', $data);
    }

    /**
     * Purchases Report - Laporan Pembelian
     */
    public function purchases(Request $request)
    {
        $startDate = $request->input('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $purchases = Purchase::with(['supplier', 'user', 'purchaseDetails.medicine'])
            ->whereBetween('tgl_nota', [$startDate, $endDate])
            ->orderBy('tgl_nota', 'desc')
            ->get();

        // Hitung Total Pembelian
        $totalPurchases = $purchases->count();
        $totalAmount = $purchases->sum(function ($purchase) {
            return $purchase->purchaseDetails->sum('total_harga');
        });
        $totalDiscount = $purchases->sum('diskon');
        $netAmount = $totalAmount - $totalDiscount;

        // Group by Supplier
        $purchasesBySupplier = $purchases->groupBy('supplier.nama_supplier')->map(function ($group) {
            return [
                'supplier' => $group->first()->supplier->nama_supplier,
                'total_transactions' => $group->count(),
                'total_amount' => $group->sum(function ($purchase) {
                    return $purchase->purchaseDetails->sum('total_harga');
                }),
            ];
        });

        $data = [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'purchases' => $purchases,
            'totalPurchases' => $totalPurchases,
            'totalAmount' => $totalAmount,
            'totalDiscount' => $totalDiscount,
            'netAmount' => $netAmount,
            'purchasesBySupplier' => $purchasesBySupplier,
        ];

        return view('reports.purchases', $data);
    }

    /**
     * Stock Report - Laporan Stok
     */
    public function stock(Request $request)
    {
        $search = $request->input('search');

        $medicines = Medicine::query()
            ->when($search, function ($query, $search) {
                return $query->where('nama_obat', 'like', "%{$search}%")
                    ->orWhere('kode_obat', 'like', "%{$search}%");
            })
            ->orderBy('stok', 'asc')
            ->paginate(20);

        // Statistik Stok
        $totalMedicines = Medicine::count();
        $totalStock = Medicine::sum('stok');
        $outOfStock = Medicine::where('stok', '=', 0)->count();
        $lowStock = Medicine::where('stok', '>', 0)->where('stok', '<', 10)->count();
        $goodStock = Medicine::where('stok', '>=', 10)->count();

        // Total Nilai Stok (berdasarkan harga beli)
        $stockValue = Medicine::sum(DB::raw('stok * harga_beli'));

        $data = [
            'medicines' => $medicines,
            'totalMedicines' => $totalMedicines,
            'totalStock' => $totalStock,
            'outOfStock' => $outOfStock,
            'lowStock' => $lowStock,
            'goodStock' => $goodStock,
            'stockValue' => $stockValue,
            'search' => $search,
        ];

        return view('reports.stock', $data);
    }

    /**
     * Export Sales Report to CSV
     */
    public function exportSales(Request $request)
    {
        $startDate = $request->input('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));

        $sales = Sale::with(['customer', 'user', 'saleDetails.medicine'])
            ->whereBetween('tgl_nota', [$startDate, $endDate])
            ->orderBy('tgl_nota', 'desc')
            ->get();

        $filename = "laporan_penjualan_{$startDate}_to_{$endDate}.csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($sales) {
            $file = fopen('php://output', 'w');

            // Header CSV
            fputcsv($file, ['No. Nota', 'Tanggal', 'Customer', 'Kasir', 'Total Bayar', 'Diskon', 'Net Total']);

            // Data CSV
            foreach ($sales as $sale) {
                fputcsv($file, [
                    $sale->no_nota,
                    $sale->tgl_nota->format('d-m-Y'),
                    $sale->customer->nama_pelanggan,
                    $sale->user->name,
                    $sale->total_bayar,
                    $sale->diskon,
                    $sale->total_bayar - $sale->diskon,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}