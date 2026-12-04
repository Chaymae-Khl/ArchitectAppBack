<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\PartenersInterface;
use Illuminate\Support\Facades\File;
use App\Models\partenaire;

class PartenersController extends Controller
{
    protected $partenersInterface;

    public function __construct(PartenersInterface $partenersInterface)
    {
        $this->partenersInterface = $partenersInterface;
    }

    public function index()
    {
        $parteners = $this->partenersInterface->getAll();
        return response()->json($parteners);
    }
    public function create(array $data): partenaire
    {
        return $this->partenersInterface->create($data);
    }
    public function delete(int $id): bool
    {
        return $this->partenersInterface->delete($id);
    }
    public function update(int $id, array $data): bool
    {
        return $this->partenersInterface->update($id, $data);
    }
}