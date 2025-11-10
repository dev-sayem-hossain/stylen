<?php

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\Auth\FacebookController;
use App\Http\Controllers\Backend\VideoController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\ShopController;
use App\Http\Controllers\Backend\BannerController;
use App\Http\Controllers\Backend\BrowseController;
use App\Http\Controllers\Backend\CouponController;
use App\Http\Controllers\Backend\MessageController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\SectionContaoller;
use App\Http\Controllers\Backend\SettingController;
use App\Http\Controllers\Frontend\ReviewController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\Frontend\WishlistController;
use App\Http\Controllers\Backend\AddSectionController;
use App\Http\Controllers\Backend\BrandImageController;
use App\Http\Controllers\Frontend\NewsletterController;
use App\Http\Controllers\BkashTokenizePaymentController;
use App\Http\Controllers\Frontend\FrontendHomeController;
use App\Http\Controllers\Backend\attribute\SizeController;
use App\Http\Controllers\Backend\PaymentSettingController;
use App\Http\Controllers\Frontend\PrivacyPolicyController;
use App\Http\Controllers\Backend\attribute\ColorController;
use App\Http\Controllers\Backend\FeaturedProductController;
use App\Http\Controllers\Backend\category\CategoryController;
use App\Http\Controllers\Backend\category\SubCategoryController;
use App\Http\Controllers\Frontend\FrontendProductDetailsController;

Auth::routes();


Route::middleware(['auth', 'isCustomer'])->group(function () {
    Route::get('/backend/dashboard', [HomeController::class, 'index'])->name('home');
});

Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::get('/accounts', [CustomerDashboardController::class, 'index'])->name('dashbaord');
    Route::post('accounts/update/user/{id}', [CustomerDashboardController::class, 'update'])->name('update.customer.accounts');
});


Route::middleware(['auth', 'isCustomer'])->group(function () {
    Route::prefix('backend/dashboard/customer')->name('backend.customer.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->middleware(['permission:view customers'])->name('index');
        Route::get('/admin-users', [UserController::class, 'adminIndex'])->middleware(['permission:view users'])->name('admin.index');
        Route::get('/roles', [UserController::class, 'roleIndex'])->middleware('permission:view roles')->name('role.index');
        Route::get('create', [UserController::class, 'createIndex'])->middleware(['permission:create users'])->name('create');
        Route::get('update/{id}', [UserController::class, 'edit'])->middleware(['permission:edit customers'])->name('edit');
        Route::post('create-or-update/{id?}', [UserController::class, 'createOrUpdate'])->name('create-update');
        Route::get('/delete/{id}', [UserController::class, 'delete'])->name('delete');
        Route::get('/add-role', [RoleController::class, 'index'])->middleware(['permission:create roles'])->name('role');
        Route::post('/store-role', [RoleController::class, 'store'])->name('store.role');
        Route::get('role-delete/{id}', [RoleController::class, 'delete'])->middleware(['permission:delete roles'])->name('delete.role');
        Route::get('role-edit/{id}', [RoleController::class, 'editRole'])->middleware(['permission:edit roles'])->name('edit.role');
        Route::post('update-role/{id}', [RoleController::class, 'updateRole'])->name('update.role');
    });
    Route::get('update-permission/{id}', [RoleController::class, 'updatePermission'])->middleware(['permission:assign roles'])->name('update.permission');
    Route::post('/permissions/update/{role}', [RoleController::class, 'update'])->name('store.permission');
});
Route::middleware(['auth', 'isCustomer'])->group(function () {
    // Route::prefix('backend/dashboard/customer')->name('backend.customer.')->group(function () {});
    //* Category Routes
    Route::prefix('backend/dashboard/category')->middleware(['permission:manage categories'])->controller(CategoryController::class)->name('backend.category.')->group(function () {
        Route::get('/{id?}',  'index')->name('index');
        Route::post('/storeAndUpdate/{id?}',  'storeAndUpdate')->name('storeAndUpdate');
    });

    //* Sub Category Routes
    Route::prefix('backend/dashboard/subcategory')->middleware(['permission:manage categories'])->controller(SubCategoryController::class)->name('backend.subcategory.')->group(function () {
        Route::get('/{id?}',  'index')->name('index');
        Route::post('/storeAndUpdate/{id?}',  'storeAndUpdate')->name('storeAndUpdate');
    });

    //* Size Routes
    Route::prefix('backend/dashboard/size')->middleware(['permission:manage product attributes'])->controller(SizeController::class)->name('backend.size.')->group(function () {
        Route::get('/{id?}', 'index')->name('index');
        Route::post('/storeAndUpdate/{id?}', 'storeAndUpdate')->name('storeAndUpdate');
        Route::get('/delete/{id}', 'destroy')->name('delete');
    });

    //* Color Routes
    Route::prefix('backend/dashboard/color')->middleware(['permission:manage product attributes'])->controller(colorController::class)->name('backend.color.')->group(function () {
        Route::get('/{id?}', 'index')->name('index');
        Route::post('/storeAndUpdate/{id?}', 'storeAndUpdate')->name('storeAndUpdate');
        Route::get('/delete/{id}', 'destroy')->name('delete');
    });


    //* product
    Route::prefix('backend/dashboard/products')->controller(ProductController::class)->name('backend.product.')->group(function () {
        Route::get('/',  'index')->middleware(['permission:view products'])->name('index');
        Route::get('add-product',  'addProduct')->middleware(['permission:create products'])->name('addProduct');
        Route::post('store',  'store')->name('store');
        Route::get('get-subcategories/{category_id}',  'getSubcategories')->name('getSubcategories');
        Route::get('check-product-slug',  'checkSlug')->name('slug.check');
        Route::get('generate-unique-slug',  'generateUniqueSlug')->name('slug.generateUnique');
        Route::patch('/status-toggle/{id}',  'toggleStatus')->name('toggleStatus');
        Route::get('{id}/show',  'show')->middleware(['permission:view products'])->name('show');
        Route::get('{id}/edit',  'edit')->middleware(['permission:edit products'])->name('edit');
        // Add this for the update action
        Route::patch('{id}/update',  'update')->name('update');
    });

    //* Browse Category
    Route::prefix('backend/dashboard/browse-category')->middleware(['permission:manage banners'])->controller(BrowseController::class)->name('backend.browse.category.')->group(function () {
        Route::get('/{id?}', 'index')->name('browse.category');
        Route::post('/storeAndUpdate/{id?}', 'storeAndUpdate')->name('storeAndUpdate');
        Route::get('edit/{id?}', 'index')->name('edit');
        Route::get('delete/{id?}', 'delete')->name('delete');
    });

    //* Settings 
    Route::prefix('backend/dashboard/setting')->controller(SettingController::class)->name('backend.setting.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/storeAnUpdate/{id?}', 'storeAnUpdate')->name('storeAnUpdate');
    });

    //* Email Subscribers
    Route::prefix('backend/dashboard/subscribers')->middleware('permission:view contact messages')->controller(NewsletterController::class)->name('backend.subscribers.')->group(function () {
        Route::get('/', 'index')->name('index');
    });

    //* Message Routes
    Route::prefix('backend/dashboard/message')->controller(MessageController::class)->name('backend.message.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/store', 'storeOrUpdate')->name('store');
    });

    //* Reviews Route
    Route::prefix('backend/dashboard/review')->controller(ReviewController::class)->name('backend.review.')->group(function () {
        Route::get('/', 'index')->middleware(['permission:view reviews'])->name('index');
        Route::post('/store', 'storeOrUpdate')->name('store');
        Route::get('/delete{id}', 'delete')->name('delete');
    });
    //*Videos Routes
    Route::prefix('backend/dashboard/videos')->middleware('permission:manage homepage')->controller(VideoController::class)->name('backend.videos.')->group(function () {
        Route::get('/{id?}', 'index')->name('index');
        Route::post('/store/{id?}', 'storeOrUpdate')->name('store');
        Route::get('/delete/{id}', 'delete')->middleware('permission:delete reviews')->name('delete');
    });

    //*Branding Image 
    Route::prefix('backend/dashboard/gallary')->middleware('permission:manage banners')->controller(BrandImageController::class)->name('backend.brand.image.')->group(function () {
        Route::get('/{id?}', 'index')->name('index');
        Route::post('/store', 'storeOrUpdate')->name('store');
        Route::get('/delete/{id}', 'delete')->name('delete');
    });

    //* Add Section Wiht Image Rputes
    Route::prefix('backend/dashboard/section')->controller(AddSectionController::class)->name('backend.section.')->group(function () {
        Route::get('/{id?}', 'index')->name('index');
        Route::post('/store/{id?}', 'storeOrUpdate')->name('store');
        Route::get('/delete/{id}', 'delete')->name('delete');
    });

    //*Add Section Routes
    Route::prefix('backend/dashboard/add-section')->controller(SectionController::class)->name('backend.add-section.')->group(function () {
        Route::get('/{id?}', 'index')->name('index');
        Route::post('/store/{id?}', 'storeOrUpdate')->name('store');
        Route::get('/delete/{id}', 'delete')->name('delete');
    });
});
    //*View All Section Products Route
    Route::prefix('backend/dashboard/section-products')->controller(SectionContaoller::class)->name('backend.section-products.')->group(function () {
        Route::get('/section/{id}/products', 'index')->name('index');
    });


//*View All Section Products Route
Route::prefix('backend/dashboard/section-products')->controller(SectionContaoller::class)->name('backend.section-products.')->group(function () {
    Route::get('/section/{id}/products', 'index')->name('index');
});

Route::get('/', [FrontendHomeController::class, 'index'])->name('index');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/category/{slug}', [FrontendHomeController::class, 'productByCategory'])->name('productByCategory');
Route::get('/product/{slug}', [FrontendProductDetailsController::class, 'productDetails'])->name('product.details');




//*cart route 
Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart/items', [CartController::class, 'getCartItems'])->name('cart.items');
Route::post('/cart/remove', [CartController::class, 'remove'])->name('cart.remove');
// Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.page');
// Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])->name('checkout.placeOrder');
Route::match(['get', 'post'], '/checkout', [CheckoutController::class, 'index'])->name('checkout.page');
Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])->name('checkout.placeOrder');
Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/invoice/download/{order}', [OrderController::class, 'downloadInvoice'])->name('invoice.download');
Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
Route::get('/checkout/fail', function () {
    return view('checkout.fail');
})->name('checkout.fail');
Route::post('/checkout/save-session', [CheckoutController::class, 'saveSession'])->name('checkout.saveSession');
Route::post('/checkout/store-buy-now', [CheckoutController::class, 'storeBuyNowProduct'])->name('checkout.storeBuyNowProduct');





//*Order Route Backend
Route::prefix('backend/dashboard/orders')->name('admin.orders.')->middleware(['auth', 'isCustomer'])->group(function () {
    Route::get('/', [OrderController::class, 'index'])->middleware(['permission:view orders'])->name('index');
    Route::get('/pending', [OrderController::class, 'pending'])->name('pending');
    Route::get('/admin/orders/processing', [OrderController::class, 'processing'])->name('processing');
    Route::get('/orders/completed', [OrderController::class, 'completed'])->name('completed');
    Route::get('/{order}', [OrderController::class, 'view'])->name('show');
    Route::get('/{order}/invoice', [OrderController::class, 'downloadInvoice'])->name('invoice');
    Route::post('/send-to-courier', [OrderController::class, 'sendToCourier'])->name('sendToCourier');
    Route::post('/admin/orders/update-delivery-status', [OrderController::class, 'updateDeliveryStatus'])->name('updateDeliveryStatus');
    Route::get('admin/dashboard/orders/edit/{id}', [OrderController::class, 'edit'])->middleware('permission:edit orders')->name('edit');
    Route::put('/admin/orders/{id}', [OrderController::class, 'update'])->name('update');
    Route::delete('/admin/orders/{order}', [OrderController::class, 'destroy'])
    ->name('destroy')
    ->middleware('can:delete orders');

});



//*product details page
Route::post('/get-available-stock', [FrontendProductDetailsController::class, 'getAvailableStock'])->name('get.available.stock');
Route::post('/reviews/store', [ReviewController::class, 'store'])->middleware('auth')->name('reviews.store');
Route::post('/buy-now', [CartController::class, 'buyNowTemp'])->name('buy.now.temp');
Route::post('/product/variant-info', [FrontendProductDetailsController::class, 'getVariantInfo'])->name('product.variant.info');


//* Banner Routes
Route::middleware(['auth', 'isCustomer'])->controller(BannerController::class)->name('backend.banners.')->prefix('/backend/dashboard/banners')->group(function () {
    Route::get('/{id?}', 'index')->middleware(['permission:manage sliders'])->name('index');
    Route::post('/store-or-update/{id?}', 'store')->middleware(['permission:manage sliders'])->name('store');
    Route::get('/delete/{id}', 'delete')->middleware(['permission:manage sliders'])->name('delete');
    Route::get('/edit/{id?}', 'index')->middleware(['permission:manage sliders'])->name('edit');
});

//*New Arrivals
Route::middleware(['auth', 'isCustomer'])
    ->controller(FeaturedProductController::class)
    ->prefix('/backend/dashboard/products/featured-product/')
    ->name('backend.featured.product.')
    ->group(function () {

        // Best Selling Routes
        Route::get('/best-selling', 'indexBest')->middleware('permission:manage homepage')->name('index.best');
        Route::post('/best-selling/toggle-category-visibility', 'toggleCategoryVisibility')->middleware('permission:manage homepage')->name('toggle.categories.visibility');
        Route::post('/best-selling/store', 'storeBestSelling')->middleware('permission:manage homepage')->name('best-selling.store');

        // New Arrivals Routes
        Route::get('/new-arrivals', 'indexNewArrivals')->middleware('permission:manage homepage')->name('index.newarrivals');
        Route::post('/new-arrivals/toggle-category-visibility', 'toggleNewArrivalsVisibility')->middleware('permission:manage homepage')->name('toggle.newarrivals.visibility');
        Route::post('/new-arrivals/store', 'storeNewArrivals')->middleware('permission:manage homepage')->name('new-arrivals.store');
    });


Route::post('/backend/best-selling/store', [FeaturedProductController::class, 'storeBestSelling'])->name('backend.best-selling.store');

//*Google Login
Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

//*Facebook Login
Route::get('auth/facebook', [FacebookController::class, 'redirectToFacebook'])->name('facebook.login');
Route::get('auth/facebook/callback', [FacebookController::class, 'handleFacebookCallback']);


//*Wish List 
Route::middleware('auth')->controller(WishlistController::class)->group(function () {
    Route::post('/wishlist/ajax/add', 'ajaxAdd')->name('wishlist.ajax.add');
    Route::delete('/wishlist/ajax/{id}',  'ajaxDelete')->name('wishlist.ajax.delete');
    Route::get('/wishlist/ajax/list', 'ajaxWishlist')->name('wishlist.ajax.list');
    Route::post('/cart/ajax/add', 'ajaxAdd')->name('cart.ajax.add');
});


//*Bkash

// Payment Routes for bKash
Route::get('/bkash/payment', [BkashTokenizePaymentController::class, 'index']);
Route::get('/bkash/create-payment', [BkashTokenizePaymentController::class, 'createPayment'])->name('bkash-create-payment');
Route::get('/bkash/callback', [BkashTokenizePaymentController::class, 'callBack'])->name('bkash-callBack');

//search payment
Route::get('/bkash/search/{trxID}', [BkashTokenizePaymentController::class, 'searchTnx'])->name('bkash-serach');

//refund payment routes
Route::get('/bkash/refund', [BkashTokenizePaymentController::class, 'refund'])->name('bkash-refund');
Route::get('/bkash/refund/status', [BkashTokenizePaymentController::class, 'refundStatus'])->name('bkash-refund-status');

// Shop page filter routes
Route::get('/shop/{categorySlug?}', [ShopController::class, 'shopPage'])->name('shop.page');
Route::get('/products/filter', [ShopController::class, 'filterProduct'])->name('product.filter');
Route::get('/products/sort', [ShopController::class, 'sortProduct'])->name('product.sort');

//Search Product
Route::get('/search-redirect', [ProductController::class, 'searchRedirect'])->name('search.redirect');
Route::get('/search-suggestions', [ProductController::class, 'searchSuggestions'])->name('search.suggestions');



Route::post('/newsletter', [NewsletterController::class, 'addEmail'])->name('newsletter');


//*payment setting
Route::middleware(['auth', 'isCustomer', 'permission:manage payment settings'])->group(function () {
    Route::get('/backend/dashboard/payment/payment-settings', [PaymentSettingController::class, 'edit'])->name('payment.settings.edit');
    Route::post('/backend/dashboard/payment/payment-settings', [PaymentSettingController::class, 'update'])->name('payment.settings.update');
});

Route::post('/payment-settings/ajax-update', [PaymentSettingController::class, 'ajaxUpdate'])->name('payment.settings.ajaxUpdate');



Route::middleware(['auth', 'isCustomer', 'permission:manage payment settings'])->prefix('/backend/dashboard/payment/payment-settings')->name('payment.settings.')->group(function () {
    Route::get('/', [PaymentSettingController::class, 'index'])->name('index');
    Route::post('/store', [PaymentSettingController::class, 'storeOrUpdate'])->name('store');
    Route::post('/toggle-delivery-status', [PaymentSettingController::class, 'toggleDeliveryStatus'])->name('toggleDeliveryStatus');
});

//*Coupon Route
Route::prefix('backend/dashboard/coupons')->name('backend.coupons.')->middleware('auth')->group(function () {
    Route::get('/', [CouponController::class, 'index'])->middleware('permission:view coupons')->name('index');
    Route::post('/', [CouponController::class, 'store'])->middleware(['permission:create coupons'])->name('store');
    Route::post('toggle/{id}', [CouponController::class, 'toggle'])->middleware(['permission:edit coupons'])->name(name: 'toggle');
    Route::get('/active-cupons', [CouponController::class, 'indexActive'])->middleware('permission:view coupons')->name('indexActive');
    Route::get('/expire-cupons', [CouponController::class, 'indexExpire'])->middleware('permission:view coupons')->name('indexExpire');
    Route::get('/delete/{id}', [CouponController::class, 'destroy'])->middleware(['permission:delete coupons'])->name('delete');
});
Route::post('/apply-coupon', [CouponController::class, 'apply'])->name('apply.coupon');



Route::controller(PrivacyPolicyController::class)->group(function () {
    Route::get('/privacy-policy',  'privacyPolicy')->name('privacyPolicy');
    Route::get('/return-and-exchange-policy',  'returnAndExchangePolicy')->name('returnAndExchangePolicy');
    Route::get('/terms-and-conditions',  'termsAndConditions')->name('termsAndConditions');
    Route::get('/shipping-information',  'shippingInformation')->name('shippingInformation');
    Route::get('/faqs',  'faqs')->name('faqs');
    Route::get('/about',  'about')->name('about');
});
