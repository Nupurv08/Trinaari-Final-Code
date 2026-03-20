<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class WishlistController extends Controller
{
    /**
     * Show the Wishlist page
     */
    public function index()
    {
        $wishlist = session()->get('wishlist', []);
        return view('wishlist', compact('wishlist'));
    }

    /**
     * Add an item to the Wishlist
     */
    public function add($id)
    {
        // 1. Pehle Jewellery table check karein (Using ID capital based on your DB)
        $product = DB::table('jewellery')->where('ID', $id)->first();
        $folder = 'Jewelleries';

        if ($product) {
            $name     = $product->Product_Name;
            $price    = $product->Selling_Price;
            $image    = trim($product->Image_URL);
            $category = $product->product_type ?? 'Fine Jewellery';
        } else {
            // 2. Agar nahi mila, toh Saree table check karein
            $product = DB::table('sarees_1')->where('COL 1', $id)->first();
            $folder = 'sarees';
            
            if($product) {
                $name     = $product->{'COL 2'};
                $price    = $product->{'COL 4'};
                $image    = trim($product->{'COL 6'});
                $category = $product->{'COL 3'} ?? 'Heritage Saree';
            }
        }

        if (!$product) {
            return redirect()->back()->with('error', 'Product not found in our collection!');
        }

        $wishlist = session()->get('wishlist', []);

        // Unique Key: Taki ID clash na ho (e.g., Jewelleries_1)
        $wishlistKey = $folder . '_' . $id;

        if (isset($wishlist[$wishlistKey])) {
            return redirect()->back()->with('info', 'This masterpiece is already in your wishlist!');
        }

        // Saving to session
        $wishlist[$wishlistKey] = [
            "id"       => $id,
            "name"     => $name,
            "price"    => $price,
            "image"    => $image,
            "category" => $category,
            "folder"   => $folder
        ];

        session()->put('wishlist', $wishlist);

        return redirect()->back()->with('success', 'Selection saved to Wishlist! ❤');
    }

    /**
     * Remove item from Wishlist
     */
    public function remove(Request $request)
    {
        if ($request->id) {
            $wishlist = session()->get('wishlist');
            if (isset($wishlist[$request->id])) {
                unset($wishlist[$request->id]);
                session()->put('wishlist', $wishlist);
                
                return redirect()->back()->with('success', 'Item removed from your collection.');
            }
        }
        return redirect()->back()->with('error', 'Unable to remove item at this moment.');
    }

    /**
     * Buy Now / Move to Bag
     */
    public function buyNow($id)
    {
        $wishlist = session()->get('wishlist', []);
        
        if (!isset($wishlist[$id])) {
            return redirect()->back()->with('error', 'Item not found in wishlist!');
        }

        $item = $wishlist[$id];
        $cart = session()->get('cart', []);

        // Adding to cart session
        $cart[$id] = [
            "name"     => $item['name'],
            "quantity" => 1,
            "price"    => $item['price'],
            "image"    => $item['image'],
            "folder"   => $item['folder']
        ];

        session()->put('cart', $cart);

        // Remove from wishlist after moving to cart
        unset($wishlist[$id]);
        session()->put('wishlist', $wishlist);

        return redirect()->route('cart.index')->with('success', 'Proceeding with your selection!');
    }
}