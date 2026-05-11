<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->registerModuleProviders();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Register service providers dari setiap modul yang aktif.
     *
     * Modul didaftarkan di config/modules.php.
     * Setiap modul yang punya Providers/{ModuleName}ServiceProvider akan di-register otomatis.
     */
    private function registerModuleProviders(): void
    {
        $modules = config('modules.enabled', []);
        $namespace = config('modules.namespace', 'App\\Modules');

        foreach ($modules as $module) {
            $providerClass = "{$namespace}\\{$module}\\Providers\\{$module}ServiceProvider";

            if (class_exists($providerClass)) {
                $this->app->register($providerClass);
            }
        }
    }
}
