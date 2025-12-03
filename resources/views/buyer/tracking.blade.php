@extends('layouts.buyer')

@section('title', 'Track Order')

@section('content')
<main class="wrap" style="padding-top:40px; max-width:800px;">
    <div class="card">
        <div class="flex-between mb-4" style="display:flex; justify-content:space-between; align-items:center;">
            <h1 style="font-size:24px; font-weight:800;">Order #{{ $order->id }}</h1>
            <a href="{{ route('buyer.profile') }}" class="btn-sm" style="text-decoration:none; border:1px solid #ccc; padding:6px 12px; border-radius:6px; color:#333;">Back to Orders</a>
        </div>
        
        @php
            $status = $order->status;
            $step = 1;
            if($status == 'shipped') $step = 2;
            if($status == 'delivered') $step = 3;
        @endphp

        <div class="timeline">
            <div class="step {{ $step >= 1 ? 'active' : '' }}">
                <div class="step-dot"><i class="fas fa-shopping-bag"></i></div>
                <div class="step-label">Placed</div>
            </div>
            
            <div class="step {{ $step >= 2 ? 'active' : '' }}">
                <div class="step-dot"><i class="fas fa-truck"></i></div>
                <div class="step-label">Shipped</div>
            </div>
            
            <div class="step {{ $step >= 3 ? 'active' : '' }}">
                <div class="step-dot"><i class="fas fa-home"></i></div>
                <div class="step-label">Delivered</div>
            </div>
        </div>

        <div style="background:#f9fafb; padding:20px; border-radius:12px; margin-top:30px;">
            <h3 style="font-size:16px; margin-bottom:15px; font-weight:bold;">Order Details</h3>
            <div style="margin-bottom:15px;">
                <strong>Items:</strong>
                <ul style="margin-top:5px; padding-left:20px; list-style:disc;">
                    @foreach($order->items as $item)
                        <li>{{ $item->product->name }} (x{{ $item->quantity }}) - <span style="color:#db2777; font-weight:bold;">₱{{ number_format($item->price, 2) }}</span></li>
                    @endforeach
                </ul>
            </div>
            <div style="border-top:1px solid #eee; padding-top:10px;">
                <strong>Shipping Address:</strong><br>
                <span style="color:#555;">{{ $order->shipping_address }}</span><br>
                <span style="color:#555;">Phone: {{ $order->phone }}</span>
            </div>
        </div>
    </div>
</main>
@endsection