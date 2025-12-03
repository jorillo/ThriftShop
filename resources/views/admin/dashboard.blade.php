@extends('layouts.admin')

@section('title', 'Admin Overview')

@section('content')
<header class="header">
    <h1 class="page-title">Admin Overview</h1>
</header>

<div class="stats-grid">
    <div class="card admin-card">
        <div class="stat-label">Total Users</div>
        <div class="stat-value">{{ $totalUsers }}</div>
        <div class="text-muted text-xs mt-1">Registered accounts</div>
    </div>
    <div class="card admin-card">
        <div class="stat-label">Active Sellers</div>
        <div class="stat-value">{{ $activeSellers }}</div>
        <div class="text-muted text-xs mt-1">{{ $pendingSellers }} Pending Approval</div>
    </div>
    <div class="card admin-card">
        <div class="stat-label">Platform Gross</div>
        <div class="stat-value text-primary">&#8369;{{ number_format($platformGross, 2) }}</div>
        <div class="text-muted text-xs mt-1">Lifetime Sales</div>
    </div>
</div>

<div class="grid-layout">
    <div class="table-wrapper">
        <div class="table-header">
            <h3>Recent Signups</h3>
            <button class="btn-sm">Export</button>
        </div>
        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentUsers as $user)
                <tr>
                    <td>
                        <div class="flex align-center">
                            <div class="avatar small">{{ strtoupper(substr($user->name, 0, 1)) }}</div> 
                            {{ $user->name }}
                        </div>
                    </td>
                    <td>
                        @if($user->role == 'admin')
                            <span class="badge" style="background:#333; color:#fff;">Admin</span>
                        @elseif($user->role == 'seller')
                            <span class="badge warning">Seller</span>
                        @else
                            <span class="badge success">Buyer</span>
                        @endif
                    </td>
                    <td>{{ $user->created_at->diffForHumans() }}</td>
                    <td><button class="btn-sm">View</button></td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center">No users found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card">
        <h3 class="mb-4">Pending Tasks</h3>
        <div style="display:flex; flex-direction:column; gap:15px;">
            @if($pendingSellers > 0)
            <div style="padding:15px; background:#f8fafc; border-radius:8px; border-left:3px solid #eab308;">
                <div class="font-bold text-sm">Approve Sellers</div>
                <div class="text-xs text-muted mb-4">{{ $pendingSellers }} applications waiting</div>
                <a href="{{ route('admin.registrations') }}" class="btn-sm">Review Now</a>
            </div>
            @else
            <div style="padding:15px; background:#f0fdf4; border-radius:8px; border-left:3px solid #166534;">
                <div class="font-bold text-sm">All Caught Up!</div>
                <div class="text-xs text-muted">No pending actions.</div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection