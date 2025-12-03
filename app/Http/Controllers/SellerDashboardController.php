<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class SellerDashboardController extends Controller
{
    public function index()
    {
        $sellerId = Auth::id();

        // 1. Calculate Total Sales (Sum of items sold by this seller, excluding cancelled orders)
        $totalSales = OrderItem::where('seller_id', $sellerId)
                        ->whereHas('order', function($q) {
                            $q->where('status', '!=', 'cancelled');
                        })
                        ->sum('price');

        // 2. Count Pending Orders
        $pendingCount = OrderItem::where('seller_id', $sellerId)
                        ->whereHas('order', function($q) {
                            $q->where('status', 'pending');
                        })
                        ->count();

        // 3. Count Total Active Products
        $productCount = Product::where('user_id', $sellerId)
                        ->where('stock', '>', 0)
                        ->count();

        // 4. Get 5 Most Recent Orders
        $recentOrders = OrderItem::where('seller_id', $sellerId)
                        ->with(['order', 'product'])
                        ->latest()
                        ->take(5)
                        ->get();

        return view('seller.dashboard', compact('totalSales', 'pendingCount', 'productCount', 'recentOrders'));
    }
}