<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Repository bindings
        $this->app->bind(
            \App\Repositories\Contracts\AuthRepositoryInterface::class,
            \App\Repositories\AuthRepository::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\InvoiceRepositoryInterface::class,
            \App\Repositories\InvoiceRepository::class
        );

        $this->app->bind(
            \App\Repositories\Contracts\VendorRepositoryInterface::class,
            \App\Repositories\VendorRepository::class
        );

        // Service bindings
        $this->app->bind(
            \App\Services\Contracts\AuthServiceInterface::class,
            \App\Services\AuthService::class
        );

        $this->app->bind(
            \App\Services\Contracts\InvoiceServiceInterface::class,
            \App\Services\InvoiceService::class
        );

        $this->app->bind(
            \App\Services\Contracts\VendorServiceInterface::class,
            \App\Services\VendorService::class
        );
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
