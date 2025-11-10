<?php

namespace App\Http\Controllers\Backend;

use App\Models\Product;
use App\Models\BestSelling;
use App\Models\NewArrival;  // <-- You'll need this model, create if missing
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class FeaturedProductController extends Controller
{
    // Best Selling Methods
    public function indexBest()
    {
        $products = Product::where('status', true)->with(['productImage', 'productVariants'])->get();
        $bestSellingIds = BestSelling::pluck('product_id')->toArray();
        return view("backend.featured-products.best-selling", compact("products", 'bestSellingIds'));
    }

    public function storeBestSelling(Request $request)
    {
        BestSelling::truncate(); // Clear previous records (optional)

        if ($request->has('products')) {
            foreach ($request->products as $productId) {
                BestSelling::create(['product_id' => $productId]);
            }
        }

        return back()->with('success', 'Best Selling Products updated successfully!');
    }

    public function toggleCategoryVisibility(Request $request)
    {
        $isVisible = $request->has('category_visibility');

        DB::table('site_options')->updateOrInsert(
            ['option_key' => 'category_visibility'],
            ['option_value' => $isVisible ? 1 : 0]
        );

        return back()->with('success', 'Category visibility updated.');
    }


    // New Arrivals Methods
    public function indexNewArrivals()
    {
        $products = Product::where('status', true)->with(['productImage', 'productVariants'])->get();
        $newArrivalIds = NewArrival::pluck('product_id')->toArray();
        return view("backend.featured-products.new-arrival", compact("products", 'newArrivalIds'));
    }

    public function storeNewArrivals(Request $request)
    {
        NewArrival::truncate(); // Clear previous records (optional)

        if ($request->has('products')) {
            foreach ($request->products as $productId) {
                NewArrival::create(['product_id' => $productId]);
            }
        }

        return back()->with('success', 'New Arrival Products updated successfully!');
    }

    public function toggleNewArrivalsVisibility(Request $request)
    {
        $isVisible = $request->has('new_arrivals_visibility');
    
        DB::table('site_options')->updateOrInsert(
            ['option_key' => 'new_arrivals_visibility'],
            ['option_value' => $isVisible ? 1 : 0]
        );
    
        return back()->with('success', 'New Arrivals visibility updated.');
    }
    
}
