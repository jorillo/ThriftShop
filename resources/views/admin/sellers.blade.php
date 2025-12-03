@extends('layouts.admin')

@section('title', 'Manage Sellers')

@section('content')
<div class="header">
    <h1 class="page-title">Manage Sellers</h1>
    <button class="btn-sm">Export Data</button>
</div>

@if(session('success'))
<div style="background:#dcfce7; color:#166534; padding:15px; border-radius:8px; margin-bottom:20px;">
    {{ session('success') }}
</div>
@endif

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
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sellers as $seller)
            <tr>
                <td><strong>{{ $seller->shop_name }}</strong></td>
                <td>{{ $seller->name }}</td>
                <td>
                    @if($seller->status == 'approved')
                        <span class="badge success">Active</span>
                    @else
                        <span class="badge danger">Suspended</span>
                    @endif
                </td>
                <td>
                    <form action="{{ route('admin.toggle', $seller->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn-sm {{ $seller->status == 'approved' ? 'btn-reject' : 'btn-approve' }}">
                            {{ $seller->status == 'approved' ? 'Suspend' : 'Activate' }}
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" style="text-align:center; padding:30px; color:#888;">
                    No active sellers found.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection