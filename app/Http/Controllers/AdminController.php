<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AdminController extends Controller
{
    // 1. DASHBOARD: Show Real Stats
    public function dashboard()
    {
        // Calculate real stats from the database
        $totalUsers = User::count();
        $activeSellers = User::where('role', 'seller')->where('status', 'approved')->count();
        $pendingSellers = User::where('role', 'seller')->where('status', 'pending')->count();
        
        // Check if 'orders' table exists to prevent crash
        if (Schema::hasTable('orders')) {
            $platformGross = Order::sum('total_amount'); 
        } else {
            $platformGross = 0;
        }
        
        // Get the 5 most recent users
        $recentUsers = User::latest()->take(5)->get();

        return view('admin.dashboard', compact('totalUsers', 'activeSellers', 'pendingSellers', 'platformGross', 'recentUsers'));
    }

    // 2. REGISTRATIONS: List Pending Sellers
    public function registrations()
    {
        $applications = User::where('role', 'seller')
                            ->where('status', 'pending')
                            ->orderBy('created_at', 'desc')
                            ->get();

        return view('admin.registrations', compact('applications'));
    }

    // ACTION: Approve Seller
    public function approveSeller($id)
    {
        $seller = User::findOrFail($id);
        $seller->status = 'approved';
        $seller->save();

        return redirect()->back()->with('success', 'Seller has been approved successfully!');
    }

    // ACTION: Reject Seller
    public function rejectSeller($id)
    {
        $seller = User::findOrFail($id);
        $seller->delete();

        return redirect()->back()->with('success', 'Application rejected and user deleted.');
    }

    // 3. MANAGE SELLERS: List Active/Suspended
    public function sellers()
    {
        $sellers = User::where('role', 'seller')
                       ->whereIn('status', ['approved', 'suspended'])
                       ->get();

        return view('admin.sellers', compact('sellers'));
    }

    // ACTION: Toggle Suspend/Activate
    public function toggleStatus($id)
    {
        $seller = User::findOrFail($id);
        $seller->status = ($seller->status === 'approved') ? 'suspended' : 'approved';
        $seller->save();

        $msg = $seller->status === 'approved' ? 'Seller activated.' : 'Seller suspended.';
        return redirect()->back()->with('success', $msg);
    }

  

    public function orders()
    {
        // Fetch all orders with Buyer and Order Items (and Product details)
        $orders = Order::with(['user', 'items.product', 'items.seller'])->latest()->get();
        
        return view('admin.orders', compact('orders'));
    }

    public function reports()
    {
        // 1. Gross Volume (Sum of all completed orders)
        $grossVolume = Order::where('status', 'delivered')->sum('total_amount');

        // 2. Net Commission (Example: 10% of Gross)
        $netCommission = $grossVolume * 0.10;

        // 3. Monthly Stats (Simple example for current month)
        $currentMonthSales = Order::where('status', 'delivered')
            ->whereMonth('created_at', now()->month)
            ->sum('total_amount');

        $newSellers = User::where('role', 'seller')
            ->whereMonth('created_at', now()->month)
            ->count();

        return view('admin.reports', compact('grossVolume', 'netCommission', 'currentMonthSales', 'newSellers'));
    }
}