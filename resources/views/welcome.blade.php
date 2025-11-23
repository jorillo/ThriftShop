@extends('layouts.landing')

@section('title', 'Welcome | ThriftShop')

@section('content')
<div class="landing-hero">
    <div class="wrap">
        <h1>Sustainable Style.<br>Unbeatable Prices.</h1>
        <p>Join the community of fashion lovers giving pre-loved clothes a second life. Buy unique pieces or sell your own closet today.</p>
        
        <div style="display:flex; justify-content:center; gap:15px;">
            <a href="{{ route('register') }}" class="btn btn-primary" style="padding: 15px 40px; font-size: 18px;">Join Now</a>
            
            <a href="{{ route('register') }}" class="btn btn-outline" style="padding: 15px 40px; font-size: 18px;">Browse Shop</a>
        </div>

        <div style="margin-top: 60px; position: relative;">
            <img src="{{ asset('assets/image7.png') }}" style="max-width: 300px; display:inline-block; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); transform: rotate(-5deg);">
            <img src="{{ asset('assets/image2.png') }}" style="max-width: 300px; display:inline-block; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); margin-left: -50px; position: relative; z-index: 2;">
            <img src="{{ asset('assets/image4.png') }}" style="max-width: 300px; display:inline-block; border-radius: 20px; box-shadow: 0 20px 40px rgba(0,0,0,0.1); margin-left: -50px; transform: rotate(5deg);">
        </div>
    </div>
</div>

<main class="wrap" style="padding: 80px 20px;">
    <div class="text-center mb-4">
        <h2 style="font-size: 32px; font-weight: 800;">Why ThriftShop?</h2>
        <p class="text-muted">We make buying and selling second-hand fashion simple.</p>
    </div>

    <div class="feature-grid">
        <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-leaf"></i></div>
            <h3 class="font-bold mb-2">Eco-Friendly</h3>
            <p class="text-muted font-14">Reduce waste by giving clothes a new home. Fashion that feels good.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
            <h3 class="font-bold mb-2">Secure Payments</h3>
            <p class="text-muted font-14">Transactions are protected. We hold payments until you receive your item.</p>
        </div>
        <div class="feature-card">
            <div class="feature-icon"><i class="fas fa-truck"></i></div>
            <h3 class="font-bold mb-2">Easy Shipping</h3>
            <p class="text-muted font-14">Integrated shipping labels make sending and receiving packages a breeze.</p>
        </div>
    </div>
</main>

<div style="background: #111; color: #fff; padding: 80px 20px; text-align: center;">
    <div class="wrap">
        <h2 style="font-size: 36px; font-weight: 800; margin-bottom: 20px; color: #fff;">Ready to clear your closet?</h2>
        <p style="color: #aaa; margin-bottom: 30px; max-width: 500px; margin-left: auto; margin-right: auto;">Turn your pre-loved items into cash. It takes less than 5 minutes to list your first item.</p>
        <a href="{{ route('register') }}" class="btn btn-primary">Start Selling</a>
    </div>
</div>
@endsection