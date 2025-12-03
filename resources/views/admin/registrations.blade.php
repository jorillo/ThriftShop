@extends('layouts.admin')

@section('title', 'Seller Registrations')

@section('content')
<div class="header">
    <h1 class="page-title">Seller Registrations</h1>
</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="table-wrapper">
    <div class="table-header">
        <h3>Pending Applications</h3>
    </div>
    <table>
        <thead>
            <tr>
                <th>Applicant</th>
                <th>Shop Name</th>
                <th>Status</th>
                <th style="text-align:right;">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($applications as $app)
            <tr>
                <td>
                    <div class="flex align-center">
                        <div class="avatar small">{{ strtoupper(substr($app->name, 0, 1)) }}</div> 
                        {{ $app->name }}
                    </div>
                </td>
                <td><strong>{{ $app->shop_name }}</strong></td>
                <td><span class="badge warning">Pending Review</span></td>
                <td class="text-right">
                    <button class="btn-sm btn-view" 
                        data-details='{
                            "Applicant": "{{ $app->name }}", 
                            "Shop Name": "{{ $app->shop_name }}", 
                            "Email": "{{ $app->email }}", 
                            "Phone": "{{ $app->phone }}", 
                            "Date Joined": "{{ $app->created_at->format("M d, Y") }}",
                            "Business Permit": "{{ $app->business_permit ? asset("storage/" . $app->business_permit) : "" }}"
                        }'>
                        View Details
                    </button>

                   <form action="{{ route('admin.approve', $app->id) }}" method="POST" style="display:inline;">
    @csrf
    <button type="submit" class="btn-sm btn-approve" onclick="return confirm('Approve this seller?');">Approve</button>
</form>

<form action="{{ route('admin.reject', $app->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn-sm btn-reject" onclick="return confirm('Reject and delete this application?');">Reject</button>
</form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center">No pending applications.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@section('modals')
<div class="modal-overlay">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-title">Application Details</div>
            <button class="close-modal">×</button>
        </div>
        
        <div class="modal-body">
            <div class="detail-row">
                <span class="detail-label">Applicant</span>
                <span class="detail-value" id="modal-applicant"></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Shop Name</span>
                <span class="detail-value" id="modal-shop"></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Email</span>
                <span class="detail-value" id="modal-email"></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Phone</span>
                <span class="detail-value" id="modal-phone"></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Date Joined</span>
                <span class="detail-value" id="modal-date"></span>
            </div>

            <div id="modal-permit-section" class="permit-section">
                <div class="detail-label mb-2">Business Permit</div>
                
                <button type="button" id="btn-toggle-permit" class="btn-sm btn-toggle">
                    <i class="fas fa-eye"></i> <span>View Document</span>
                </button>
                
                <div id="permit-img-container" class="permit-container">
                    <img id="modal-permit-img" src="" alt="Business Permit">
                </div>
            </div>
        </div>

        <div class="modal-footer">
            <button class="btn-primary close-modal-btn">Close</button>
        </div>
    </div>
</div>
@endsection