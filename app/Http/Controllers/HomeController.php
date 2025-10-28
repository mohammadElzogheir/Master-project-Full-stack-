<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;

class HomeController extends Controller
{
    public function index()
    {
        $restaurants = Restaurant::orderBy('name')->get();
        return view('home', compact('restaurants'));
    }
}
