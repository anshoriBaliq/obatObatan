<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of customers.
     */
    public function index(Request $request)
    {
        $query = Customer::query();

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('kode_pelanggan', 'like', "%{$search}%")
                  ->orWhere('nama_pelanggan', 'like', "%{$search}%")
                  ->orWhere('no_telp', 'like', "%{$search}%")
                  ->orWhere('kota', 'like', "%{$search}%");
            });
        }

        $customers = $query->withCount('sales')
                           ->orderBy('created_at', 'desc')
                           ->paginate(15);

        return view('kasir.customers.index', compact('customers'));
    }

    /**
     * Display the specified customer.
     */
    public function show($id)
    {
        $customer = Customer::with(['sales.saleDetails.medicine', 'sales.user'])
                            ->findOrFail($id);

        return view('kasir.customers.show', compact('customer'));
    }

    /**
     * Store a newly created customer (Quick Add for POS).
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'kota' => 'required|string|max:100',
            'no_telp' => 'required|string|max:20',
        ]);

        // Generate kode pelanggan otomatis
        do {
            $kode = 'PLG-' . strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6));
        } while (Customer::where('kode_pelanggan', $kode)->exists());

        $customer = Customer::create([
            'kode_pelanggan' => $kode,
            'nama_pelanggan' => $request->nama_pelanggan,
            'alamat' => $request->alamat,
            'kota' => $request->kota,
            'no_telp' => $request->no_telp,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Pelanggan berhasil ditambahkan',
                'customer' => $customer
            ]);
        }

        return redirect()->route('kasir.customers.index')
                         ->with('success', 'Pelanggan berhasil ditambahkan dengan kode: ' . $kode);
    }
}
