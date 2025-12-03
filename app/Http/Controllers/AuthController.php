<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
   public function register(Request $request)
{
 
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:8',
        'role' => 'required|in:buyer,seller',
    ]);

    $permitPath = null;
    if ($request->hasFile('business_permit')) {
        $permitPath = $request->file('business_permit')->store('permits', 'public');
    }

    // Determine status based on role
    // Sellers = 'pending', Buyers = 'approved'
    $status = ($request->role === 'seller') ? 'pending' : 'approved';

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => $request->role,
        'shop_name' => $request->shop_name,
        'phone' => $request->phone,
        'business_permit' => $permitPath,
        'status' => $status, // <--- We pass the variable here
    ]);

    if ($user->role === 'seller') {
        return redirect()->route('login')->with('success', 'Application submitted! Wait for approval.');
    }

    Auth::login($user);
    return redirect()->route('buyer.home');
}
    
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();

            // 1. Check for Admin
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            // 2. Check for Seller
            if ($user->role === 'seller') {
                // Optional: Check if suspended/pending
                if ($user->status === 'pending') {
                    Auth::logout();
                    return back()->withErrors(['email' => 'Account pending approval.']);
                }
                return redirect()->route('seller.dashboard'); // <--- THIS LINE IS KEY
            }
            
            // 3. Default to Buyer
            return redirect()->route('buyer.home');
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }
    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        return redirect('/');
    }
}