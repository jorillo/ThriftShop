@extends('layouts.admin')

@section('title', 'Seller Registrations')

@section('content')
<div class="header">
    <h1 class="page-title">Seller Registrations</h1>
</div>

<div class="table-wrapper">
    <div class="table-header">
        <h3>Pending Applications</h3>
        <input type="text" placeholder="Search..." style="padding:6px; border-radius:6px; border:1px solid #ddd;">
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
            <tr>
                <td>
                    <div class="flex align-center">
                        <div class="avatar small">A</div> Alex G.
                    </div>
                </td>
                <td><strong>Vintage Vault</strong></td>
                <td><span class="badge warning">Pending Review</span></td>
                <td class="text-right">
                    <button class="btn-sm btn-view" 
                        data-details='{"Applicant":"Alex G.","Shop Name":"Vintage Vault","Email":"alex@email.com","Phone":"09123456789","Permit No.":"BP-2025-001","Date Submitted":"Nov 22, 2025","Business Permit":"{{ asset('assets/image1.png') }}"}'>
                        View Details
                    </button>
                    <button class="btn-sm btn-approve">Approve</button>
                    <button class="btn-sm btn-reject">Reject</button>
                </td>
            </tr>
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
        <div class="modal-body" id="modalDetails">
            </div>
        <div style="text-align:right;">
            <button class="btn-primary" onclick="document.querySelector('.close-modal').click()">Close</button>
        </div>
    </div>
</div>
@endsection