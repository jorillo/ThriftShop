@extends('layouts.admin')

@section('title', 'All Orders')

@section('content')
<div class="header">
    <h1 class="page-title">Platform Orders</h1>
    <button class="btn-sm"><i class="fas fa-download"></i> Export CSV</button>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Buyer</th>
                <th>Items</th>
                <th>Total</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td>#{{ $order->id }}</td>
                <td>{{ $order->customer_name }}</td>
                <td>
    @if($order->items->count() > 0)
        @php 
            $firstItem = $order->items->first();
        @endphp

        {{-- SAFE CHECK: Does the product still exist? --}}
        @if($firstItem->product)
            {{ Str::limit($firstItem->product->name, 20) }}
        @else
            <span class="text-muted" style="font-style:italic; color:red;">Product Deleted</span>
        @endif

        @if($order->items->count() > 1)
            <span class="text-muted text-xs">+{{ $order->items->count() - 1 }} more</span>
        @endif
    @else
        <span class="text-muted">-</span>
    @endif
</td>
                <td>₱{{ number_format($order->total_amount, 2) }}</td>
                <td>
                    @if($order->status == 'pending')
                        <span class="badge warning">Pending</span>
                    @elseif($order->status == 'shipped')
                        <span class="badge info">Shipped</span>
                    @elseif($order->status == 'delivered')
                        <span class="badge success">Completed</span>
                    @else
                        <span class="badge danger">{{ ucfirst($order->status) }}</span>
                    @endif
                </td>
                <td>
                    <button class="btn-sm btn-view" 
                        data-details='{
                            "Order ID": "#{{ $order->id }}",
                            "Buyer": "{{ $order->customer_name }}",
                            "Address": "{{ $order->shipping_address }}",
                            "Phone": "{{ $order->phone }}",
                            "Total": "₱{{ number_format($order->total_amount, 2) }}",
                            "Status": "{{ ucfirst($order->status) }}",
                            "Payment": "{{ strtoupper($order->payment_method) }}"
                        }'>
                        View Details
                    </button>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align:center; padding:30px; color:#999;">No orders found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@section('modals')
<div class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title">Order Details</div>
            <button class="close-modal">×</button>
        </div>
        <div class="modal-body" id="modalDetails">
            </div>
        <div style="text-align:right;">
            <button class="btn-primary close-modal-btn">Close</button>
        </div>
    </div>
</div>
@endsection