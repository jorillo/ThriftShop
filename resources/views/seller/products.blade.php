@extends('layouts.seller')

@section('title', 'My Products')

@section('content')
<div class="header">
    <h1 class="page-title">Products</h1>
    <a href="{{ route('seller.products.create') }}" class="btn-primary" style="text-decoration: none; display: inline-flex; align-items: center; gap: 8px;">
        <i class="fas fa-plus"></i> Add Product
    </a>
</div>

<div class="card mb-4" style="padding:10px;">
    <form action="{{ route('seller.products') }}" method="GET">
        <input type="text" name="search" class="input" placeholder="Search products..." value="{{ request('search') }}" style="border:none;">
    </form>
</div>

<div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Status</th>
                <th class="text-right">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr>
                <td>
                    <div class="flex align-center">
                        <img src="{{ asset('storage/' . $product->image) }}" class="product-thumb" 
                             style="width: 40px; height: 40px; object-fit: cover; border-radius: 6px; border: 1px solid #eee;"> 
                        <span class="p-name" style="margin-left: 10px; font-weight: 600;">{{ $product->name }}</span>
                    </div>
                </td>
                <td class="p-price">₱{{ number_format($product->price, 2) }}</td>
                <td class="p-stock">{{ $product->stock }}</td>
                <td>
                    @if($product->stock > 0)
                        <span class="badge success" style="background:#dcfce7; color:#166534; padding:4px 8px; border-radius:12px; font-size:11px; font-weight:bold;">Active</span>
                    @else
                        <span class="badge danger" style="background:#fee2e2; color:#991b1b; padding:4px 8px; border-radius:12px; font-size:11px; font-weight:bold;">Out of Stock</span>
                    @endif
                </td>
                <td class="text-right">
                    <a href="{{ route('seller.products.edit', $product->id) }}" class="btn-sm btn-edit" style="display:inline-flex; align-items:center; justify-content:center; text-decoration:none;">
                        <i class="fas fa-edit"></i>
                    </a>

                    <form action="{{ route('seller.products.destroy', $product->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-sm btn-delete" style="color:#dc2626; border-color:#dc2626;" onclick="return confirm('Delete this product?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" style="text-align:center; padding:30px; color:#888;">
                    No products found. Click "Add Product" to start selling!
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection