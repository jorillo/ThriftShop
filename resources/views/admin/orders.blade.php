@extends('layouts.admin')

@section('title', 'All Orders | Admin')

@section('content')
<div class="header">
    <h1 class="page-title">Platform Orders</h1>
    <button class="btn-sm"><i class="fas fa-download"></i> Export CSV</button>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Seller</th>
                <th>Buyer</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>#ORD-9901</td>
                <td>Anna's Finds</td>
                <td>John Doe</td>
                <td>₱1,200</td>
                <td><span class="badge success">Completed</span></td>
                <td>
                    <button class="btn-sm btn-view" 
                        data-details='{"Order ID":"#ORD-9901","Seller":"Anna&apos;s Finds","Buyer":"John Doe","Items":"2x Vintage Tees, 1x Jeans","Total":"₱1,200","Status":"Completed"}'>
                        View Details
                    </button>
                </td>
            </tr>
            <tr>
                <td>#ORD-9902</td>
                <td>Retro Corner</td>
                <td>Maria C.</td>
                <td>₱850</td>
                <td><span class="badge warning">Pending</span></td>
                <td>
                    <button class="btn-sm btn-view" 
                        data-details='{"Order ID":"#ORD-9902","Seller":"Retro Corner","Buyer":"Maria C.","Items":"1x Leather Jacket","Total":"₱850","Status":"Pending Shipping"}'>
                        View Details
                    </button>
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
            <div class="modal-title">Order Details</div>
            <button class="close-modal">×</button>
        </div>
        <div class="modal-body" id="modalDetails">
            </div>
        <div class="text-right">
            <button class="btn-primary close-modal-btn">Close</button>
        </div>
    </div>
</div>
@endsection