@extends('layouts.auth')

@section('title', 'Register | ThriftShop')

@section('content')
<div class="auth-container wide">
    <a href="{{ route('buyer.home') }}" class="brand">Thrift<span>Shop</span></a>
    <h1 class="page-title">Create Account</h1>
    <p class="page-subtitle">Join the sustainable fashion community.</p>

    <form id="registerForm" action="{{ route('register.submit') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label class="label">Full Name</label>
            <input type="text" name="name" class="input" placeholder="John Doe" required>
        </div>

        <div class="form-group">
            <label class="label">Email Address</label>
            <input type="email" name="email" class="input" placeholder="name@example.com" required>
        </div>

        <div class="form-group">
            <label class="label">Password</label>
            <input type="password" name="password" class="input" placeholder="••••••••" required>
        </div>
        
        <div class="form-group">
            <label class="label">I want to be a:</label>
            <select name="role" class="input select" id="roleSelect">
                <option value="buyer">Buyer</option>
                <option value="seller">Seller</option>
            </select>
        </div>

        <div id="sellerFields">
            <h4 class="seller-header">Seller Details</h4>
            
            <div class="form-group">
                <label class="label">Shop Name</label>
                <input type="text" name="shop_name" class="input" placeholder="e.g. Vintage Vault">
            </div>
            
            <div class="form-group">
                <label class="label">Phone Number</label>
                <input type="tel" name="phone" class="input" placeholder="09XX XXX XXXX">
            </div>

            <div class="form-group">
                <label class="label">Business Permit No.</label>
                 <input type="text" class="input" placeholder="BP-2025-XXXX">
            </div>

            <div class="form-group mb-0">
                <label class="label">Upload Business Permit</label>
                <input type="file" name="business_permit" class="input input-file">
                <p class="help-text">Required for store verification.</p>
            </div>
        </div>

        <button type="submit" class="btn-primary mt-20">Create Account</button>
    </form>

    <div class="auth-footer">
        Already have an account? <a href="{{ route('login') }}" class="link">Log in</a>
    </div>
</div>
@endsection