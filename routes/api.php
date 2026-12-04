<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrestationController;
use App\Http\Controllers\testController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\StatutJuridiqueController;
use App\Http\Controllers\IntervenantController;
use App\Http\Controllers\OfficeController;
use App\Http\Controllers\Doc_typesController;
use App\Http\Controllers\HRController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\DocumentManagementModuleController;
use App\Http\Controllers\CahierChargeController;
use App\Http\Controllers\ComptabiliteController;
use App\Http\Controllers\FournisseurController;
use App\Http\Controllers\PrestationSpecialeController;
use App\Http\Controllers\AttendancerController;
use App\Http\Controllers\TiersController;
use App\Models\User;
use App\Http\Controllers\CongeController;
use App\Http\Controllers\phaseEtudeChecklistController;
use App\Http\Controllers\SalarieePaieController;
use App\Http\Controllers\UsefulLinksController;
use App\Http\Controllers\DocCabinetController;
use App\Http\Controllers\DemandeDocController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OfferPublicController;
use App\Http\Controllers\ProjectPublicController;
use App\Http\Controllers\CollaborationAccessController;
use App\Http\Controllers\PartenersController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
// routes/api.php
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
Route::middleware('auth:sanctum', 'active')->group(function () {
Route::get('/AuthUser', [AuthController::class, 'user']);
Route::get('/AuthUserInfos', [AuthController::class, 'GetAuthuserAllInfos']);
Route::get('/auth/user/role', [AuthController::class, 'getAuthUserRole']);
Route::get('/allUsers', [AuthController::class, 'allUsers']);
Route::get('/AllRolesWithPermissions', [AuthController::class, 'getRolesPermissions']);
Route::get('/AllPermissions', [AuthController::class, 'getAllPermissions']);
Route::put('/update-role-permissions', [AuthController::class, 'updateRolePermissions']);
Route::post('/add-role-permissions', [AuthController::class, 'addRoleWithPermissions']);


//Attendence
Route::get('/attendance/today', [AttendancerController::class, 'today']);
Route::post('/attendance/check-in', [AttendancerController::class, 'checkIn']);
Route::get('/attendance/today/ListeOfPresentsAndAbsenceForEmployee', [AttendancerController::class, 'ListeOfPresentsAndAbsenceForEmployee']);
Route::get('/attendance/today-checkin-time', [AttendancerController::class, 'getTodayCheckInTime'])->middleware('auth');
Route::post('/attendance/checkout',[AttendancerController::class, 'checkout']);
Route::get('/attendance/asiduite', [AttendancerController::class, 'getMyAsiduite' ]);  
Route::get('/employeeGeneraleEvaluation',[AttendancerController::class, 'getAllEmployeesEvaluation']);   
        
        
     
       
      
         
       
//Conge routes
Route::post('/CreateConge', [CongeController::class, 'addConge']);
Route::get('/conges', [CongeController::class, 'index']);
Route::get('/Myconges', [CongeController::class, 'GetMyConges']);
Route::post('/conges/{congeId}/upload-signed-document', [CongeController::class, 'uploadSignedCongeDocument']);
Route::delete('/conge/deleteconge/{id}', [CongeController::class, 'deleteConge']);
Route::put('/conge/validateconge/{id}', [CongeController::class, 'validateCongeRequest']);
Route::put('/conge/cancelconge/{id}', [CongeController::class, 'AnnulerCongeRequest']);
Route::get('/congesForPlanning', [CongeController::class, 'GetCongesforPlanning']);
Route::get('/congesForuser/{id}', [CongeController::class, 'GetCongesforUser']);

//Demande document routes
Route::post('/demande-docs', [DemandeDocController::class, 'addNewDemandeDoc']);
Route::get('/getAllDocDemands', [DemandeDocController::class, 'getAllDemandeDocs']);
Route::get('/getAllDocDemandsForAuthUser', [DemandeDocController::class, 'GetAllDemandeDocsForAuthUser']);
Route::put('/updateDocDemandeStatus/{id}', [DemandeDocController::class, 'UpdateStatus']);
Route::post('/demande-docs/{id}/upload', [DemandeDocController::class, 'uploadDocument']);


// //StatusJuridique && maitre d'ouvrage routes
Route::post('/statut-juridiques-create', [StatutJuridiqueController::class, 'store']);
Route::get('/statutjuridiques', [StatutJuridiqueController::class, 'index']);
Route::delete('/statut-juridiques-delete/{id}', [StatutJuridiqueController::class, 'destroy']);
Route::delete('/maitre-ouvrage-delete/{maitreOuvrageId}', [StatutJuridiqueController::class, 'deleteMaitreOuvrageById']);
Route::put('/statut-juridiques-update/{id}', [StatutJuridiqueController::class, 'update']);
// Maitre douvrage section routes 
Route::get('/maitres-ouvrages', [StatutJuridiqueController::class, 'getAllMaitresOuvrages']);
Route::post('/Addmaitres-ouvrageSection', [StatutJuridiqueController::class, 'AddNewMaitreOuvrageSection']);
Route::delete('/maitre-ouvrageSection-delete/{maitreOuvrageId}', [StatutJuridiqueController::class, 'deleteMaitreOuvrageSectionById']);
Route::put('/maitre-ouvrage-update/{id}', [StatutJuridiqueController::class, 'updateMaitreOuvrage']);

//prestation routes
Route::apiResource('prestations', PrestationController::class);

// Distance count routes
Route::post('/calculate-distance', [testController::class, 'calculateDistance']);
//offer routes
Route::post('/offer-create', [OfferController::class, 'store']);
Route::get('/offers', [OfferController::class, 'index']);
Route::delete('/offer/delete/{id}', [OfferController::class, 'destroy']);
Route::put('/offer/offer-update/{id}', [OfferController::class, 'update']);
Route::post('/offers/{id}/upload-pdf', [OfferController::class, 'updatePdf']);
Route::get('/offers/offer/{id}', [OfferController::class,'gettheOfferById']);
Route::put('/offer/updateStatut/{id}', [OfferController::class, 'updateStatutOffer']);
Route::get('/offers/statistics', [OfferController::class, 'statistics']);


//offer public routes
Route::prefix('offer-publics')->group(function () {
    Route::get('/', [OfferPublicController::class, 'index']);
    Route::get('/{offer}', [OfferPublicController::class, 'show']);
    Route::post('/create-with-files', [OfferPublicController::class, 'store']);
    Route::post('/update/{offer}', [OfferPublicController::class, 'update']);
    Route::delete('/{offer}', [OfferPublicController::class, 'destroy']);
    Route::get('/offerbyid/{id}', [OfferPublicController::class,'gettheOfferPublicById']);
    Route::get('/{offer}/download-zip', [OfferController::class, 'downloadZipFile']);

    // Document routes
    Route::get('/{offer}/documents', [OfferPublicController::class, 'getDocuments']);
    Route::get('/{offer}/documents/download', [OfferPublicController::class, 'downloadDocument']);
Route::get('/{offer}/download-zip', [OfferPublicController::class, 'downloadZipFile']);
Route::put('/updateofferpublicStatut/{id}', [OfferPublicController::class, 'updateOfferPubStatutOffer']);

});


//project routes
Route::post('/project-create', [ProjectController::class, 'store']);
Route::get('/projects', [ProjectController::class, 'index']);
Route::get('/projects/Map-info', [ProjectController::class, 'ProjectMapInfo']);
Route::get('/projects/project/{uuid}', [ProjectController::class, 'getByuuid']);
Route::put('/projects/project-update/{id}', [ProjectController::class, 'update']);
Route::delete('/projects/project-delete/{id}', [ProjectController::class, 'destroy']);
Route::get('/projects/{projectId}/contract', [ProjectController::class, 'generateContract']);
Route::post('/projects/{projectUuid}/upload-contrat-signe', [ProjectController::class, 'uploadContratSigne']);
Route::post('/projects/{projectUuid}/upload-AttestaionEnregistremantActeConvetion', [ProjectController::class, 'uploadAttestaionEnregistremantActeConvetion']);

Route::get('/projects/{projectUuid}/getAdvancementInfos', [ProjectController::class, 'getProjectTimelineInfo']);
Route::get('/projects/getProjectsAdvancementInfos', [ProjectController::class, 'getProjectsTimelineInfo']);
Route::get('/projects/getProjectsInfosForSelect', [ProjectController::class, 'getAllProjectsinfoForSelect']);
Route::get(
    '/projects/{projectId}/statisticsById',
    [ProjectController::class, 'getProjectStatisticsByid']
);

//Project chantierAgenda routes
Route::get(
    '/projects/{uuid}/agenda',
    [ProjectController::class, 'getProjectAgenda']
);

Route::post(
    '/projects/{uuid}/agenda',
    [ProjectController::class, 'createProjectAgendaEvent']
);

Route::put(
    '/projects/{uuid}/agenda/{eventId}',
    [ProjectController::class, 'updateProjectAgendaEvent']
);

Route::delete(
    '/projects/{uuid}/agenda/{eventId}',
    [ProjectController::class, 'deleteProjectAgendaEvent']
);
Route::post('/projects/{uuid}/agenda/{eventId}/presence', [ProjectController::class, 'setProjectAgendaEventPresence']);


  //Projrct public routes
Route::post('/projectPublic-create', [ProjectPublicController::class, 'store']);
Route::get('/projectsPublics', [ProjectPublicController::class, 'index']);
Route::get('/projects/{uuid}/notes-honoraires', [ProjectPublicController::class, 'GetAllNoteHonoraireByProject']);
Route::post('/projects/{uuid}/notes-honoraires', [ProjectPublicController::class, 'storeNoteHonoraire']);
Route::get('/projects/{uuid}/notes-honoraires/next-numero', [ProjectPublicController::class, 'nextNumeroNote']);
Route::post('/projects/{uuid}/facturation-infos', [ProjectPublicController::class, 'saveFacturationInfos']);
Route::put('/projects-public/{uuid}/notes-honoraires/{noteUuid}', [ProjectPublicController::class, 'updateNoteHonoraire']);
Route::post('/projects/{projectUuid}/upload-contrat-publicProject', [ProjectPublicController::class, 'uploadPublicProjectArchitectContract']);


   
//Intervenants routes
Route::put('/projects/{uuid}/intervenants', [ProjectController::class, 'updateProjectIntervenants']);
Route::get('/projects/{uuid}/intervenants', [ProjectController::class, 'getProjectIntervenants']);
Route::post('/projects/{project}/intervenants/{intervenant}/files', [ProjectController::class, 'uploadIntervenantFiles']);

//Chantier routes
Route::get('/documents/{directory}/{file}', function ($directory, $file) {
    // Construct the storage path correctly
    $path = "public/{$directory}/{$file}";

    if (Storage::exists($path)) {
        return response()->file(Storage::path($path));
    }

    // Handle case where file is not found
    abort(404);

})->middleware('cors');
Route::put('/chantiers/{id}/evaluation', [ProjectController::class, 'updateEvaluation']);
//Responsable Chantier routes
Route::put('/projects/{uuid}/CreateResponsablesChantier', [ProjectController::class, 'createOrUpdateChantierWithResponsables']);
Route::get('/projects/{uuid}/ResponsableChantier', [ProjectController::class, 'getChantierDetails']);
Route::post('/projects/{project}/ResponsableChantier/{Responsable}/files', [ProjectController::class, 'uploadResponsableChantierFiles']);

//Assurances chantier routes
Route::put('/projects/{uuid}/CreateAssuranceChantier', [ProjectController::class, 'createOrUpdateAssurancesChantier']);
Route::get('/projects/{uuid}/AssurancesChantier', [ProjectController::class, 'getAssurancesChantiers']);
Route::post('/projects/{project}/AssurancesChantier/{assuranceId}/files', [ProjectController::class, 'uploadAssurancesChantierFiles']);

//Timing chantier Routes
Route::put('/projects/{uuid}/CreateTimingChantier', [ProjectController::class, 'createOrUpdateTimingChantier']);
Route::get('/projects/{uuid}/TimingChantier', [ProjectController::class, 'getTimingChantierOfProject']);
Route::post('projects/{projectUuid}/timing-chantier/arret/{arretChantierId}/upload-pv', [ProjectController::class, 'uploadArretChantierPV']);
//Visite chantier Routes
Route::put('/projects/{uuid}/CreateVisiteChantier', [ProjectController::class, 'createOrUpdateVisitesChantier']);
Route::get('/projects/{uuid}/VisiteChantier', [ProjectController::class, 'getVisistesChantiers']);
Route::post('/projects/{projectUuid}/visites-chantier', [ProjectController::class, 'createOrUpdateVisitesChantier']);
Route::post('/projects/{projectUuid}/visites-chantier/{visiteId}/upload-files', [ProjectController::class, 'uploadVisiteChantierFiles']);
Route::delete('projects/{projectUuid}/visites/{visiteId}/photos/{photoId}', [ProjectController::class, 'deleteVisiteChantierPhoto']);
Route::delete('projects/{projectUuid}/visites/{visiteId}/complementary-files/{fileId}', [ProjectController::class, 'deleteVisiteChantierComplementaryFile']);
Route::post('/projects/{project}/upload-page-garde', [ProjectController::class, 'uploadPageGardePhoto']);
Route::delete('/projects/{project}/delete-page-garde', [ProjectController::class, 'deletePageGardePhoto']);

//MotifArret Routes
Route::get('/MotifArret/motif-arret-list', [ProjectController::class, 'GetMotifArret']);
Route::post('/MotifArret/create-motif-arret', [ProjectController::class, 'CreateMotifArret']);

   //Phase etude - subPhaseEtude - meeting with project
Route::post('/projects/{uuid}/phase-etude-with-meetings', [ProjectController::class, 'storePhaseEtudeWithMeetings']);
Route::get('projects/{projectId}/phase-etude', [ProjectController::class, 'getPhaseEtudeDetails']);
Route::delete('projects/phase-etude/meetings/{meeting}', [ProjectController::class, 'deleteMeetingWithDocument']);
Route::get('/projects/{projectId}/subphases/{subphaseName}/documents/{filename}', [ProjectController::class, 'viewSubphaseDocument']);
Route::delete('projects/{projectId}/subphases/{subphaseId}/documents/{docIndex}', [ProjectController::class, 'deleteSubphaseDocument']);


  //Autorisation - meeting with project
Route::post('/projects/{projectId}/store-autorisation', [ProjectController::class, 'createAutorisationWithCommissions']);
Route::get('/projects/{projectId}/autorisation', [ProjectController::class, 'getAutorisationDetails']);
Route::get('projects/{projectId}/autorisation/document/{filename}', [ProjectController::class, 'viewAutorisationDocument']);
Route::get('projects/{projectId}/commissions/pv/{filename}', [ProjectController::class, 'viewCommissionPV']);
Route::delete('projects/commissions/{commissionId}', [ProjectController::class, 'deleteCommission']);

  //Collaboration routes
Route::post('/projects/{projectId}/collaboration', [ProjectController::class, 'updateOrCreateCollaboration']);
Route::get('/projects/{projectId}/collaboration', [ProjectController::class, 'getProjectCollaboration']);
// ---- ADMIN : doit être protégé (placez-le dans votre groupe auth:sanctum existant) ----
Route::middleware('auth:sanctum')->group(function () {
    Route::get('projects/{projectUuid}/collaboration/access-code', [CollaborationAccessController::class, 'show']);
    Route::post('projects/{projectUuid}/collaboration/access-code', [CollaborationAccessController::class, 'regenerate']);
});


  //Collaboration comment routes
// Route::post('/collaboration/{collaborationId}/comments', [ProjectController::class, 'addCollaborationComment']);
Route::get('/projects/statistics', [ProjectController::class, 'getProjectStatistics']);

Route::get(
    '/project-statistics/financial-performance',
    [ProjectController::class, 'getFinancialPerformance']
);
 
 Route::get(
    '/projects/project-invoicing-stats',
    [ProjectController::class, 'getProjectInvoicingStats']
);


    // Document management sub-routes

Route::prefix('/projects/{projectId}/documents')->group(function () {
Route::get('/', [ProjectController::class, 'getProjectDocuments']);
Route::post('/', [ProjectController::class, 'uploadDocs']);
Route::delete('/{docId}', [ProjectController::class, 'deleteDocument']);

});

//Intervenant routes
Route::post('/intervenent-create', [IntervenantController::class, 'create']);
Route::get('/intervenants', [IntervenantController::class, 'index']);
Route::delete('/intervenant/{id}', [IntervenantController::class, 'destroy']);
Route::put('/intervenants', [IntervenantController::class, 'update']);

//phaseEtudeChecklist routes
Route::post('/element-create', [phaseEtudeChecklistController::class, 'create']);
Route::get('/elements', [phaseEtudeChecklistController::class, 'index']);
Route::delete('/element/{id}', [phaseEtudeChecklistController::class, 'destroy']);
Route::put('/elements', [phaseEtudeChecklistController::class, 'update']);

//DocTypes routes
Route::post('/docType-create', [Doc_typesController::class, 'create']);
Route::get('/docTypes', [Doc_typesController::class, 'index']);
 
//Office management routes
Route::post('/office-create', [OfficeController::class, 'storeOrUpdate']);
Route::get('/offices', [OfficeController::class, 'index']);
Route::delete('/office/delete/{id}', [OfficeController::class, 'destroy']);
Route::get('/offices/contract', [OfficeController::class, 'getContract']);
Route::get('/offices/InfosTaux', [OfficeController::class, 'getTauxInfos']);
Route::get('/offices/office-hour-work', [OfficeController::class, 'getOfficeHourWork']);

 //BankAccount Routes
Route::post('/office/bank-account-create', [OfficeController::class, 'CreateBankAccount']);
Route::get('/bankAccounts', [OfficeController::class, 'GetAllBankAccounts']);


//Users management routes
Route::get('/users', [HRController::class, 'index']);
Route::delete('/users/deleteUser/{id}', [HRController::class, 'deleteUser']);
Route::put('/users/updateUser/{id}', [HRController::class, 'updateUser']);
Route::put('/users/{id}/password', [HRController::class, 'updatePassword']);

Route::post('/users/{id}/assign-role', [HRController::class, 'assignRole']);
//Roles management routes
Route::get('/roles', [HRController::class, 'getRoles']);

//Employee management routes  
Route::put('/hr/employees/{userId}', [HRController::class, 'updateEmployee']);
Route::post('/hr/employees/{userId}/upload', [HrController::class, 'uploadFile']);
Route::post('/hr/employees/{userId}/update-with-files', [HrController::class, 'updateEmployeeWithFiles']);
Route::get('/hr/organigram', [HRController::class, 'getOrganigram']);
Route::get('/hr/employees', [HRController::class, 'getAllEmployees']);
Route::get('/hr/employeesWithPostes', [HRController::class, 'getAllEmployeesWithPostes']);

 Route::get('/users/{user}/attendances', function (User $user) {
        return response()->json($user->attendances()->orderBy('date', 'desc')->get());
    });
Route::get('/hr/Attendances', [HRController::class, 'GetUsersAttendances']);
Route::get('/hr/BirthDaysEmployee', [HRController::class, 'GetBirthDaysEmployee']);
Route::get('/hr/getAllEmployeesDocs', [HRController::class, 'GetAllEmployeesDocs']);

Route::get('/hr/getNumberofUSersEmployee', [HRController::class, 'getNumberofUSersEmployee']);
Route::get('/hr/Alldemandes-conge-docs', [HRController::class, 'getAllDemandes']);




// Employee salary history routes 
Route::delete('/salaryHistory/delete/{id}', [HRController::class, 'deleteHistorySalaryOfEmployee']);
//masseSalariale
Route::get(
    '/hr/masse-salariale',
    [HRController::class, 'getMasseSalariale']
);
//Paie salariee routes 
Route::post('/createMasseSalariale', [SalarieePaieController::class, 'createMasseSalarialeFunction']);
Route::get('/GetAllMasseSalariale', [SalarieePaieController::class, 'GetAllMasseSalariale']);
Route::delete('/Masse/{id}', [SalarieePaieController::class, 'destroyMasse']);
Route::post('/FilterMasse', [SalarieePaieController::class, 'GetMasseByMonth']);
Route::put('/masse-salariale/{id}', [SalarieePaieController::class, 'updateMasseSalariale']);
Route::get('/GetAllMasseSalarialeForSelect', [SalarieePaieController::class, 'GetMasseSalarialeForSelect']);
Route::post('/createSalariePaie', [SalarieePaieController::class, 'generatePaiementForEmployee']);
Route::get('/GetAllSalariePaiements', [SalarieePaieController::class, 'GetAllSalariePaiements']);

Route::get('/PrimesSalaire', [SalarieePaieController::class, 'getAllSalairePrimes']);
Route::post('/createNewPrime', [SalarieePaieController::class, 'createNewPrime']);
Route::delete('/Primes/{id}', [SalarieePaieController::class, 'deletePrime']);
Route::put('/updatePrime/{id}', [SalarieePaieController::class, 'updatePrime']);
Route::get('/PrimejustNature', [SalarieePaieController::class, 'getPrimejustNature']);


   //IR salire routes
Route::post('/createIrSalaire', [SalarieePaieController::class, 'createIrSalaire']);
Route::get('/GetAllIrSalaire', [SalarieePaieController::class, 'getAllIrSalaires']);

//Tasks management routes
Route::post('/tasks', [AgendaController::class, 'addTask']);
Route::post('/AddTaskForAuthUser', [AgendaController::class, 'addTaskForAuthUser']);
Route::get('/tasks/my-tasks', [AgendaController::class, 'getMyTasks']);
Route::get('/tasks/my-long-term-tasks', [AgendaController::class, 'getMyLongTermTasks']);

Route::get('/tasks/my-tasks-dashboard', [AgendaController::class, 'getMyTasksForDashboard']);
Route::get('/tasks/allDashboard', [AgendaController::class, 'getAllEmployeeTasksForDashboard']);

Route::get('/tasks/all', [AgendaController::class, 'getAllTasks']);
Route::get('/tasks/user/{userId}', [AgendaController::class, 'getUserTasks']);
Route::get('/tasks/user/{userId}/long-term', [AgendaController::class, 'getUserLongTermTasks']);

Route::delete('/task/delete/{id}', [AgendaController::class, 'deleteTask']);
Route::put('/task/updateStatus/{id}', [AgendaController::class, 'updateStatus']);
Route::get('/Yesterdaytasks/all', [AgendaController::class, 'getYesterdayAllTasks']);
Route::post('/task/updateAdvancement/{id}', [AgendaController::class, 'UpdateFieldsForAdvancement']);


Route::get('/agenda/my-task-evaluation',[AgendaController::class, 'getMyEvaluation']);
 
Route::post('/task/updateToAddCalendar/{id}', [AgendaController::class, 'updateToAddCalendar']);

   
//Document Managemenet routes
Route::get('/documentsPhaseEtude/{id}', [DocumentManagementModuleController::class, 'getProjectDocuments']);
Route::get('/documentsAutorisation/{id}', [DocumentManagementModuleController::class, 'getProjectAutorisationDocuments']);
Route::get('/documentsPhaseChantier/{id}', [DocumentManagementModuleController::class, 'getPhaseChantierFiles']);


//cahiercharge routes
Route::apiResource('article-cahier-charges', CahierChargeController::class);
Route::delete('/article/delete/{id}', [CahierChargeController::class, 'DeleteArticle']);


//Comptabilite routes
    Route::get('/projects/{projectId}/detailsForComptabilite', [ComptabiliteController::class, 'getProjectDetails']);



  //Documents comptable 

    Route::get('/factures/{id}/download-pdf', [ComptabiliteController::class, 'downloadClientInvoice']);
    Route::get('/factures-fournisseur/{id}/download', [ComptabiliteController::class, 'downloadSupplierInvoice']);
  //Facture routes
    Route::post('/factures', [ComptabiliteController::class, 'store']);
    Route::get('/Factures/{OfferId}', [ComptabiliteController::class, 'getByOffer']);
    Route::get('/AllFactures', [ComptabiliteController::class, 'GetAllFactures']);
    Route::get('/FacturesCountStatus', [ComptabiliteController::class, 'getFactureCountStatus']);

    Route::get('/NotPaidFacture', [ComptabiliteController::class, 'getFactureNotPaidData']);
    Route::get('/getFactureById/{id}', [ComptabiliteController::class, 'getFactureById']);
   
    Route::post('/factures/{id}/save-pdf', [ComptabiliteController::class, 'savePDF']);
    Route::post('/factures/UploadRecus/{id}', [ComptabiliteController::class, 'SaveRecusData']);
    Route::post('/factures/{id}/save-SignedFacture', [ComptabiliteController::class, 'saveFactureSignedPDF']);

    Route::get('/facturesClients/by-month', [ComptabiliteController::class, 'getAllFacturesByMonth']);
    Route::get('/facturesFournisseurs/by-month', [ComptabiliteController::class, 'getAllFacturesFournisseursByMonth']);
  // facture offre public  
      Route::post('/CreatefactureProjetPub', [ComptabiliteController::class, 'createFactureForPrjectPublic']);
    Route::post(
    '/projects-public/{uuid}/notes-honoraires/{noteUuid}/pdf',
    [ProjectPublicController::class, 'uploadNoteHonorairePdf']
);  
Route::post('/comptabilite/public-project/facture/{factureId}/pdf', [ComptabiliteController::class, 'savePublicProjectFacturePdf']);
  //Fournisseurs routes
    Route::get('/GetFournisseurType', [FournisseurController::class, 'getFournisseurTypes']);
    Route::post('/CreateFournisseurType', [FournisseurController::class, 'createFournisseurType']);
    Route::get('/GetFournisseur', [FournisseurController::class, 'getFournisseur']);
    Route::post('/CreateFournisseur', [FournisseurController::class, 'createFournisseur']);
    Route::get('/GetAllFournisseurData', [FournisseurController::class, 'getAllFournisseursInfos']);
    Route::delete('/Fournisseur/delete/{id}', [FournisseurController::class, 'supprimerFournisseur']);
    Route::put('/fournisseursUpdate/{id}', [FournisseurController::class, 'updateFournisseur']);
    //Facture founisseur routes 
    Route::post('/Create-facture-fournisseur', [ComptabiliteController::class, 'storefactureFournisseur']);
    Route::get('/GetFournisseurFactures', [ComptabiliteController::class, 'getFactureFournisseur']);
    Route::get('/getFacturesFournisseursById/{id}', [ComptabiliteController::class, 'getFactureFournisseurById']);
    Route::put('/factures-fournisseur/{id}', [ComptabiliteController::class, 'updatefactureFournisseur']);
    Route::get('/factures/impayees', [ComptabiliteController::class, 'getImpayees']);
    //Plan comptable routes   

    Route::post('/CreatePlanComptable', [ComptabiliteController::class, 'createAccountPlanComptable']);
    Route::get('/GetPlanComptable', [ComptabiliteController::class, 'getAllAccountPlanComptable']);
    Route::get('/GetPlanComptableForSelect', [ComptabiliteController::class, 'getAllAccountPlanComptableForSelect']);
    Route::delete('/plan-comptable-Account/delete/{id}', [ComptabiliteController::class, 'deleteAccountPlanComptable']);
    Route::put('/plan-comptable-Account/update/{id}', [ComptabiliteController::class, 'updateAccountPlanComptable']);

    //Jounals
    Route::get('/GetJournals', [ComptabiliteController::class, 'getAllJournals']);
    Route::get('/GetJournalsWithoutRelatedData', [ComptabiliteController::class, 'GetAllJournalsWithoutRelatedData']);


    //JournalEntries
    Route::post('/NewEntriesForFactFournisseur', [ComptabiliteController::class, 'addNewEntriesForFactFournisseur']);
    Route::post('/NewEntriesForFactFournisseurForForm', [ComptabiliteController::class, 'addNewEntriesForFactFournisseurFromForm']);
    Route::delete('/JournalEntry/delete/{id}', [ComptabiliteController::class, 'deleteEntryById']);
Route::get('/journal-entries/filter', [ComptabiliteController::class, 'filterEntries']);
Route::post('/journal-entries/filterEntriesForGrandLivreTier', [ComptabiliteController::class, 'filterEntriesForGrandLivreTier']);
Route::get('/GetGrandLivreDAta', [ComptabiliteController::class, 'GetGrandlivreDAta']);
Route::get('/GetAccountsBalanceData', [ComptabiliteController::class, 'GetAccountBalanceDAta']);
Route::post('/grand-livre/tiers', [ComptabiliteController::class, 'GetGrandLivreTiersData']);


Route::get('/GetComptaStatistics', [ComptabiliteController::class, 'getStatistics']);
Route::get('/GetFournisseurStatistics', [ComptabiliteController::class, 'getFactureFournisseurStatistics']);

Route::get('/getFactureClientsPayee', [ComptabiliteController::class, 'getFactureClientsPayee']);
Route::get('/getFactureFournisseursPayee', [ComptabiliteController::class, 'getFactureFournisseursPayee']);


    //Prestation Specile routes
    Route::post('/Create-prestationspeciale', [PrestationSpecialeController::class, 'storePrestationSpesiale']);
    Route::get('/GetAllPrestationSpeciale', [PrestationSpecialeController::class, 'GetAllPrectationspeciale']);
    Route::post('/upload-devis', [PrestationSpecialeController::class, 'uploadDevis']);
    Route::delete('/PrestationSpeciale/delete/{id}', [PrestationSpecialeController::class, 'deletePrectationspeciale']);
    

    //Tiers routes
    Route::post('/CreateTiers', [TiersController::class, 'createTiers']);




    // useful links routes
    Route::post('/CreateLinkCategory', [UsefulLinksController::class, 'createLinkCategory']);
    Route::get('/GetCategoriesWithLinks', [UsefulLinksController::class, 'getCategoriesWithLinks']);
    Route::post('/CreateLinksForACategory', [UsefulLinksController::class, 'createLinksForACategory']);
    Route::delete('/LinkCategoryDelete/delete/{id}', [UsefulLinksController::class, 'deletecategory']);
    Route::delete('/Link/delete/{id}', [UsefulLinksController::class, 'deleteLink']);

    // cabinetDoc routes
    Route::post('/CreateCabinetDoc', [DocCabinetController::class, 'createcabinetDoc']);
    Route::get('/GetAllCabinetDocs', [DocCabinetController::class, 'getAllCabinetDocs']);
    Route::delete('/cabinetDoc/delete/{id}', [DocCabinetController::class, 'deleteCabinetDoc']);
    Route::get('/cabinet-docs/reminders', [DocCabinetController::class, 'getExpirationReminders']);
    //Doc modele routes
    Route::post('/CreateModeleDocCategorie', [DocCabinetController::class, 'createModeleDocCategorie']);
    Route::get('/GetAllModeleDocCategories', [DocCabinetController::class, 'getAllModeleDocCategories']);
    Route::delete('/ModeleDocCategorie/delete/{id}', [DocCabinetController::class, 'deleteModeleDocCategorie']);
    Route::post('/ModeleDocCategorie/{id}/upload-file', [DocCabinetController::class, 'uploadFile']);
    Route::delete('/ModeleDoc/delete/{id}', [DocCabinetController::class, 'deleteModeleDoc']);

    //comptabilite doc management routes 
    Route::get('/getAllDevisFiles', [ComptabiliteController::class, 'getAllDevisFiles']);
    Route::get('/getAllFacturesClientFiles', [ComptabiliteController::class, 'getAllFacturesClientFiles']);
    Route::get('/getAllFacturesFournisseursFiles', [ComptabiliteController::class, 'getAllFacturesFournisseursFiles']);

    //Dashboard routes
    Route::get('/dashboard/indicators', [DashboardController::class, 'index']);
Route::get('/stats/phases-duration', [DashboardController::class, 'phasesDuration']);
Route::get('/projects/without-end-date', [ProjectController::class, 'getProjectsWithoutEndDate']
);
Route::prefix('collaboration/{projectUuid}')->group(function () {
    Route::post('verify', [CollaborationAccessController::class, 'verify'])->middleware('throttle:5,1');    // 5 essais / minute / IP
    Route::get('content', [CollaborationAccessController::class, 'content'])->middleware('throttle:60,1');
    Route::post('comments', [CollaborationAccessController::class, 'comment'])->middleware('throttle:20,1');
    Route::post('upload-documents', [CollaborationAccessController::class, 'uploadDocuments'])->middleware('throttle:20,1');
});

   Route::get('/getAllParteners', [PartenersController::class, 'index']);
   Route::post('/createPartener', [PartenersController::class, 'create']);
   Route::delete('/partener/delete/{id}', [PartenersController::class, 'destroy']);



});
 
Route::get('/offers/{id}/download-legalized', [OfferController::class, 'downloadLegalizedPdf']);
Route::get('/offers/{id}/download-pdf', [OfferController::class, 'downloadPdf']);
Route::post('/offers/{id}/upload-OffreLegalisee', [OfferController::class, 'updateOfferFileLegalisee']);
Route::post('/admin-docs', [ProjectController::class, 'uploadDocs']);
Route::get('/office/logo', [OfficeController::class, 'getLogo']); 
Route::post('/factures/update-details/{id}', [ComptabiliteController::class, 'updateDetails']);
