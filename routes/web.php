<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\CompareController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\ReturnRequestController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\FooterLinkController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\AdminRoleController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\SubscriberController as AdminSubscriberController;
use App\Http\Controllers\Admin\ReturnRequestController as AdminReturnRequestController;
use App\Http\Controllers\Admin\ExpenseController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\DocumentController;

Route::middleware(['auth', 'verified'])->group(function () {

    //user dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    //user orders
    Route::get('/my-orders', [DashboardController::class, 'orders'])->name('orders.my');
    Route::get('/my-orders/{id}', [DashboardController::class, 'orderDetails'])->name('orders.details');

    //user wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/toggle/{product}', [WishlistController::class, 'toggle'])->name('wishlist.toggle');

    //user addresses
    Route::get('/addresses', [AddressController::class, 'index'])->name('addresses.index');
    Route::post('/addresses', [AddressController::class, 'store'])->name('addresses.store');
    Route::delete('/addresses/{address}', [AddressController::class, 'destroy'])->name('addresses.destroy');
    Route::patch('/addresses/{address}/default', [AddressController::class, 'setDefault'])->name('addresses.default');
});

// --- Profile (Private) ---
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// --- Shop (Public) ---
Route::get('/', [ShopController::class, 'home'])->name('home');
Route::get('/products', [ShopController::class, 'productList'])->name('products.index');
Route::get('/products/{slug}', [ShopController::class, 'productDetails'])->name('products.show');

// --- Newsletter (Public) ---
Route::post('/subscribe', [SubscriberController::class, 'store'])->name('subscribe');

// --- Return Request (Public) ---
Route::post('/orders/{order}/return-request', [ReturnRequestController::class, 'store'])->name('orders.return-request');

// --- Sitemap (Public) ---
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// --- Cart (Public) ---
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/update/{item}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{item}', [CartController::class, 'remove'])->name('cart.remove');

// --- Compare (Public) ---
Route::get('/compare', [CompareController::class, 'index'])->name('compare.index');
Route::post('/compare/add/{product}', [CompareController::class, 'add'])->name('compare.add');
Route::delete('/compare/remove/{product}', [CompareController::class, 'remove'])->name('compare.remove');

// --- Checkout & Payment (Auth required) ---
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout/place-order', [CheckoutController::class, 'placeOrder'])->name('checkout.place-order');
    Route::post('/checkout/apply-coupon', [CheckoutController::class, 'applyCoupon'])->name('checkout.apply-coupon');
    Route::get('/order/success/{order}', [CheckoutController::class, 'success'])->name('order.success');

    // --- Payment (Public - no auth, no CSRF) ---
    Route::get('/payment/initiate/{order}', [PaymentController::class, 'initiate'])->name('payment.initiate');

    // --- Reviews (Public) ---
    Route::post('/products/{product}/reviews', [ReviewController::class, 'store'])->name('reviews.store')->middleware('throttle:10,1');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');
});

// --- SSLCommerz Callbacks (Public - no auth, no CSRF) ---
Route::prefix('sslcommerz')->group(function () {
    Route::post('success', [PaymentController::class, 'success'])->name('sslcommerz.success');
    Route::post('failed', [PaymentController::class, 'failed'])->name('sslcommerz.failed');
    Route::post('cancel', [PaymentController::class, 'cancel'])->name('sslcommerz.cancel');
    Route::post('ipn', [PaymentController::class, 'ipn'])->name('sslcommerz.ipn');
});
Route::get('/payment-failed', [PaymentController::class, 'failed'])->name('payment.failed');

// --- Admin ---
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    //admin dashboard
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    //admin customers
    Route::get('customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('customers/{customer}', [CustomerController::class, 'show'])->name('customers.show');
    Route::patch('customers/{customer}/toggle-block', [CustomerController::class, 'toggleBlock'])->name('customers.toggle-block');

    //admin settings
    Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('settings', [SettingController::class, 'update'])->name('settings.update');

    //admin products
    Route::resource('products', ProductController::class);
    Route::post('products/{product}/variants', [ProductController::class, 'storeVariant'])->name('products.variants.store');
    Route::delete('variants/{variant}', [ProductController::class, 'destroyVariant'])->name('products.variants.destroy');

    //admin categories
    Route::resource('categories', CategoryController::class);

    //admin orders
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders-export', [OrderController::class, 'export'])->name('orders.export');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.update-status');
    Route::patch('orders/{order}/mark-paid', [OrderController::class, 'markAsPaid'])->name('orders.mark-paid');


    //admin tags
    Route::resource('tags', TagController::class)->only(['index', 'store', 'destroy']);

    //admin coupons
    Route::resource('coupons', CouponController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

    //admin brands
    Route::resource('brands', BrandController::class);

    //admin footer links
    Route::get('footer-links', [FooterLinkController::class, 'index'])->name('footer-links.index');
    Route::post('footer-links', [FooterLinkController::class, 'store'])->name('footer-links.store');
    Route::delete('footer-links/{footerLink}', [FooterLinkController::class, 'destroy'])->name('footer-links.destroy');

    //admin reviews
    Route::get('reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
    Route::delete('reviews/{review}', [AdminReviewController::class, 'destroy'])->name('reviews.destroy');

    //admin users roles
    Route::middleware('permission:manage_roles')->group(function () {
        Route::resource('roles', AdminRoleController::class);
    });

    Route::middleware('permission:manage_admins')->group(function () {
        Route::resource('admin-users', AdminUserController::class)->parameters(['admin-users' => 'adminUser']);
    });

    //admin sliders banners
    Route::resource('banners', BannerController::class);


    //admin subscribers
    Route::get('subscribers', [AdminSubscriberController::class, 'index'])->name('subscribers.index');
    Route::get('subscribers-export', [AdminSubscriberController::class, 'export'])->name('subscribers.export');
    Route::delete('subscribers/{subscriber}', [AdminSubscriberController::class, 'destroy'])->name('subscribers.destroy');


    //admin return requests
    Route::get('return-requests', [AdminReturnRequestController::class, 'index'])->name('return-requests.index');
    Route::get('return-requests/{returnRequest}', [AdminReturnRequestController::class, 'show'])->name('return-requests.show');
    Route::patch('return-requests/{returnRequest}', [AdminReturnRequestController::class, 'update'])->name('return-requests.update');

    //admin expenses
    Route::resource('expenses', ExpenseController::class);

    //admin reports
    Route::get('reports/profit', [ReportController::class, 'profit'])->name('reports.profit');

    //documents
    Route::get('orders/{order}/invoice', [DocumentController::class, 'invoice'])->name('orders.invoice');
    Route::get('orders/{order}/challan', [DocumentController::class, 'challan'])->name('orders.challan');
    Route::get('orders/{order}/receipt', [DocumentController::class, 'receipt'])->name('orders.receipt');
    Route::get('orders/{order}/return-slip', [DocumentController::class, 'returnSlip'])->name('orders.return-slip');
});

require __DIR__ . '/auth.php';
