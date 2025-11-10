<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Mail\OrderInvoiceMail;
use App\Models\Coupon;
use App\Models\PaymentSetting;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Mail;
use Illuminate\Container\Attributes\Auth;
use ShahariarAhmad\CourierFraudCheckerBd\Services\PathaoService;
use ShahariarAhmad\CourierFraudCheckerBd\Services\SteadfastService;

class CheckoutController extends Controller
{

    public function index(Request $request)
    {
        // Step 1: If it's a Buy Now POST request
        if ($request->isMethod('post') && $request->filled(['product_id', 'color_id', 'size_id'])) {
    
            $productId = $request->input('product_id');
            $colorId = $request->input('color_id');
            $sizeId = $request->input('size_id');
            $quantity = $request->input('quantity', 1);
    
            // Find matching variant
            $variant = ProductVariant::where('product_id', $productId)
                ->where('color_id', $colorId)
                ->where('size_id', $sizeId)
                ->first();
    
            if (!$variant) {
                return redirect()->route('cart.page')->with('error', 'Selected product variation not found.');
            }
    
            // Build cart item array
            $newCartItem = [
                'product_id' => $variant->product_id,
                'variant_id' => $variant->id,
                'name' => $variant->product->name,
                'color' => $variant->color->name,
                'size' => $variant->size->name,
                'price' => $variant->selling_price ?? $variant->price,
                'quantity' => $quantity,
                'image' => $variant->color_image ?? $variant->product->productImage->featured_image,
            ];
    
            // Step 2: Get existing cart and append new item
            $cart = session()->get('cart', []);
    
            // Check if this variant already exists in cart, if yes update quantity
            if (isset($cart[$variant->id])) {
                $cart[$variant->id]['quantity'] += $quantity;
            } else {
                $cart[$variant->id] = $newCartItem;
            }
    
            session(['cart' => $cart]);
        }
    
        // Step 3: Always show cart from session
        $cart = session()->get('cart', []);
        $itemCount = 0;
        $totalPrice = 0;
    
        foreach ($cart as $item) {
            $itemCount += $item['quantity'];
            $totalPrice += $item['price'] * $item['quantity'];
        }
    
        $payment_settings = PaymentSetting::first();
        return view('frontend.checkout', compact('cart', 'itemCount', 'totalPrice', 'payment_settings'));
    }
    


    public function placeOrder(Request $request)
{

    $validated = $request->validate([
        'name' => 'required|string',
        'phone' => 'required|string|size:11',
        'address' => 'required|string',
        'shipping' => 'required|numeric',
        'payment_method' => 'required|in:cod,nagad,bkash',
    ]);

    $cart = session('cart', []);
    if (empty($cart)) {
        return back()->with('error', 'Your cart is empty.');
    }

    $phone = $validated['phone'];
    $pathaoData = app(PathaoService::class)->pathao($phone);
    $steadfastData = app(SteadfastService::class)->steadfast($phone);

    $totalOrders = ($pathaoData['total'] ?? 0) + ($steadfastData['total'] ?? 0);
    $totalCancelled = ($pathaoData['cancel'] ?? 0) + ($steadfastData['cancel'] ?? 0);

    if ($totalOrders > 0 && ($totalCancelled / $totalOrders) >= 0.7) {
        return back()->with('error', 'দু:খিত আপনার অর্ডারটি গ্রহন হচ্ছে না।প্লিজ আমাদের হোয়াইটসএপ:+8801601929113 নাম্বার এ যোগাযোগ করুন');
    }


    $ipAddress = $request->ip();
    $hasRecentOrder = Order::where('ip_address', $ipAddress)
        ->where('created_at', '>=', now()->subDay())
        ->exists();

    if ($hasRecentOrder) {
        return back()->with('error', 'আপনি ইতোমধ্যে গত ২৪ ঘণ্টার মধ্যে একটি অর্ডার দিয়েছেন। অনুগ্রহ করে পরে চেষ্টা করুন।');
    }

    $subtotal = 0;
    foreach ($cart as $item) {
        $subtotal += $item['price'] * $item['quantity'];
    }

    $discountAmount = 0;
    $coupon = session('coupon');
    if (!empty($coupon)) {
        $discount = $coupon['discount'] ?? 0;
        $discountAmount = $coupon['type'] === 'percent' ? ($subtotal * $discount / 100) : $discount;
    }

    $finalSubtotal = $subtotal - $discountAmount;
    $total = $finalSubtotal + $validated['shipping'];


    if ($validated['payment_method'] === 'bkash') {
        session([
            'bkash_order_data' => [
                'user_id' => auth()->id(),
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'shipping' => $validated['shipping'],
                'payment_method' => 'bkash',
                'subtotal' => $finalSubtotal,
                'total' => $total,
            ],
            'bkash_cart' => $cart,
        ]);
        return redirect()->route('bkash-create-payment');
    }

    $order = Order::create([
        'user_id' => auth()->id(),
        'invoice_no' => strtoupper(uniqid()),
        'name' => $validated['name'],
        'ip_address' => $ipAddress,
        'email' => $request->email ?? '',
        'phone' => $validated['phone'],
        'address' => $validated['address'],
        'order_note' => $request->order_note ?? '',
        'shipping_charge' => $validated['shipping'],
        'payment_method' => $validated['payment_method'],
        'subtotal' => $finalSubtotal,
        'total' => $total,
        'delivery_status' => 'pending',
        'payment_status' => 'unpaid',
    ]);

    $items = [];
    foreach ($cart as $item) {
        $items[] = [
            'order_id' => $order->id,
            'product_id' => $item['product_id'],
            'product_name' => $item['name'],
            'color' => $item['color'],
            'size' => $item['size'],
            'price' => $item['price'],
            'quantity' => $item['quantity'],
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    if (empty($items)) {
        $order->delete();
        return back()->with('error', 'No items found in your order. Please try again.');
    }

    \DB::table('order_items')->insert($items);

    session()->forget(['cart', 'coupon', 'checkout_data']);

    $email = auth()->check() ? auth()->user()->email : ($request->email ?? null);
    if ($email) {
        try {
            Mail::to($email)->queue(new OrderInvoiceMail($order)); // use queue for better performance
        } catch (\Exception $e) {
            // optionally log error
        }
    }

    session()->flash('fb_initiate_checkout', true);
    session()->flash('fb_checkout_data', [
        'value' => $finalSubtotal,
        'currency' => 'BDT',
        'product_ids' => collect($cart)->pluck('product_id')->toArray(),
    ]);

    return redirect()->route('checkout.success', $order->id)
        ->with('success', 'Order placed successfully!');
}


    public function success(Order $order)
    {
        return view('checkout.success', compact('order'));
    }

    public function saveSession(Request $request)
    {
        // Save billing info
        session([
            'checkout_data' => [
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'order_note' => $request->order_note,
            ]
        ]);
    
        // Optionally save current product being bought (if applicable)
        if ($request->product_id) {
            $products = session('checkout_products', []);
            $products[] = [
                'product_id' => $request->product_id,
                'color_id' => $request->color_id,
                'size_id' => $request->size_id,
                'quantity' => $request->quantity,
            ];
            session(['checkout_products' => $products]);
        }
    
        return response()->json(['success' => true]);
    }

    public function storeBuyNowProduct(Request $request)
{
    $products = session('checkout_products', []);

    $products[] = [
        'product_id' => $request->product_id,
        'color_id' => $request->color_id,
        'size_id' => $request->size_id,
        'quantity' => $request->quantity,
    ];

    session(['checkout_products' => $products]);

    return response()->json(['success' => true]);
}


}
