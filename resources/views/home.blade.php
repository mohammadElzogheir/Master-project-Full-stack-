@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold mb-6">Restaurants</h1>

<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
  @foreach($restaurants as $r)
    <div class="card">
      <img 
        src="{{ $r->image ?: 'https://via.placeholder.com/800x400?text='.urlencode($r->name) }}" 
        class="w-full h-44 object-cover" 
        alt="{{ $r->name }}">

      <div class="p-5 flex flex-col justify-between h-40">
        <div>
          <h2 class="font-bold text-lg mb-1">{{ $r->name }}</h2>
          <p class="text-sm text-gray-600">{{ $r->description }}</p>
        </div>
        <a href="{{ route('restaurants.show', $r->slug) }}" 
           class="btn mt-3 text-center">
           Order Now
        </a>
      </div>
    </div>
  @endforeach
</div>
@endsection
