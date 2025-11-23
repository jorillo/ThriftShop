@extends('layouts.seller')

@section('title', 'Manage Orders')

@section('content')
<div class="header">
    <h1 class="page-title">Orders</h1>
    <div class="flex">
        <button id="btnBulkShip" class="btn-primary" style="display:none; background:#166534;">
            <i class="fas fa-shipping-fast"></i> Ship Selected
        </button>
        <button class="btn-sm btn-export"><i class="fas fa-download"></i> Export CSV</button>
    </div>
</div>

<div class="card" style="padding: 15px; margin-bottom: 20px; display:flex; gap:15px; align-items:center;">
    <div class="flex" style="flex:1;">
        <input type="text" class="input search-input" placeholder="Search ID, Customer, or Tracking..." style="margin:0;">
    </div>
    <div class="flex">
        <button class="btn-sm filter-tab active" data-status="all" style="background:var(--primary); color:#fff; border-color:var(--primary);">All</button>
        <button class="btn-sm filter-tab" data-status="pending">Pending</button>
        <button class="btn-sm filter-tab" data-status="shipped">Shipped</button>
        <button class="btn-sm filter-tab" data-status="delivered">Delivered</button>
    </div>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th style="width:40px;"><input type="checkbox" id="checkAll"></th>
                <th>ID</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Payment</th>
                <th>Fulfillment</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><input type="checkbox" class="order-check"></td>
                <td>#1001</td>
                <td>John Doe</td>
                <td class="text-muted text-sm">Nov 24</td>
                <td><span class="badge warning">Unpaid (COD)</span></td>
                <td><span class="badge warning">Pending</span></td>
                <td>₱150</td>
                <td>
                    <div class="flex" style="gap:5px;">
                        <button class="btn-sm btn-view-order" 
                            data-order='{"id":"#1001","customer":"John Doe","date":"Nov 24, 2025","address":"123 Main St, Manila","payment":"Unpaid (COD)","status":"Processing","step":1,"tracking":"-","items":[{"name":"Wide-leg Trousers","qty":1,"price":"₱150"}]}'>
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="btn-sm btn-ship" style="color:#166534; border-color:#166534;">Ship</button>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
</div>
@endsection

@section('modals')
<div class="modal-overlay">
    <div class="modal" id="viewOrderModal" style="display:none;">
        <div class="modal-header">
            <div class="modal-title" id="modalTitle">Order Details</div>
            <button class="close-modal">×</button>
        </div>
        <div class="modal-body">
            <div class="timeline" id="modalTimeline">
                <div class="t-step" id="step1"><div class="t-dot"><i class="fas fa-shopping-bag"></i></div><div class="t-label">Placed</div></div>
                <div class="t-step" id="step2"><div class="t-dot"><i class="fas fa-box"></i></div><div class="t-label">Packed</div></div>
                <div class="t-step" id="step3"><div class="t-dot"><i class="fas fa-truck"></i></div><div class="t-label">Shipped</div></div>
                <div class="t-step" id="step4"><div class="t-dot"><i class="fas fa-check"></i></div><div class="t-label">Delivered</div></div>
            </div>

            <div class="grid-layout" style="display:grid; grid-template-columns:1fr 1fr; gap:15px; margin-bottom:15px;">
                <div>
                    <div class="text-xs text-muted font-bold">CUSTOMER</div>
                    <div class="font-bold" id="modalCustomer">-</div>
                    <div class="text-xs text-muted" id="modalAddress">-</div>
                </div>
                <div class="text-right">
                    <div class="text-xs text-muted font-bold">TRACKING #</div>
                    <div class="font-bold text-primary" id="modalTracking">-</div>
                    <div class="text-xs text-muted" id="modalDate">-</div>
                </div>
            </div>

            <div id="modalPaymentBanner" style="padding:10px; border-radius:6px; border:1px solid #eee; margin-bottom:15px; display:flex; justify-content:space-between; align-items:center;">
                <span style="font-weight:700; font-size:13px;">PAYMENT STATUS</span>
                <span style="font-weight:700; font-size:13px;" id="modalPaymentStatus">PAID</span>
            </div>
            
            <div style="border:1px solid #eee; border-radius:8px; overflow:hidden;" id="modalItems"></div>
        </div>
            
        <div class="flex-between" style="border-top:1px solid #eee; padding-top:20px; margin-top:10px;">
            <button class="btn-sm btn-print-invoice"><i class="fas fa-print"></i> Invoice</button>
            <button class="btn-primary close-modal-btn">Close</button>
        </div>
    </div>
</div>
@endsection