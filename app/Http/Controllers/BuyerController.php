<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BuyerController extends Controller
{
    // 1. HOMEPAGE (With Search & Filter)
    public function index(Request $request)
    {
        $query = Product::where('stock', '>', 0); // Only show active items

        // Search Logic
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Category Logic
        if ($request->has('category') && $request->category != 'all') {
            $query->where('category', $request->category);
        }

        $products = $query->latest()->get();

        return view('buyer.home', compact('products'));
    }

    // 2. CHECKOUT PAGE
    public function checkout($id)
    {
        $product = Product::findOrFail($id);
        return view('buyer.checkout', compact('product'));
    }

    // 3. PROCESS ORDER
    public function placeOrder(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        // Create the Order
        $order = Order::create([
            'user_id' => Auth::id(),
            'customer_name' => $request->name,
            'shipping_address' => $request->address,
            'phone' => $request->phone,
            'total_amount' => $product->price + 50, // + Shipping fee
            'payment_method' => $request->payment ?? 'cod',
            'status' => 'pending'
        ]);

        // Create the Order Item
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'seller_id' => $product->user_id,
            'quantity' => 1,
            'price' => $product->price
        ]);

        // Deduct Stock
        $product->decrement('stock', 1);

       return redirect()->route('buyer.success', ['order' => $order->id]);
    }

    // 4. BUYER PROFILE (Order History)
    public function profile()
    {
        $user = Auth::user();
        $orders = Order::where('user_id', Auth::id())
                        ->with('items.product')
                        ->latest()
                        ->get();

        return view('buyer.settings', compact('user', 'orders'));
    }

    // 5. ORDER TRACKING
    public function tracking($id)
    {
        $order = Order::where('user_id', Auth::id())
                      ->with('items.product')
                      ->findOrFail($id);
        
        return view('buyer.tracking', compact('order'));
    }

    // ... existing index, checkout, placeOrder, profile, tracking ...

    // 6. SHOW SINGLE PRODUCT (Details Page)
    public function showProduct($id)
    {
        $product = Product::findOrFail($id);
        // Get related products (same category)
        $related = Product::where('category', $product->category)
                          ->where('id', '!=', $id)
                          ->take(4)->get();
                          
        return view('buyer.product', compact('product', 'related'));
    }

    // 7. ADD TO CART (Session Based)
    public function addToCart($id)
    {
        $product = Product::findOrFail($id);
        $cart = session()->get('cart', []);

        if(isset($cart[$id])) {
            $cart[$id]['quantity']++;
        } else {
            $cart[$id] = [
                "name" => $product->name,
                "quantity" => 1,
                "price" => $product->price,
                "image" => $product->image,
                "seller_id" => $product->user_id // Keep track of seller
            ];
        }

        session()->put('cart', $cart);
        return redirect()->back()->with('success', 'Added to cart!');
    }

    // 8. VIEW CART PAGE
    public function viewCart()
    {
        return view('buyer.cart');
    }

    // 9. REMOVE FROM CART
    public function removeFromCart($id)
    {
        $cart = session()->get('cart');
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        return redirect()->back()->with('success', 'Item removed.');
    }

    // ... existing functions ...

    // 10. CHECKOUT FROM CART (Show Page)
    public function checkoutCart()
    {
        $cart = session()->get('cart');
        
        // If empty, kick back to shop
        if(!$cart || count($cart) == 0) {
            return redirect()->route('buyer.home');
        }
        
        // Pass a flag 'cartMode' so the view knows to loop through the session
        return view('buyer.checkout', ['cartMode' => true]);
    }

    // 11. PROCESS CART ORDER (Save to DB)
    public function placeOrderCart(Request $request)
    {
        $cart = session()->get('cart');
        if(!$cart) return redirect()->route('buyer.home');

        // Calculate Total
        $subtotal = 0;
        foreach($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        // 1. Create Main Order
        $order = Order::create([
            'user_id' => Auth::id(),
            'customer_name' => $request->name,
            'shipping_address' => $request->address,
            'phone' => $request->phone,
            'total_amount' => $subtotal + 50, // + Shipping
            'payment_method' => $request->payment ?? 'cod',
            'status' => 'pending'
        ]);

        // 2. Create Order Items (Loop through cart)
        foreach($cart as $id => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $id,
                'seller_id' => $item['seller_id'],
                'quantity' => $item['quantity'],
                'price' => $item['price']
            ]);
            
            // Deduct Stock
            $product = Product::find($id);
            if($product) {
                $product->decrement('stock', $item['quantity']);
            }
        }

        // 3. Clear Cart & Redirect
        session()->forget('cart');
        return redirect()->route('buyer.success', ['order' => $order->id]);
    }
}