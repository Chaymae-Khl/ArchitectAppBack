<?php

namespace App\DTOs;

class ProjectInfoForMapDTO
{
    public function __construct(
        public int $id,
        public array $coordinates,
        public ?array $offer // Can be another DTO if needed
    ) {}
}