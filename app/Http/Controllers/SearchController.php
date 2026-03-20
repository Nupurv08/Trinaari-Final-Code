<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    /**
     * Standard Search Logic (Search Results Page)
     */
    public function index(Request $request)
    {
        $query = $request->input('search') ?? $request->input('query');
        
        if (!$query) {
            return redirect()->back();
        }

        // 1. Sarees mein dhoondhein
        $sarees = DB::table('sarees_1')
            ->where('COL 2', 'LIKE', "%{$query}%")
            ->orWhere('COL 3', 'LIKE', "%{$query}%")
            ->get()
            ->map(function($item) {
                return $this->mapProduct($item, 'Sarees', 'COL 1', 'COL 2', 'COL 4', 'COL 6', 'SAREE');
            });

        // 2. Jewellery mein dhoondhein
        $jewellery = DB::table('jewellery')
            ->where('Product_Name', 'LIKE', "%{$query}%")
            ->orWhere('Description', 'LIKE', "%{$query}%")
            ->get()
            ->map(function($item) {
                return $this->mapProduct($item, 'Jewelleries', 'ID', 'Product_Name', 'Selling_Price', 'Image_URL', 'JEWELLERY');
            });

        $results = $sarees->merge($jewellery);

        return view('search-results', compact('results', 'query'));
    }

    /**
     * What's New Page Logic (New Arrivals Page)
     */
    public function whatsNew()
    {
        // Latest 20 Sarees - Sorted by ID desc
        $sarees = DB::table('sarees_1')
            ->orderBy('COL 1', 'desc') 
            ->limit(20)
            ->get()
            ->map(function($item) {
                return $this->mapProduct($item, 'Sarees', 'COL 1', 'COL 2', 'COL 4', 'COL 6', 'NEW ARRIVAL');
            });

        // Latest 20 Jewellery - Sorted by ID desc
        $jewellery = DB::table('jewellery')
            ->orderBy('ID', 'desc') 
            ->limit(20)
            ->get()
            ->map(function($item) {
                return $this->mapProduct($item, 'Jewelleries', 'ID', 'Product_Name', 'Selling_Price', 'Image_URL', 'NEW ARRIVAL');
            });

        // Merge aur Shuffle taaki mixed arrivals dikhein
        $results = $sarees->merge($jewellery)->shuffle();
        
        // Yahan 'whats-new' view return hoga taaki naya mobile responsive design load ho
        return view('whats-new', compact('results'));
    }

    /**
     * Helper Function to Map Product Data Consistency
     */
    private function mapProduct($item, $folder, $idCol, $nameCol, $priceCol, $imgCol, $category)
    {
        return [
            'id'          => $item->$idCol,
            'name'        => $item->$nameCol,
            'price'       => $item->$priceCol,
            'image'       => trim($item->$imgCol),
            'folder'      => $folder,
            'category'    => $category,
            'is_offer'    => $item->is_offer ?? 0,
            'offer_price' => $item->offer_price ?? null
        ];
    }
}