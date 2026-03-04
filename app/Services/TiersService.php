<?php

namespace App\Services;
 
use Illuminate\Support\Collection;
use App\Interfaces\TiersInterface;
use App\Models\Tiers;

class TiersService implements TiersInterface
{
    public function createTiers(array $data)
    {
        return Tiers::create($data);
    }
}
