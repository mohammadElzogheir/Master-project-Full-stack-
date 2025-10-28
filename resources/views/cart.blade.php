@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold mb-4">Cart</h1>

@if(empty($cart))
  <p>Your cart is empty.</p>
@else
  <div class="space-y-3">
    @foreach($cart as $id => $row)
      <div class="bg-white rounded-xl shadow p-4 flex items-center justify-between">
        <div>
          <div class="font-semibold">{{ $row['name'] }}</div>
          <div class="text-sm text-gray-600">Qty: {{ $row['qty'] }}</div>
        </div>

        <div class="flex items-center gap-2">
          <form method="POST" action="{{ route('cart.decrease',$id) }}">
            @csrf
            <button class="px-3 py-1 border rounded">-</button>
          </form>
          <form method="POST" action="{{ route('cart.increase',$id) }}">
            @csrf
            <button class="px-3 py-1 border rounded">+</button>
          </form>
          <form method="POST" action="{{ route('cart.remove',$id) }}">
            @csrf
            <button class="px-3 py-1 border rounded">Remove</button>
          </form>
        </div>

        <div class="font-bold">{{ number_format($row['price'] * $row['qty'], 2) }} JOD</div>
      </div>
    @endforeach
  </div>

  <div class="mt-6 flex items-center justify-between">
    <div class="text-xl font-bold">Total: {{ number_format($total, 2) }} JOD</div>
    <div class="flex items-center gap-3">
      <form method="POST" action="{{ route('cart.clear') }}">
        @csrf
        <button class="px-3 py-2 border rounded">Clear</button>
      </form>
      @auth
        <form method="POST" action="{{ route('orders.store') }}">
          @csrf
          <button class="px-4 py-2 border rounded">Checkout</button>
        </form>
      @else
        <a class="px-4 py-2 border rounded" href="{{ route('login') }}">Login to Checkout</a>
      @endauth
    </div>
  </div>
@endif
@endsection
