<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SellerProductController extends Controller
{
    // 1. LIST PRODUCTS (With Search)
    public function index(Request $request)
    {
        $query = Product::where('user_id', Auth::id());

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('name', 'like', "%{$search}%");
        }

        $products = $query->latest()->get();
        return view('seller.products', compact('products'));
    }

    // 2. SHOW ADD FORM
    public function create()
    {
        return view('seller.products.create');
    }

    // 3. STORE NEW PRODUCT
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'image' => 'required|image',
            'stock' => 'required|integer'
        ]);

        $imagePath = $request->file('image')->store('products', 'public');

        Product::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'price' => $request->price,
            'image' => $imagePath,
            'description' => $request->description,
            'category' => $request->category,
            'stock' => $request->stock
        ]);

        return redirect()->route('seller.products')->with('success', 'Product added!');
    }

    // 4. SHOW EDIT FORM (This was missing!)
    public function edit($id)
    {
        $product = Product::where('user_id', Auth::id())->findOrFail($id);
        return view('seller.products.edit', compact('product'));
    }

    // 5. UPDATE PRODUCT
    public function update(Request $request, $id)
    {
        $product = Product::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer'
        ]);

        $data = $request->only(['name', 'price', 'stock', 'category', 'description']);

        // Handle Image Update
        if ($request->hasFile('image')) {
            // Optional: Delete old image
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('seller.products')->with('success', 'Product updated!');
    }

    // 6. DELETE PRODUCT
    public function destroy($id)
    {
        $product = Product::where('user_id', Auth::id())->findOrFail($id);
        
        // Optional: Delete image file
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        
        $product->delete();

        return redirect()->back()->with('success', 'Product deleted.');
    }
}