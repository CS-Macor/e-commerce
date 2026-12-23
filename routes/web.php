<?php
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\MyOrderController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

// Welcome page
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Main Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Category CRUD
Route::resource('categories', CategoryController::class)
    ->middleware(['auth', 'verified'])
    ->except(['show']);

Route::resource('products', ProductController::class)
    ->middleware(['auth', 'verified'])
    ->except(['show']);

// ProfileController
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

// CartController
Route::middleware(['auth', 'verified'])->group(function () {

    // Shopping Cart
    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart', [CartController::class, 'store'])
        ->name('cart.store');

    Route::patch('/cart/{cartItem}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])
        ->name('cart.destroy');

    // CheckoutController
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    // OrderController
    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->name('orders.show');

    // MyOrderController
    Route::get('/my-orders', [MyOrderController::class, 'index'])
        ->name('my-orders.index');

    // Admin Order Management
    Route::prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/orders', [AdminOrderController::class, 'index'])
                ->name('orders.index');

            Route::get('/orders/{order}', [AdminOrderController::class, 'show'])
                ->name('orders.show');

            Route::patch('/orders/{order}', [AdminOrderController::class, 'update'])
                ->name('orders.update');

        });
});

// Authentication
require __DIR__ . '/auth.php';
