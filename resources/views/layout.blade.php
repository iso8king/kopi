<!doctype html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Coffee Corner</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #1b1410; }
        .card, .navbar { background: #2a1f18; }
        .btn-kopi { background: #c8894b; color: #1b1410; font-weight: 600; }
        .btn-kopi:hover { background: #dca066; color: #1b1410; }
        .foto { height: 160px; object-fit: cover; }
    </style>
</head>
<body>
<nav class="navbar mb-4">
    <div class="container gap-2">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">☕ Coffee Corner</a>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            @auth
                @if (auth()->user()->isAdmin())
                    <a class="btn btn-sm btn-outline-light" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a class="btn btn-sm btn-outline-light" href="{{ route('admin.menu.index') }}">Menu</a>
                    <a class="btn btn-sm btn-outline-light" href="{{ route('admin.categories') }}">Kategori</a>
                @else
                    <a class="btn btn-sm btn-outline-light" href="{{ route('cart.index') }}">Keranjang ({{ array_sum(session('cart', [])) }})</a>
                    <a class="btn btn-sm btn-outline-light" href="{{ route('orders.index') }}">Pesanan Saya</a>
                @endif
                <form method="post" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-sm btn-kopi">Logout ({{ auth()->user()->name }})</button>
                </form>
            @else
                <a class="btn btn-sm btn-outline-light" href="{{ route('login') }}">Login</a>
                <a class="btn btn-sm btn-kopi" href="{{ route('register') }}">Daftar</a>
            @endauth
        </div>
    </div>
</nav>
<main class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif
    @yield('content')
</main>
</body>
</html>
