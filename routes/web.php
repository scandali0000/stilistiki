<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FestController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Route;

Route::get('/', [FestController::class, 'index'])->name('index');

Route::get('/register', [AuthController::class, 'registerShow'])->name('registerShow');
Route::post('/register', [AuthController::class, 'register'])->name('register');

Route::get('/login', [AuthController::class, 'loginShow'])->name('loginShow');
Route::post('/login', [AuthController::class, 'login'])->name('login');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/catalog', [FestController::class, 'catalog'])->name('catalog');

Route::get('/festival/{fest}', [FestController::class, 'show'])->name('show');


// КОРЗИНА
Route::get('/cart', [CartController::class, 'index'])->name('cart');
Route::post('/cart/add/{fest}', [CartController::class, 'add'])->name('cart.add');
Route::post('/cart/remove/{fest}', [CartController::class, 'remove'])->name('cart.remove');


// оформление заказа
Route::post('/order', [OrderController::class,'store'])->name('order.store');


Route::get('/admin', [FestController::class, 'adminShow'])->name('admin');

Route::post('/cart/plus/{id}', [CartController::class,'plus'])->name('cart.plus');
Route::post('/cart/minus/{id}', [CartController::class,'minus'])->name('cart.minus');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [App\Http\Controllers\UserController::class, 'profile'])->name('profile');
});

Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('admin/festivals', [FestController::class, 'adminIndex'])->name('admin.festivals.index');

    Route::post('admin/festivals', [FestController::class, 'store'])->name('admin.festivals.store');

    Route::put('admin/festivals/{festival}', [FestController::class, 'update'])->name('admin.festivals.update');

    Route::delete('admin/festivals/{festival}', [FestController::class, 'destroy'])->name('admin.festivals.destroy');

    Route::delete('admin/orders/{order}', [OrderController::class, 'destroy'])->name('admin.orders.destroy');

});

Route::get('/admin/festivals/{id}/works', function ($id) {
    return \App\Models\StylistWork::where('fest_id', $id)->get();
});

