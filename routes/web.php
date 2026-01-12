<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Menu;

/*
|--------------------------------------------------------------------------
| IMPORT CONTROLLERS
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\CartController;
use App\Http\Controllers\Customer\CheckoutController;
use App\Http\Controllers\Customer\OrderController; 
use App\Http\Controllers\Customer\PembayaranController; 

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\MenuController as AdminMenuController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\CustomerController as AdminCustomerController;

/*
|--------------------------------------------------------------------------
| 1. PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $menus = Menu::limit(6)->get(); 
    return view('home', compact('menus'));
})->name('home');

Route::get('/menu', function () {
    $menus = Menu::latest()->get(); 
    return view('menu', compact('menus')); 
})->name('menu.index');

Route::get('/tentang', function () { return view('customer.tentang'); })->name('tentang');
Route::get('/kontak', function () { return view('customer.contact'); })->name('contact');

/*
|--------------------------------------------------------------------------
| 2. KERANJANG (CART)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/add-to-cart/{id}', [CartController::class, 'addToCart'])->name('cart.add'); 
    Route::patch('/update-cart', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/remove-from-cart', [CartController::class, 'remove'])->name('cart.remove');
});

/*
|--------------------------------------------------------------------------
| 3. CUSTOMER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->prefix('customer')->name('customer.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [OrderController::class, 'index'])->name('dashboard');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/process', [CheckoutController::class, 'store'])->name('checkout.store');

    // === PEMBAYARAN (MIDTRANS UPDATE) ===
    
    // 1. Callback Redirect (Dipanggil setelah bayar di Midtrans)
    // Note: Ditaruh SEBELUM route {id} supaya tidak error
    Route::get('/pembayaran/finish', [PembayaranController::class, 'finish'])->name('pembayaran.finish');

    // 2. Halaman Bayar & Generate Snap Token
    Route::get('/pembayaran/{id}', [PembayaranController::class, 'create'])->name('pembayaran.create');

    // Riwayat Pesanan
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index'); 
    Route::get('/orders/{id}', [OrderController::class, 'show'])->name('orders.show');
});

/*
|--------------------------------------------------------------------------
| 4. ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::resource('menus', AdminMenuController::class);
    
    // Pesanan
    Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{id}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::put('/pesanan/{id}', [AdminOrderController::class, 'update'])->name('orders.update');
    
    // Pelanggan
    Route::get('/pelanggan', [AdminCustomerController::class, 'index'])->name('customers.index');
    Route::delete('/pelanggan/{id}', [AdminCustomerController::class, 'destroy'])->name('customers.destroy');
});

/*
|--------------------------------------------------------------------------
| 5. GLOBAL REDIRECT
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('customer.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/auth.php';