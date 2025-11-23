@extends('layouts.buyer')

@section('title', 'Track Order')

@section('content')
<div class="wrap pt-40 max-w-800">
    <div class="card">
        <div class="flex-between mb-4">
            <h1 class="font-bold" style="font-size:24px;">Order #1003</h1>
            <span class="order-status status-delivered">Delivered</span>
        </div>
        
        <div class="timeline">
            <div class="step completed">
                <div class="step-dot"><i class="fas fa-check"></i></div>
                <div class="step-label">Placed</div>
            </div>
            <div class="step completed">
                <div class="step-dot"><i class="fas fa-check"></i></div>
                <div class="step-label">Shipped</div>
            </div>
            <div class="step completed">
                <div class="step-dot"><i class="fas fa-check"></i></div>
                <div class="step-label">Out for Delivery</div>
            </div>
            <div class="step completed active">
                <div class="step-dot"><i class="fas fa-home"></i></div>
                <div class="step-label">Delivered</div>
            </div>
        </div>

        <div class="bg-gray-100 p-20 mt-30" style="border-radius:12px;">
            <h3 class="font-16 mb-4">Delivery Updates</h3>
            <div class="font-14 mb-2">
                <span class="font-bold mr-10">Nov 22, 2:00 PM</span>
                Package delivered to recipient.
            </div>
            <div class="font-14 text-muted">
                <span class="font-bold text-dark mr-10">Nov 21, 9:00 AM</span>
                Parcel has departed from sorting facility.
            </div>
        </div>
        
        <div class="mt-30">
             <a href="{{ route('buyer.profile') }}" class="btn btn-outline">Back to Orders</a>
        </div>
    </div>
</div>
@endsection