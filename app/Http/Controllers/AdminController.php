<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller {

    public function dashboard(Request $request) {
        set_time_limit(300);

        if (!session()->has('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        // --- 1. RECENTLY ADDED SECTION (Latest 10 Products) ---
        $recentSarees = DB::table('sarees_1')
            ->select('COL 2 as name', 'COL 4 as price', 'COL 6 as image', 'created_at', 'total_stock', 'available_stock', DB::raw("'Sarees' as folder"))
            ->latest('created_at');

        $recentlyAdded = DB::table('jewellery')
            ->select('Product_Name as name', 'Selling_Price as price', 'Image_URL as image', 'created_at', 'total_stock', 'available_stock', DB::raw("'Jewelleries' as folder"))
            ->latest('created_at')
            ->union($recentSarees)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // --- 2. FILTERING & INVENTORY ---
        $viewType = $request->get('view', 'all');
        $sareeFilter = $request->get('saree_type'); 
        $jewelFilter = $request->get('jewel_type');

        $jewelleries = collect();
        if ($viewType == 'all' || $viewType == 'jewellery') {
            $jewelleries = DB::table('jewellery')
                ->when($jewelFilter, function($query, $jewelFilter) {
                    return $query->where('product_type', 'LIKE', "%{$jewelFilter}%");
                })
                ->latest('ID')->limit(50)->get();
        }

        $sarees = collect();
        if ($viewType == 'all' || $viewType == 'saree') {
            $sarees = DB::table('sarees_1')
                ->when($sareeFilter, function($query, $sareeFilter) {
                    return $query->where('COL 3', 'LIKE', "%{$sareeFilter}%");
                })
                ->latest('COL 1')->limit(50)->get();
        }

        // --- 3. STATS CALCULATION (Filtered Orders) ---
        // Yahan humne sirf 'confirmed' status wale orders ko filter kiya hai
        $stats = [
            'total_jewellery' => DB::table('jewellery')->count(),
            'total_sarees'    => DB::table('sarees_1')->count(),
            'total_products'  => 0,
            'total_orders'    => DB::table('orders')
                                    ->where('status', 'confirmed') // Sirf confirmed orders
                                    ->count()
        ];
        $stats['total_products'] = $stats['total_jewellery'] + $stats['total_sarees'];

        return view('admin.dashboard', compact('jewelleries', 'sarees', 'stats', 'viewType', 'recentlyAdded'));
    }

    // ... baaki functions (storeProduct, updatePrice, login, logout) same rahenge
    
    /**
     * Store Product (Simplified with Stock)
     */
    public function storeProduct(Request $request) {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'name' => 'required',
            'category' => 'required', 
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        $category = $request->category;
        $tableName = ($category == 'Saree') ? 'sarees_1' : 'jewellery';
        $folder = ($category == 'Saree') ? 'Sarees' : 'Jewelleries';

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . str_replace(' ', '_', $image->getClientOriginalName());
            $image->move(public_path('images/' . $folder), $imageName);
        } else {
            $imageName = 'default.webp';
        }

        try {
            if ($tableName == 'sarees_1') {
                DB::table('sarees_1')->insert([
                    'COL 1' => 'TNR' . rand(1000, 9999),
                    'COL 2' => $request->name,
                    'COL 3' => $request->sub_type ?? 'Exclusive Saree', 
                    'COL 4' => $request->price,
                    'COL 6' => $imageName,
                    'total_stock' => $request->stock,
                    'available_stock' => $request->stock,
                    'created_at' => now(),
                ]);
            } else {
                DB::table('jewellery')->insert([
                    'Product_Name' => $request->name,
                    'SKU_ID'       => $request->sku ?? 'JW' . rand(100, 999),
                    'Selling_Price' => $request->price,
                    'Description'   => $request->description ?? 'Trinaari Fine Jewellery',
                    'Image_URL'    => $imageName,
                    'product_type' => $request->sub_type ?? 'Jewellery',
                    'total_stock' => $request->stock,
                    'available_stock' => $request->stock,
                    'created_at' => now(),
                ]);
            }

            return back()->with('success', 'New Masterpiece added to inventory! ✨');
        } catch (\Exception $e) {
            return back()->with('error', 'Database Error: ' . $e->getMessage());
        }
    }

    public function updatePrice(Request $request, $table, $id) {
        $tableName = (strtolower($table) == 'saree') ? 'sarees_1' : 'jewellery';
        $idCol = ($tableName == 'sarees_1') ? 'COL 1' : 'ID';
        $priceCol = ($tableName == 'sarees_1') ? 'COL 4' : 'Selling_Price';

        try {
            DB::table($tableName)->where($idCol, $id)->update([
                $priceCol => $request->price,
                'available_stock' => $request->stock,
                'updated_at' => now(),
            ]);
            return back()->with('success', 'Inventory Updated!');
        } catch (\Exception $e) { 
            return back()->with('error', 'Update Failed!'); 
        }
    }

    public function showLogin() { return view('admin.login'); }
    
    public function login(Request $request) {
        if ($request->admin_id === "admin123" && $request->secret_key === "trinaari2026") {
            session(['admin_logged_in' => true]);
            return redirect()->route('admin.dashboard');
        }
        return back()->with('error', 'Invalid Credentials');
    }

    public function logout() { 
        session()->forget('admin_logged_in'); 
        return redirect()->route('admin.login'); 
    }
    
    public function deleteProduct($table, $id) {
        $tableName = (strtolower($table) == 'saree') ? 'sarees_1' : 'jewellery';
        $idCol = ($tableName == 'sarees_1') ? 'COL 1' : 'ID';
        DB::table($tableName)->where($idCol, $id)->delete();
        return back()->with('success', 'Removed!');
    }
}