@extends('layouts.buyer')

@section('title', 'Checkout')

@section('content')
<main class="wrap" style="padding-top:40px;">
    <h1 class="page-title">Checkout</h1>
    
    <form action="{{ isset($cartMode) ? route('buyer.placeOrderCart') : route('buyer.placeOrder', $product->id ?? 0) }}" 
          method="POST" class="checkout-form">
        @csrf
        
        <div class="checkout-grid">
            
            <div class="checkout-details">
                <div class="card mb-4">
                    <h3 class="card-title">Shipping Details</h3>
                    <div class="form-group">
                        <label class="label">Full Name</label>
                        <input type="text" name="name" class="input" value="{{ Auth::user()->name }}" required>
                    </div>
                    <div class="form-group">
                        <label class="label">Phone Number</label>
                        <input type="tel" name="phone" class="input" value="{{ Auth::user()->phone }}" placeholder="09XX XXX XXXX" required>
                    </div>
                    <div class="form-group">
                        <label class="label">Delivery Address</label>
                        <textarea name="address" class="input" rows="3" required>{{ Auth::user()->address }}</textarea>
                    </div>
                </div>

                <div class="card">
                    <h3 class="card-title">Payment Method</h3>
                    <div class="payment-options">
                        <label class="payment-option">
                            <input type="radio" name="payment" value="cod" checked>
                            <span class="payment-label"><i class="fas fa-money-bill-wave"></i> Cash on Delivery (COD)</span>
                        </label>
                        <label class="payment-option">
                            <input type="radio" name="payment" value="gcash">
                            <span class="payment-label"><i class="fas fa-mobile-alt"></i> GCash</span>
                        </label>
                    </div>
                </div>
            </div>

            <div class="checkout-summary">
                <div class="card sticky-card">
                    <h3 class="card-title">Order Summary</h3>
                    
                    @if(isset($cartMode))
                        @php $subtotal = 0; @endphp
                        <div style="max-height: 300px; overflow-y: auto; margin-bottom: 20px;">
                            @foreach(session('cart') as $item)
                                @php $subtotal += $item['price'] * $item['quantity']; @endphp
                                <div class="summary-item">
                                    <img src="{{ asset('storage/' . $item['image']) }}" class="summary-img">
                                    <div>
                                        <div class="summary-name">{{ $item['name'] }}</div>
                                        <div class="summary-qty">Qty: {{ $item['quantity'] }}</div>
                                    </div>
                                    <div class="summary-price">₱{{ number_format($item['price'] * $item['quantity'], 2) }}</div>
                                </div>
                            @endforeach
                        </div>

                    @else
                        @php $subtotal = $product->price; @endphp
                        <div class="summary-item">
                            <img src="{{ asset('storage/' . $product->image) }}" class="summary-img">
                            <div>
                                <div class="summary-name">{{ $product->name }}</div>
                                <div class="summary-qty">Qty: 1</div>
                            </div>
                            <div class="summary-price">₱{{ number_format($product->price, 2) }}</div>
                        </div>
                    @endif

                    <div class="summary-totals">
                        <div class="flex-between mb-2">
                            <span class="text-muted">Subtotal</span>
                            <span>₱{{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex-between mb-4">
                            <span class="text-muted">Shipping Fee</span>
                            <span>₱50.00</span>
                        </div>
                        <div class="flex-between total-row">
                            <span>Total</span>
                            <span class="text-primary">₱{{ number_format($subtotal + 50, 2) }}</span>
                        </div>
                    </div>

                    <button type="submit" class="btn-primary w-full mt-4">Place Order</button>
                </div>
            </div>

        </div>
    </form>
</main>
@endsection