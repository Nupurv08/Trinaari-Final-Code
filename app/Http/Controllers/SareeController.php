<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; 
class SareeController extends Controller
{
    
    public function index()
    {
       
        $sarees = DB::table('sarees_1')->get();
        
       
        return view('sarees', compact('sarees'));
    }

   
    public function show($id)
    {
        
        $product = DB::table('sarees_1')->where('COL 1', $id)->first();

      
        if (!$product) {
            abort(404, 'Saree details not found in our collection.');
        }

        
        return view('product-details', compact('product'));
    }
}