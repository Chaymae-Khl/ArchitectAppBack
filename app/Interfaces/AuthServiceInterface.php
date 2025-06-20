<?php

namespace App\Interfaces;
use App\Models\User;

interface AuthServiceInterface
{
    public function register(array $data);
    public function login(array $credentials);
    public function user();
    public function logout(User $user): void;
    public function getAllUsers();
}
