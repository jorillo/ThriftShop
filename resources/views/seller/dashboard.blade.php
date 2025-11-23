@extends('layouts.seller')

@section('title', 'Seller Dashboard')

@section('content')
<header class="header">
    <h1 class="page-title">Overview</h1>
    <div class="user-menu">
        <div class="text-right">
            <div class="font-bold text-sm">Raia's Closet</div>
            <div class="text-xs text-muted">Verified Seller</div>
        </div>
        <div class="avatar">R</div>
    </div>
</header>

<div class="stats-grid">
    <div class="card">
        <div class="stat-label">Total Sales</div>
        <div class="stat-value">₱15,200</div>
        <div class="text-xs text-muted mt-1">↑ 12% this week</div>
    </div>
    <div class="card">
        <div class="stat-label">Pending Orders</div>
        <div class="stat-value text-primary">5</div>
        <div class="text-xs text-muted mt-1">Needs attention</div>
    </div>
    <div class="card">
        <div class="stat-label">Shop Rating</div>
        <div class="stat-value">4.8</div>
        <div class="text-xs text-muted mt-1">Top Rated</div>
    </div>
</div>

<div class="table-wrapper">
    <div class="table-header">
        <h3>Recent Orders</h3>
        <a href="{{ route('seller.orders') }}" class="text-sm text-primary font-bold">View All</a>
    </div>
    <table>
        <thead><tr><th>Product</th><th>Customer</th><th>Price</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
            <tr>
                <td><div class="flex align-center"><img src="{{ asset('assets/image1.png') }}" class="product-thumb"> Trousers</div></td>
                <td>John Doe</td><td>₱150</td>
                <td><span class="badge warning">Pending</span></td>
                <td><button class="btn-sm" onclick="window.location.href='{{ route('seller.orders') }}'">View</button></td>
            </tr>
            <tr>
                <td><div class="flex align-center"><img src="{{ asset('assets/image2.png') }}" class="product-thumb"> Tee</div></td>
                <td>Jane Smith</td><td>₱300</td>
                <td><span class="badge success">Shipped</span></td>
                <td><button class="btn-sm" onclick="window.location.href='{{ route('seller.orders') }}'">View</button></td>
            </tr>
        </tbody>
    </table>
</div>
@endsection