<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineCatalogController extends Controller
{
    /**
     * Display a listing of medicines with pagination and search.
     */
    public function index(Request $request)
    {
        $keyword = $request->input('keyword');

        $medicines = Medicine::with('supplier')
            ->where('status', 'aktif')
            ->when($keyword, function ($query, $keyword) {
                return $query->where('nama_obat', 'like', '%' . $keyword . '%');
            })
            ->paginate(10);

        return view('catalog.index', compact('medicines', 'keyword'));
    }

    /**
     * Display the specified medicine detail.
     */
    public function show($id)
    {
        $medicine = Medicine::with('supplier')->findOrFail($id);

        return view('catalog.show', compact('medicine'));
    }
}
