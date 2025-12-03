<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerOrderController extends Controller
{
    // 1. LIST ORDERS
    public function index(Request $request)
    {
        // Get items sold by this seller
        $query = OrderItem::where('seller_id', Auth::id())->with(['order', 'product']);

        // Filter Logic (Optional)
        if ($request->has('status') && $request->status !== 'all') {
            $status = $request->status;
            $query->whereHas('order', function($q) use ($status) {
                $q->where('status', $status);
            });
        }

        $items = $query->latest()->get();

        return view('seller.orders', compact('items'));
    }

    // 2. SHIP ORDER (Action: Pending -> Shipped)
    public function shipOrder($id)
    {
        // Note: This updates the MAIN order status. 
        // In a complex app, you would update the OrderItem status instead.
        $order = Order::findOrFail($id);
        $order->status = 'shipped';
        $order->save();

        return redirect()->back()->with('success', 'Order marked as Shipped!');
    }

    // 3. COMPLETE ORDER (Action: Shipped -> Delivered)
    public function completeOrder($id)
    {
        $order = Order::findOrFail($id);
        $order->status = 'delivered';
        $order->save();

        return redirect()->back()->with('success', 'Order marked as Delivered!');
    }
}