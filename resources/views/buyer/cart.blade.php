@extends('layouts.buyer')

@section('title', 'Shopping Cart')

@section('content')
<main class="wrap" style="padding-top:40px;">
    <h1 style="font-size:28px; font-weight:800; margin-bottom:30px;">Your Cart</h1>
    
    @if(session('cart') && count(session('cart')) > 0)
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
            
            <div class="card" style="padding:0; overflow:hidden;">
                <table style="width:100%; border-collapse:collapse;">
                    <thead style="background:#f9fafb; border-bottom:1px solid #eee;">
                        <tr>
                            <th style="text-align:left; padding:15px;">Product</th>
                            <th style="padding:15px;">Price</th>
                            <th style="padding:15px;">Qty</th>
                            <th style="padding:15px;">Total</th>
                            <th style="padding:15px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0; @endphp
                        @foreach(session('cart') as $id => $details)
                            @php $total += $details['price'] * $details['quantity']; @endphp
                            <tr style="border-bottom:1px solid #eee;">
                                <td style="padding:15px;">
                                    <div style="display:flex; align-items:center; gap:15px;">
                                        <img src="{{ asset('storage/' . $details['image']) }}" style="width:50px; height:50px; border-radius:6px; object-fit:cover;">
                                        <span style="font-weight:600;">{{ $details['name'] }}</span>
                                    </div>
                                </td>
                                <td style="padding:15px; text-align:center;">₱{{ $details['price'] }}</td>
                                <td style="padding:15px; text-align:center;">{{ $details['quantity'] }}</td>
                                <td style="padding:15px; text-align:center; font-weight:bold;">₱{{ $details['price'] * $details['quantity'] }}</td>
                                <td style="padding:15px; text-align:center;">
                                    <a href="{{ route('buyer.removeFromCart', $id) }}" style="color:#dc2626;"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div>
                <div class="card">
                    <h3 style="margin-bottom:20px; font-weight:700;">Order Summary</h3>
                    <div style="display:flex; justify-content:space-between; margin-bottom:15px;">
                        <span style="color:#666;">Subtotal</span>
                        <span style="font-weight:bold;">₱{{ number_format($total, 2) }}</span>
                    </div>
                    <div style="display:flex; justify-content:space-between; margin-bottom:20px;">
                        <span style="color:#666;">Shipping</span>
                        <span style="font-weight:bold;">Calculated at Checkout</span>
                    </div>
                    
                    <a href="{{ route('buyer.checkoutCart') }}" class="btn-primary" style="display:block; text-align:center; padding:12px; border-radius:8px; text-decoration:none;">
    Proceed to Checkout
</a>
                </div>
            </div>
        </div>
    @else
        <div style="text-align:center; padding:60px; background:#fff; border-radius:12px; border:1px solid #eee;">
            <i class="fas fa-shopping-basket" style="font-size:48px; color:#ddd; margin-bottom:20px;"></i>
            <h3>Your cart is empty</h3>
            <p style="color:#666; margin-bottom:20px;">Looks like you haven't added anything yet.</p>
            <a href="{{ route('buyer.home') }}" class="btn-primary" style="text-decoration:none; padding:10px 20px; border-radius:8px;">Start Shopping</a>
        </div>
    @endif
</main>
@endsection