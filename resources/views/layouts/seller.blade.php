<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Seller Center</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/seller.css') }}">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <a href="{{ route('seller.dashboard') }}" class="brand">
                <i class="fas fa-store"></i> {{ Str::limit(Auth::user()->shop_name ?? 'My Shop', 12) }}
            </a>
            <nav>
                <a href="{{ route('seller.dashboard') }}" class="nav-item {{ Request::routeIs('seller.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i> Dashboard
                </a>
                <a href="{{ route('seller.orders') }}" class="nav-item {{ Request::routeIs('seller.orders') ? 'active' : '' }}">
                    <i class="fas fa-box"></i> Orders
                </a>
                <a href="{{ route('seller.products') }}" class="nav-item {{ Request::routeIs('seller.products*') ? 'active' : '' }}">
                    <i class="fas fa-tag"></i> Products
                </a>
                <a href="{{ route('seller.messages') }}" class="nav-item {{ Request::routeIs('seller.messages') ? 'active' : '' }}">
                    <i class="fas fa-comment-alt"></i> Messages
                </a>
                <a href="{{ route('seller.settings') }}" class="nav-item {{ Request::routeIs('seller.settings') ? 'active' : '' }}">
                    <i class="fas fa-cog"></i> Settings
                </a>

                <form action="{{ route('logout') }}" method="POST" style="margin-top: auto;">
                    @csrf
                    <button type="submit" class="nav-item logout" style="width:100%; border:none; background:none; cursor:pointer;">
                        <i class="fas fa-sign-out-alt"></i> Log Out
                    </button>
                </form>
            </nav>
        </aside>

        <main class="main">
            @yield('content')
        </main>
    </div>

    @yield('modals')
    <script src="{{ asset('js/seller.js') }}"></script>
</body>
</html>