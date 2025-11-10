<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;

class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::latest()->get();
        return view('backend.coupon.index', compact('coupons'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:coupons,code',
            'type' => 'required|in:fixed,percent',
            'value' => 'required|numeric|min:0.01',
            'min_purchase' => 'nullable|numeric|min:0',
            'expires_at' => 'nullable|date|after:today',
        ]);

        Coupon::create($request->all());
        return back()->with('success', 'Coupon created.');
    }

    public function toggle($id)
    {
        $coupon = Coupon::findOrFail($id);
        $coupon->status = !$coupon->status;
        $coupon->save();

        return back()->with('success', 'Coupon status updated.');
    }

    //*Cupon ajax
    public function apply(Request $request)
    {
        // Case-sensitive coupon check using BINARY
        $coupon = Coupon::whereRaw('BINARY `code` = ?', [$request->code])
            ->where('status', true)
            ->first();
    
        if (!$coupon) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid coupon code.'
            ]);
        }

        $cartItems = session()->get('cart', []);
        $subtotal = 0;
    
        foreach ($cartItems as $item) {
            $qty = (int) ($item['qty'] ?? 1);
            $price = (float) ($item['price'] ?? 0);
            $subtotal += $qty * $price;
        }
    
        if ($subtotal < (float) $coupon->min_purchase) {
            return response()->json([
                'success' => false,
                'message' => 'Minimum purchase of ৳' . $coupon->min_purchase . ' required.'
            ]);
        }
    
        $discount = 0;
        if ($coupon->type === 'percent') {
            $discount = round(($subtotal * $coupon->value) / 100, 2);
        } elseif ($coupon->type === 'fixed') {
            $discount = $coupon->value;
        }
        
        session()->put('coupon', [
            'code' => $coupon->code,
            'discount' => $coupon->value,
            'type' => $coupon->type,
        ]);
    
        return response()->json([
            'success' => true,
            'message' => 'Coupon applied successfully!',
            'discount' => $discount,
            'subtotal' => $subtotal
        ]);
    }

    function indexActive(){
        $coupons = Coupon::where('status', true)->latest()->get();
        return view('backend.coupon.active', compact('coupons'));
    }
    function indexExpire(){
        $coupons = Coupon::where('status', false)->latest()->get();
        return view('backend.coupon.expire', compact('coupons'));
    }
    function destroy($id){
        $coupon = Coupon::findOrFail($id);
        $coupon->delete();
        return back();
    }
    
    
}
