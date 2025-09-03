<?php
namespace App\Services;

use App\Interfaces\HRServiceInterface;
use App\Models\User; 

class HRService implements HRServiceInterface
{
 
    public function getAllUsers()
    {
        return User::all();
    }
}