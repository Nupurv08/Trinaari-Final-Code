<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\JewelleryController;
use App\Http\Controllers\SareeController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;



Route::get('/', function () {
    return view('home'); 
})->name('home');

Route::get('/jewellery', [JewelleryController::class, 'index'])->name('jewellery.index');
Route::get('/sarees', [SareeController::class, 'index'])->name('sarees.index');



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // User Orders
    Route::get('/my-orders', function () {
        return view('profile.orders');
    })->name('orders');
});



// Admin Login
Route::get('/admin/login', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])->name('admin.login.submit');

// Admin Dashboard
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

// Add New Product (Jewellery ya Saree dono ke liye)
Route::post('/admin/product/store', [AdminController::class, 'storeProduct'])->name('admin.product.store');

// Delete Product (Dynamic: Table aur ID dono pass karenge)
Route::delete('/admin/product/delete/{table}/{id}', [AdminController::class, 'deleteProduct'])->name('admin.product.delete');

Route::delete('/admin/product/delete/{id}', [AdminController::class, 'deleteProduct'])->name('admin.product.delete');

require __DIR__.'/auth.php';