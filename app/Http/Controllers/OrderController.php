<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order; // Order model ko import karna zaroori hai
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    /**
     * Display the user's order history.
     */
    public function index()
    {
        // Login kiye huye user ke orders fetch karna (Latest orders pehle dikhenge)
        $orders = Order::where('user_id', Auth::id())->latest()->get();

        // Orders ko view file (my-orders.blade.php) mein bhej raha hai
        return view('my-orders', compact('orders'));
    }

    /**
     * Display specific order details (Optional but good to have).
     */
    public function show($id)
    {
        $order = Order::where('user_id', Auth::id())->findOrFail($id);
        return view('order-details', compact('order'));
    }
}