<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\MenuController;

// ===========================
//            HOME
// ===========================
Route::get('/', function () {
    return view('home');
})->name('home');

// ===========================
//            MENU
// ===========================
Route::get('/menu', [MenuController::class, 'index'])->name('menu');

// ===========================
//         STATIC PAGES
// ===========================
Route::view('/about', 'about')->name('about');
Route::view('/contact', 'contact')->name('contact');

// ===========================
//        AUTH (LOGIN/REGISTER)
// ===========================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/register', [AuthController::class, 'register'])->name('register.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ===========================
//       CART AJAX (TIDAK BUTUH LOGIN)
// ===========================
// Dipisah agar AJAX tidak kena redirect login
Route::post('/cart/add-ajax', [CartController::class, 'addAjax'])->name('cart.add.ajax');

// ★★★ AJAX KURANGI ITEM TANPA RELOAD ★★★
Route::post('/cart/minus', [CartController::class, 'minusAjax'])->name('cart.minus.ajax');

// ===========================
//      ROUTE YANG BUTUH LOGIN
// ===========================
Route::middleware('auth')->group(function () {

    // ===========================
    //           CART
    // ===========================
    Route::get('/cart', [CartController::class, 'index'])->name('cart');

    // Tambah ke cart (versi FORM biasa)
    Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');

    // Update qty (versi form)
    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');

    // Delete item
    Route::delete('/cart/delete/{id}', [CartController::class, 'delete'])->name('cart.delete');

    // ===========================
    //           CHECKOUT
    // ===========================
    Route::post('/cart/note/{id}', [CartController::class, 'updateNote'])->name('cart.note');
    Route::get('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
});
