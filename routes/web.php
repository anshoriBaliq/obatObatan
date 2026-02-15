<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MedicineController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\PurchaseController;
use App\Http\Controllers\Admin\SaleController as AdminSaleController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Kasir\DashboardController as KasirDashboardController;
use App\Http\Controllers\Kasir\SaleController;
use App\Http\Controllers\Kasir\MedicineController as KasirMedicineController;
use App\Http\Controllers\Owner\DashboardController as OwnerDashboardController;
use App\Http\Controllers\MedicineCatalogController;
use App\Http\Controllers\Customer\ShopController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [MedicineCatalogController::class, 'index'])->name('home');
Route::get('/catalog', [MedicineCatalogController::class, 'index'])->name('catalog');
Route::get('/check-stock', [MedicineCatalogController::class, 'checkStock'])->name('check-stock');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Dashboard Route (Entry Point - Role Detector)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile Route (Universal Entry Point)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', function () {
        $user = auth()->user();
        return match($user->role) {
            'admin' => redirect()->route('admin.profile'),
            'kasir' => redirect()->route('kasir.profile'),
            'owner' => redirect()->route('owner.profile'),
            'customer' => redirect()->route('customer.orders'), // Customer diarahkan ke halaman order mereka
            default => abort(403, 'Role tidak valid'),
        };
    })->name('profile');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    // Dashboard - PAKAI CONTROLLER ✅
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Users Management
    Route::resource('users', UserController::class);

    // Medicines Management
    Route::post('/medicines/{medicine}/toggle-status', [MedicineController::class, 'toggleStatus'])->name('medicines.toggle-status');
    Route::get('/medicines/expiring', [MedicineController::class, 'expiring'])->name('medicines.expiring');
    Route::resource('medicines', MedicineController::class);

    // Suppliers Management
    Route::resource('suppliers', SupplierController::class);

    // Customers Management
    Route::resource('customers', CustomerController::class);

    // Purchases (Stok Masuk)
    Route::get('/purchases/get-next-number/{date}', [PurchaseController::class, 'getNextNumber'])->name('purchases.get-next-number');
    Route::resource('purchases', PurchaseController::class);

    // Sales (Penjualan - View Only)
    Route::get('/sales', [AdminSaleController::class, 'index'])->name('sales.index');
    Route::get('/sales/{id}', [AdminSaleController::class, 'show'])->name('sales.show');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/sales', [ReportController::class, 'salesReport'])->name('reports.sales');
    Route::get('/reports/stock', [ReportController::class, 'stockReport'])->name('reports.stock');

    // Settings
    Route::get('/settings', [AdminDashboardController::class, 'settings'])->name('settings');

    // Profile
    Route::get('/profile', [AdminDashboardController::class, 'profile'])->name('profile');
    Route::put('/profile', [AdminDashboardController::class, 'updateProfile'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| Kasir Routes
|--------------------------------------------------------------------------
*/
Route::prefix('kasir')->name('kasir.')->middleware(['auth', 'role:kasir'])->group(function () {
    Route::get('/dashboard', [KasirDashboardController::class, 'index'])->name('dashboard');

    // Medicines Management
    Route::post('/medicines/{medicine}/toggle-status', [KasirMedicineController::class, 'toggleStatus'])->name('medicines.toggle-status');
    Route::get('/medicines/expiring', [KasirMedicineController::class, 'expiring'])->name('medicines.expiring');
    Route::resource('medicines', KasirMedicineController::class);

    // Sales (POS)
    Route::get('/sales/pending', [SaleController::class, 'pending'])->name('sales.pending');
    Route::post('/sales/{id}/approve', [SaleController::class, 'approve'])->name('sales.approve');
    Route::post('/sales/{id}/reject', [SaleController::class, 'reject'])->name('sales.reject');
    Route::resource('sales', SaleController::class);

    // Customers (Read & Quick Add)
    Route::get('/customers', [\App\Http\Controllers\Kasir\CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/{id}', [\App\Http\Controllers\Kasir\CustomerController::class, 'show'])->name('customers.show');
    Route::post('/customers', [\App\Http\Controllers\Kasir\CustomerController::class, 'store'])->name('customers.store');

    // Stock Check
    Route::get('/stock-check', [KasirDashboardController::class, 'stockCheck'])->name('stock.check');

    // Profile
    Route::get('/profile', [KasirDashboardController::class, 'profile'])->name('profile');
});

// Owner routes dihapus karena tidak digunakan
// Route::prefix('owner')->name('owner.')->middleware(['auth', 'role:owner'])->group(function () {
//     Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');
//     Route::get('/reports', [OwnerDashboardController::class, 'reports'])->name('reports.index');
//     Route::get('/analytics', [OwnerDashboardController::class, 'analytics'])->name('analytics');
//     Route::get('/profile', [OwnerDashboardController::class, 'profile'])->name('profile');
// });

/*
|--------------------------------------------------------------------------
| Customer Routes (Online Shopping)
|--------------------------------------------------------------------------
*/
Route::prefix('customer')->name('customer.')->middleware(['auth', 'role:customer'])->group(function () {
    // Catalog
    Route::get('/catalog', [ShopController::class, 'catalog'])->name('catalog');

    // Shopping Cart
    Route::get('/cart', [ShopController::class, 'viewCart'])->name('cart');
    Route::post('/cart/add/{medicine}', [ShopController::class, 'addToCart'])->name('cart.add');
    Route::patch('/cart/update/{cart}', [ShopController::class, 'updateCart'])->name('cart.update');
    Route::delete('/cart/remove/{cart}', [ShopController::class, 'removeFromCart'])->name('cart.remove');

    // Checkout
    Route::get('/checkout', [ShopController::class, 'checkout'])->name('checkout');
    Route::post('/order/process', [ShopController::class, 'processOrder'])->name('order.process');

    // Order History
    Route::get('/orders', [ShopController::class, 'orders'])->name('orders');
    Route::get('/orders/{id}', [ShopController::class, 'orderDetail'])->name('order.detail');
});
