@extends('layouts.buyer')

@section('title', 'My Profile')

@section('content')
<main class="wrap" style="padding-top:40px;">
    
    @if(session('success'))
        <div style="background:#dcfce7; color:#166534; padding:15px; border-radius:8px; margin-bottom:20px;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background:#fee2e2; color:#991b1b; padding:15px; border-radius:8px; margin-bottom:20px;">
            <ul style="margin:0; padding-left:20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h1 class="card-title" style="border:none; font-size:28px;">My Account</h1>
    
    <div class="profile-grid">
        
        <div class="card profile-sidebar">
            <div class="profile-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            <div class="profile-name">{{ Auth::user()->name }}</div>
            <div class="profile-meta">Member since {{ Auth::user()->created_at->format('Y') }}</div>
            
            <div class="profile-nav">
                <div class="profile-nav-item active" data-tab="orders">
                    <i class="fas fa-box" style="width:20px;"></i> My Orders
                </div>
                <div class="profile-nav-item" data-tab="addresses">
                    <i class="fas fa-map-marker-alt" style="width:20px;"></i> Address Book
                </div>
                <div class="profile-nav-item" data-tab="account">
                    <i class="fas fa-user-cog" style="width:20px;"></i> Account Settings
                </div>
                
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-danger" style="margin-top:10px;">
                        <i class="fas fa-sign-out-alt" style="width:20px;"></i> Log Out
                    </button>
                </form>
            </div>
        </div>

        <div>
            
            <div id="orders" class="tab-content active card">
                <h2 class="card-title">Order History</h2>
                @forelse($orders as $order)
                    <div class="order-item">
                        <div class="order-info">
                            <h4>Order #{{ $order->id }}</h4>
                            <p>Placed on {{ $order->created_at->format('M d, Y') }} • Total: ₱{{ number_format($order->total_amount, 2) }}</p>
                        </div>
                        <div style="text-align:right;">
                            @if($order->status == 'pending')
                                <span class="order-status status-processing">Processing</span>
                            @elseif($order->status == 'shipped')
                                <span class="order-status" style="background:#bfdbfe; color:#1e40af;">Shipped</span>
                            @else
                                <span class="order-status status-delivered">Delivered</span>
                            @endif
                            <div style="margin-top:8px;">
                                <a href="{{ route('buyer.tracking', $order->id) }}" class="btn btn-outline btn-sm">Track</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p style="text-align:center; padding:20px; color:#888;">No orders yet.</p>
                @endforelse
            </div>

            <div id="addresses" class="tab-content card">
                <h2 class="card-title">Saved Address</h2>
                <form action="{{ route('buyer.updateProfile') }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="name" value="{{ Auth::user()->name }}">
                    <input type="hidden" name="email" value="{{ Auth::user()->email }}">

                    <div class="form-group">
                        <label class="label">Default Shipping Address</label>
                        <textarea name="address" class="input" rows="3" placeholder="Complete address including Zip Code" required>{{ Auth::user()->address }}</textarea>
                    </div>
                    <div class="form-group">
                        <label class="label">Phone Number</label>
                        <input type="tel" name="phone" class="input" value="{{ Auth::user()->phone }}" placeholder="09XX XXX XXXX" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Address</button>
                </form>
            </div>

            <div id="account" class="tab-content card">
                <h2 class="card-title">Account Details</h2>
                <form action="{{ route('buyer.updateProfile') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-group">
                        <label class="label">Full Name</label>
                        <input type="text" name="name" class="input" value="{{ Auth::user()->name }}" required>
                    </div>
                    <div class="form-group">
                        <label class="label">Email Address</label>
                        <input type="email" name="email" class="input" value="{{ Auth::user()->email }}" required>
                    </div>
                    
                    <div style="border-top:1px dashed #eee; margin:20px 0; padding-top:20px;">
                        <h4 style="margin-bottom:15px;">Change Password</h4>
                        <div class="form-group">
                            <label class="label">New Password (Optional)</label>
                            <input type="password" name="password" class="input" placeholder="Leave blank to keep current">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </form>
            </div>

        </div>
    </div>
</main>
@endsection