<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Medicine;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ShopController extends Controller
{
    /**
     * Display catalog of available medicines
     */
    public function catalog(Request $request)
    {
        $query = Medicine::where('status', 'aktif')
                         ->where('stok', '>', 0);

        // Search functionality
        if ($request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_obat', 'like', "%{$search}%")
                  ->orWhere('jenis', 'like', "%{$search}%");
            });
        }

        // Filter by jenis
        if ($request->jenis) {
            $query->where('jenis', $request->jenis);
        }

        $medicines = $query->latest()->paginate(12);

        // Get cart count
        $cartCount = Cart::where('user_id', auth()->id())->sum('quantity');

        return view('customer.catalog', compact('medicines', 'cartCount'));
    }

    /**
     * Add item to cart
     */
    public function addToCart(Request $request, Medicine $medicine)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        // Check stock availability
        if ($medicine->stok < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi. Stok tersedia: ' . $medicine->stok);
        }

        // Check if item already in cart
        $cart = Cart::where('user_id', auth()->id())
                    ->where('medicine_id', $medicine->id)
                    ->first();

        if ($cart) {
            // Update quantity
            $newQuantity = $cart->quantity + $request->quantity;

            if ($medicine->stok < $newQuantity) {
                return back()->with('error', 'Stok tidak mencukupi. Maksimal: ' . $medicine->stok);
            }

            $cart->update(['quantity' => $newQuantity]);
        } else {
            // Add new item
            Cart::create([
                'user_id' => auth()->id(),
                'medicine_id' => $medicine->id,
                'quantity' => $request->quantity,
                'price' => $medicine->harga_jual,
            ]);
        }

        return back()->with('success', 'Obat berhasil ditambahkan ke keranjang');
    }

    /**
     * View shopping cart
     */
    public function viewCart()
    {
        $carts = Cart::where('user_id', auth()->id())
                     ->with('medicine')
                     ->get();

        $total = $carts->sum('subtotal');

        return view('customer.cart', compact('carts', 'total'));
    }

    /**
     * Update cart item quantity
     */
    public function updateCart(Request $request, Cart $cart)
    {
        // Check ownership
        if ($cart->user_id != auth()->id()) {
            abort(403);
        }

        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        // Check stock
        if ($cart->medicine->stok < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi. Stok tersedia: ' . $cart->medicine->stok);
        }

        $cart->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Keranjang berhasil diupdate');
    }

    /**
     * Remove item from cart
     */
    public function removeFromCart(Cart $cart)
    {
        // Check ownership
        if ($cart->user_id != auth()->id()) {
            abort(403);
        }

        $cart->delete();

        return back()->with('success', 'Item berhasil dihapus dari keranjang');
    }

    /**
     * Checkout process
     */
    public function checkout()
    {
        $carts = Cart::where('user_id', auth()->id())
                     ->with('medicine')
                     ->get();

        if ($carts->isEmpty()) {
            return redirect()->route('customer.catalog')
                           ->with('error', 'Keranjang belanja kosong');
        }

        $total = $carts->sum('subtotal');

        return view('customer.checkout', compact('carts', 'total'));
    }

    /**
     * Process order
     */
    public function processOrder(Request $request)
    {
        $request->validate([
            'alamat_pengiriman' => 'required|string',
            'no_telp' => 'required|string',
            'catatan' => 'nullable|string',
        ]);

        $carts = Cart::where('user_id', auth()->id())
                     ->with('medicine')
                     ->get();

        if ($carts->isEmpty()) {
            return redirect()->route('customer.catalog')
                           ->with('error', 'Keranjang belanja kosong');
        }

        DB::beginTransaction();
        try {
            // Create or get customer record linked to user
            $customer = Customer::updateOrCreate(
                ['user_id' => auth()->id()],
                [
                    'kode_pelanggan' => Customer::where('user_id', auth()->id())->exists()
                        ? Customer::where('user_id', auth()->id())->first()->kode_pelanggan
                        : 'PLG-' . strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6)),
                    'nama_pelanggan' => auth()->user()->name,
                    'alamat' => $request->alamat_pengiriman,
                    'kota' => $request->kota ?? 'Unknown',
                    'no_telp' => $request->no_telp,
                    'user_id' => auth()->id(),
                ]
            );

            // Generate nomor nota
            $date = now()->format('Ymd');
            $lastSale = Sale::whereDate('created_at', now())->latest()->first();
            $sequence = $lastSale ? intval(substr($lastSale->no_nota, -4)) + 1 : 1;
            $noNota = 'TRX-' . $date . '-' . str_pad($sequence, 4, '0', STR_PAD_LEFT);

            // Create sale with pending status
            $sale = Sale::create([
                'no_nota' => $noNota,
                'tgl_nota' => now(),
                'customer_id' => $customer->id,
                'user_id' => auth()->id(),
                'diskon' => 0,
                'total_bayar' => $carts->sum('subtotal'),
                'status' => 'pending',
            ]);

            // Create sale details and check stock
            foreach ($carts as $cart) {
                // Check stock availability again
                if ($cart->medicine->stok < $cart->quantity) {
                    throw new \Exception('Stok ' . $cart->medicine->nama_obat . ' tidak mencukupi');
                }

                SaleDetail::create([
                    'sale_id' => $sale->id,
                    'medicine_id' => $cart->medicine_id,
                    'jumlah' => $cart->quantity,
                    'harga_jual_per_satuan' => $cart->price,
                    'harga_beli_per_satuan' => $cart->medicine->harga_beli ?? 0,
                    'subtotal' => $cart->subtotal,
                ]);

                // Stock will be reduced when kasir approves the order
                // Not reducing stock here
            }

            // Clear cart
            Cart::where('user_id', auth()->id())->delete();

            DB::commit();

            return redirect()->route('customer.orders')
                           ->with('success', 'Pesanan berhasil dibuat dengan nomor: ' . $noNota);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    /**
     * Order history
     */
    public function orders()
    {
        $sales = Sale::where('user_id', auth()->id())
                     ->with(['customer', 'saleDetails.medicine'])
                     ->latest()
                     ->paginate(10);

        return view('customer.orders', compact('sales'));
    }

    /**
     * Order detail
     */
    public function orderDetail($id)
    {
        $sale = Sale::where('user_id', auth()->id())
                    ->with(['customer', 'saleDetails.medicine', 'user'])
                    ->findOrFail($id);

        return view('customer.order-detail', compact('sale'));
    }
}
