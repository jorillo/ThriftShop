@extends('layouts.admin')

@section('title', 'Reports')

@section('content')
<div class="header">
    <h1 class="page-title">Financial Reports</h1>
</div>

<div class="stats-grid">
    <div class="card">
        <div class="stat-label">Gross Volume</div>
        <div class="stat-value">₱{{ number_format($grossVolume, 2) }}</div>
        <div class="text-xs text-muted mt-1">Total transaction value (Delivered)</div>
    </div>
    <div class="card">
        <div class="stat-label">Net Commission</div>
        <div class="stat-value text-primary">₱{{ number_format($netCommission, 2) }}</div>
        <div class="text-xs text-muted mt-1">Platform earnings (10%)</div>
    </div>
</div>

<div class="table-wrapper">
    <div class="table-header">
        <h3>Monthly Performance</h3>
    </div>
    <table>
        <thead>
            <tr>
                <th>Month</th>
                <th>New Sellers</th>
                <th>Gross Volume</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ now()->format('F Y') }} (Current)</td>
                <td>{{ $newSellers }}</td>
                <td>₱{{ number_format($currentMonthSales, 2) }}</td>
                <td><span class="badge success">Active</span></td>
            </tr>
            <tr>
                <td>{{ now()->subMonth()->format('F Y') }}</td>
                <td>--</td>
                <td>--</td>
                <td><span class="badge" style="background:#eee; color:#666;">Closed</span></td>
            </tr>
        </tbody>
    </table>
</div>
@endsection