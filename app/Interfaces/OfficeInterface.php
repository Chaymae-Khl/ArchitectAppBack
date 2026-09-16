<?php

namespace App\Interfaces;
use App\Models\BankAccount;
use App\Models\Office;
use Illuminate\Support\Collection;

interface OfficeInterface
{
    public function getAll(): Collection;
    public function create(array $data): Office;
    public function delete(int $id): bool;
    public function getFirstOffice(): ?Office;
    public function getTauxInfos();

    public function createMultipleBankAccounts(array $bankAccountsData): Collection;  
    public function getallBankAccounts(): Collection;
    public function getOfficeHourWork(): ?array;
}
