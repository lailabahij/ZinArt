<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FavoriteController extends Controller
{


    public function index()
{
    $favorites = auth()->user()->favorites()->get(); // Pas besoin de with('annonce')
    return view('favorites.index', compact('favorites'));
}
}
