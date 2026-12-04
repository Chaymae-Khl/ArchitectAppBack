<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Interfaces\AuthServiceInterface;
use App\Services\AuthService;
use App\Interfaces\OfferServiceInterface;
use App\Interfaces\StatutJuridiqueServiceInterface;
use App\Services\StatutJuridiqueService;
use App\Interfaces\ProjectServiceInterface;
use App\Interfaces\IntervenantInterface;
use App\Interfaces\OfficeInterface;
use App\Interfaces\Doc_typesServiceInterface;
use App\Interfaces\HRServiceInterface;
use App\Services\HRService;
use App\Services\CahierChargeService;
use App\Observers\ProjectphaseEtudeObserver;
use App\Models\ProjectphaseEtude;
use App\Repositories\ProjectRepository;
use App\Repositories\OfficeRepository;
use App\Services\Doc_typesServices;
use App\Interfaces\AgendaInterface;
use App\Services\AgendaService;
use App\Interfaces\CahierChargeServiceInterface;
use App\Interfaces\PrestationServiceInterface;
use App\Interfaces\DocumentManagementInterface;
use App\Services\DocManagementService;
use App\Services\IntervenantService;
use App\Services\OfficeService;
use App\Services\PrestationService;
use App\Services\OfferService;
use App\Services\ComtabliteService;
use App\Interfaces\ComptabiliteInterface;
use App\Services\FournisseurService;
use App\Interfaces\FournisseurServiceInterface;
use App\Services\PrestationSpecialeService;
use App\Interfaces\PrestationSpecialeInterface;
use App\Services\CongeService;
use App\Interfaces\CongeInterface;
use App\Interfaces\TiersInterface;
use App\Services\TiersService;
use App\Interfaces\JournalEntriesInterface;
use App\Services\JournalEntriesService;
use App\Interfaces\phaseEtudeChecklistInterface;
use App\Services\phaseEtudeChecklistService;
use App\Services\SalarieePaieService;
use App\Interfaces\SalarieePaieInterface;
use App\Services\UseFulLinksService;
use App\Interfaces\UsefulLinksInterface;
use App\Services\CabinetDocService;
use App\Interfaces\CabinetDocInterface;
use App\Services\DemandeDocService;
use App\Interfaces\DemandeDocInterface;
use App\Interfaces\DashboardInterface;
use App\Services\DashboardService;
use App\Interfaces\OfferPublicInterface;
use App\Services\OfferPublicService;
use App\Interfaces\EmployeeSalaryHistoryInterface;
use App\Services\EmployeeSalaryHistoryService;
use App\Interfaces\PartenersInterface;
use App\Services\PartenersService;
class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(AuthServiceInterface::class, AuthService::class);
        $this->app->bind(HRServiceInterface::class, HRService::class);
        $this->app->bind(OfferServiceInterface::class, OfferService::class);
        $this->app->bind(StatutJuridiqueServiceInterface::class,StatutJuridiqueService::class);
        $this->app->bind(PrestationServiceInterface::class, PrestationService::class);
        $this->app->bind(ProjectServiceInterface::class, ProjectRepository::class);
        $this->app->bind(IntervenantInterface::class, IntervenantService::class);
        $this->app->bind(Doc_typesServiceInterface::class, Doc_typesServices::class);
        $this->app->bind(OfficeInterface::class, OfficeService::class);
        $this->app->bind(CahierChargeServiceInterface::class, CahierChargeService::class);
        $this->app->bind(AgendaInterface::class, AgendaService::class);
        $this->app->bind(DocumentManagementInterface::class, DocManagementService::class);
        $this->app->bind(ComptabiliteInterface::class, ComtabliteService::class);
        $this->app->bind(FournisseurServiceInterface::class, FournisseurService::class);
        $this->app->bind(PrestationSpecialeInterface::class, PrestationSpecialeService::class);
        $this->app->bind(CongeInterface::class, CongeService::class);
        $this->app->bind(TiersInterface::class, TiersService::class);
        $this->app->bind(JournalEntriesInterface::class, JournalEntriesService::class);
        $this->app->bind(phaseEtudeChecklistInterface::class, phaseEtudeChecklistService::class);
        $this->app->bind(SalarieePaieInterface::class, SalarieePaieService::class);
        $this->app->bind(CabinetDocInterface::class, CabinetDocService::class);
        $this->app->bind(UsefulLinksInterface::class, UsefulLinksService::class);
        $this->app->bind(DemandeDocInterface::class, DemandeDocService::class);
        $this->app->bind(DashboardInterface::class, DashboardService::class);
        $this->app->bind(OfferPublicInterface::class, OfferPublicService::class);
        $this->app->bind(EmployeeSalaryHistoryInterface::class, EmployeeSalaryHistoryService::class);
        $this->app->bind(PartenersInterface::class, PartenersService::class);


        }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
            ProjectphaseEtude::observe(ProjectphaseEtudeObserver::class);

    }
}
