<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\TiersInterface;

class TiersController extends Controller
{
        protected $service;
    
        public function __construct(TiersInterface $service)
        {
            $this->service = $service;
        }
    
        public function createTiers(Request $request)
        {
            $validated = $request->validate([
                'plan_comptable_id' => 'nullable|integer|exists:plan_comptables,id',
                'tierable_id' => 'nullable|integer',
                'tierable_type' => 'nullable|string|max:255',
                'name' => 'nullable|string|max:255',
            ]);
    
            try {
                $tiers = $this->service->createTiers($validated);
                return response()->json([
                    'message' => 'Tiers created successfully',
                    'tiers' => $tiers
                ], 201);
            } catch (\Exception $e) {
                return response()->json([
                    'message' => 'Failed to create Tiers',
                    'error' => $e->getMessage()
                ], 500);
            }
        }
}
