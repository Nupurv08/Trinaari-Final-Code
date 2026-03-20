<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\JewelleryController;
use App\Http\Controllers\SareeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\OrderController;

// --- 1. Home Route (With Optimization) ---
Route::get('/', function () {
    try {
        // Latest 4 Sarees - Mapping COLs to standard names
        $sarees_new = DB::table('sarees_1')->latest('created_at')->limit(4)->get()->map(function($item) {
            $item->folder = 'sarees';
            $item->p_id = $item->{'COL 1'};
            $item->p_name = $item->{'COL 2'};
            $item->p_price = $item->{'COL 4'};
            $item->p_img = $item->{'COL 6'};
            return $item;
        });

        // Latest 4 Jewellery
        $jewel_new = DB::table('jewellery')->latest('created_at')->limit(4)->get()->map(function($item) {
            $item->folder = 'jewelleries';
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

// --- 2. Public Catalog Routes ---
Route::get('/jewellery', [JewelleryController::class, 'index'])->name('category.jewellery');
Route::get('/sarees', [SareeController::class, 'index'])->name('category.sarees');
Route::get('/product/{id}', [JewelleryController::class, 'show'])->name('product.show');

// --- 3. Search & Discovery ---
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/whats-new', [SearchController::class, 'whatsNew'])->name('whats.new');

// --- 4. Cart (Public Access) ---
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add'); // POST is safer for adding
Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

// --- 5. Policy Pages ---
Route::view('/return-policy', 'return-policy')->name('return.policy');
Route::view('/shipping-policy', 'shipping-policy')->name('shipping.policy');
Route::view('/terms-and-condition', 'terms-and-condition')->name('terms.condition');

// --- 6. Customer Account (Auth Protected) ---
Route::middleware('auth')->group(function () {
    
    // Orders & Checkout
    Route::get('/my-orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/place-order', [CheckoutController::class, 'placeOrder'])->name('order.place');

    // Profile Management
    Route::controller(ProfileController::class)->group(function () {
        Route::get('/profile', 'edit')->name('profile.edit');
        Route::patch('/profile', 'update')->name('profile.update');
        Route::delete('/profile', 'destroy')->name('profile.destroy');
    });

    // Wishlist logic
    Route::controller(WishlistController::class)->group(function () {
        Route::get('/wishlist', 'index')->name('wishlist.index');
        Route::get('/wishlist/add/{id}', 'add')->name('wishlist.add');
        Route::post('/wishlist/remove', 'remove')->name('wishlist.remove');
        Route::get('/wishlist/buy/{id}', 'buyNow')->name('wishlist.buy');
    });
});

// --- 7. Admin Panel (Prefix Group) ---
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminController::class, 'login'])->name('admin.login.submit');
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/logout', [AdminController::class, 'logout'])->name('admin.logout');
    
    Route::post('/product/store', [AdminController::class, 'storeProduct'])->name('admin.product.store');
    Route::post('/update-price/{table}/{id}', [AdminController::class, 'updatePrice'])->name('admin.price.update');
    Route::delete('/product/delete/{table}/{id}', [AdminController::class, 'deleteProduct'])->name('admin.product.delete');
});

// --- 8. System Helpers ---
Route::get('/debug-session-clear', function() {
    session()->forget(['cart', 'wishlist']);
    return "Trinaari Session Cleared Successfully!";
});

require __DIR__.'/auth.php';