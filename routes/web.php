<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CurrencyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsletterController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
Route::post('/currency', CurrencyController::class)->name('currency');

$storeRoutes = function (string $locale): void {
    Route::get('/', HomeController::class)->name("{$locale}.home");
    Route::get('/shop', [CatalogController::class, 'index'])->name("{$locale}.catalog.index");
    Route::get('/collections/{slug}', [CatalogController::class, 'collection'])->name("{$locale}.collections.show");
    Route::get('/tags/{slug}', [CatalogController::class, 'tag'])->name("{$locale}.tags.show");
    Route::get('/products/{slug}', [CatalogController::class, 'show'])->name("{$locale}.products.show");
    Route::get('/blog', [BlogController::class, 'index'])->name("{$locale}.blog.index");
    Route::get('/blog/{slug}', [BlogController::class, 'show'])->name("{$locale}.blog.show");
    Route::get('/pages/{slug}', [PageController::class, 'show'])->name("{$locale}.pages.show");

    Route::get('/cart', [CartController::class, 'show'])->name("{$locale}.cart.show");
    Route::post('/cart/{product}', [CartController::class, 'add'])->name("{$locale}.cart.add");
    Route::patch('/cart/{product}', [CartController::class, 'update'])->name("{$locale}.cart.update");
    Route::delete('/cart/{product}', [CartController::class, 'remove'])->name("{$locale}.cart.remove");

    Route::get('/checkout', [CheckoutController::class, 'show'])->name("{$locale}.checkout.show");
    Route::post('/checkout', [CheckoutController::class, 'store'])->middleware('throttle:10,1')->name("{$locale}.checkout.store");
    Route::get('/checkout/success/{order:number}', [CheckoutController::class, 'success'])->name("{$locale}.checkout.success");
    Route::post('/newsletter', NewsletterController::class)->middleware('throttle:5,1')->name("{$locale}.newsletter");
};

Route::middleware('locale:en')->group(fn () => $storeRoutes('en'));
Route::prefix('uk')->middleware('locale:uk')->group(fn () => $storeRoutes('uk'));
