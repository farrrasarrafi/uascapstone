<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductBannerController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\Admin\TestimonialItemController;
use App\Http\Controllers\Admin\TestimonialSourceController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

// Fallback redirect bawaan Breeze
Route::get('/dashboard', function () {
    return redirect('/admin');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard admin
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // Promo (Blade)
        Route::resource('promos', PromoController::class)->except(['show']);

        // Our Product / Product Banners (Blade)
        Route::resource('product-banners', ProductBannerController::class)->except(['show']);

        // Testimonial Source (Blade)
        Route::resource('testimonial-sources', TestimonialSourceController::class)->except(['show']);

        // Testimonial Items (nested per source)
        Route::prefix('testimonial-sources/{testimonialSource}')
            ->name('testimonial-sources.')
            ->group(function () {
                Route::get('items', [TestimonialItemController::class, 'index'])->name('items.index');
                Route::get('items/create', [TestimonialItemController::class, 'create'])->name('items.create');
                Route::post('items', [TestimonialItemController::class, 'store'])->name('items.store');

                Route::get('items/{testimonialItem}/edit', [TestimonialItemController::class, 'edit'])->name('items.edit');
                Route::put('items/{testimonialItem}', [TestimonialItemController::class, 'update'])->name('items.update');

                Route::delete('items/{testimonialItem}', [TestimonialItemController::class, 'destroy'])->name('items.destroy');
            });
    });
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('promos', \App\Http\Controllers\Admin\PromoController::class)->except(['show']);
    });


require __DIR__ . '/auth.php';
