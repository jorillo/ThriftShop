@extends('layouts.auth')

@section('title', 'Reset Password | ThriftShop')

@section('content')
<div class="auth-container">
    <a href="{{ route('buyer.home') }}" class="brand">Thrift<span>Shop</span></a>
    <h1 class="page-title">Reset Password</h1>
    <p class="page-subtitle">Enter your email and we'll send you a link.</p>

    <form id="forgotForm">
        @csrf
        <div class="form-group">
            <label class="label">Email Address</label>
            <input type="email" class="input" placeholder="name@example.com" required>
        </div>
        <button type="submit" class="btn-primary">Send Reset Link</button>
    </form>

    <div class="auth-footer">
        <a href="{{ route('login') }}" class="link">← Back to Login</a>
    </div>
</div>
@endsection