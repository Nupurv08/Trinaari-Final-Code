<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller {

    public function dashboard(Request $request) {
        // Timeout issue fix karne ke liye time limit badha di hai
        set_time_limit(300);

        if (!session()->has('admin_logged_in')) {
            return redirect()->route('admin.login');
        }

        // Filtering Logic
        $sareeFilter = $request->get('saree_type'); 
        $jewelFilter = $request->get('jewel_type');

        // Optimization: Fetching only latest 50 items to prevent server timeout
        $jewelleries = DB::table('jewellery')
            ->when($jewelFilter, function($query, $jewelFilter) {
                return $query->where('product_type', 'LIKE', "%{$jewelFilter}%");
            })
            ->latest('ID')
            ->limit(50)
            ->get();

        $sarees = DB::table('sarees_1')
            ->when($sareeFilter, function($query, $sareeFilter) {
                return $query->where('COL 3', 'LIKE', "%{$sareeFilter}%");
            })
            ->latest('COL 1')
            ->limit(50)
            ->get();

        // Stats Calculation (Count is fast)
        $stats = [
            'total_jewellery' => DB::table('jewellery')->count(),
            'total_sarees'    => DB::table('sarees_1')->count(),
            'total_products'  => 0,
            'total_orders'    => 0
        ];
        $stats['total_products'] = $stats['total_jewellery'] + $stats['total_sarees'];

        try {
            // Fetching only latest 10 orders for dashboard speed
            $orders = DB::table('orders')->latest()->limit(10)->get();
            $stats['total_orders'] = DB::table('orders')->count();
        } catch (\Exception $e) {
            $orders = collect(); 
        }

        return view('admin.dashboard', compact('jewelleries', 'sarees', 'orders', 'stats'));
    }

    /**
     * Store Product with Support for Saree, Jewellery & WhatsNew (Offers)
     */
    public function storeProduct(Request $request) {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'name' => 'required',
            'category' => 'required',
        ]);

        $category = $request->category;
        $isOffer = 0;
        $finalPrice = $request->price;
        $oldPrice = null;

        if ($category === 'WhatsNew') {
            $isOffer = 1;
            $finalPrice = $request->new_price; 
            $oldPrice = $request->old_price;   
            $tableName = 'sarees_1'; 
            $folder = 'Sarees';
        } else {
            $tableName = ($category == 'Saree') ? 'sarees_1' : 'jewellery';
            $folder = ($category == 'Saree') ? 'Sarees' : 'Jewelleries';
        }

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
                    'COL 1' => 'TNR' . rand(100, 999),
                    'COL 2' => $request->name,
                    'COL 3' => $request->sub_type ?? ($isOffer ? 'Special Offer' : 'Exquisite Saree'), 
                    'COL 4' => $finalPrice,
                    'COL 6' => $imageName,
                    'offer_price' => $oldPrice, 
                    'is_offer' => $isOffer,
                    'created_at' => now(),
                ]);
            } else {
                DB::table('jewellery')->insert([
                    'Product_Name' => $request->name,
                    'SKU_ID'       => $request->sku ?? 'JW' . rand(100, 999),
                    'Selling_Price' => $finalPrice,
                    'Description'   => $request->description ?? 'Fine Trinaari Jewellery',
                    'Image_URL'    => $imageName,
                    'product_type' => $request->sub_type ?? 'Jewellery',
                    'is_offer' => $isOffer,
                    'offer_price' => $oldPrice,
                    'created_at' => now(),
                ]);
            }

            return back()->with('success', 'Masterpiece uploaded and live! ✨');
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
                'offer_price' => $request->offer_price ?? null,
                'is_offer' => ($request->offer_price > 0) ? 1 : 0,
            ]);
            return back()->with('success', 'Price & Offer Updated!');
        } catch (\Exception $e) { return back()->with('error', 'Update Failed!'); }
    }

    public function deleteProduct($table, $id) {
        $tableName = (strtolower($table) == 'saree') ? 'sarees_1' : 'jewellery';
        $idCol = ($tableName == 'sarees_1') ? 'COL 1' : 'ID';
        try {
            DB::table($tableName)->where($idCol, $id)->delete();
            return back()->with('success', 'Removed from inventory!');
        } catch (\Exception $e) { return back()->with('error', 'Delete Failed!'); }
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
}