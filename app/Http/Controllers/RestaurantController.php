<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;

class RestaurantController extends Controller
{
    public function show(string $slug)
    {
        $restaurant = Restaurant::where('slug',$slug)->firstOrFail();
        $menuItems  = $restaurant->menuItems()->orderBy('name')->get();
        return view('restaurants.show', compact('restaurant','menuItems'));
    }
}
