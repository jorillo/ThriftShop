@extends('layouts.seller')

@section('title', 'My Orders')

@section('content')
<div class="header">
    <h1 class="page-title">Orders</h1>
</div>

@if(session('success'))
    <div class="alert success-alert" style="background:#dcfce7; color:#166534; padding:15px; margin-bottom:20px; border-radius:8px;">
        {{ session('success') }}
    </div>
@endif

<div class="card filter-card">
    <div class="flex">
        <a href="{{ route('seller.orders', ['status' => 'all']) }}" 
           class="btn-sm filter-tab {{ request('status') == 'all' || !request('status') ? 'active' : '' }}">
           All
        </a>
        <a href="{{ route('seller.orders', ['status' => 'pending']) }}" 
           class="btn-sm filter-tab {{ request('status') == 'pending' ? 'active' : '' }}">
           Pending
        </a>
        <a href="{{ route('seller.orders', ['status' => 'shipped']) }}" 
           class="btn-sm filter-tab {{ request('status') == 'shipped' ? 'active' : '' }}">
           Shipped
        </a>
    </div>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Customer</th>
                <th>Product</th>
                <th>Price</th>
                <th>Status</th>
                <th class="text-right">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
            <tr>
                <td>#{{ $item->order->id }}</td>
                <td>{{ $item->order->customer_name }}</td>
                <td>
    <div class="flex align-center">
        <img src="{{ asset('storage/' . ($item->product?->image ?? 'default-product.png')) }}" 
             class="order-thumb"
             alt="Product">
             
        <span style="margin-left: 10px;">
            {{ $item->product?->name ?? 'Product Deleted' }}
        </span>
    </div>
</td>
                <td>₱{{ number_format($item->price, 2) }}</td>
                
                <td>
                    @if($item->order->status == 'pending')
                        <span class="badge warning">Pending</span>
                    @elseif($item->order->status == 'shipped')
                        <span class="badge info">Shipped</span>
                    @else
                        <span class="badge success">Delivered</span>
                    @endif
                </td>

                <td class="text-right">
                    @if($item->order->status == 'pending')
                        <form action="{{ route('seller.orders.ship', $item->order->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-sm btn-action btn-ship" onclick="return confirm('Mark as Shipped?')">
                                <i class="fas fa-shipping-fast"></i> Ship Order
                            </button>
                        </form>

                    @elseif($item->order->status == 'shipped')
                        <form action="{{ route('seller.orders.complete', $item->order->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn-sm btn-action btn-deliver" onclick="return confirm('Confirm delivery?')">
                                <i class="fas fa-check-circle"></i> Mark Delivered
                            </button>
                        </form>

                    @else
                        <span class="status-done">
                            <i class="fas fa-check-double"></i> Completed
                        </span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="empty-row">No orders found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection