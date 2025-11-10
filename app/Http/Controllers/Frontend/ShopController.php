<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Size;
use App\Models\Color;
use App\Models\Product;
use App\Models\Category;
use App\Models\Subcategory;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ProductVariant;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('status', '=', true)->select(['id', 'name', 'slug'])->get();
        $products = Product::where('status', '=', true)->select('id', 'name', 'slug', 'price', 'selling_price');
        $colors = Color::where('status', '=', true)->get();
        $sizes = Size::where('status', '=', true)->get();

        $query = Product::query()->where('status', true);

        if ($request->has('search')) {
            $searchTerm = $request->search;
            $query->where('name', 'like', '%' . $searchTerm . '%');
        }

        $products = $query->latest()->paginate(12);

        return view('frontend.shop', compact('products', 'categories', 'colors', 'sizes'))->render();
    }
    //*Browse Category
    public function browseCategory($slug)
    {
        $selectedCategory = null;
        $selectedSubcategory = null;

        $category = Category::where('status', true)->where('slug', $slug)->first();




        if ($category) {
            $products = Product::with(['productImage', 'productVariants'])
                ->where('category_id', $category->id)
                ->where('status', true)
                ->latest()
                ->paginate(12);
            $selectedCategory = $category->id;
        } else {
            $subcategory = Subcategory::where('status', true)->where('slug', $slug)->first();

            if ($subcategory) {
                $products = Product::with(['productImage', 'productVariants'])
                    ->where('subcategory_id', $subcategory->id)
                    ->where('status', true)
                    ->latest()
                    ->paginate(12);
                $selectedSubcategory = $subcategory->id;
            } else {
                abort(404, 'এই স্লাগের কোনো ক্যাটাগরি বা সাবক্যাটাগরি পাওয়া যায়নি।');
            }
        }

        $colors = Color::where('status', true)->get();
        $sizes = Size::where('status', true)->get();
        $categories = Category::where('status', true)->get();

        return view('frontend.shop', compact(
            'products',
            'colors',
            'sizes',
            'categories',
            'selectedCategory',
            'selectedSubcategory'
        ));
    }



    // Filter product
    public function filterProduct(Request $request)
    {
        $selectedCategoryId = $request->input('selected_category');
        $selectedSubcategoryId = $request->input('selected_subcategory');
        $products = Product::query()->where('status', true);

        // Filter by category/subcategory

        if ($selectedCategoryId) {
            $products->where('category_id', $selectedCategoryId);
        }
        if ($selectedSubcategoryId) {
            $products->where('subcategory_id', $selectedSubcategoryId);
        }


        // Filter by color
        if (!empty($request->color)) {
            $products->whereHas('variants', function ($q) use ($request) {
                $q->whereIn('color_id', $request->color);
            });
        }

        // Filter by size
        if (!empty($request->size)) {
            $products->whereHas('variants', function ($q) use ($request) {
                $q->whereIn('size_id', $request->size);
            });
        }

        //Category
        if (!empty($request->category)) {
            $products->whereIn('category_id', $request->category);
        }

        // Filter by price range
        if (!empty($request->price_range)) {
            $products->where(function ($q) use ($request) {
                foreach ($request->price_range as $range) {
                    [$min, $max] = explode('-', $range);
                    $q->orWhereBetween('selling_price', [(int)$min, (int)$max]);
                }
            });
        }

        if ($request->has('sort_by')) {
            switch ($request->sort_by) {
                case 'latest':
                    $products->orderBy('created_at', 'desc');
                    break;
                case 'price_low_high':
                    $products->orderBy('selling_price', 'asc');
                    break;
                case 'price_high_low':
                    $products->orderBy('selling_price', 'desc');
                    break;
                default:
                    $products->orderBy('id', 'desc'); // Default sorting
            }
        }

        $products = $products->with(['productImage', 'productVariants'])->paginate(12);
        return view('partials.product-list', compact('products'))->render();
    }


    //SortIng
    public function sortProduct(Request $request)
    {
        $selectedCategoryId = $request->input('selectedCategory');
        $selectedSubcategoryId = $request->input('selectedSubcategory');
        $sortBy = $request->input('sort_by');
        $query = Product::query()->where('status', true);
        if (!empty($selectedCategoryId)) {
            $query->where('category_id', $selectedCategoryId);
        }
        if (!empty($selectedSubcategoryId)) {
            $query->where('subcategory_id', $selectedSubcategoryId);
        }

        switch ($sortBy) {
            case 'latest':
                $query->orderBy('created_at', 'desc');
                break;
            case 'price_low_high':
                $query->orderBy('selling_price', 'asc');
                break;
            case 'price_high_low':
                $query->orderBy('selling_price', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        $products = $query->get();

        return view('partials.product-list', compact('products'))->render();
    }
    
    
}
