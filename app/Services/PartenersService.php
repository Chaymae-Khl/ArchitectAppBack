<?php

namespace App\Services;

use App\Interfaces\PartenersInterface;
use App\Models\partenaire;
  
use Illuminate\Support\Facades\File;
use Illuminate\Database\Eloquent\Collection;
 
class PartenersService implements PartenersInterface
{
   public function getAll(): Collection{    
        return partenaire::all();
    }
    public function create(array $data): partenaire{    
        return partenaire::create($data);
    }
    public function delete(int $id): bool{
        $partenaire = partenaire::find($id);
        if (!$partenaire) {
            return false;
        }
        $partenaire->delete();
        return true;
    }
    public function update(int $id, array $data): bool{
        $partenaire = partenaire::find($id);
        if (!$partenaire) {
            return false;
        }
        $partenaire->update($data);
        return true;
    }
}