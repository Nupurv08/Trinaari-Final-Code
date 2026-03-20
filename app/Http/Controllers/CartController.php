<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart', compact('cart'));
    }

    public function add($id)
    {
        // 1. Saree table check (COL mapping)
        $product = DB::table('sarees_1')->where('COL 1', $id)->first();
        $folder = 'sarees';

        if ($product) {
            $name     = $product->{'COL 2'}; 
            $rawPrice = $product->{'COL 4'}; 
            $image    = trim($product->{'COL 6'}); 
        } else {
            // 2. Jewellery check (Exact Mapping based on your screenshot)
            $product = DB::table('jewellery')->where('ID', $id)->first();
            $folder = 'Jewelleries';
            
            if ($product) {
                // Aapke screenshot ke column names:
                $name     = $product->Product_Name;
                $rawPrice = $product->Selling_Price;
                $image    = trim($product->Image_URL);
            }
        }

        if (!$product) {
            return redirect()->back()->with('error', 'Product not found!');
        }

        // Price Cleaning
        $cleanPrice = (float) preg_replace('/[^0-9.]/', '', $rawPrice);

        $cart = session()->get('cart', []);
        $cartKey = $folder . '_' . $id;

        if(isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity']++;
        } else {
            $cart[$cartKey] = [
                "id"       => $id,
                "name"     => $name,
                "quantity" => 1,
                "price"    => $cleanPrice,
                "image"    => $image,
                "folder"   => $folder 
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Item added to your bag! ✨');
    }

    public function remove($key)
    {
        $cart = session()->get('cart');
        if(isset($cart[$key])) {
            unset($cart[$key]);
            session()->put('cart', $cart);
        }
        return redirect()->back()->with('success', 'Item removed!');
    }
}