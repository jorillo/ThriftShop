@extends('layouts.admin')

@section('title', 'Financial Reports')

@section('content')
<header class="header">
    <h1 class="page-title">Financial Reports</h1>
</header>

<div class="stats-grid">
    <div class="card">
        <div class="stat-label">Gross Volume</div>
        <div class="stat-value">₱540,200</div>
        <div class="text-xs text-muted mt-1">Total transaction value</div>
    </div>
    <div class="card">
        <div class="stat-label">Net Commission</div>
        <div class="stat-value text-primary">₱54,020</div>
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
                <th>New Buyers</th>
                <th>Gross Volume</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>November 2025</td>
                <td>12</td>
                <td>145</td>
                <td>₱124,000</td>
                <td><span class="badge success">On Track</span></td>
            </tr>
        </tbody>
    </table>
</div>
@endsection