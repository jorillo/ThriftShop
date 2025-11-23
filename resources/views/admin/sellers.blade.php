@extends('layouts.admin')

@section('title', 'Manage Sellers')

@section('content')
<div class="header">
    <h1 class="page-title">Manage Sellers</h1>
    <button class="btn-sm">Export Data</button>
</div>

<div class="table-wrapper">
    <div class="table-header">
        <h3>Active & Suspended Shops</h3>
        <input type="text" placeholder="Search shop..." style="padding:6px; border-radius:6px; border:1px solid #ddd;">
    </div>
    <table>
        <thead>
            <tr>
                <th>Shop Name</th>
                <th>Owner</th>
                <th>Total Sales</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><strong>Retro Corner</strong></td>
                <td>Maria C.</td>
                <td>₱45,000</td>
                <td><span class="badge success">Active</span></td>
                <td>
                    <button class="btn-sm btn-reject btn-toggle-status">Suspend</button>
                </td>
            </tr>
            <tr>
                <td><strong>Urban Thrift</strong></td>
                <td>Sam K.</td>
                <td>₱0</td>
                <td><span class="badge danger">Suspended</span></td>
                <td>
                    <button class="btn-sm btn-approve btn-toggle-status">Activate</button>
                </td>
            </tr>
        </tbody>
    </table>
</div>
@endsection