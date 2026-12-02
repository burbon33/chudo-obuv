<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{AuthController, ProductController, CartController, OrderController, ProfileController};
use App\Http\Controllers\Admin\{ProductController as AdminProductController, OrderController as AdminOrderController};

Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/cart',           [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add',      [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update',   [CartController::class, 'update'])->name('cart.update');

    Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    Route::get('/checkout',       [OrderController::class, 'create'])->name('orders.create');
    Route::post('/checkout',      [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders',         [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/profile',        [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile',        [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password',[ProfileController::class, 'password'])->name('profile.password');
});

Route::middleware(['auth', 'role:admin,manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/orders',                 [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create',          [AdminOrderController::class, 'create'])->name('orders.create');
    Route::post('/orders',                [AdminOrderController::class, 'store'])->name('orders.store');
    Route::delete('/orders/{order}',      [AdminOrderController::class, 'destroy'])->name('orders.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/orders/{order}/edit', [AdminOrderController::class, 'edit'])->name('orders.edit');
    Route::put('/orders/{order}',      [AdminOrderController::class, 'update'])->name('orders.update');
    Route::resource('products', AdminProductController::class)->except(['show']);
});