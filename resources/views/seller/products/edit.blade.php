@extends('layouts.seller')

@section('title', 'Edit Product')

@section('content')
<div class="header">
    <h1 class="page-title">Edit Product</h1>
    <a href="{{ route('seller.products') }}" class="btn-sm" style="text-decoration:none; background:#fff; border:1px solid #ccc; padding:8px 15px; border-radius:6px; color:#333;">Cancel</a>
</div>

<div class="card" style="max-width: 600px; margin: 0 auto; padding: 20px;">
    <form action="{{ route('seller.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="form-group" style="margin-bottom: 15px;">
            <label class="label">Product Name</label>
            <input type="text" name="name" class="input" value="{{ $product->name }}" required>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
            <div class="form-group">
                <label class="label">Price (₱)</label>
                <input type="number" name="price" class="input" value="{{ $product->price }}" step="0.01" required>
            </div>
            <div class="form-group">
                <label class="label">Stock Quantity</label>
                <input type="number" name="stock" class="input" value="{{ $product->stock }}" required>
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label class="label">Current Image</label>
            <div style="margin: 10px 0;">
                <img src="{{ asset('storage/' . $product->image) }}" width="80" style="border-radius: 8px; border: 1px solid #eee;">
            </div>
            <label class="label">Change Image (Optional)</label>
            <input type="file" name="image" class="input" style="background: #fff; padding: 10px;">
        </div>

        <button type="submit" class="btn-primary" style="width:100%;">Update Product</button>
    </form>
</div>
@endsection