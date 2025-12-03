<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | ThriftShop</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/buyer.css') }}">
</head>
<body>
    <nav class="topbar">
        <div class="wrap topbar-inner">
            <a href="{{ route('buyer.home') }}" class="brand">Thrift<span>Shop</span></a>
            
            <div class="nav">
                <a href="{{ route('buyer.home') }}" class="nav-link {{ Request::routeIs('buyer.home') ? 'active' : '' }}">Shop</a>
                @auth
                    <a href="{{ route('buyer.profile') }}" class="nav-link {{ Request::routeIs('buyer.profile') ? 'active' : '' }}">Profile</a>
                @else
                    <a href="{{ route('login') }}" class="nav-link">Log In</a>
                @endauth
            </div>

            <div class="nav-icons">
                <a href="{{ route('buyer.cart') }}" class="icon-btn">
                    <i class="fas fa-shopping-bag" style="color:#111;"></i>
                    @if(session('cart') && count(session('cart')) > 0)
                        <span class="badge cart-badge">{{ count(session('cart')) }}</span>
                    @endif
                </a>
            </div>
        </div>
    </nav>

    @yield('content')

    <script src="{{ asset('js/buyer.js') }}"></script>
</body>
</html>