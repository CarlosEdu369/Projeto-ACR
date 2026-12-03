<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index'])->name('products.index');
Route::get('/produtos/{product:slug}', [ProductController::class, 'show'])->name('products.show');
Route::get('/contactos', [ContactController::class, 'show'])->name('contact.show');
Route::post('/contactos', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');

Route::get('/carrinho', [CartController::class, 'index'])->name('cart.index');
Route::post('/carrinho/{product:slug}', [CartController::class, 'store'])->name('cart.store');
Route::put('/carrinho/{product}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/carrinho/{product}', [CartController::class, 'destroy'])->name('cart.destroy');
Route::delete('/carrinho', [CartController::class, 'clear'])->name('cart.clear');

Route::middleware('guest')->group(function (): void {
    Route::get('/registo', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/registo', [RegisteredUserController::class, 'store'])->name('register.store');
    Route::get('/entrar', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/entrar', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:login')->name('login.store');
});

Route::post('/sair', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::get('/minha-conta', [AccountController::class, 'show'])
    ->middleware(['auth', 'customer'])
    ->name('account.show');

Route::middleware(['auth', 'customer'])->group(function (): void {
    Route::get('/finalizar', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/finalizar', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/minha-conta/encomendas', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/minha-conta/encomendas/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('/minha-conta/encomendas/{order}/cancelar', [OrderController::class, 'cancel'])->name('orders.cancel');
});

Route::get('/administracao', [DashboardController::class, 'index'])
    ->middleware(['auth', 'admin'])
    ->name('admin.dashboard');

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function (): void {
    Route::resource('products', AdminProductController::class)->except(['show']);
    Route::resource('categories', AdminCategoryController::class)->except(['show']);
});
