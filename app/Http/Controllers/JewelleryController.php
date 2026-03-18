<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class JewelleryController extends Controller
{
    public function index()
    {
       
        $jewelleries = DB::table('jewellery')->get();

        return view('jewellery', compact('jewelleries'));
    }
}