<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repository\ShipmentRepository;
use App\Repository\ShipmentRepositoryImpl;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
       $this->app->bind(ShipmentRepository::class, ShipmentRepositoryImpl::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
