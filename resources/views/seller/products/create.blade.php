@extends('layouts.seller')

@section('title', 'Add New Product')

@section('content')
<div class="header">
    <h1 class="page-title">Add New Product</h1>
    <a href="{{ route('seller.products') }}" class="btn-sm btn-secondary">Back to List</a>
</div>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <form action="{{ route('seller.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group">
            <label class="label">Product Name</label>
            <input type="text" name="name" class="input" placeholder="e.g. Vintage Denim Jacket" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div class="form-group">
                <label class="label">Price (₱)</label>
                <input type="number" name="price" class="input" placeholder="0.00" step="0.01" required>
            </div>
            <div class="form-group">
                <label class="label">Stock Quantity</label>
                <input type="number" name="stock" class="input" value="1" required>
            </div>
        </div>

        <div class="form-group">
            <label class="label">Category</label>
            <select name="category" class="input select">
                <option value="Tops">Tops</option>
                <option value="Bottoms">Bottoms</option>
                <option value="Dresses">Dresses</option>
                <option value="Outerwear">Outerwear</option>
                <option value="Accessories">Accessories</option>
            </select>
        </div>

        <div class="form-group">
            <label class="label">Description</label>
            <textarea name="description" class="input" rows="4" placeholder="Describe the item's condition, size, and brand..."></textarea>
        </div>

        <div class="form-group">
            <label class="label">Product Image</label>
            <input type="file" name="image" class="input input-file bg-white" accept="image/*" required>
            <p class="help-text" style="font-size:12px; color:#666; margin-top:5px;">Supported formats: JPG, PNG, WEBP.</p>
        </div>

        <div style="margin-top: 20px; text-align: right;">
            <button type="submit" class="btn-primary">Upload Product</button>
        </div>
    </form>
</div>
@endsection