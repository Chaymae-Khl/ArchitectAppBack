<?php

namespace App\Interfaces;
use App\Models\User;

interface HRServiceInterface
{
    //Users Management interfaces
    public function getAllUsers();
    public function deleteUser(int $userId);
    public function updateUser(int $userId, array $data);



    //Role Management interfaces
    public function assignRoleToUser(int $userId, string $role);
    public function getRoles();
}
