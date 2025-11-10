<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'color_id' => 'required|exists:colors,id',
            'size_id' => 'required|exists:sizes,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $variant = ProductVariant::where('product_id', $request->product_id)
            ->where('color_id', $request->color_id)
            ->where('size_id', $request->size_id)
            ->first();

        if (!$variant) {
            return response()->json(['success' => false, 'message' => 'Selected variation not found']);
        }

        if ($variant->stock < $request->quantity) {
            return response()->json(['success' => false, 'message' => 'Not enough stock']);
        }

        $cart = session()->get('cart', []);

        $cartKey = $variant->id; // unique key per variant

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $request->quantity;
        } else {
            $cart[$cartKey] = [
                'product_id' => $variant->product_id,
                'variant_id' => $variant->id,
                'name' => $variant->product->name,
                'color' => $variant->color->name,
                'size' => $variant->size->name,
                'price' => $variant->selling_price ?? $variant->price,
                'quantity' => $request->quantity,
                'image' => $variant->color_image ?? $variant->product->productImage->featured_image,
            ];
        }

        session()->put('cart', $cart);

        return response()->json(['success' => true, 'message' => 'Product added to cart']);
    }


    // In your CartController.php (or equivalent)

    public function getCartItems()
    {
        $cart = session('cart', []);

        $items = [];
        foreach ($cart as $key => $item) {
            $items[] = array_merge($item, ['key' => $key]);
        }

        $totalPrice = collect($items)->sum(function ($i) {
            return $i['price'] * $i['quantity'];
        });

        return response()->json([
            'items' => $items,
            'itemCount' => count($items),
            'totalPrice' => $totalPrice,
        ]);
    }


    // public function remove(Request $request)
    // {
    //     // For debugging, check what is coming in request
    //     // dd($request->all());

    //     $itemKey = $request->input('id');

    //     $cart = session()->get('cart', []);

    //     if (isset($cart[$itemKey])) {
    //         unset($cart[$itemKey]);
    //         session()->put('cart', $cart);

    //         return response()->json([
    //             'success' => true,
    //             'message' => 'Item removed successfully.'
    //         ]);
    //     }

    //     return response()->json([
    //         'success' => false,
    //         'message' => 'Item not found in cart.'
    //     ], 404);
    // }


    public function remove(Request $request)
    {
        $itemKey = $request->input('id');

        // Get cart from session or empty array if not present
        $cart = session()->get('cart', []);

        if (isset($cart[$itemKey])) {
            unset($cart[$itemKey]);  // Remove item by key
            session()->put('cart', $cart);  // Update session cart

            return response()->json([
                'success' => true,
                'message' => 'Item removed successfully.'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Item not found in cart.'
        ], 404);
    }


    public function ajaxAdd(Request $request)
    {
        $productId = $request->product_id;
        $quantity = $request->quantity ?? 1;

        $product = Product::find($productId);

        if (!$product) {
            return response()->json(['success' => false, 'message' => 'Product not found']);
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] += $quantity;
        } else {
            $cart[$productId] = [
                "name" => $product->name,
                "price" => $product->selling_price,
                "quantity" => $quantity,
                "image" => $product->firstImage->featured_image ?? null,
            ];
        }

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Product added to cart',
            'count' => count($cart),
        ]);
    }
}
