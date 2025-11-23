<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'ThriftShop')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/buyer.css') }}">
</head>
<body>
    <nav class="topbar">
        <div class="wrap topbar-inner">
            <a href="{{ route('buyer.home') }}" class="brand">Thrift<span>Shop</span></a>
            <div class="nav">
                <a href="{{ route('buyer.home') }}" class="nav-link {{ request()->routeIs('buyer.home') ? 'active' : '' }}">Shop</a>
                <a href="{{ route('buyer.profile') }}" class="nav-link {{ request()->routeIs('buyer.profile') ? 'active' : '' }}">Profile</a>
            </div>
            <div class="nav-icons">
                <div class="icon-btn"><i class="fas fa-search" style="color:#666;"></i></div>
                <a href="{{ route('buyer.cart') }}" class="icon-btn">
                    <i class="fas fa-shopping-bag" style="color:#111;"></i>
                    <span class="badge cart-badge" style="display:none">0</span>
                </a>
            </div>
        </div>
    </nav>

    @yield('content')

    <script src="{{ asset('js/buyer.js') }}"></script>
</body>
</html>