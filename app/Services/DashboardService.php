<?php

namespace App\Services;
use App\Models\User;
use App\Models\Offer;
use App\Models\Project;
use App\Models\MaitreOuvrageSection;
use App\Models\Fournisseur;


use App\Interfaces\DashboardInterface;

 

class DashboardService implements DashboardInterface
{
 public function getDashboardModulesIndicators(){
    $totalUsers=User::count();
    $totalOffers=Offer::count();
    $totalProjects=Project::count();
    $totalClients=MaitreOuvrageSection::count();
    $totalFournisseur=Fournisseur::count();
    return [
        'total_users' => $totalUsers,
        'total_offers' => $totalOffers,
        'total_projects' => $totalProjects,
        'total_clients' => $totalClients,
        'total_fournisseurs' => $totalFournisseur,
    ];
 }
  
}