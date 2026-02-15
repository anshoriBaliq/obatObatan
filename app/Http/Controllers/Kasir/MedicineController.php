<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Medicine::with('supplier');

        // Search functionality
        if (request('search')) {
            $search = request('search');
            $query->where(function($q) use ($search) {
                $q->where('kode_obat', 'like', "%{$search}%")
                  ->orWhere('nama_obat', 'like', "%{$search}%")
                  ->orWhere('jenis', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if (request('status')) {
            $query->where('status', request('status'));
        }

        $medicines = $query->latest()->paginate(15);
        return view('kasir.medicines.index', compact('medicines'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kasir.medicines.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_obat' => 'required|string|max:255',
            'jenis' => 'required|string',
            'harga_jual' => 'required|numeric|min:0',
            'detail_obat' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        // Auto-generate kode_obat
        $kodeObat = 'OBT-' . strtoupper(\Illuminate\Support\Str::random(6));

        // Ensure uniqueness
        while (Medicine::where('kode_obat', $kodeObat)->exists()) {
            $kodeObat = 'OBT-' . strtoupper(\Illuminate\Support\Str::random(6));
        }

        Medicine::create([
            'kode_obat' => $kodeObat,
            'nama_obat' => $request->nama_obat,
            'jenis' => $request->jenis,
            'detail_obat' => $request->detail_obat,
            'harga_jual' => $request->harga_jual,
            'status' => $request->status,
            'stok' => 0,
        ]);

        return redirect()->route('kasir.medicines.index')
            ->with('success', 'Obat berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Medicine $medicine)
    {
        // Get suppliers from purchase history
        $suppliers = $medicine->getSuppliersFromPurchases();

        return view('kasir.medicines.show', compact('medicine', 'suppliers'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Medicine $medicine)
    {
        return view('kasir.medicines.edit', compact('medicine'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Medicine $medicine)
    {
        $request->validate([
            'nama_obat' => 'required|string|max:255',
            'jenis' => 'required|string',
            'harga_jual' => 'required|numeric|min:0',
            'detail_obat' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $medicine->update([
            'nama_obat' => $request->nama_obat,
            'jenis' => $request->jenis,
            'detail_obat' => $request->detail_obat,
            'harga_jual' => $request->harga_jual,
            'status' => $request->status,
        ]);

        return redirect()->route('kasir.medicines.index')
            ->with('success', 'Obat berhasil diupdate.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Medicine $medicine)
    {
        $medicine->delete();

        return redirect()->route('kasir.medicines.index')
            ->with('success', 'Obat berhasil dihapus.');
    }

    /**
     * Toggle medicine status (aktif/nonaktif)
     */
    public function toggleStatus(Medicine $medicine)
    {
        $newStatus = $medicine->status === 'aktif' ? 'nonaktif' : 'aktif';
        $medicine->update(['status' => $newStatus]);

        return redirect()->back()
            ->with('success', 'Status obat berhasil diubah menjadi ' . $newStatus . '.');
    }

    /**
     * Show medicines that are expiring soon
     */
    public function expiring()
    {
        $days = request('days', 30); // Default 30 hari
        $expiringDate = now()->addDays($days);

        // Get medicines with expiring batches
        $medicines = Medicine::whereHas('purchaseDetails', function($query) use ($expiringDate) {
            $query->where('tgl_kadaluarsa', '<=', $expiringDate)
                  ->where('tgl_kadaluarsa', '>=', now())
                  ->where('stok_tersisa', '>', 0);
        })->with(['purchaseDetails' => function($query) use ($expiringDate) {
            $query->where('tgl_kadaluarsa', '<=', $expiringDate)
                  ->where('tgl_kadaluarsa', '>=', now())
                  ->where('stok_tersisa', '>', 0)
                  ->orderBy('tgl_kadaluarsa', 'asc');
        }])->get();

        return view('kasir.medicines.expiring', compact('medicines', 'days'));
    }
}
