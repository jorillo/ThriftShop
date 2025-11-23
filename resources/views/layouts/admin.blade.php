<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Dashboard')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div class="dashboard-container">
        <aside class="sidebar">
            <a href="#" class="brand"><i class="fas fa-layer-group"></i> ThriftAdmin</a>
            <nav style="flex: 1; display: flex; flex-direction: column;">
                <a href="{{ route('admin.dashboard') }}" class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-chart-pie"></i> Dashboard
                </a>
                <a href="{{ route('admin.registrations') }}" class="nav-item {{ request()->routeIs('admin.registrations') ? 'active' : '' }}">
                    <i class="fas fa-user-plus"></i> Registrations
                </a>
                <a href="{{ route('admin.sellers') }}" class="nav-item {{ request()->routeIs('admin.sellers') ? 'active' : '' }}">
                    <i class="fas fa-users"></i> Sellers
                </a>
                <a href="{{ route('admin.reports') }}" class="nav-item {{ request()->routeIs('admin.reports') ? 'active' : '' }}">
                    <i class="fas fa-file-alt"></i> Reports
                </a>
                
                <a href="{{ route('login') }}" class="nav-item logout"><i class="fas fa-sign-out-alt"></i> Log Out</a>
            </nav>
        </aside>

        <main class="main">
            @yield('content')
        </main>
    </div>

    @yield('modals')

    <script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>