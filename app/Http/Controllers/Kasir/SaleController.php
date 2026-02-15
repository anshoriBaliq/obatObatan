<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Medicine;
use App\Models\Customer;
use App\Models\PurchaseDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SaleController extends Controller
{
    /**
     * Display a listing of sales.
     */
    public function index()
    {
        $sales = Sale::with(['customer', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('kasir.sales.index', compact('sales'));
    }

    /**
     * Show the form for creating a new sale.
     */
    public function create()
    {
        $customers = Customer::all();
        $medicines = Medicine::where('stok', '>', 0)->get();

        return view('kasir.sales.create', compact('customers', 'medicines'));
    }

    /**
     * Store a newly created sale in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'tgl_nota' => 'required|date',
            'diskon' => 'nullable|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.medicine_id' => 'required|exists:medicines,id',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            // Generate nomor nota
            $lastSale = Sale::latest('id')->first();
            $noNota = 'INV-' . date('Ymd') . '-' . str_pad(($lastSale ? $lastSale->id + 1 : 1), 4, '0', STR_PAD_LEFT);

            // Hitung total bayar
            $totalBayar = 0;
            $items = [];

            foreach ($request->items as $item) {
                $medicine = Medicine::findOrFail($item['medicine_id']);

                // Cek stok
                if ($medicine->stok < $item['jumlah']) {
                    throw new \Exception("Stok obat {$medicine->nama_obat} tidak mencukupi. Stok tersedia: {$medicine->stok}");
                }

                $subtotal = $medicine->harga_jual * $item['jumlah'];
                $totalBayar += $subtotal;

                $items[] = [
                    'medicine' => $medicine,
                    'jumlah' => $item['jumlah'],
                    'harga_jual_per_satuan' => $medicine->harga_jual,
                    'subtotal' => $subtotal,
                ];
            }

            // Kurangi diskon dari total bayar
            $diskon = $request->diskon ?? 0;
            $totalBayar -= $diskon;

            // Simpan data sales (header) - walk-in transaction, no approval needed
            $sale = Sale::create([
                'no_nota' => $noNota,
                'tgl_nota' => $request->tgl_nota,
                'diskon' => $diskon,
                'total_bayar' => $totalBayar,
                'customer_id' => $request->customer_id,
                'user_id' => Auth::id(),
                'status' => 'completed', // Walk-in transaction is completed immediately
            ]);

            // Simpan sale details dan kurangi stok menggunakan FEFO
            foreach ($items as $item) {
                $medicine = $item['medicine'];

                // Alokasi stok menggunakan FEFO (First Expired First Out)
                try {
                    $allocations = $medicine->allocateStockFEFO($item['jumlah']);

                    // Rata-rata harga beli dari batch yang dialokasikan (untuk profit calculation)
                    $totalCost = 0;
                    $totalQty = 0;

                    foreach ($allocations as $allocation) {
                        $totalCost += $allocation['harga_beli'] * $allocation['quantity'];
                        $totalQty += $allocation['quantity'];

                        // Update stok_tersisa di purchase_details
                        $batch = PurchaseDetail::find($allocation['batch_id']);
                        $batch->decrement('stok_tersisa', $allocation['quantity']);
                    }

                    $avgHargaBeli = $totalQty > 0 ? $totalCost / $totalQty : $medicine->harga_beli;

                } catch (\Exception $e) {
                    throw new \Exception("FEFO Error untuk {$medicine->nama_obat}: " . $e->getMessage());
                }

                // Simpan detail penjualan dengan harga jual dan harga beli saat transaksi
                SaleDetail::create([
                    'sale_id' => $sale->id,
                    'medicine_id' => $medicine->id,
                    'jumlah' => $item['jumlah'],
                    'harga_jual_per_satuan' => $item['harga_jual_per_satuan'],
                    'harga_beli_per_satuan' => $avgHargaBeli,
                    'subtotal' => $item['subtotal'],
                ]);

                // Kurangi stok obat di tabel medicines
                $medicine->decrement('stok', $item['jumlah']);
            }

            DB::commit();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Transaksi berhasil disimpan',
                    'sale_id' => $sale->id,
                    'no_nota' => $sale->no_nota,
                    'total_bayar' => $sale->total_bayar
                ]);
            }

            return redirect()->route('kasir.sales.show', $sale->id)
                ->with('success', 'Transaksi penjualan berhasil disimpan.');

        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 400);
            }

            return back()
                ->withInput()
                ->with('error', 'Transaksi gagal: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified sale.
     */
    public function show($id)
    {
        $sale = Sale::with(['customer', 'user', 'saleDetails.medicine'])
            ->findOrFail($id);

        return view('kasir.sales.show', compact('sale'));
    }

    /**
     * Show the form for editing the specified sale.
     */
    public function edit($id)
    {
        // Optional: Implementasi edit jika diperlukan
        return back()->with('info', 'Fitur edit transaksi belum tersedia.');
    }

    /**
     * Update the specified sale in storage.
     */
    public function update(Request $request, $id)
    {
        // Optional: Implementasi update jika diperlukan
        return back()->with('info', 'Fitur update transaksi belum tersedia.');
    }

    /**
     * Remove the specified sale from storage.
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $sale = Sale::with('saleDetails.medicine')->findOrFail($id);

            // Kembalikan stok obat
            foreach ($sale->saleDetails as $detail) {
                $detail->medicine->increment('stok', $detail->jumlah);
            }

            // Hapus sale details dan sale
            $sale->saleDetails()->delete();
            $sale->delete();

            DB::commit();

            return redirect()->route('sales.index')
                ->with('success', 'Transaksi berhasil dihapus dan stok dikembalikan.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal menghapus transaksi: ' . $e->getMessage());
        }
    }

    /**
     * Display pending online orders
     */
    public function pending()
    {
        $sales = Sale::where('status', 'pending')
            ->with(['customer.user', 'user', 'saleDetails.medicine'])
            ->orderBy('created_at', 'asc')
            ->paginate(15);

        return view('kasir.sales.pending', compact('sales'));
    }

    /**
     * Approve online order
     */
    public function approve($id)
    {
        try {
            DB::beginTransaction();

            $sale = Sale::with('saleDetails.medicine')->findOrFail($id);

            if ($sale->status !== 'pending') {
                throw new \Exception('Pesanan ini tidak dalam status pending');
            }

            // Process stock reduction using FEFO for each item
            foreach ($sale->saleDetails as $detail) {
                $medicine = $detail->medicine;

                // Check stock availability
                if ($medicine->stok < $detail->jumlah) {
                    throw new \Exception("Stok obat {$medicine->nama_obat} tidak mencukupi. Stok tersedia: {$medicine->stok}");
                }

                // Allocate stock using FEFO
                try {
                    $allocations = $medicine->allocateStockFEFO($detail->jumlah);

                    // Calculate average purchase price from allocated batches
                    $totalCost = 0;
                    $totalQty = 0;

                    foreach ($allocations as $allocation) {
                        $totalCost += $allocation['harga_beli'] * $allocation['quantity'];
                        $totalQty += $allocation['quantity'];

                        // Update stok_tersisa in purchase_details
                        $batch = PurchaseDetail::find($allocation['batch_id']);
                        $batch->decrement('stok_tersisa', $allocation['quantity']);
                    }

                    $avgHargaBeli = $totalQty > 0 ? $totalCost / $totalQty : $medicine->harga_beli;

                    // Update sale detail with actual purchase price
                    $detail->update(['harga_beli_per_satuan' => $avgHargaBeli]);

                } catch (\Exception $e) {
                    throw new \Exception("FEFO Error untuk {$medicine->nama_obat}: " . $e->getMessage());
                }

                // Reduce stock in medicines table
                $medicine->decrement('stok', $detail->jumlah);
            }

            // Update sale status to approved
            $sale->update(['status' => 'approved']);

            DB::commit();

            return redirect()->route('kasir.sales.pending')
                ->with('success', 'Pesanan berhasil disetujui dan stok telah dikurangi.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal menyetujui pesanan: ' . $e->getMessage());
        }
    }

    /**
     * Reject online order
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);

        try {
            $sale = Sale::findOrFail($id);

            if ($sale->status !== 'pending') {
                throw new \Exception('Pesanan ini tidak dalam status pending');
            }

            $sale->update([
                'status' => 'rejected',
                'rejection_reason' => $request->rejection_reason
            ]);

            return redirect()->route('kasir.sales.pending')
                ->with('success', 'Pesanan berhasil ditolak.');

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menolak pesanan: ' . $e->getMessage());
        }
    }
}
