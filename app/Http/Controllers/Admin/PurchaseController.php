<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Medicine;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PurchaseController extends Controller
{
    /**
     * Display a listing of purchases.
     */
    public function index()
    {
        $purchases = Purchase::with(['supplier', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('admin.purchases.index', compact('purchases'));
    }

    /**
     * Get next purchase number for a given date.
     */
    public function getNextNumber($date)
    {
        // Validate date format
        if (!strtotime($date)) {
            return response()->json(['error' => 'Invalid date format'], 400);
        }

        // Count purchases on this date
        $count = Purchase::whereDate('tgl_nota', $date)->count();
        $nextNumber = str_pad($count + 1, 3, '0', STR_PAD_LEFT);

        // Format: PO-YYYYMMDD-XXX
        $noNota = 'PO-' . date('Ymd', strtotime($date)) . '-' . $nextNumber;

        return response()->json(['no_nota' => $noNota]);
    }

    /**
     * Show the form for creating a new purchase.
     */
    public function create()
    {
        $suppliers = Supplier::all();
        $medicines = Medicine::all();

        return view('admin.purchases.create', compact('suppliers', 'medicines'));
    }

    /**
     * Store a newly created purchase in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'no_nota' => 'required|string|unique:purchases,no_nota',
            'tgl_nota' => 'required|date',
            'items' => 'required|array|min:1',
            'items.*.medicine_id' => 'required|exists:medicines,id',
            'items.*.jumlah' => 'required|integer|min:1',
            'items.*.harga_beli_per_satuan' => 'required|numeric|min:0',
            'items.*.diskon' => 'nullable|numeric|min:0',
            'items.*.tgl_kadaluarsa' => 'nullable|date',
        ]);

        try {
            DB::beginTransaction();

            // Hitung total diskon dari semua item
            $totalDiskon = 0;
            foreach ($request->items as $item) {
                $totalDiskon += $item['diskon'] ?? 0;
            }

            // Simpan data purchase (header)
            $purchase = Purchase::create([
                'no_nota' => $request->no_nota,
                'tgl_nota' => $request->tgl_nota,
                'diskon' => $totalDiskon,
                'supplier_id' => $request->supplier_id,
                'user_id' => Auth::id(),
            ]);

            // Simpan purchase details dan update stok + harga
            foreach ($request->items as $item) {
                $medicine = Medicine::findOrFail($item['medicine_id']);

                // Ambil stok lama dan harga beli lama
                $stokLama = $medicine->stok;
                $hargaBeliLama = $medicine->harga_beli ?? 0;

                // Qty dan harga baru dari transaksi
                $qtyBaru = $item['jumlah'];
                $hargaBeliBaru = $item['harga_beli_per_satuan'];

                // Hitung Moving Average
                // Formula: ((stok_lama * harga_beli_lama) + (qty_baru * harga_beli_baru)) / (stok_lama + qty_baru)
                $stokTotal = $stokLama + $qtyBaru;
                if ($stokTotal > 0) {
                    $hargaBeliMovingAverage = (($stokLama * $hargaBeliLama) + ($qtyBaru * $hargaBeliBaru)) / $stokTotal;
                } else {
                    $hargaBeliMovingAverage = $hargaBeliBaru;
                }

                $subtotal = $qtyBaru * $hargaBeliBaru;
                $diskonItem = $item['diskon'] ?? 0;
                $totalHargaItem = $subtotal - $diskonItem;

                // Generate batch number jika tidak ada
                $batchNumber = $item['batch_number'] ?? 'BATCH-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

                // Simpan detail pembelian (histori harga beli saat transaksi)
                PurchaseDetail::create([
                    'purchase_id' => $purchase->id,
                    'medicine_id' => $medicine->id,
                    'batch_number' => $batchNumber,
                    'jumlah' => $qtyBaru,
                    'stok_tersisa' => $qtyBaru, // Stok awal sama dengan jumlah pembelian
                    'harga_beli_per_satuan' => $hargaBeliBaru, // Harga beli saat transaksi
                    'total_harga' => $totalHargaItem,
                    'tgl_kadaluarsa' => $item['tgl_kadaluarsa'] ?? null,
                ]);

                // Update stok obat
                $medicine->increment('stok', $qtyBaru);

                // Update harga beli dengan Moving Average
                $medicine->update([
                    'harga_beli' => $hargaBeliMovingAverage
                ]);
            }

            DB::commit();

            return redirect()->route('admin.purchases.index')
                ->with('success', 'Transaksi pembelian berhasil disimpan dan stok telah ditambahkan.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->with('error', 'Transaksi gagal: ' . $e->getMessage());
        }
    }

    /**
     * Display the specified purchase.
     */
    public function show($id)
    {
        $purchase = Purchase::with(['supplier', 'user', 'purchaseDetails.medicine'])
            ->findOrFail($id);

        return view('admin.purchases.show', compact('purchase'));
    }

    /**
     * Show the form for editing the specified purchase.
     */
    public function edit($id)
    {
        $purchase = Purchase::with('purchaseDetails')->findOrFail($id);
        $suppliers = Supplier::all();
        $medicines = Medicine::all();

        return view('admin.purchases.edit', compact('purchase', 'suppliers', 'medicines'));
    }

    /**
     * Update the specified purchase in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'no_nota' => 'required|string|unique:purchases,no_nota,' . $id,
            'tgl_nota' => 'required|date',
            'diskon' => 'nullable|numeric|min:0',
        ]);

        try {
            $purchase = Purchase::findOrFail($id);

            $purchase->update([
                'no_nota' => $request->no_nota,
                'tgl_nota' => $request->tgl_nota,
                'diskon' => $request->diskon ?? 0,
                'supplier_id' => $request->supplier_id,
            ]);

            return redirect()->route('admin.purchases.index')
                ->with('success', 'Data pembelian berhasil diupdate.');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Update gagal: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified purchase from storage.
     */
    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            $purchase = Purchase::with('purchaseDetails.medicine')->findOrFail($id);

            // Kembalikan/kurangi stok obat
            foreach ($purchase->purchaseDetails as $detail) {
                $detail->medicine->decrement('stok', $detail->jumlah);
            }

            // Hapus purchase details dan purchase
            $purchase->purchaseDetails()->delete();
            $purchase->delete();

            DB::commit();

            return redirect()->route('admin.purchases.index')
                ->with('success', 'Transaksi berhasil dihapus dan stok telah disesuaikan.');

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal menghapus transaksi: ' . $e->getMessage());
        }
    }
}
