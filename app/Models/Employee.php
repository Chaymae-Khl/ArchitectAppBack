<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
     use HasFactory;

    protected $fillable = [
        'user_id',
        'manager_id',
        'CIN',
        'Date_Naissance',
        'Adresse',
        'Telephone',
        'Situation_Familiale',
        'Date_Embauche',
        'Fonction',
        'N_cnss',
        'Type_contract',
        'Salaire',
        'Photo',
          
        'Situation',
        'TypeSalarie',
        'NbrEnfant',
        'masseSalarialeId',
        'RIB',
        // Documents
        'Document_CIN',
        'Document_CNSS',
        'Document_Contract',
        
        'Document_CV',

      // Diplôme
        'Date_Obtention',
        'etablissement',
        'ville',
        'Document_Diplome',

        //CV
        'formation',
        'experience',
        'competence',


        //Attestation Assurance
        'Num_police',
        'dateDebut',
        'dateFin',
        'Assurance_Doc'

    ];

    /** 🔹 Relationships */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function MasseSalariale()
    {
        return $this->belongsTo(MasseSalariale::class, 'masseSalarialeId');
    } 
    public function manager()
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    public function subordinates()
    {
        return $this->hasMany(Employee::class, 'manager_id');
    }

     public function SalaryHistory()
    {
        return $this->hasMany(EmployeeSalaryHistory::class, 'empoyee_id');
    }
    public function payments()
{
    return $this->hasMany(SalariePaie::class, 'employe_id');
}

 public function salaireHistory()
{
    return $this->hasMany(EmployeeSalaryHistory::class, 'empoyee_id');
}
};
