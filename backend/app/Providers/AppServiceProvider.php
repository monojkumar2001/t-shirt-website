<?php

namespace App\Providers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Color;
use App\Models\DeliverySetting;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Setting;
use App\Models\Size;
use Illuminate\Support\Facades\Cache;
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
        // The storefront /api/vitrine payload is cached forever; forget it
        // whenever any data it is built from changes, so the store (prices
        // included) always reflects the latest admin edits.
        $forgetVitrine = static fn () => Cache::forget('vitrine.payload');

        // DeliverySetting feeds the payload too (Maintain Stock /
        // Show Sold Count toggles), so it invalidates the cache as well.
        foreach ([Product::class, ProductVariant::class, Category::class, Brand::class, Color::class, Size::class, Setting::class, DeliverySetting::class] as $model) {
            $model::saved($forgetVitrine);
            $model::deleted($forgetVitrine);
        }
    }
}
