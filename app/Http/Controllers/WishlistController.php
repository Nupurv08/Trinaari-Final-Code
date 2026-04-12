<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function index()
    {
        $wishlist = [];

        if (Auth::check()) {
            // Database se fresh data fetch karein
            $dbWishlist = DB::table('wishlist')
                            ->where('user_id', Auth::id())
                            ->get();
            
            foreach ($dbWishlist as $item) {
                // Key ko consistent rakhein: folder_id
                $key = $item->id; 
                $wishlist[$key] = [
                    "product_id" => $item->product_id,
                    "name"       => $item->product_name, 
                    "price"      => $item->price,
                    "image"      => $item->image,
                    "category"   => $item->category,
                    "folder"     => $item->folder
                ];
            }
        } else {
            // Guest user ke liye session data
            $wishlist = session()->get('wishlist', []);
        }

        return view('wishlist', compact('wishlist'));
    }

    public function add($id)
    {
        // 1. Try Saree first
        $product = DB::table('sarees_1')->where('COL 1', $id)->first();
        $folder = 'Sarees';

        if ($product) {
            $name     = $product->{'COL 2'};
            $price    = $product->{'COL 4'};
            $image    = trim($product->{'COL 6'});
            $category = $product->{'COL 3'} ?? 'Heritage Saree';
        } else {
            // 2. Try Jewellery
            $product = DB::table('jewellery')->where('ID', $id)->first();
            $folder = 'Jewelleries';
            
            if($product) {
                $name     = $product->Product_Name;
                $price    = $product->Selling_Price;
                $image    = trim($product->Image_URL);
                $category = $product->product_type ?? 'Fine Jewellery';
            }
        }

        if (!$product) {
            return redirect()->back()->with('error', 'Item not found!');
        }

        // Clean Price
        $cleanPrice = (float) preg_replace('/[^0-9.]/', '', $price);

        if (Auth::check()) {
            $exists = DB::table('wishlist')
                        ->where('user_id', Auth::id())
                        ->where('product_id', $id)
                        ->where('folder', $folder)
                        ->exists();

            if (!$exists) {
                DB::table('wishlist')->insert([
                    'user_id'      => Auth::id(),
                    'product_id'   => $id,
                    'product_name' => $name,
                    'price'        => $cleanPrice,
                    'image'        => $image,
                    'category'     => $category,
                    'folder'       => $folder,
                    'created_at'   => now(),
                ]);
            }
        } else {
            $wishlist = session()->get('wishlist', []);
            $wishlistKey = $folder . '_' . $id;
            
            $wishlist[$wishlistKey] = [
                "product_id" => $id, 
                "name"       => $name, 
                "price"      => $cleanPrice,
                "image"      => $image, 
                "category"   => $category, 
                "folder"     => $folder
            ];
            session()->put('wishlist', $wishlist);
        }

        return redirect()->back()->with('success', 'Added to Wishlist! ❤️');
    }

    public function remove(Request $request)
    {
        if ($request->id) {
            if (Auth::check()) {
                DB::table('wishlist')
                  ->where('user_id', Auth::id())
                  ->where('id', $request->id) 
                  ->delete();
            } else {
                $wishlist = session()->get('wishlist', []);
                if (isset($wishlist[$request->id])) {
                    unset($wishlist[$request->id]);
                    session()->put('wishlist', $wishlist);
                }
            }
            return redirect()->back()->with('info', 'Removed.');
        }
        return redirect()->back()->with('error', 'Error removing item.');
    }
}