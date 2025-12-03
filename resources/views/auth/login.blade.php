@extends('layouts.auth')

@section('title', 'Log In | ThriftShop')

@section('content')
<div class="auth-container">
    <a href="{{ route('buyer.home') }}" class="brand">Thrift<span>Shop</span></a>
    <h1 class="page-title">Welcome Back</h1>
    <p class="page-subtitle">Log in to your account to continue.</p>

    @if ($errors->any())
        <div style="color: red; background: #ffe6e6; padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; text-align: center;">
            {{ $errors->first() }}
        </div>
    @endif

    <form id="loginForm" action="{{ route('login.submit') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label class="label">Email Address</label>
            <input type="email" name="email" id="email" class="input" placeholder="name@example.com" required>
        </div>

        <div class="form-group">
            <label class="label">Password</label>
            <input type="password" name="password" id="password" class="input" placeholder="••••••••" required>
        </div>

        <div class="flex-between mb-4">
            <label class="checkbox-wrapper">
                <input type="checkbox">
                <span>Remember me</span>
            </label>
            <a href="{{ route('password.request') }}" class="link">Forgot Password?</a>
        </div>

        <button type="submit" class="btn-primary">Sign In</button>
    </form>

    <div class="auth-footer">
        Don't have an account? <a href="{{ route('register') }}" class="link">Create account</a>
    </div>
</div>
@endsection