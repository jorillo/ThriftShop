@extends('layouts.buyer')

@section('title', 'Product Details | ThriftShop')

@section('content')
<main class="wrap" style="padding-top:40px;">
    <div id="productDetail" class="grid-2 product-detail-container">
        
        <div class="p-gallery">
            <img id="pMainImg" src="" class="p-main-img">
            <div class="p-thumbs">
                <img src="{{ asset('assets/image1.png') }}" class="thumb active">
                <img src="{{ asset('assets/image2.png') }}" class="thumb">
                <img src="{{ asset('assets/image3.png') }}" class="thumb">
            </div>
        </div>

        <div>
            <h1 id="pTitle" class="p-title-large">-</h1>
            <h2 id="pPrice" class="p-price-large">-</h2>
            
            <p class="p-desc">
                This item is pre-loved but in excellent condition. All items are sanitized before shipping.
                Please check measurements before purchasing.
            </p>

            <div class="mb-4">
                <label class="size-label">Size</label>
                <div class="size-selector">
                    <button type="button" class="btn-outline btn-sm size-btn">S</button>
                    <button type="button" class="btn-primary btn-sm size-btn">M</button>
                    <button type="button" class="btn-outline btn-sm size-btn">L</button>
                </div>
            </div>

            <div class="product-actions">
                <button type="button" id="btnAddToCart" class="btn btn-outline btn-flex">Add to Cart</button>
                <button type="button" id="btnBuyNow" class="btn btn-primary btn-flex">Buy Now</button>
            </div>
            
            <div class="trust-badges">
                <span><i class="fas fa-check-circle"></i> Quality Verified</span>
                <span><i class="fas fa-shipping-fast"></i> 2-Day Shipping</span>
            </div>
        </div>
    </div>
</main>
@endsection