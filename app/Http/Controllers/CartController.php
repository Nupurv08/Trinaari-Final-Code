<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Cart page dikhane ke liye
     */
    public function index()
    {
        if (Auth::check()) {
            // Database se data lekar use associative array mein convert karenge
            $dbCart = DB::table('cart')->where('user_id', Auth::id())->get();
            $cart = [];

            foreach ($dbCart as $item) {
                // Hum ID ko key bana rahe hain taaki session aur DB ka format match kare
                $cart[$item->id] = [
                    "id"       => $item->product_id,
                    "name"     => $item->product_name,
                    "quantity" => $item->quantity,
                    "price"    => $item->price,
                    "image"    => $item->image,
                    "folder"   => $item->folder
                ];
            }
        } else {
            $cart = session()->get('cart', []);
        }
        
        return view('cart', compact('cart'));
    }

    /**
     * Product ko Bag mein add karne ke liye
     */
    public function add(Request $request, $id)
    {
        // 1. Check product category
        $product = DB::table('sarees_1')->where('COL 1', $id)->first();
        $folder = 'Sarees';

        if ($product) {
            $name     = $product->{'COL 2'}; 
            $rawPrice = $product->{'COL 4'}; 
            $image    = trim($product->{'COL 6'}); 
        } else {
            $product = DB::table('jewellery')->where('ID', $id)->first();
            $folder = 'Jewelleries';
            
            if ($product) {
                $name     = $product->Product_Name;
                $rawPrice = $product->Selling_Price;
                $image    = trim($product->Image_URL);
            }
        }

        if (!$product) {
            return redirect()->back()->with('error', 'Masterpiece not found!');
        }

        $cleanPrice = (float) preg_replace('/[^0-9.]/', '', $rawPrice);
        $cartKey = $folder . '_' . $id;

        if (Auth::check()) {
            $exists = DB::table('cart')
                        ->where('user_id', Auth::id())
                        ->where('product_id', $id)
                        ->where('folder', $folder)
                        ->first();

            if ($exists) {
                DB::table('cart')->where('id', $exists->id)->increment('quantity');
            } else {
                DB::table('cart')->insert([
                    'user_id'      => Auth::id(),
                    'product_id'   => $id,
                    'product_name' => $name,
                    'price'        => $cleanPrice,
                    'image'        => $image,
                    'quantity'     => 1,
                    'folder'       => $folder,
                    'created_at'   => now(),
                ]);
            }
        } else {
            $cart = session()->get('cart', []);
            if(isset($cart[$cartKey])) {
                $cart[$cartKey]['quantity']++;
            } else {
                $cart[$cartKey] = [
                    "id" => $id, 
                    "name" => $name, 
                    "quantity" => 1,
                    "price" => $cleanPrice, 
                    "image" => $image, 
                    "folder" => $folder 
                ];
            }
            session()->put('cart', $cart);
        }

        return redirect()->back()->with('success', 'Added to your royal bag! ✨');
    }

    /**
     * Cart se item hatane ke liye
     */
    public function remove($id)
    {
        if (Auth::check()) {
            // Yahan $id wo hai jo cart table ki primary key hai
            DB::table('cart')->where('user_id', Auth::id())->where('id', $id)->delete();
        } else {
            $cart = session()->get('cart', []);
            if(isset($cart[$id])) {
                unset($cart[$id]);
                session()->put('cart', $cart);
            }
        }
        return redirect()->back()->with('info', 'Item removed.');
    }
}