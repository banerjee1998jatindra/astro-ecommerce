<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WithlistController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AstrologerDashboardController;
use App\Http\Controllers\EcommerceDashboardController;
use App\Http\Controllers\StudentDashboardController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/user-store', [AuthController::class, 'user_store'])->name('user.store');

Route::post('get-state-list',[LocationController::class,'get_state_list'])->name('get-state-list');
Route::post('get-city-list',[LocationController::class,'get_city_list'])->name('get-city-list');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/consultation', [HomeController::class, 'consultation'])->name('consultation');
Route::get('/online-classes', [HomeController::class, 'onlineClasses'])->name('online.classes');
Route::get('/blog', [HomeController::class, 'blog'])->name('blog');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');

Route::get('/products', [ProductController::class, 'index'])->name('products');
Route::get('product/details/{slug?}',[ProductController::class,'show'])->name('product.details');
Route::get('categories-wise-products/{slug?}',[ProductController::class,'categoriesWiseProducts'])->name('categories.wise.products');


Route::get('cart', [CartController::class, 'cart'])->name('cart');
Route::post('cart/add-to-cart', [CartController::class, 'add_to_cart'])->name('add.to.cart');
Route::get('update/cart/quantity/{id}/{type}/{quantity}', [CartController::class, 'updateCartQuantity'])->name('update.cart.quantity');
Route::get('delete/cart/item/{id}', [CartController::class, 'deleteCartItem'])->name('delete.cart.item');

Route::get('wishlist',[WithlistController::class, 'index'])->name('wishlist');
Route::post('wishlist/add-to-wishlist', [WithlistController::class, 'add_to_wishlist'])->name('add.to.wishlist');
Route::get('delete-wishlist/{id}', [WithlistController::class, 'delete_from_wishlist'])->name('delete.from.wishlist');

Route::middleware('api.auth')->group(function () {
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    Route::post('address-save', [AuthController::class, 'addressSave'])->name('address.save');

    Route::get('checkout',[CheckoutController::class, 'index'])->name('checkout');
    Route::post('checkout/process',[CheckoutController::class, 'process_checkout'])->name('process.checkout');
    Route::post('/razorpay/callback', [CheckoutController::class, 'razorpay_callback'])->name('callback');
    Route::post('apply-coupon', [CheckoutController::class, 'apply_coupon'])->name('apply.coupon');

    Route::prefix('student-dashboard')->group(function(){
        Route::get('/',[StudentDashboardController::class,'index'])->name('student.dashboard');

    });

    Route::prefix('ecommerce')->group(function(){
        Route::get('/dashboard',[EcommerceDashboardController::class,'index'])->name('ecommerce.dashboard');
        Route::get('/orders',[EcommerceDashboardController::class,'orders'])->name('ecommerce.orders');
        Route::get('/wishlist',[EcommerceDashboardController::class,'wishlist'])->name('ecommerce.wishlist');
        Route::get('/addresses',[EcommerceDashboardController::class,'addresses'])->name('ecommerce.addresses');
        Route::get('/profile',[EcommerceDashboardController::class,'profile'])->name('ecommerce.profile');
        Route::get('/support',[EcommerceDashboardController::class,'support'])->name('ecommerce.support');

        Route::get('/track-orders/{orderNumber}', [EcommerceDashboardController::class, 'track'])->name('customer.orders.track');
        Route::get('/customer-order-cancel/{orderNumber}', [EcommerceDashboardController::class, 'customer_order_cancel'])->name('customer.order.cancel');

        Route::get('customer/order/{orderNumber}/{type}',[EcommerceDashboardController::class, 'return_refund'])->name('customer.order.return-refund');
        Route::post('customer/order/{orderNumber}/{type}',[EcommerceDashboardController::class, 'return_refund_store'])->name('customer.order.return-refund.store');
        Route::post('/submit-review', [EcommerceDashboardController::class, 'store_review'])->name('submit.review');

    });

    Route::prefix('astrologer-dashboard')->group(function(){
        Route::get('/',[AstrologerDashboardController::class,'index'])->name('astrologer.dashboard');

    });
});
