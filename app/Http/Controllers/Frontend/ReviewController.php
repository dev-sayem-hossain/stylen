<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'rating' => 'required|integer|between:1,5',
            'review_txt' => 'required|string',
        ]);

        Review::create([
            'product_id' => $request->product_id,
            'user_id' => auth()->id(), // or null if guest
            'rating' => $request->rating,
            'review_txt' => $request->review_txt,
        ]);

        return response()->json(['success' => true]);
    }
    public function index(Request $request)
    {
        $reviews = Review::with('product.reviews', 'user.reviews', 'product.firstImage')->get();
        return view('backend.reviews.index', compact('reviews'));
    }
    function delete($id)
    {
        Review::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Review Deleted Successfully');
    }
}
