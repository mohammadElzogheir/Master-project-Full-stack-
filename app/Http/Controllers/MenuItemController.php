<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuItemController extends Controller
{
    public function cart()
    {
        $cart = session('cart', []);
        $total = collect($cart)->sum(fn($row) => $row['price'] * $row['qty']);
        return view('cart', compact('cart', 'total'));
    }

    public function addToCart(Request $request, int $id)
    {
        $item = MenuItem::findOrFail($id);
        $cart = session('cart', []);

        if (!isset($cart[$id])) {
            $cart[$id] = [
                'name'  => $item->name,
                'price' => (float)$item->price,
                'qty'   => 0,
            ];
        }
        $cart[$id]['qty'] += 1;

        session(['cart' => $cart]);
        return back();
    }

    public function remove(Request $request, int $id)
    {
        $cart = session('cart', []);
        unset($cart[$id]);
        session(['cart' => $cart]);
        return back();
    }

    public function clear()
    {
        session()->forget('cart');
        return back();
    }

    public function increase(int $id)
    {
        $cart = session('cart', []);
        if (isset($cart[$id])) {
            $cart[$id]['qty'] += 1;
        }
        session(['cart' => $cart]);
        return back();
    }

    public function decrease(int $id)
    {
        $cart = session('cart', []);
        if (isset($cart[$id])) {
            $cart[$id]['qty'] -= 1;
            if ($cart[$id]['qty'] <= 0) unset($cart[$id]);
        }
        session(['cart' => $cart]);
        return back();
    }
}
