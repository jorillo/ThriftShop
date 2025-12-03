@extends('layouts.buyer')

@section('title', $product->name)

@section('content')
<main class="wrap" style="padding-top:40px;">
    
    @if(session('success'))
        <div style="background:#dcfce7; color:#166534; padding:15px; border-radius:8px; margin-bottom:20px;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
            <a href="{{ route('buyer.cart') }}" style="font-weight:bold; margin-left:10px;">View Cart</a>
        </div>
    @endif

    <div class="product-detail-container" style="display: grid; grid-template-columns: 1fr 1fr; gap: 40px;">
        
        <div class="p-gallery">
            <div style="border-radius:12px; overflow:hidden; border:1px solid #eee; height: 400px;">
                <img src="{{ asset('storage/' . $product->image) }}" style="width:100%; height:100%; object-fit:cover;">
            </div>
        </div>

        <div>
            <h1 style="font-size:32px; font-weight:800; margin-bottom:10px;">{{ $product->name }}</h1>
            <div style="font-size:24px; color:#ff19b9; font-weight:700; margin-bottom:20px;">
                ₱{{ number_format($product->price, 2) }}
            </div>
            
            <p style="color:#666; line-height:1.6; margin-bottom:30px;">
                {{ $product->description ?? 'No description provided.' }}
            </p>

            <div style="margin-bottom:30px;">
                <label style="font-weight:bold; display:block; margin-bottom:8px;">Category</label>
                <span style="background:#f3f4f6; padding:5px 15px; border-radius:20px; font-size:14px; font-weight:600;">
                    {{ $product->category }}
                </span>
            </div>

            <div style="display:flex; gap:15px;">
                <a href="{{ route('buyer.addToCart', $product->id) }}" class="btn-outline" style="flex:1; text-align:center; padding:12px; border-radius:8px; text-decoration:none; border:1px solid #ddd; font-weight:bold; color:#333;">
                    Add to Cart
                </a>
                
                <a href="{{ route('buyer.checkout', $product->id) }}" class="btn-primary" style="flex:1; text-align:center; padding:12px; border-radius:8px; text-decoration:none; color:#fff; font-weight:bold;">
                    Buy Now
                </a>
            </div>
            
            <div style="margin-top:30px; border-top:1px solid #eee; padding-top:20px; display:flex; gap:20px; color:#666; font-size:13px;">
                <span><i class="fas fa-check-circle"></i> Quality Verified</span>
                <span><i class="fas fa-shipping-fast"></i> Fast Shipping</span>
            </div>
        </div>
    </div>

    @if($related->count() > 0)
    <div style="margin-top:60px;">
        <h3 style="font-size:20px; font-weight:700; margin-bottom:20px;">You might also like</h3>
        <div class="product-grid" style="display:grid; grid-template-columns: repeat(auto-fill, minmax(200px, 1fr)); gap:20px;">
            @foreach($related as $item)
                <a href="{{ route('buyer.product', $item->id) }}" class="card" style="text-decoration:none; color:inherit; padding:10px; display:block;">
                    <img src="{{ asset('storage/' . $item->image) }}" style="width:100%; height:200px; object-fit:cover; border-radius:8px; margin-bottom:10px;">
                    <div style="font-weight:bold;">{{ $item->name }}</div>
                    <div style="color:#ff19b9;">₱{{ number_format($item->price, 2) }}</div>
                </a>
            @endforeach
        </div>
    </div>
    @endif

</main>
@endsection