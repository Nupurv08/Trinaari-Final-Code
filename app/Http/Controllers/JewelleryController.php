<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Exception;

class JewelleryController extends Controller
{
    /**
     * Display the Collection with Search functionality.
     */
    public function index(Request $request)
    {
        try {
            $query = $request->input('search'); // Navbar search input se data le raha hai

            if ($query) {
                // Agar search ho raha hai toh dono tables mein dhoondhega
                $jewelleries = DB::table('jewellery')
                    ->where('Product_Name', 'LIKE', "%{$query}%")
                    ->orWhere('Description', 'LIKE', "%{$query}%")
                    ->get();
                
                // Note: Aap search results ke liye ek alag view bhi bana sakte hain
                return view('jewellery', compact('jewelleries', 'query'));
            }

            $jewelleries = DB::table('jewellery')->get();
            return view('jewellery', compact('jewelleries'));

        } catch (Exception $e) {
            return back()->with('error', 'Unable to fetch collection: ' . $e->getMessage());
        }
    }

    /**
     * Display Specific Product Details.
     */
    public function show($id)
    {
        try {
            $product = null;

            // 1. Pehle 'jewellery' table check (Mapping ID and column names)
            $item = DB::table('jewellery')->where('ID', $id)->first();
            
            if ($item) {
                $product = (object) [
                    'id'          => $item->ID,
                    'name'        => $item->Product_Name,
                    'price'       => $item->Selling_Price,
                    'image'       => trim($item->Image_URL),
                    'description' => $item->Description ?? 'Exquisite Trinaari Handcrafted Jewellery.',
                    'folder'      => 'Jewelleries',
                    'category'    => 'JEWELLERY'
                ];
            } else {
                // 2. Agar nahi mila, toh 'sarees_1' table check
                $item = DB::table('sarees_1')->where('COL 1', $id)->first();
                if ($item) {
                    $product = (object) [
                        'id'          => $item->{'COL 1'},
                        'name'        => $item->{'COL 2'},
                        'price'       => $item->{'COL 4'},
                        'image'       => trim($item->{'COL 6'}),
                        'description' => $item->{'COL 3'} ?? 'Elegant Trinaari Saree Collection.',
                        'folder'      => 'Sarees',
                        'category'    => 'SAREE'
                    ];
                }
            }

            if (!$product) {
                return redirect()->route('home')->with('error', 'Product not found!');
            }

            return view('product-details', compact('product'));

        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong: ' . $e->getMessage());
        }
    }

    /**
     * Wishlist View Logic
     */
    public function wishlist()
    {
        // Session se data uthana
        $wishlist = session()->get('wishlist', []);
        
        // Agar wishlist empty hai toh empty array ke sath view return karega
        return view('wishlist', ['wishlist' => $wishlist]);
    }

    /**
     * Add to Wishlist Logic (Optional helper)
     */
    public function addToWishlist($id)
    {
        $wishlist = session()->get('wishlist', []);
        
        // Product logic yahan add kar sakte hain...
        // Abhi ke liye sirf placeholder:
        $wishlist[$id] = true; 
        
        session()->put('wishlist', $wishlist);
        return back()->with('success', 'Added to wishlist! ✨');
    }
}