<?php

declare(strict_types=1);

namespace App\Modules\Core\Providers;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class CoreServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * - Register alias untuk SeoService
     * - Load view components
     */
    public function boot(): void
    {
        // Register alias global untuk SeoService agar bisa dipanggil dari mana saja
        $this->app->singleton('seo', function () {
            return new \App\Modules\Core\Services\SeoService();
        });
    }
}
