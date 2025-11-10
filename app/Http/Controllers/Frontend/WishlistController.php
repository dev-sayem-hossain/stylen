<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    /**
     * AJAX: Load all wishlist items for the authenticated user.
     */
    public function ajaxWishlist(Request $request)
    {
        
        if (!auth()->check()) {
            return response()->json([
                'success' => false,
                'message' => 'Login required',
                'html'    => '',
                'count'   => 0,
            ]);
        }

        $wishlists = Wishlist::with('product.firstImage')
            ->where('user_id', auth()->id())
            ->get();
        $html = view('partials.wishlist_items', compact('wishlists'))->render();

        return response()->json([
            'success' => true,
            'html'    => $html,
            'count'   => $wishlists->count(),
        ]);
    }

    /**
     * AJAX: Add a product to the wishlist.
     */
    public function ajaxAdd(Request $request)
    {
        $userId    = auth()->id();
        $productId = $request->input('product_id');

        if (!$userId) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }

        $exists = Wishlist::where('user_id', $userId)
            ->where('product_id', $productId)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => true,
                'exists'  => true,
                'message' => 'Already in wishlist',
                'count'   => Wishlist::where('user_id', $userId)->count(),
            ]);
        }

        Wishlist::create([
            'user_id'    => $userId,
            'product_id' => $productId,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Added to wishlist',
            'count'   => Wishlist::where('user_id', $userId)->count(),
        ]);
    }

    /**
     * AJAX: Remove an item from the wishlist.
     */
    public function ajaxDelete($id)
    {
        $wishlist = Wishlist::find($id);

        if (! $wishlist || $wishlist->user_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Not found or unauthorized',
            ], 404);
        }

        $wishlist->delete();

        return response()->json([
            'success' => true,
            'count'   => Wishlist::where('user_id', auth()->id())->count(),
        ]);
    }
}
