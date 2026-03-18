<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Database use karne ke liye zaroori hai

class SareeController extends Controller
{
 public function index()
{
    $sarees = \DB::table('sarees_1')->get();
    return view('sarees', compact('sarees'));
}
}