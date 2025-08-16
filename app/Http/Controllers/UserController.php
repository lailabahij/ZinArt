<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function annonces()
    {
        return view('user.annonces');
    }

    public function encheres()
    {
        return view('user.encheres');
    }

    public function offres()
    {
        return view('user.offres');
    }
}
