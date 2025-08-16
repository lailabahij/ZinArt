<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class Homecontroller extends Controller
{
    public function index()
{
    $products = Product::all(); // ou paginate(), latest(), etc.
    return view('home', compact('products'));
}
}
