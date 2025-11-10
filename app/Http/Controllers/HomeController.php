<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\User;
use App\Models\Product;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // অন্যান্য ডেটা...
        $totalCustomers = User::count();
        $totalProfit = Order::where('delivery_status', 'delivered')->sum('subtotal');
        $totalOrders = Order::count();
        $lastWeekCustomers = User::whereBetween('created_at', [now()->subDays(14), now()->subDays(7)])->count();
        $currentWeekCustomers = User::where('created_at', '>=', now()->subDays(7))->count();
        $customerGrowth = $lastWeekCustomers > 0 ? round((($currentWeekCustomers - $lastWeekCustomers) / $lastWeekCustomers) * 100, 2) : 0;
        $activeUsers = User::where('last_login_at', '>=', now()->subDays(7))->count();
        $activeProduct = Product::where('status', 1)->count();
        $inActiveProduct = Product::where('status', 0)->count();
        $activeCategory = Category::where('status', 1)->count();
        $inActiveCategory = Category::where('status', 0)->count();

        $days = [];
        $profitData = [];

        for ($i = 15; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $days[] = $date->format('d M'); // Example: "10 Jun"

            $profit = Order::whereDate('created_at', $date)->sum('subtotal');
            $profitData[] = $profit;
        }

        return view('backend.dashboard', compact(
            'totalCustomers',
            'totalProfit',
            'customerGrowth',
            'totalOrders',
            'activeUsers',
            'activeProduct',
            'inActiveProduct',
            'activeCategory',
            'inActiveCategory',
            'days',
            'profitData'
        ));
    }
}