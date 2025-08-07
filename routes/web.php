<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CartController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\CheckoutController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Rute untuk halaman utama yang mengarahkan ke halaman menu
Route::get('/', function () {
    return redirect()->route('menu.index');
});

// Rute untuk halaman user yang mengarahkan ke halaman menu
Route::get('/user', function () {
    return redirect()->route('menu.index');
});

// Rute untuk halaman menu (index)
Route::get('/menu', [MenuController::class, 'index'])->name('menu.index');

// Rute untuk keranjang (cart)
Route::prefix('cart')->name('cart.')->group(function () {
    Route::get('/', [CartController::class, 'index'])->name('index');
    Route::post('/add/{menuItem}', [CartController::class, 'add'])->name('add');
    Route::patch('/update/{menuItem}', [CartController::class, 'update'])->name('update');
    Route::delete('/remove/{menuItem}', [CartController::class, 'remove'])->name('remove');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('checkout');
});

// Rute untuk checkout
Route::prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/process', [CheckoutController::class, 'process'])->name('process');
    Route::post('/store', [CheckoutController::class, 'store'])->name('store');
    Route::get('/success/{order}', [CheckoutController::class, 'success'])->name('success');
});
