@extends('layouts.buyer')

@section('title', 'Your Cart | ThriftShop')

@section('content')
<main class="wrap" style="padding-top:40px;">
    <h1 style="font-size:28px; font-weight:800; margin-bottom:30px;">Your Cart</h1>
    
    <div class="grid-2" style="grid-template-columns: 2fr 1fr;">
        <div class="card" style="padding:0; overflow:hidden;">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody id="cartTableBody">
                    </tbody>
            </table>
        </div>

        <div>
            <div class="card">
                <h3 style="margin-bottom:20px;">Order Summary</h3>
                <div class="flex-between mb-4">
                    <span class="text-muted">Subtotal</span>
                    <span id="cartTotal" style="font-weight:700;">₱0.00</span>
                </div>
                <div class="flex-between mb-4">
                    <span class="text-muted">Shipping</span>
                    <span style="font-weight:700;">Calculated at Checkout</span>
                </div>
                <a href="{{ route('buyer.checkout') }}" class="btn btn-primary" style="width:100%;">Proceed to Checkout</a>
            </div>
        </div>
    </div>
</main>
@endsection