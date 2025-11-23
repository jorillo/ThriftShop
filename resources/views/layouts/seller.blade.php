<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Seller Dashboard')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/seller.css') }}">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <a href="#" class="brand"><i class="fas fa-store"></i> ThriftShop</a>
            <nav>
                <a href="{{ route('seller.dashboard') }}" class="nav-item {{ request()->routeIs('seller.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="{{ route('seller.orders') }}" class="nav-item {{ request()->routeIs('seller.orders') ? 'active' : '' }}">
                    <i class="fas fa-box"></i> Orders
                </a>
                <a href="{{ route('seller.products') }}" class="nav-item {{ request()->routeIs('seller.products') ? 'active' : '' }}">
                    <i class="fas fa-tag"></i> Products
                </a>
                <a href="{{ route('seller.messages') }}" class="nav-item {{ request()->routeIs('seller.messages') ? 'active' : '' }}">
                    <i class="fas fa-comment-alt"></i> Messages
                </a>
                <a href="{{ route('seller.settings') }}" class="nav-item {{ request()->routeIs('seller.settings') ? 'active' : '' }}">
                    <i class="fas fa-cog"></i> Settings
                </a>
                
                <a href="{{ route('login') }}" class="nav-item logout"><i class="fas fa-sign-out-alt"></i> Log Out</a>
            </nav>
        </aside>

        <main class="main">
            @yield('content')
        </main>
    </div>

    @yield('modals')

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="{{ asset('js/seller.js') }}"></script>
    
    @if(request()->routeIs('seller.dashboard'))
        <script src="{{ asset('js/dashboard.js') }}"></script>
    @endif
</body>
</html>