<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display welcome/landing page
     */
    public function index()
    {
        // Get featured medicines (stok ready, limit 8)
        $medicines = Medicine::where('stok', '>', 0)
            ->orderBy('created_at', 'desc')
            ->take(8)
            ->get();

        // Total medicines count
        $totalMedicines = Medicine::count();

        return view('welcome', compact('medicines', 'totalMedicines'));
    }
}