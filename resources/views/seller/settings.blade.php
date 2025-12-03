@extends('layouts.seller')

@section('title', 'Shop Settings')

@section('content')
<div class="header">
    <h1 class="page-title">Store Settings</h1>
</div>

@if(session('success'))
    <div class="alert success-alert">
        {{ session('success') }}
    </div>
@endif

<form action="{{ route('seller.settings.update') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="settings-grid">
        
        <div>
            <div class="card mb-4">
                <h3 class="card-section-title">General Information</h3>
                
                <div class="form-group">
                    <label class="label">Shop Name</label>
                    <input type="text" name="shop_name" class="input" value="{{ $user->shop_name }}" required>
                </div>

                <div class="form-group">
                    <label class="label">Phone Number</label>
                    <input type="text" name="phone" class="input" value="{{ $user->phone }}" required>
                </div>

                <div class="form-group">
                    <label class="label">Shop Description / Bio</label>
                    <textarea name="shop_description" class="input" rows="4" placeholder="Tell buyers about your shop...">{{ $user->shop_description }}</textarea>
                </div>
            </div>

            <div class="card">
                <h3 class="card-section-title">Logistics & Payment</h3>
                
                <div class="form-group">
                    <label class="label">GCash Number</label>
                    <input type="text" name="gcash_number" class="input" value="{{ $user->gcash_number }}" placeholder="09XX XXX XXXX">
                </div>

                <div class="form-group">
                    <label class="label">Pickup Address</label>
                    <textarea name="pickup_address" class="input" rows="2" placeholder="Address for courier pickup...">{{ $user->pickup_address }}</textarea>
                </div>
            </div>
        </div>

        <div>
            <div class="card mb-4">
                <h3 class="card-section-title">Branding</h3>
                
                <div class="form-group">
                    <label class="label">Current Logo</label>
                    <div class="logo-preview-container">
                        @if($user->shop_logo)
                            <img src="{{ asset('storage/' . $user->shop_logo) }}" class="logo-preview">
                        @else
                            <div class="logo-placeholder">No Logo</div>
                        @endif
                    </div>
                </div>

                <div class="form-group">
                    <label class="label">Upload New Logo</label>
                    <input type="file" name="shop_logo" class="input input-file">
                </div>
            </div>

            <div class="card">
                <h3 class="card-section-title">Store Status</h3>
                
                <div class="vacation-toggle-wrapper">
                    <div>
                        <strong class="block">Vacation Mode</strong>
                        <span class="text-xs text-muted">Hide your products temporarily.</span>
                    </div>
                    <label class="switch">
                        <input type="checkbox" name="is_vacation_mode" {{ $user->is_vacation_mode ? 'checked' : '' }}>
                        <span class="slider round"></span>
                    </label>
                </div>
            </div>

            <button type="submit" class="btn-primary w-full mt-4 p-3">Save All Changes</button>
        </div>

    </div>
</form>
@endsection