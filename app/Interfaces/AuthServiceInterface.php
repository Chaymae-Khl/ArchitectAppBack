<?php

namespace App\Interfaces;

interface AuthServiceInterface
{
    public function register(array $data);
    public function login(array $credentials);
    public function user();
    public function logout();
    public function getAllUsers();
}
