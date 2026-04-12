<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    /**
     * Single Product Page
     */
    public function show($id)
    {
        $product = DB::table('sarees_1')->where('COL 1', $id)->first();

        if (!$product) {
            $product = DB::table('jewellery')->where('ID', $id)->first();
        }

        if (!$product) {
            abort(404, 'Product not found');
        }

        return view('product-details', compact('product'));
    }

    /**
     * Category Page (Sarees / Jewellery)
     */
    public function category($type)
    {
        if ($type == 'sarees') {
            // Error fix: 'id' ki jagah 'COL 1' use kiya
            $products = DB::table('sarees_1')->orderBy('COL 1', 'desc')->paginate(12);
            $title = "Heritage Sarees";
        } elseif ($type == 'jewellery') {
            // Error fix: 'id' ki jagah 'ID' (Capital) use kiya
            $products = DB::table('jewellery')->orderBy('ID', 'desc')->paginate(12);
            $title = "Fine Jewellery";
        } else {
            return redirect()->route('home');
        }

        return view('category', compact('products', 'title', 'type'));
    }

    /**
     * What's New Page
     */
    public function whatsNew()
    {
        $sarees = DB::table('sarees_1')->limit(8)->get();
        $jewels = DB::table('jewellery')->limit(8)->get();
        
        $whats_new = $sarees->concat($jewels)->shuffle();

        return view('whats-new', compact('whats_new'));
    }

    /**
     * Search Logic
     */
    public function search(Request $request)
    {
        $query = $request->input('query');

        $sarees = DB::table('sarees_1')
            ->where('COL 2', 'LIKE', "%{$query}%")
            ->orWhere('COL 3', 'LIKE', "%{$query}%")
            ->get();

        $jewels = DB::table('jewellery')
            ->where('Product_Name', 'LIKE', "%{$query}%")
            ->orWhere('product_type', 'LIKE', "%{$query}%")
            ->get();

        $results = $sarees->concat($jewels);

        return view('search-results', compact('results', 'query'));
    }
}