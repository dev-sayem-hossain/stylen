<?php

namespace App\Providers;

use App\Models\Setting;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\wishlist;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        view()->composer(['layouts.commonlayout', 'frontend.contact'], function (View $view) {

            $editSetting = Setting::first();
    
            $wishlists = auth()->check()
                ? Wishlist::with('product.productImage') 
                    ->where('user_id', auth()->id())
                    ->get()
                : collect(); // empty collection for guests
    
            // Eager load subcategories with condition
            $categories = Category::with(['subcategories' => function ($query) {
                $query->where('status', true);
            }])->where('status', true)->limit(7)->get();
    
            $view->with([
                'editSetting'   => $editSetting,
                'wishlists'     => $wishlists,
                'wishlistCount' => $wishlists->count(),
                'categories'    => $categories,
            ]);
        });
    }
    
}
