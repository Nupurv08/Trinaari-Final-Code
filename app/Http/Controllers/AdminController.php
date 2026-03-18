<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{
    // Login functionality (As before)
    public function showLogin() { return view('admin.login'); }
    public function login(Request $request) {
        if ($request->admin_id === "admin123" && $request->secret_key === "trinaari2026") {
            return redirect()->route('admin.dashboard'); 
        }
        return back()->with('error', 'Invalid Credentials.');
    }

    // Main Dashboard: Sab data yahan se jayega
    public function dashboard() {
        // Main source is 'products' table
        $products = DB::table('products')->get();
        $productCount = $products->count();

        // Separate Jewellery and Sarees for easier display
        $jewelleries = $products->where('category', 'Jewellery');
        $sarees = $products->where('category', 'Saree');

        // Orders functionality
        $orders = Schema::hasTable('orders') ? DB::table('orders')->latest()->get() : collect([]);

        return view('admin.dashboard', compact('productCount', 'jewelleries', 'sarees', 'orders'));
    }

    // CRUD: Store Product
    public function storeProduct(Request $request) {
        $request->validate(['name' => 'required', 'price' => 'required', 'category' => 'required', 'sku' => 'required']);
        
        DB::table('products')->insert([
            'name' => $request->name, 
            'price' => $request->price,
            'sku' => $request->sku,
            'image' => $request->image_name ?? 'default.webp',
            'category' => $request->category,
            'created_at' => now(),
        ]);
        return back()->with('success', 'Product added successfully!');
    }

    // CRUD: Delete Product (Dynamic from 'products' table)
    public function deleteProduct($id) {
        DB::table('products')->where('id', $id)->delete();
        return back()->with('success', 'Product removed successfully');
    }
}