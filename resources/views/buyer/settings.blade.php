@extends('layouts.buyer')

@section('title', 'My Profile | ThriftShop')

@section('content')
<main class="wrap" style="padding-top:40px;">
    <h1 class="card-title" style="border:none; font-size:28px;">My Account</h1>
    
    <div class="profile-grid">
        
        <div class="card profile-sidebar">
            <div class="profile-avatar">JD</div>
            <div class="profile-name">John Doe</div>
            <div class="profile-meta">Member since 2025</div>
            
            <div class="profile-nav">
                <div class="profile-nav-item active" onclick="switchProfileTab('orders', this)">
                    <i class="fas fa-box" style="width:20px;"></i> My Orders
                </div>
                <div class="profile-nav-item" onclick="switchProfileTab('addresses', this)">
                    <i class="fas fa-map-marker-alt" style="width:20px;"></i> Addresses
                </div>
                <div class="profile-nav-item" onclick="switchProfileTab('account', this)">
                    <i class="fas fa-user-cog" style="width:20px;"></i> Account Settings
                </div>
                <button id="btnLogout" class="btn-danger" style="margin-top:10px;">
                    <i class="fas fa-sign-out-alt" style="width:20px;"></i> Log Out
                </button>
            </div>
        </div>

        <div>
            <div id="orders" class="tab-content active card">
                <h2 class="card-title">Order History</h2>
                <div class="order-item">
                    <div class="order-info">
                        <h4>Order #TS-1003</h4>
                        <p>Placed on Nov 20, 2025 • Total: ₱550.00</p>
                    </div>
                    <div style="text-align:right;">
                        <span class="order-status status-delivered">Delivered</span>
                        <div style="margin-top:5px;">
                            <a href="{{ route('buyer.tracking') }}" class="btn btn-outline btn-sm">Track</a>
                        </div>
                    </div>
                </div>
            </div>

            <div id="addresses" class="tab-content card">
                <h2 class="card-title">Saved Addresses</h2>
                <form>
                    <div class="form-group">
                        <label class="label">Default Shipping Address</label>
                        <input type="text" class="input" value="123 Main St, Makati City, Metro Manila" required>
                    </div>
                    <div class="form-group">
                        <label class="label">Phone Number</label>
                        <input type="tel" class="input" value="0917 123 4567" required>
                    </div>
                    <button type="button" class="btn btn-primary btn-save-profile">Update Address</button>
                </form>
            </div>

            <div id="account" class="tab-content card">
                <h2 class="card-title">Account Details</h2>
                <form>
                    <div class="form-group">
                        <label class="label">Full Name</label>
                        <input type="text" class="input" value="John Doe">
                    </div>
                    <div class="form-group">
                        <label class="label">Email Address</label>
                        <input type="email" class="input" value="john.doe@example.com">
                    </div>
                    <button type="button" class="btn btn-primary btn-save-profile">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
</main>
@endsection