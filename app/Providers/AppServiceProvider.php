<?php

namespace App\Providers;

use App\Support\Cart;
use App\Support\StoreSettings;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Every storefront view gets the admin-editable settings as $site.
        View::composer('store.*', function ($view) {
            $view->with('site', StoreSettings::all());
            $view->with('cartCount', Cart::count());
            $view->with('otherLocale', app()->getLocale() === 'ur' ? 'en' : 'ur');
        });
    }
}
