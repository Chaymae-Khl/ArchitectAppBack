<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\AuthServiceInterface;
use App\Services\AuthService;
use App\Interfaces\OfferServiceInterface;
use App\Interfaces\StatutJuridiqueRepositoryInterface;
use App\Repositories\StatutJuridiqueRepository;
use App\Repositories\OfferRepository;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AuthServiceInterface::class, AuthService::class);
        $this->app->bind(OfferServiceInterface::class, OfferRepository::class);
         $this->app->bind(StatutJuridiqueRepositoryInterface::class,StatutJuridiqueRepository::class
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
