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
            <a href="{{ route('buyer.home', ['category' => 'all']) }}" 
               class="pill {{ request('category') == 'all' || !request('category') ? 'active' : '' }}" 
               style="text-decoration:none;">All</a>
            
            <a href="{{ route('buyer.home', ['category' => 'Tops']) }}" 
               class="pill {{ request('category') == 'Tops' ? 'active' : '' }}" 
               style="text-decoration:none;">Tops</a>
            
            <a href="{{ route('buyer.home', ['category' => 'Bottoms']) }}" 
               class="pill {{ request('category') == 'Bottoms' ? 'active' : '' }}" 
               style="text-decoration:none;">Bottoms</a>
            
            <a href="{{ route('buyer.home', ['category' => 'Dresses']) }}" 
               class="pill {{ request('category') == 'Dresses' ? 'active' : '' }}" 
               style="text-decoration:none;">Dresses</a>
        </div>

        <form action="{{ route('buyer.home') }}" method="GET">
            <input type="text" name="search" class="input" placeholder="Search items..." value="{{ request('search') }}" style="width:200px; margin:0;">
        </form>
    </div>

    <div class="product-grid">
        @forelse($products as $product)
            <div class="card product-card" style="padding: 10px; border: 1px solid #eee;">
                <a href="{{ route('buyer.product', $product->id) }}" style="text-decoration:none; color:inherit;">
                    <div style="height:250px; overflow:hidden; border-radius:8px; background:#f4f4f4;">
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" 
                             style="width:100%; height:100%; object-fit:cover;">
                    </div>
                    
                    <div style="padding-top:10px;">
                        <h3 style="font-size:16px; font-weight:bold; margin-bottom:4px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                            {{ $product->name }}
                        </h3>
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                            <span style="color:#db2777; font-weight:bold;">₱{{ number_format($product->price, 2) }}</span>
                            <span style="font-size:12px; color:#666;">Stock: {{ $product->stock }}</span>
                        </div>
                    </div>
                </a>

                <a href="{{ route('buyer.product', $product->id) }}" class="btn-primary" 
                   style="display:block; text-align:center; padding:8px; border-radius:6px; font-size:14px; text-decoration:none;">
                    View Details
                </a>
            </div>
        @empty
            <div style="grid-column: 1/-1; text-align:center; padding:50px; color:#888;">
                <h3>No products found.</h3>
                <p>Try adjusting your search or category.</p>
            </div>
        @endforelse
    </div>
</main>

<footer style="background:#fff; border-top:1px solid #eee; padding:40px 0; margin-top:60px; text-align:center;">
    <p class="text-muted">© 2025 ThriftShop. All rights reserved.</p>
</footer>
@endsection