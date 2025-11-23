@extends('layouts.buyer')

@section('title', 'Order Success')

@section('content')
<main class="wrap success-wrapper">
    <div class="card success-card">
        <div class="success-icon">
            <i class="fas fa-check"></i>
        </div>
        <h1 class="success-title">Order Placed!</h1>
        <p class="success-text">Thank you for shopping with ThriftShop. Your order <strong id="orderID" class="text-primary">#TS-0000</strong> has been received.</p>
        
        <div class="success-actions">
            <a href="{{ route('buyer.tracking') }}" class="btn btn-primary w-full">Track Order</a>
            <a href="{{ route('buyer.home') }}" class="btn btn-outline w-full">Continue Shopping</a>
        </div>
    </div>
</main>
@endsection 