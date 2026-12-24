<?php

use App\Http\Controllers\Admin\BikeModelController;
use App\Http\Controllers\Admin\BrandController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Store\CartController;
use App\Http\Controllers\Store\CatalogController;
use App\Http\Controllers\Store\CheckoutController;
use App\Http\Controllers\Store\OrderController;
use Illuminate\Support\Facades\Route;

// Language switch (English / Urdu). The choice is kept in the session.
Route::get('/language/{locale}', function (string $locale) {
    session(['locale' => $locale]);

    return redirect()->back();
})->whereIn('locale', \App\Http\Middleware\SetLocale::LOCALES)->name('locale.switch');

// Public storefront
Route::controller(CatalogController::class)->group(function () {
    Route::get('/', 'home')->name('store.home');
    Route::get('/parts', 'parts')->name('store.parts');
    Route::get('/bikes', 'bikes')->name('store.bikes');
    Route::get('/bikes/{bikeModel}', 'bike')->name('store.bike');
});

// Cart, checkout and customer order pages
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/items/{product}', [CartController::class, 'add'])->name('cart.add');
Route::patch('/cart/items/{productId}', [CartController::class, 'update'])->whereNumber('productId')->name('cart.update');
Route::delete('/cart/items/{productId}', [CartController::class, 'remove'])->whereNumber('productId')->name('cart.remove');
// Ordering requires an account. Guests are sent to login and returned here afterwards.
Route::middleware('auth')->group(function () {
    Route::get('/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/order/{order:token}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/order/{order:token}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');
});

Route::get('/dashboard', function () {
    if (auth()->user()->is_admin) {
        return redirect()->route('admin.dashboard');
    }

    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin panel
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('brands', BrandController::class)->except('show');
        Route::resource('bike-models', BikeModelController::class)
            ->parameters(['bike-models' => 'bikeModel']);
        Route::resource('products', ProductController::class);

        Route::get('notifications', NotificationController::class)->name('notifications');

        Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
        Route::post('orders/{order}/approve', [AdminOrderController::class, 'approve'])->name('orders.approve');
        Route::post('orders/{order}/reject', [AdminOrderController::class, 'reject'])->name('orders.reject');
        Route::get('orders/{order}/invoice', [AdminOrderController::class, 'invoice'])->name('orders.invoice');

        Route::get('settings', [SettingsController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
    });

require __DIR__.'/auth.php';
