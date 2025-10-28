<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function myOrders(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)->latest()->get();
        return view('orders.mine', compact('orders'));
    }

    public function store(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) return back();

        $total = collect($cart)->sum(fn($row) => $row['price'] * $row['qty']);

        $order = Order::create([
            'user_id' => $request->user()->id,
            'status'  => 'PENDING',
            'total'   => $total,
        ]);

        foreach ($cart as $menuId => $row) {
            OrderItem::create([
                'order_id'    => $order->id,
                'menu_item_id'=> $menuId,
                'qty'         => $row['qty'],
                'price'       => $row['price'],
            ]);
        }

        session()->forget('cart');
        return redirect()->route('orders.mine');
    }

    public function update(Request $request, Order $order)
    {
        $order->update(['status' => $request->input('status', 'PENDING')]);
        return back();
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return back();
    }
}
