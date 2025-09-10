<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisiteChantier extends Model
{
   protected $fillable = [
       'id',
       'chantier_id',
       'Visite_Type',
       'DateVisite',
       'FullName_Missionnaire',
       'Objet_Visite',
       'Avancement_Travaux',
       'Remarques',
       'PV_Manuscrit',
       'PV_Reception_Provisoire',
       'PV_Reception_Definitive',
       'Presents',
       'Rapport'
   ];

   public function chantier()
   {
       return $this->belongsTo(Chantier::class, 'chantier_id');
   }
   public function PhotosChantier()
    {
        return $this->hasMany(PhotosChantier::class);
    }
    public function FichiersComplementaire_Chantier()
    {
        return $this->hasMany(FichiersComplementaire_Chantier::class);
    }
}
