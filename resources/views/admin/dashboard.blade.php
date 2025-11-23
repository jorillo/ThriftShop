@extends('layouts.admin')

@section('title', 'Admin Overview')

@section('content')
<header class="header">
    <h1 class="page-title">Admin Overview</h1>
    <div class="user-menu">
        <div class="text-right mr-2">
            <div class="font-bold text-sm">Super Admin</div>
            <div class="text-xs text-muted">System Access</div>
        </div>
        <div class="avatar">A</div>
    </div>
</header>

<div class="stats-grid">
    <div class="card admin-card">
        <div class="stat-label">Total Users</div>
        <div class="stat-value">1,240</div>
        <div class="text-muted text-xs mt-1">+45 today</div>
    </div>
    <div class="card admin-card">
        <div class="stat-label">Active Sellers</div>
        <div class="stat-value">42</div>
        <div class="text-muted text-xs mt-1">3 Pending Approval</div>
    </div>
    <div class="card admin-card">
        <div class="stat-label">Platform Gross</div>
        <div class="stat-value text-primary">₱540k</div>
        <div class="text-muted text-xs mt-1">Commission: ₱54k</div>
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
                <tr>
                    <td><div class="flex align-center"><div class="avatar small">A</div> Anna M.</div></td>
                    <td><span class="badge warning">Seller</span></td>
                    <td>2 mins ago</td>
                    <td><button class="btn-sm">Review</button></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection