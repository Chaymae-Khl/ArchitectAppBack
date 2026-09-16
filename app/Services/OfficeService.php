<?php

namespace App\Services;

use App\Interfaces\OfficeInterface;
use App\Models\Office;
 use App\Models\BankAccount;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Eloquent\Collection;
use App\Models\Tiers;

class OfficeService implements OfficeInterface
{
    public function getAll(): Collection
    {
        return Office::all();
    }

    public function findById(int $id): ?Office
    {
        return Office::find($id);
    }

    public function create(array $data): Office
    {
        return Office::create($data);
    }

    public function update(int $id, array $data): ?Office
    {
        $office = $this->findById($id);
        if ($office) {
            $office->update($data);
            return $office;
        }
        return null;
    }

    public function delete(int $id): bool
    {
        $office = $this->findById($id);
        return $office ? $office->delete() : false;
    }

    public function getFirstOffice(): ?Office
    {
        return Office::first();
    }

    public function getTauxInfos()
    {
        return Office::first()->only(['ras_PersoPhysiq', 'Rtva_PersoPhysiq', 'ras_PersoMorale', 'Rtva_PersoMorale']);
    }
    public function storeOrUpdate(array $data, $files = []): Office
    {
        // Determine if we're updating or creating
        $office = isset($data['id']) 
            ? $this->findById($data['id']) 
            : null;

        // Handle file uploads
        if (isset($files['logo'])) {
            $data['logo'] = $this->handleFileUpload($files['logo'], 'logo', $office ? $office->logo : null);
        }

        if (isset($files['ContractArchitecte'])) {
            $data['ContractArchitecte'] = $this->handleFileUpload($files['ContractArchitecte'], 'contract', $office ? $office->ContractArchitecte : null);
        }  
        // Save or update
        if ($office) {
            $office->update($data);
            return $office;
        } else {
            return $this->create($data);
        }
    }

    private function handleFileUpload($file, $type, $oldFilePath = null): string
    {
        // Delete old file if exists
        if ($oldFilePath && file_exists(public_path($oldFilePath))) {
            File::delete(public_path($oldFilePath));
        }

        // Define directories
        $directories = [
            'logo' => 'documents/offices/logo',
            'contract' => 'documents/offices/Contracts'
        ];

        $directory = public_path($directories[$type]);
        
        // Create directory if not exists
        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0755, true, true);
        }

        // Generate filename and move file
        $filename = $file->getClientOriginalName();
        $file->move($directory, $filename);

        return $directories[$type] . '/' . $filename;
    }

public function createMultipleBankAccounts(array $bankAccountsData): Collection
{
    $createdAccounts = new Collection();

    foreach ($bankAccountsData as $accountData) {
        $bankAccount = BankAccount::create($accountData);
        $createdAccounts->add($bankAccount);
        if (!empty($accountData['plan_comptable_id'])) {
            $this->attachTierToAccount($accountData['plan_comptable_id'], $bankAccount);
    }
       
    }
    
    return $createdAccounts;
}
public function getAllBankAccounts(): Collection
{
    return BankAccount::all(['id','bank_name', 'account_number', 'plan_comptable_id']);
}
private function attachTierToAccount($planComptableId, $entity)
{
    Tiers::create([
        'plan_comptable_id' => $planComptableId,
        'tierable_id' => $entity->id,
        'tierable_type' => get_class($entity), // MaitreOuvrageSection or Fournisseur
    ]);
}

public function getOfficeHourWork(): ?array
{
    $office = $this->getFirstOffice();
    if ($office) {
        return [
            'workstartTime' => $office->workstartTime,
            'workendTime' => $office->workendTime,
        ];
    }
    return null;
}
}