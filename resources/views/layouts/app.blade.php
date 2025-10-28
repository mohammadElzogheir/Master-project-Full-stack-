<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  @vite(['resources/css/app.css','resources/js/app.js'])
  <title>Mohammad Talabat</title>
</head>
<body class="bg-gray-100 text-gray-900">
  <nav class="bg-white/80 backdrop-blur border-b sticky top-0 z-10">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
      <a href="{{ route('home') }}" class="font-bold text-lg">Mohammad Talabat</a>
      <div class="flex items-center gap-5 text-sm">
        <a href="{{ route('cart.view') }}">Cart ({{ collect(session('cart', []))->sum('qty') }})</a>
        @auth
          @if(auth()->user()->is_admin)
            <a href="{{ route('orders.index') }}">Admin</a>
          @endif
          <a href="{{ route('orders.mine') }}">My Orders</a>
          <form method="POST" action="{{ route('logout') }}" class="inline">
            @csrf
            <button>Logout</button>
          </form>
        @else
          <a href="{{ route('login') }}">Login</a>
          <a href="{{ route('register') }}">Register</a>
        @endauth
      </div>
    </div>
  </nav>

  <main class="max-w-6xl mx-auto px-4 py-8">
    @yield('content')
  </main>

  <footer class="text-center text-xs text-gray-500 my-10">
    Final Project — Talabat Lite
  </footer>
</body>
</html>
