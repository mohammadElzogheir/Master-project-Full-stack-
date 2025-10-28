@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold mb-4">My Orders</h1>

@if($orders->count())
  <div class="space-y-4">
    @foreach($orders as $o)
      <div class="bg-white rounded-xl shadow p-4">
        <div class="flex items-center justify-between">
          <div class="font-bold">#{{ $o->id }} — {{ $o->restaurant->name }}</div>
          <div class="text-sm">{{ strtoupper($o->status) }}</div>
        </div>
        <div class="mt-2 text-sm text-gray-700">
          @foreach($o->items as $it)
            <div>{{ $it->qty }} x {{ $it->menuItem->name }} — {{ number_format($it->price * $it->qty,2) }} JOD</div>
          @endforeach
        </div>
        <div class="mt-2 font-semibold">Total: {{ number_format($o->total,2) }} JOD</div>
      </div>
    @endforeach
  </div>
@else
  <p>No orders yet.</p>
@endif
@endsection
