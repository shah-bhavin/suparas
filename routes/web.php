<?php

//use App\Http\Controllers\Storefront\HomeController;
use App\Http\Controllers\Storefront\StorefrontPageController;
use Illuminate\Support\Facades\Route;

//Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/', [StorefrontPageController::class, 'home'])->name('home');
Route::get('/products', [StorefrontPageController::class, 'catalogue'])->name('products.index');
Route::get('/categories/{slug}', [StorefrontPageController::class, 'catalogue'])->name('categories.show');
Route::get('/search', [StorefrontPageController::class, 'catalogue'])->name('search');
Route::get('/products/{slug}', [StorefrontPageController::class, 'productDetail'])->name('products.show');
Route::view('/bulk-order', 'storefront.bulk-order', ['title' => 'Bulk Order | SUPARAS'])->name('bulk-order');
Route::redirect('/enquiry', '/bulk-order')->name('enquiry.page');
Route::view('/dealer/register', 'storefront.dealer-register', ['title' => 'Dealer Registration | SUPARAS'])->name('dealer.register');
Route::view('/checkout', 'storefront.checkout', ['title' => 'Checkout | SUPARAS'])->name('checkout');
Route::get('/account', [StorefrontPageController::class, 'accountStatus'])
    ->middleware('auth')
    ->name('account.status');