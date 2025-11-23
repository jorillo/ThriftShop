@extends('layouts.auth')

@section('title', 'Login | ThriftShop')

@section('content')
<div class="auth-container">
    <a href="{{ route('buyer.home') }}" class="brand">Thrift<span>Shop</span></a>
    <h1 class="page-title">Welcome Back</h1>
    <p class="page-subtitle">Enter your details to access your account.</p>

    <div id="errorMsg" class="alert alert-error"></div>

    <form id="loginForm">
        @csrf
        <div class="form-group">
            <label class="label">Email Address</label>
            <input type="email" id="email" class="input" placeholder="name@example.com" required>
        </div>
        <div class="form-group">
            <label class="label">Password</label>
            <input type="password" id="password" class="input" placeholder="••••••••" required>
            <div class="forgot-wrapper">
                <a href="{{ route('password.request') }}" class="forgot-link">Forgot Password?</a>
            </div>
        </div>
        <button type="submit" class="btn-primary">Sign In</button>
    </form>

    <div class="auth-footer">
        Don't have an account? <a href="{{ route('register') }}" class="link">Sign up</a>
    </div>
</div>
@endsection