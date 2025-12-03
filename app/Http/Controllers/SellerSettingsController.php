<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class SellerSettingsController extends Controller
{
    // 1. Show Settings Page
    public function edit()
    {
        $user = Auth::user();
        return view('seller.settings', compact('user'));
    }

    // 2. Update General & Payment Settings
    public function update(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'shop_name' => 'required|string|max:255',
            'phone' => 'required|string',
            'shop_logo' => 'nullable|image|max:2048',
        ]);

        // Handle Logo Upload
        if ($request->hasFile('shop_logo')) {
            // Delete old logo if exists
            if ($user->shop_logo) {
                Storage::disk('public')->delete($user->shop_logo);
            }
            $path = $request->file('shop_logo')->store('shop_logos', 'public');
            $user->shop_logo = $path;
        }

        // Update Fields
        $user->shop_name = $request->shop_name;
        $user->shop_description = $request->shop_description;
        $user->phone = $request->phone;
        $user->gcash_number = $request->gcash_number;
        $user->pickup_address = $request->pickup_address;
        
        // Checkbox handling (if unchecked, it's not sent in request)
        $user->is_vacation_mode = $request->has('is_vacation_mode');

        $user->save();

        return redirect()->back()->with('success', 'Shop settings updated successfully!');
    }
}