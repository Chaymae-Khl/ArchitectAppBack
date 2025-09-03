<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\AuthServiceInterface;
use App\Services\AuthService;
use App\Interfaces\OfferServiceInterface;
use App\Interfaces\StatutJuridiqueRepositoryInterface;
use App\Interfaces\ProjectServiceInterface;
use App\Interfaces\IntervenantInterface;
use App\Interfaces\OfficeInterface;
use App\Interfaces\Doc_typesServiceInterface;
use App\Interfaces\HRServiceInterface;


use App\Services\HRService;

use App\Observers\ProjectphaseEtudeObserver;
use App\Models\ProjectphaseEtude;

use App\Repositories\StatutJuridiqueRepository;
use App\Repositories\OfferRepository;
use App\Repositories\PrestationRepository;
use App\Repositories\ProjectRepository;
use App\Repositories\IntervenantRepository;
use App\Repositories\OfficeRepository;
use App\Repositories\Doc_typesRepository;


use App\Interfaces\PrestationRepositoryInterface;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AuthServiceInterface::class, AuthService::class);
        $this->app->bind(HRServiceInterface::class, HRService::class);
        $this->app->bind(OfferServiceInterface::class, OfferRepository::class);
        $this->app->bind(StatutJuridiqueRepositoryInterface::class,StatutJuridiqueRepository::class);
        $this->app->bind(PrestationRepositoryInterface::class, PrestationRepository::class);
        $this->app->bind(ProjectServiceInterface::class, ProjectRepository::class);
        $this->app->bind(IntervenantInterface::class, IntervenantRepository::class);
        $this->app->bind(Doc_typesServiceInterface::class, Doc_typesRepository::class);
        $this->app->bind(OfficeInterface::class, OfficeRepository::class);
        }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
            ProjectphaseEtude::observe(ProjectphaseEtudeObserver::class);

    }
}
