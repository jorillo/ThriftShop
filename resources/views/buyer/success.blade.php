@extends('layouts.buyer')

@section('title', 'Order Success')

@section('content')
<main class="wrap" style="padding: 80px 0; text-align: center;">
    <div style="width: 80px; height: 80px; background: #d1fae5; color: #059669; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 40px; margin: 0 auto 20px;">
        <i class="fas fa-check"></i>
    </div>
    <h1 style="font-size: 32px; font-weight: 800; margin-bottom: 10px;">Order Placed Successfully!</h1>
    <p class="text-muted" style="margin-bottom: 30px;">Your order has been sent to the seller. Prepare your cash for delivery!</p>
    
    <div style="display: flex; gap: 15px; justify-content: center;">
        <a href="{{ route('buyer.home') }}" class="btn btn-secondary" style="border: 1px solid #ccc; padding: 10px 20px; border-radius: 8px; text-decoration: none; color: #333;">Continue Shopping</a>
        
        @if(request('order'))
            <a href="{{ route('buyer.tracking', request('order')) }}" class="btn btn-primary" style="padding: 10px 20px; border-radius: 8px; text-decoration: none;">Track Order</a>
        @else
            <a href="{{ route('buyer.profile') }}" class="btn btn-primary" style="padding: 10px 20px; border-radius: 8px; text-decoration: none;">View My Orders</a>
        @endif
    </div>
</main>
@endsection