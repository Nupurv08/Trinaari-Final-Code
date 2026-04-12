<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PhonePeController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;

// --- 1. PUBLIC ROUTES ---
Route::get('/', function () {
    try {
        $sarees_new = DB::table('sarees_1')->latest('created_at')->limit(4)->get()->map(function($item) {
            $item->folder = 'Sarees';
            $item->p_id = $item->{'COL 1'};
            $item->p_name = $item->{'COL 2'};
            $item->p_price = $item->{'COL 4'};
            $item->p_img = $item->{'COL 6'};
            return $item;
        });

        $jewel_new = DB::table('jewellery')->latest('created_at')->limit(4)->get()->map(function($item) {
            $item->folder = 'Jewelleries';
            $item->p_id = $item->ID;
            $item->p_name = $item->Product_Name;
            $item->p_price = $item->Selling_Price;
            $item->p_img = $item->Image_URL;
            return $item;
        });

        $whats_new = $sarees_new->concat($jewel_new)->shuffle();
        return view('home', compact('whats_new'));
    } catch (\Exception $e) {
        return view('home', ['whats_new' => collect()]);
    }
})->name('home');

Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show');
Route::get('/category/sarees', [ProductController::class, 'category'])->name('category.sarees')->defaults('type', 'sarees');
Route::get('/category/jewellery', [ProductController::class, 'category'])->name('category.jewellery')->defaults('type', 'jewellery');
Route::get('/whats-new', [ProductController::class, 'whatsNew'])->name('whats.new');
Route::get('/search', [ProductController::class, 'search'])->name('search');

// Wishlist System (Inhe Bahar Rakha hai taaki Guest bhi use kar sakein)
Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
Route::get('/wishlist/add/{id}', [WishlistController::class, 'add'])->name('wishlist.add');
Route::post('/wishlist/remove', [WishlistController::class, 'remove'])->name('wishlist.remove');

// Forgot Password
Route::middleware('guest')->group(function () {
    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.update');
});

// Policies
Route::view('/return-policy', 'return-policy')->name('return.policy');
Route::view('/shipping-policy', 'shipping-policy')->name('shipping.policy');
Route::view('/terms-and-condition', 'terms-and-condition')->name('terms.condition');


// --- 2. PROTECTED ROUTES (Auth Required) ---
Route::middleware(['auth'])->group(function () {
    
    // Cart System
    Route::get('/my-cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add'); 
    Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
    Route::get('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

    // Checkout
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
    Route::get('/my-orders', [OrderController::class, 'index'])->name('orders.index');

    // --- PhonePe Payment Routes ---
    Route::post('/payment/initiate', [PhonePeController::class, 'initiatePayment'])->name('payment.execute');
    Route::post('/payment/callback', [PhonePeController::class, 'handleCallback'])->name('payment.callback');

    // Profile Management
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });
});


// --- 3. ADMIN PANEL ROUTES ---
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login'])->name('admin.login.submit');
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/logout', [AdminController::class, 'logout'])->name('admin.logout');
    
    Route::post('/product/store', [AdminController::class, 'storeProduct'])->name('admin.product.store');
    Route::post('/update-price/{table}/{id}', [AdminController::class, 'updatePrice'])->name('admin.price.update');
    Route::delete('/product/delete/{table}/{id}', [AdminController::class, 'deleteProduct'])->name('admin.product.delete');
});

// Debug Helper
Route::get('/debug-session-clear', function() {
    session()->forget(['cart', 'wishlist']);
    return "Trinaari Session Cleared Successfully!";
});

require __DIR__.'/auth.php';