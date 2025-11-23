@extends('layouts.buyer')

@section('title', 'Checkout | ThriftShop')

@section('content')
<main class="wrap main-content">
    <h1 class="page-title" style="font-size:28px; font-weight:800; margin-bottom:30px;">Checkout</h1>
    
    <form id="checkoutForm" class="checkout-grid">
        <div class="checkout-details">
            <div class="card">
                <h3 class="card-title">Shipping Details</h3>
                <div class="form-group">
                    <label class="label">Full Name</label>
                    <input type="text" class="input" placeholder="John Doe" required>
                </div>
                <div class="form-group">
                    <label class="label">Address</label>
                    <input type="text" class="input" placeholder="123 Main St, City, Country" required>
                </div>
                <div class="form-group">
                    <label class="label">Phone Number</label>
                    <input type="tel" class="input" placeholder="09XX XXX XXXX" required>
                </div>
            </div>

            <div class="card">
                <h3 class="card-title">Payment Method</h3>
                
                <div class="payment-option" data-value="gcash">
                    <div class="radio-circle"></div>
                    <i class="fas fa-mobile-alt icon-payment icon-gcash"></i>
                    <span class="payment-label">GCash</span>
                </div>

                <div class="payment-option" data-value="card">
                    <div class="radio-circle"></div>
                    <i class="fas fa-credit-card icon-payment icon-card"></i>
                    <span class="payment-label">Credit/Debit Card</span>
                </div>

                <div class="payment-option" data-value="cod">
                    <div class="radio-circle"></div>
                    <i class="fas fa-money-bill-wave icon-payment icon-cod"></i>
                    <span class="payment-label">Cash on Delivery (COD)</span>
                </div>
                <input type="hidden" id="paymentMethod" required>
            </div>
        </div>

        <div class="checkout-summary">
            <div class="card">
                <h3 class="card-title">Order Summary</h3>
                <div id="checkoutItems" class="checkout-items-list">
                    </div>
                
                <div class="summary-footer">
                    <div class="flex-between mb-2">
                        <span class="text-muted">Subtotal</span>
                        <span id="checkoutSubtotal">₱0.00</span>
                    </div>
                    <div class="flex-between mb-4">
                        <span class="text-muted">Shipping Fee</span>
                        <span id="checkoutShipping">₱50.00</span>
                    </div>
                    <div class="flex-between total-row">
                        <span>Total</span>
                        <span id="checkoutTotal" class="text-primary">₱0.00</span>
                    </div>
                    <button type="submit" class="btn btn-primary w-full">Place Order</button>
                </div>
            </div>
        </div>
    </form>
</main>
@endsection