@extends('layouts.seller')

@section('title', 'Seller Dashboard')

@section('content')
<div class="header">
    <h1 class="page-title">Overview</h1>
    <div class="user-menu">
        <div class="text-right" style="margin-right: 10px;">
            <div class="font-bold text-sm">{{ Auth::user()->shop_name ?? 'My Shop' }}</div>
            <div class="text-xs text-muted">Verified Seller</div>
        </div>
        <div class="avatar">{{ strtoupper(substr(Auth::user()->shop_name ?? 'S', 0, 1)) }}</div>
    </div>
</div>

<div class="stats-grid">
    <div class="card">
        <div class="stat-label">Total Sales</div>
        <div class="stat-value">₱{{ number_format($totalSales, 2) }}</div>
        <div class="text-xs text-muted mt-1">Lifetime earnings</div>
    </div>
    <div class="card">
        <div class="stat-label">Pending Orders</div>
        <div class="stat-value text-primary">{{ $pendingCount }}</div>
        <div class="text-xs text-muted mt-1">Needs attention</div>
    </div>
    <div class="card">
        <div class="stat-label">Active Products</div>
        <div class="stat-value">{{ $productCount }}</div>
        <div class="text-xs text-muted mt-1">In stock</div>
    </div>
</div>

<div class="table-wrapper">
    <div class="table-header">
        <h3>Recent Orders</h3>
        <a href="{{ route('seller.orders') }}" class="text-sm text-primary font-bold" style="text-decoration:none;">View All</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Customer</th>
                <th>Price</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentOrders as $item)
            <tr>
                <td>
                    <div class="flex align-center">
        <img src="{{ asset('storage/' . ($item->product?->image ?? 'default.png')) }}" 
             class="product-thumb" 
             style="width:35px; height:35px; object-fit:cover; border-radius:4px; margin-right:10px;"
             alt="Product"> 
        
        {{ Str::limit($item->product?->name ?? 'Product Deleted', 20) }}
    </div>
                </td>
                <td>{{ $item->order->customer_name }}</td>
                <td>₱{{ number_format($item->price, 0) }}</td>
                <td>
                    @if($item->order->status == 'pending')
                        <span class="badge warning">Pending</span>
                    @elseif($item->order->status == 'shipped')
                        <span class="badge info">Shipped</span>
                    @else
                        <span class="badge success">Delivered</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('seller.orders') }}" class="btn-sm" style="text-decoration:none; display:inline-block;">View</a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center; padding:30px; color:#999;">
                    No orders yet.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection