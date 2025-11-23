<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Welcome to ThriftShop')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/buyer.css') }}">
    <style>
        /* Custom Landing overrides */
        .landing-hero {
            text-align: center;
            padding: 80px 20px;
            background: linear-gradient(135deg, #fff0f9 0%, #fff 100%);
        }
        .landing-hero h1 { font-size: 48px; margin-bottom: 20px; color: var(--ink); }
        .landing-hero p { font-size: 18px; color: var(--muted); margin-bottom: 40px; max-width: 600px; margin-left: auto; margin-right: auto; }
        .feature-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 40px; margin-top: 60px; }
        .feature-card { text-align: center; padding: 30px; background: #fff; border-radius: 16px; border: 1px solid var(--line); transition: 0.3s; }
        .feature-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,0,0,0.05); }
        .feature-icon { width: 60px; height: 60px; background: #fff0f9; color: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 20px; }
    </style>
</head>
<body>
    <nav class="topbar">
        <div class="wrap topbar-inner">
            <a href="{{ route('landing') }}" class="brand">Thrift<span>Shop</span></a>
            <div class="nav-icons" style="gap: 15px;">
                <a href="{{ route('login') }}" class="btn btn-outline btn-sm" style="border:none;">Sign In</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Get Started</a>
            </div>
        </div>
    </nav>

    @yield('content')

    <footer style="background:#fff; border-top:1px solid #eee; padding:40px 0; margin-top:0; text-align:center;">
        <p class="text-muted">© 2025 ThriftShop. Sustainable Fashion for Everyone.</p>
    </footer>
</body>
</html>