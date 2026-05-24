<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\CartController;
use App\Http\Controllers\User\CheckoutController;

Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'login'])
    ->name('login');

Route::post('/login', [AuthController::class, 'loginProcess'])
    ->name('login.process');

Route::get('/register', [AuthController::class, 'register'])
    ->name('register');

Route::post('/register', [AuthController::class, 'registerProcess'])
    ->name('register.process');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

Route::middleware(['auth'])->group(function () {

    Route::get(
        '/dashboard',
        [DashboardController::class, 'index']
    )->name('dashboard');

    Route::get(
        '/books/{id}',
        [DashboardController::class, 'detail']
    )->name('books.detail');

    Route::post(
        '/cart/add/{id}',
        [CartController::class, 'add']
    )->name('cart.add');

    Route::get(
        '/cart',
        [CartController::class, 'index']
    )->name('cart');

    Route::post(
        '/checkout',
        [CheckoutController::class, 'checkout']
    )->name('checkout');

    Route::get(
        '/admin/dashboard',
        [AdminController::class, 'dashboard']
    )->name('admin.dashboard');

    Route::get(
        '/admin/books',
        [BookController::class, 'index']
    )->name('admin.books');

    Route::get(
        '/admin/books/create',
        [BookController::class, 'create']
    )->name('admin.books.create');

    Route::post(
        '/admin/books/store',
        [BookController::class, 'store']
    )->name('admin.books.store');

    Route::get(
        '/admin/books/edit/{id}',
        [BookController::class, 'edit']
    )->name('admin.books.edit');

    Route::post(
        '/admin/books/update/{id}',
        [BookController::class, 'update']
    )->name('admin.books.update');

    Route::get(
        '/admin/books/delete/{id}',
        [BookController::class, 'destroy']
    )->name('admin.books.delete');

});