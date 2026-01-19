<?php

namespace App\Interfaces;
use App\Models\User;

interface AuthServiceInterface
{
     public function register(array $data): User;
    public function login(array $credentials): array;
    public function user();
    public function GetAuthuserAllInfos();

    public function logout(User $user): void;
    public function getAllusers();
   public function getAuthUserRole();

}
