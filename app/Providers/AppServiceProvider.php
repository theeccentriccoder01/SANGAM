<?php

namespace App\Providers;

use App\Helpers\BrandHelper;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register BrandHelper as singleton
        $this->app->singleton('brand', function () {
            return new BrandHelper;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot()
    {
        Schema::defaultStringLength(191); // Fixes the max key length issue

        // Share brand configuration with all views
        View::composer('*', function ($view) {
            $view->with([
                'brandColors' => [
                    'primary' => BrandHelper::primaryColor(),
                    'secondary' => BrandHelper::secondaryColor(),
                    'accent' => BrandHelper::accentColor(),
                    'cssVariables' => BrandHelper::cssVariables(),
                ],
                'appSettings' => [
                    'features' => config('app_settings.features', []),
                    'uploads' => config('app_settings.uploads', []),
                ],
            ]);
        });
    }
}
