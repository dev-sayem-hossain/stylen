<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class CustomerDashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user()->load('reviews.product.firstImage');


        // Assuming you have orders relation in User model
        $orders = $user->orders()->with('items.product.firstImage', 'items.color', 'items.size', 'items.variant')->latest()->get();
         
        
        $totalOrders = $orders->count();
        $newOrders = $orders->where('status', 'new')->count();


        // If you have wishlist and cart relationships, get counts too (optional)
        // $wishlistCount = $user->wishlistItems()->count() ?? 0;
        // $cartCount = $user->cartItems()->count() ?? 0;

        return view('customer.customer-home', compact('orders', 'totalOrders', 'newOrders', 'user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|max:255|unique:users,email,' . $id,
            'phone' => 'sometimes|nullable|string|max:20',
        ]);

        $user = User::findOrFail($id);

        // fill() sudhu request e je fields ache segulai update korbe
        $user->fill($request->only(['name', 'email', 'phone']));
        $user->save();

        return back()->with('success', 'User updated successfully!');
    }
}
