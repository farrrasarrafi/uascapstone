<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductBannerController;
use App\Http\Controllers\Admin\PromoController;
use App\Http\Controllers\Admin\TestimonialItemController;
use App\Http\Controllers\Admin\TestimonialSourceController;
use App\Http\Controllers\Admin\OfferingController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AboutPageController;
use App\Http\Controllers\Admin\OwnerController;
use App\Http\Controllers\Admin\TeamMemberController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\CatalogController;



Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalog', [CatalogController::class, 'index'])->name('catalog');
Route::get('/about', [AboutController::class, 'index'])->name('about');


Route::get('/dashboard', function () {
    return redirect('/admin');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard admin (PAKAI CONTROLLER)
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // CRUD
        Route::resource('promos', PromoController::class)->except(['show']);
        Route::resource('product-banners', ProductBannerController::class)->except(['show']);
        Route::resource('testimonial-sources', TestimonialSourceController::class)->except(['show']);
        Route::resource('offerings', OfferingController::class)->except(['show']);
        Route::resource('about-pages', AboutPageController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
        Route::resource('owners', OwnerController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
        Route::resource('team-members', TeamMemberController::class)->except(['show']);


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

require __DIR__ . '/auth.php';
