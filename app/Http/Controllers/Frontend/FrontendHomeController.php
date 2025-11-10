<?php

namespace App\Http\Controllers\Frontend;

use App\Models\{
    Size,
    Color,
    Banner,
    Message,
    Product,
    Setting,
    Category,
    BestSelling,
    Subcategory,
    BrowseCategory,
    AddSection,
    BrandImage,
    NewArrival,
    Review,
    Section,
    Video
};
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class FrontendHomeController extends Controller
{
    public function index()
    {
        $allProducts = Product::with(['productImage', 'productVariants'])
            ->where('status', true)
            ->inRandomOrder()
            ->limit(12)
            ->get();

        $allBanners = Banner::where('status', true)->get();
        $allBrowseCategories = BrowseCategory::where('status', true)->get();
        $pageditile = Setting::first();
        $messageData = Message::where('status', true)->first();

        $reviews = Review::with([
            'product:id,name',
            'product.reviews:id,product_id',
            'user:id,name',
            'user.reviews:id,user_id'
        ])->get();

        $videos = Video::where('status', true)
            ->latest()
            ->take(2)
            ->get();

        $gallaryInages = BrandImage::where('status', true)->first();

        $sections = Section::with([
            'products' => function ($q) {
                $q->with(['productImage', 'productVariants'])
                    ->where('status', true);
            }
        ])
        ->where('status', true)
        ->take(12)
        ->get();

        $addSections = AddSection::with([
            'products' => function ($q) {
                $q->with(['productImage', 'productVariants'])
                    ->where('status', true);
            }
        ])
        ->where('status', true)
        ->take(12)
        ->get();
        
        $isMobile = preg_match('/Mobile|Android|iPhone|iPad/i', request()->header('User-Agent'));


        return view('frontend.home', compact(
            'allProducts',
            'allBanners',
            'allBrowseCategories',
            'pageditile',
            'messageData',
            'reviews',
            'videos',
            'gallaryInages',
            'sections',
            'addSections',
            'isMobile'
        ));
    }

    public function productByCategory($slug)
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
}
