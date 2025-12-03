<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') | ThriftShop</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>

    <div class="dashboard-container">
        <aside class="sidebar">
            <div class="brand">
                <i class="fas fa-shopping-bag"></i> ThriftShop
            </div>

            <nav>
                <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i> Dashboard
                </a>

                <a href="{{ route('admin.registrations') }}" class="nav-item {{ request()->routeIs('admin.registrations') ? 'active' : '' }}">
                    <i class="fas fa-user-plus"></i> Requests
                </a>

                <a href="{{ route('admin.sellers') }}" class="nav-item {{ request()->routeIs('admin.sellers') ? 'active' : '' }}">
                    <i class="fas fa-store"></i> Sellers
                </a>

                <a href="{{ route('admin.orders') }}" class="nav-item {{ request()->routeIs('admin.orders') ? 'active' : '' }}">
                    <i class="fas fa-box"></i> Orders
                </a>

                <a href="{{ route('admin.reports') }}" class="nav-item {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
                    <i class="fas fa-chart-line"></i> Reports
                </a>

                <form action="{{ route('logout') }}" method="POST" style="margin-top: auto;">
                    @csrf
                    <button type="submit" class="nav-item logout" style="width: 100%; border: none; background: transparent; cursor: pointer;">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </nav>
        </aside>

        <main class="main">
            <header class="header">
                <div>
                    <span class="text-muted text-sm">{{ date('F j, Y') }}</span>
                </div>

                <div class="user-menu">
                    <div class="text-right">
                        <div class="font-bold text-sm">{{ Auth::user()->name ?? 'Admin' }}</div>
                        <div class="text-muted text-xs">Administrator</div>
                    </div>
                    <div class="avatar">
                        {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                    </div>
                </div>
            </header>

            @yield('content')
        </main>
    </div>

    @yield('modals')

    <script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>