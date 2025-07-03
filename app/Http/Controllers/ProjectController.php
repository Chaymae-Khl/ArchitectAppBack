<?php

namespace App\Http\Controllers;
use App\Services\ProjectService;
use Illuminate\Http\JsonResponse;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    protected $service;

    public function __construct(ProjectService $service)
    {
        $this->service = $service;
    }
    public function store(Request $request)
    {
    // \Log::info('Request data:', $request->all());
     try {
            $project = $this->service->create($request->all());

            return response()->json([
                'status' => 'success',
                'message' => 'project created successfully',
                'data' => $project
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to create project',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function index(): JsonResponse
    {
        try {
            $projects = $this->service->getAllProjects();

            return response()->json([
                'status' => 'success',
                'data' => $projects
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve offers',
                'error' => $e->getMessage()
            ], 500);
        }
    }
    public function ProjectMapInfo(): JsonResponse
{
    try {
        $projects = $this->service->getProjectBasicInfo();
        return response()->json(['data' => $projects]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}


 public function getByuuid($uuid): JsonResponse
{
    try {
        $project = $this->service->getoneProjectById($uuid);
        return response()->json(['data' => $project]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
}
}
