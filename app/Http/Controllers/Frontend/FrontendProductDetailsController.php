<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Review;
use Illuminate\Http\Request;

class FrontendProductDetailsController extends Controller
{
    public function productDetails($slug)
    {
        $product = Product::where('slug', $slug)
            ->where('status', true)
            ->with([
                'category',
                'subcategory',
                'productImage',
                'gallery_image',
                'productVariants.color',
                'productVariants.size'
            ])
            ->first();

        if (!$product) {
            abort(404, 'এই স্লাগের কোনো প্রোডাক্ট পাওয়া যায়নি।');
        }

        $colors = $product->productVariants->pluck('color')->unique('id')->filter();
        $sizes = $product->productVariants->pluck('size')->unique('id')->filter();

        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('status', true)
            ->latest()
            ->take(12)
            ->get();

        $reviews = Review::with('user')
            ->where('product_id', $product->id)
            ->latest('created_at')
            ->get();

        $totalReviews = $reviews->count();
        $averageRating = $totalReviews > 0 ? round($reviews->avg('rating'), 1) : 0;

        // Count each star rating
        $ratingCounts = [
            5 => $reviews->where('rating', 5)->count(),
            4 => $reviews->where('rating', 4)->count(),
            3 => $reviews->where('rating', 3)->count(),
            2 => $reviews->where('rating', 2)->count(),
            1 => $reviews->where('rating', 1)->count(),
        ];

        $relatedProductIds = $relatedProducts->pluck('id')->where('status', true)->toArray();

        $youMayAlsoLikeProducts = Product::with('productImages')
            ->where('id', '!=', $product->id)
            ->where('status', true)
            ->whereNotIn('id', $relatedProductIds)
            ->latest()
            ->take(12)
            ->get();

        return view('frontend.product-details', [
            'product' => $product,
            'currentProduct' => $product,
            'colors' => $colors,
            'sizes' => $sizes,
            'relatedProducts' => $relatedProducts,
            'reviews' => $reviews,
            'totalReviews' => $totalReviews,
            'averageRating' => $averageRating,
            'ratingCounts' => $ratingCounts,
            'youMayAlsoLikeProducts' => $youMayAlsoLikeProducts,
        ]);
    }

    public function getVariantInfo(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'color_id' => 'required|exists:colors,id',
            'size_id' => 'required|exists:sizes,id',
        ]);

        $variant = ProductVariant::where('product_id', $request->product_id)
            ->where('color_id', $request->color_id)
            ->where('size_id', $request->size_id)
            ->first();

        if ($variant && $variant->stock > 0) {
            return response()->json([
                'success' => true,
                'data' => [
                    'stock' => $variant->stock,
                    'price' => $variant->price ?? $variant->product->price,
                    'selling_price' => $variant->selling_price ?? $variant->product->selling_price,
                ],
            ]);
        } else {
            return response()->json(['success' => false]);
        }
    }
}
