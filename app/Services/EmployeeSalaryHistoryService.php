<?php
namespace App\Services;

use App\Interfaces\EmployeeSalaryHistoryInterface;
use App\Models\EmployeeSalaryHistory;


class EmployeeSalaryHistoryService implements EmployeeSalaryHistoryInterface 
{

    public function DeleteHistory($id){
          $history = EmployeeSalaryHistory::find($id);
        return $history ? $history->delete() : false;

    }
 



}