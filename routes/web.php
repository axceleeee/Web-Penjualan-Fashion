<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderListController;
use App\Http\Controllers\ShopDetailController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\CustomerReviewController;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');

Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/shop-detail/{id}', [ShopDetailController::class, 'index'])->name('shop-detail');

Route::get('/cek-kolom', function () {
    // return \DB::getSchemaBuilder()->getColumnListing('transactions');
});

Route::get('/success', [CheckoutController::class, 'success'])->name('success');
// Route::post('/midtrans/callback', [PaymentController::class, 'callback']);
Route::get('/snap-token', [CheckoutController::class, 'getSnapToken']);
Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
Route::get('/snap-token', [CheckoutController::class, 'getSnapToken'])->middleware('auth');
Route::get('/about', [PageController::class, 'about'])->name('about');


     




// Route::get('/home', function () {
//     return view('pages.home');
// })->middleware(['auth', 'verified'])->name('home');

Route::group(['middleware' => ['auth']], function () {
    // Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
    Route::post('/checkout/store', [CheckoutController::class, 'store'])->name('checkout.store');
    // Route::post('/checkout-selected', [CheckoutController::class, 'selected'])->name('checkout.selected');

    
    Route::post('/add-to-cart/{id}', [ShopDetailController::class, 'add'])->name('add-to-cart');
    // Route::get('/cart', [CartController::class, 'index'])->name('cart');
    // Route::delete('/cart/{id}', [CartController::class, 'delete'])->name('cart-delete');
    Route::patch('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::get('/checkout/success', [CheckoutController::class, 'success'])->name('checkout.success');
    Route::get('/snap-token', [CheckoutController::class, 'getSnapToken'])->name('snap.token');

    // Route::post('/checkout-selected', [CheckoutController::class, 'selected'])->name('checkout.selected');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    
    
    Route::post('/review/store', [CustomerReviewController::class, 'store'])->name('review.store');
    Route::post('/review/update/{id}', [CustomerReviewController::class, 'update'])->name('review.update');

});

Route::group(['middleware' => ['auth', 'admin']], function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/sales-chart', [DashboardController::class, 'salesChart'])->name('dashboard.sales-chart');
    // Route::get('/dashboard/category-sales-chart', [DashboardController::class, 'categoryChart']);
    Route::get('/dashboard/category-sales-chart', [DashboardController::class, 'categorySalesChart']);
    Route::get('/dashboard/products-by-category', [DashboardController::class, 'productsByCategory']);

    Route::get('/category', [CategoryController::class, 'index'])->name('category');
    Route::get('/category/create', [CategoryController::class, 'create'])->name('category.create');
    Route::post('/category/store', [CategoryController::class, 'store'])->name('category.store');
    Route::get('/category/{id}', [CategoryController::class, 'edit'])->name('category.edit');
    Route::post('/category/update/{id}', [CategoryController::class, 'update'])->name('category.update');
    Route::delete('/category/{id}', [CategoryController::class, 'destroy'])->name('category.destroy');

    Route::get('/product', [ProductController::class, 'index'])->name('product');
    Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');
    Route::get('/product/{id}', [ProductController::class, 'edit'])->name('product.edit');
    Route::post('/product/update/{id}', [ProductController::class, 'update'])->name('product.update');
    Route::delete('/product/{id}', [ProductController::class, 'destroy'])->name('product.destroy');
    
    Route::get('/transaction', [TransactionController::class, 'index'])->name('transaction');
    Route::get('/transaction/{id}', [TransactionController::class, 'edit'])->name('transaction.edit');
    Route::post('/transaction/update/{id}', [TransactionController::class, 'update'])->name('transaction.update');

    Route::get('/reviews', [CustomerReviewController::class, 'index'])->name('reviews');
    // Route::get('/reviews/{id}', [CustomerReviewController::class, 'edit'])->name('reviews.edit');
    Route::get('/reviews/{id}', [CustomerReviewController::class, 'show'])->name('reviews.show');



});

    Route::get('/shop', [ProductController::class, 'shop'])->name('shop');

// Route::middleware(['auth', 'blockadmin'])->group(function () {
//     Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
//     Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
//     Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
// });
Route::middleware(['auth', 'blockadmin'])->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
    Route::delete('/cart/{id}', [CartController::class, 'delete'])->name('cart.delete');
    Route::patch('/cart/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
     Route::post('/checkout-selected', [CheckoutController::class, 'selected'])->name('checkout.selected');
     Route::get('/order-list', [OrderListController::class, 'index'])->name('order');
    Route::get('/order-list-detail/{transactions_id}', [OrderListController::class, 'show'])->name('order.detail');
});



require __DIR__ . '/auth.php';
