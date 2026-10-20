<?php

namespace App\Interfaces;
use App\Models\User;
use App\Models\Employee;

interface HRServiceInterface
{
    //Users Management interfaces
    public function getAllUsers();
    public function deleteUser(int $userId);
    public function updateUser(int $userId, array $data);
    public function updateUserPassword(int $userId, string $password); 



    //Role Management interfaces
    public function assignRoleToUser(int $userId, string $role);
    public function getRoles();




    //Employee Management interfaces
    public function updateEmployee(int $userId, array $data): Employee;
    public function getOrganigramHierarchy();
    public function getAllEmployees();
    public function getAllEmployeesWithPoste();

   public function getAllEmployeesDocs();

    //Attendance Management interfaces
    public function getUsersAttendances();
    public function getBithdays();
    public function getNUmber_Users_Employee();
    public function getAllDemandes();


    //get masse saalriale

    public function getMasseSalariale();
}
