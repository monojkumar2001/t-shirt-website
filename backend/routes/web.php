<?php

use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ColorController;
use App\Http\Controllers\Admin\CountryController;
use App\Http\Controllers\Admin\DistrictController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ShopSettingController;
use App\Http\Controllers\Admin\SizeController;
use App\Http\Controllers\Admin\StateController;
use App\Http\Controllers\Admin\ThemeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Customer invoice — shareable link (no login needed)
Route::get('/invoice/{orderNumber}', [InvoiceController::class, 'publicShow'])->name('invoice.public');
Route::get('/invoice/{orderNumber}/pdf', [InvoiceController::class, 'publicDownload'])->name('invoice.pdf');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('orders/{order}/invoice', [InvoiceController::class, 'show'])->name('orders.invoice');
        Route::get('orders/{order}/invoice/pdf', [InvoiceController::class, 'download'])->name('orders.invoice.pdf');
        Route::resource('orders', OrderController::class)->except(['edit']);
        Route::resource('products', ProductController::class)->except(['show']);
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('brands', BrandController::class)->except(['show']);
        Route::resource('colors', ColorController::class)->except(['show']);
        Route::resource('sizes', SizeController::class)->except(['show']);
        Route::resource('countries', CountryController::class)->except(['show']);
        Route::resource('states', StateController::class)->except(['show']);
        Route::resource('districts', DistrictController::class)->except(['show']);
        Route::get('theme', [ThemeController::class, 'edit'])->name('theme.edit');
        Route::put('theme', [ThemeController::class, 'update'])->name('theme.update');
        Route::get('settings/shop-setting', [ShopSettingController::class, 'edit'])->name('settings.shop-setting');
        Route::put('settings/shop-setting', [ShopSettingController::class, 'update'])->name('settings.shop-setting.update');
    });
});
