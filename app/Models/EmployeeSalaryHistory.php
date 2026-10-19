<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeSalaryHistory extends Model
{    
    use HasFactory;

    protected $fillable = [
        'salaire',
        'startPeriod',
        'endPeriod',
        'empoyee_id', 
    ];

      public function employee()
    {
        return $this->belongsTo(Employee::class, 'empoyee_id');
    }

     
}
