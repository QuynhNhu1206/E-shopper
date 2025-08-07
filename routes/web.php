<?php

use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\SearchController;
use App\Http\Controllers\Frontend\UserController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Frontend\BlogUserController;
use App\Http\Controllers\Frontend\CommentController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\Frontend\ProductController;
use App\Http\Controllers\HomeController as ControllersHomeController;
use App\Http\Controllers\Member\LoginUserController;
use App\Http\Controllers\Member\SignupController;
use App\Models\country;
use App\Models\User;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/dashboard',function(){
    return view('dashboard');
});
//profile
Route::get('/admin/profile',[UserAdminController::class, 'index']);
Route::post('/admin/profile',[UserAdminController::class, 'update']);
//country
Route::get('/admin/country',[CountryController::class, 'index']);
Route::get('/admin/add_country',function(){
    return view('Admin/country/add_country');
});
Route::post('/admin/add_country',[CountryController::class, 'store']);
Route::get('/admin/country/{id}',[CountryController::class, 'destroy']);
//blog
Route::get('/admin/blog',[BlogController::class, 'index']);
Route::get('/admin/add_blog',function(){
    return view('Admin/blog/add_blog');
});
Route::post('/admin/add_blog',[BlogController::class, 'store']);
Route::get('/admin/edit_blog/{id}',[BlogController::class, 'edit']);
Route::post('/admin/edit_blog/{id}',[BlogController::class, 'update']);
Route::get('/admin/blog/{id}',[BlogController::class, 'destroy']);
Auth::routes();
//FRONTEND


//Admin
Route::group([
    'middleware' => ['admin']
], function(){
    Route::get('/home',function(){
    return view('Admin/dashboard/dashboard');
});
    Route::get('/logout', function () {
    Auth::logout();
    return redirect('/login');
});

    //profile
    Route::get('/admin/profile',[UserAdminController::class, 'index']);
    Route::post('/admin/profile',[UserAdminController::class, 'update']);
    //country
    Route::get('/admin/country',[CountryController::class, 'index']);
    Route::get('/admin/add_country',function(){
        return view('Admin/country/add_country');
    });
    Route::post('/admin/add_country',[CountryController::class, 'store']);
    Route::get('/admin/country/{id}',[CountryController::class, 'destroy']);
    //blog
    Route::get('/admin/blog',[BlogController::class, 'index']);
    Route::get('/admin/add_blog',function(){
        return view('Admin/blog/add_blog');
    });
    Route::post('/admin/add_blog',[BlogController::class, 'store']);
    Route::get('/admin/edit_blog/{id}',[BlogController::class, 'edit']);
    Route::post('/admin/edit_blog/{id}',[BlogController::class, 'update']);
    Route::get('/admin/blog/{id}',[BlogController::class, 'destroy']);
});

//Frontend
//Admin
Route::group([
    'middleware' => ['member']
], function(){
    Route::get('/frontend/register',[SignupController::class, 'index']);
Route::post('/frontend/register',[SignupController::class, 'store']);

Route::get('/frontend/login', [LoginUserController::class, 'index']);
Route::post('/frontend/login', [LoginUserController::class, 'store']);

Route::get('/frontend/logout', [LoginUserController::class, 'logout']);

Route::get('/frontend/home', [ProductController::class, 'shop']);
Route::get('/frontend/product-detail/{id}', [HomeController::class, 'show']);
Route::get('/frontend/cart', function () {
    return view('frontend/cart/cart');
});

Route::get('/frontend/blog', [BlogUserController::class, 'index']);

Route::get('/frontend/blog_detail/{id}', [BlogUserController::class, 'show']);
Route::post('/blog/rate/ajax', [BlogUserController::class, 'rate']);
Route::post('/blog/cmt/ajax', [CommentController::class, 'store']);

//account
Route::get('/frontend/account/update', [UserController::class, 'index']);
Route::post('/frontend/account/update',[UserController::class, 'update']);
Route::get('/frontend/account/my-product',[ProductController::class, 'index']);
Route::get('/frontend/account/add-product',[ProductController::class, 'show']);
Route::get('/frontend/account/edit-product/{id}',[ProductController::class, 'edit']);
Route::post('/frontend/account/add-product', [ProductController::class, 'store'])->name('product.store');
Route::post('/frontend/account/edit-product/{id}', [ProductController::class, 'update'])->name('product.update');
Route::get('/frontend/account/delete-product/{id}',[ProductController::class, 'destroy']);

//home

Route::post('frontend/home/add-to-cart/ajax', [HomeController::class, 'SaveCart']);
//cart
Route::get('/frontend/cart', [CartController::class, 'index']);
Route::get('/frontend/get-count-cart', [CartController::class, 'getDataCountCard']);
Route::post('frontend/cart/update-quantity-up', [CartController::class, 'updateQuantityUp']);
Route::post('frontend/cart/update-quantity-down', [CartController::class, 'updateQuantityDown']);
Route::post('frontend/cart/update-quantity-delete', [CartController::class, 'updateQuantityDelete']);
//checkout
Route::get('/frontend/checkout', [CheckoutController::class, 'index']);
Route::post('/checkout/confirm', [CheckoutController::class, 'submit'])->name('checkout.confirm');
Route::post('/checkout/register-order', [CheckoutController::class, 'registerOrder'])->name('checkout.registerOrder');

//product
Route::get('/frontend/shop', [ProductController::class, 'shop']);

//search
Route::get('/search', [HomeController::class, 'search'])->name('search');
Route::get('/frontend/shop', [SearchController::class, 'filter'])->name('frontend.filter');
Route::get('/frontend/filter/price', [ProductController::class, 'FilterPrice'])->name('frontend.filter.price');
Route::get('/test',[MailController::class,'index']);
});

