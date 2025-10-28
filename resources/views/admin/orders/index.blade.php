@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-semibold mb-4">Orders (Admin)</h1>

@if($orders->count())
  <div class="space-y-4">
    @foreach($orders as $o)
      <div class="bg-white rounded-xl shadow p-4">
        <div class="flex items-center justify-between">
          <div class="font-bold">#{{ $o->id }} — {{ $o->restaurant->name }} — {{ $o->user->name }}</div>
          <div class="text-sm">{{ strtoupper($o->status) }}</div>
        </div>
        <div class="mt-2 text-sm text-gray-700">
          @foreach($o->items as $it)
            <div>{{ $it->qty }} x {{ $it->menuItem->name }} — {{ number_format($it->price * $it->qty,2) }} JOD</div>
          @endforeach
        </div>
        <div class="mt-2 font-semibold">Total: {{ number_format($o->total,2) }} JOD</div>

        <form class="mt-3 flex gap-2 items-center" method="POST" action="{{ route('orders.updateStatus', $o) }}">
          @csrf
          @method('PATCH')
          <select name="status" class="border px-2 py-1 rounded">
            <option value="pending" @selected($o->status==='pending')>pending</option>
            <option value="confirmed" @selected($o->status==='confirmed')>confirmed</option>
            <option value="cancelled" @selected($o->status==='cancelled')>cancelled</option>
          </select>
          <button class="px-3 py-1 border rounded">Update</button>
        </form>
      </div>
    @endforeach
  </div>
@else
  <p>No orders.</p>
@endif
@endsection
