@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold mb-2">{{ $restaurant->name }}</h1>
<p class="text-gray-600 mb-6">{{ $restaurant->city }} — {{ $restaurant->description }}</p>

@if($menuItems->isEmpty())
  <div class="text-center text-gray-500 py-16">No items yet.</div>
@else
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($menuItems as $item)
      <div class="card">
        <img src="{{ $item->image ?: 'https://via.placeholder.com/800x400?text='.urlencode($item->name) }}" class="w-full h-40 object-cover" alt="{{ $item->name }}">
        <div class="p-5 flex flex-col justify-between h-40">
          <div>
            <div class="font-semibold text-lg">{{ $item->name }}</div>
            <div class="text-sm text-gray-600 mt-1">{{ number_format($item->price,2) }} JOD</div>
          </div>
          <form method="POST" action="{{ route('cart.add',$item->id) }}" class="mt-3">
            @csrf
            <button class="btn w-full">Add to Cart</button>
          </form>
        </div>
      </div>
    @endforeach
  </div>
@endif
@endsection
