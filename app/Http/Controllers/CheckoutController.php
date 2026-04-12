<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    /**
     * Checkout Page dikhane ke liye aur Total Amount calculate karne ke liye
     */
    public function index()
    {
        $userId = Auth::id();

        // 1. Cart se saare items nikalna (Aapki cart table ke hisaab se)
        $cartItems = DB::table('cart')
            ->where('user_id', $userId)
            ->get();

        $totalAmount = 0;

        // 2. Har item ki price calculate karna
        foreach ($cartItems as $item) {
            // Hum check kar rahe hain ki item Saree hai ya Jewellery
            $table = ($item->product_type == 'saree') ? 'sarees_1' : 'jewellery';
            $priceColumn = ($item->product_type == 'saree') ? 'COL 4' : 'Selling_Price';
            $idColumn = ($item->product_type == 'saree') ? 'COL 1' : 'ID';

            $product = DB::table($table)->where($idColumn, $item->product_id)->first();

            if ($product) {
                $totalAmount += $product->$priceColumn * $item->quantity;
            }
        }

        // Agar cart khali hai toh 0 dikhayega, warna total amount
        if ($totalAmount <= 0) {
            $totalAmount = 500; // Testing ke liye fallback amount
        }

        return view('checkout', compact('totalAmount'));
    }

    /**
     * Order place karne ka extra logic (Agar zaroorat ho)
     */
    public function placeOrder(Request $request)
    {
        // Ye tab kaam aayega agar aap bina payment ke order save karna chahein
        return redirect()->route('payment.execute')->with($request->all());
    }
}