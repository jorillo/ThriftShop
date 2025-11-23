@extends('layouts.seller')

@section('title', 'My Products')

@section('content')
<div class="header">
    <h1 class="page-title">Products</h1>
    <button class="btn-primary" id="btnAddProduct"><i class="fas fa-plus"></i> Add Product</button>
</div>

<div class="card mb-4" style="padding:10px;">
    <input type="text" id="productSearch" class="input" placeholder="Search products..." style="border:none;">
</div>

<div class="table-wrapper">
    <table>
        <thead><tr><th>Product</th><th>Price</th><th>Stock</th><th>Status</th><th class="text-right">Action</th></tr></thead>
        <tbody>
            <tr>
                <td><div class="flex align-center"><img src="{{ asset('assets/image1.png') }}" class="product-thumb"> <span class="p-name">Wide-leg Trousers</span></div></td>
                <td class="p-price">₱150</td><td class="p-stock">12</td>
                <td><span class="badge success">Active</span></td>
                <td class="text-right">
                    <button class="btn-sm btn-edit"><i class="fas fa-edit"></i></button>
                    <button class="btn-sm btn-delete" style="color:#dc2626; border-color:#dc2626;"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
            <tr>
                <td><div class="flex align-center"><img src="{{ asset('assets/image2.png') }}" class="product-thumb"> <span class="p-name">Graphic Tee</span></div></td>
                <td class="p-price">₱300</td><td class="p-stock">5</td>
                <td><span class="badge success">Active</span></td>
                <td class="text-right">
                    <button class="btn-sm btn-edit"><i class="fas fa-edit"></i></button>
                    <button class="btn-sm btn-delete" style="color:#dc2626; border-color:#dc2626;"><i class="fas fa-trash"></i></button>
                </td>
            </tr>
        </tbody>
    </table>
</div>
@endsection

@section('modals')
<div class="modal-overlay">
    <div class="modal" id="addProductModal" style="display:none;">
        <div class="modal-header">
            <div class="modal-title">Add New Product</div>
            <button class="close-modal">×</button>
        </div>
        <div class="modal-body">
            <form id="productForm">
                <div class="form-group">
                    <label class="label">Product Name</label>
                    <input type="text" name="p_name" class="input" placeholder="e.g. Vintage Denim Jacket">
                </div>
                <div class="flex">
                    <div class="form-group" style="flex:1;">
                        <label class="label">Price (₱)</label>
                        <input type="number" name="p_price" class="input" placeholder="0.00">
                    </div>
                    <div class="form-group" style="flex:1;">
                        <label class="label">Stock</label>
                        <input type="number" name="p_stock" class="input" placeholder="1">
                    </div>
                </div>
                <div class="form-group">
                    <label class="label">Upload Image</label>
                    <input type="file" class="input">
                </div>
                <button class="btn-primary" style="width:100%; margin-top:10px;" id="btnSaveProduct">Save Product</button>
            </form>
        </div>
    </div>
</div>
@endsection