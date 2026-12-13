<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductVariationController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Admin\StoreSettingController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('products', ProductController::class)->except(['show']);
    Route::patch('products/{product}/toggle-publication', [ProductController::class, 'togglePublication'])
        ->name('products.toggle-publication');
    Route::patch('products/{product}/toggle-availability', [ProductController::class, 'toggleAvailability'])
        ->name('products.toggle-availability');
    Route::patch('products/{product}/toggle-featured', [ProductController::class, 'toggleFeatured'])
        ->name('products.toggle-featured');

    Route::post('products/{product}/variations', [ProductVariationController::class, 'store'])
        ->name('products.variations.store');
    Route::put('products/{product}/variations/{variation}', [ProductVariationController::class, 'update'])
        ->name('products.variations.update');
    Route::delete('products/{product}/variations/{variation}', [ProductVariationController::class, 'destroy'])
        ->name('products.variations.destroy');

    Route::resource('categories', CategoryController::class)->except(['show']);
    Route::resource('promotions', PromotionController::class)->except(['show']);
    Route::resource('testimonials', TestimonialController::class)->except(['show']);

    Route::get('store-settings', [StoreSettingController::class, 'edit'])->name('store-settings.edit');
    Route::put('store-settings', [StoreSettingController::class, 'update'])->name('store-settings.update');
});
