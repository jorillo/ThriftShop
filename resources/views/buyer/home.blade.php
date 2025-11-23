@extends('layouts.buyer')

@section('title', 'Home | ThriftShop')

@section('content')
<div class="hero">
    <div class="wrap hero-content">
        <div class="hero-text">
            <h1>Wear the Story.<br>Thrift the Look.</h1>
            <p class="text-muted mb-4">Discover unique, sustainable fashion pieces at unbeatable prices.</p>
            <a href="#shop" class="btn btn-primary">Shop New Arrivals</a>
        </div>
        <img src="{{ asset('assets/image7.png') }}" class="hero-img">
    </div>
</div>

<main class="wrap" id="shop">
    <div class="flex-between mb-4">
        <div class="cat-pills">
            <button class="pill active" data-cat="all">All</button>
            <button class="pill" data-cat="tops">Tops</button>
            <button class="pill" data-cat="bottoms">Bottoms</button>
            <button class="pill" data-cat="dresses">Dresses</button>
        </div>
        <input type="text" id="searchInput" class="input" placeholder="Search items..." style="width:200px;">
    </div>

    <div id="productGrid" class="product-grid"></div>
</main>

<footer style="background:#fff; border-top:1px solid #eee; padding:40px 0; margin-top:60px; text-align:center;">
    <p class="text-muted">© 2025 ThriftShop. All rights reserved.</p>
</footer>
@endsection