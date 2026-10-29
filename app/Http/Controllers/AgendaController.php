<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Interfaces\AgendaInterface;

use Illuminate\Support\Facades\Auth;

class AgendaController extends Controller
{
    protected $agendaService;

    public function __construct(AgendaInterface $agendaService)
    {
        $this->agendaService = $agendaService;
    }

    /**
     * Add a task to a user
     */
    public function addTask(Request $request)
    {
        $request->validate([
            'Task' => 'required|string|max:255',
            'project_id' => 'nullable',
            'Description' => 'nullable|string',
            'status' => 'nullable|string',
            'priorite' => 'nullable|string',
            'TypeTache' => 'nullable|string',
            'Doc_Attache' => 'nullable|file',
            'Audio_Attache' => 'nullable|file',
            'start_date' => 'nullable|date_format:Y-m-d\TH:i',
            'end_date' => 'nullable|date_format:Y-m-d\TH:i',
            'user_id' => 'required|exists:users,id',
            'StatusTypeTache' => 'nullable|string', // New validation rule for StatusTypeTache
        ]);

        $result = $this->agendaService->addNewTask($request->all());

        return response()->json($result, $result['success'] ? 201 : 500);
    }

    /**
     * Add task for the authenticated user
     */
    public function addTaskForAuthUser(Request $request)
    {
        $request->validate([
            'Task' => 'required|string|max:255',
            'project_id' => 'nullable',
            'Description' => 'nullable|string',
            'status' => 'nullable|string',
            'priorite' => 'nullable|string',
            'TypeTache' => 'nullable|string',
            'Doc_Attache' => 'nullable|file',
            'Audio_Attache' => 'nullable|file',
            'start_date' => 'nullable|date_format:Y-m-d\TH:i',
            'end_date' => 'nullable|date_format:Y-m-d\TH:i',
            'StatusTypeTache' => 'nullable|string', // New validation rule for StatusTypeTache
        ]);

        $data = $request->all();
        $data['user_id'] = Auth::id(); // Set user_id to authenticated user

        $result = $this->agendaService->addNewTask($data);

        return response()->json($result, $result['success'] ? 201 : 500);
    }

    /**
     * Update the status of a task
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|max:255'
        ]);

        $result = $this->agendaService->updateTaskStatus($id, $request->all());

        return response()->json($result, $result['success'] ? 200 : 404);
    }
public function UpdateFieldsForAdvancement(Request $request, $id)
{
    $request->validate([
        'AdvancementComment' => 'nullable|string',
        'AdvancementAudio_Attache' => 'nullable|file|mimes:mp3,wav,m4a,ogg,webm',
        'AdvancementDoc_Attache' => 'nullable|file|mimes:pdf,doc,docx,jpg,png',
    ]);

    $data = $request->all();
    $data['task_id'] = $id;

    $result = $this->agendaService->UpdateAdvancementFields($data);

    return response()->json($result, $result['success'] ? 200 : 500);
}


    /**
     * Get tasks of the authenticated user
     */
    public function getMyTasks()
    {
        $result = $this->agendaService->getAllAuthUserTasks();

        return response()->json($result, $result['success'] ? 200 : 500);
    }   
    
    public function getMyLongTermTasks()
    {
        $result = $this->agendaService->getAllAuthUserLongTermTasks();

        return response()->json($result, $result['success'] ? 200 : 500);
    }
 public function getMyTasksForDashboard()
    {
        $result = $this->agendaService->getAllAuthUserTasksForDashboard();

        return response()->json($result, $result['success'] ? 200 : 500);
    }
    /**
     * Get all tasks (for admin or managers)
     */
    public function getAllTasks()
    {
        $result = $this->agendaService->getAllEmployeeTasks();

        return response()->json($result, $result['success'] ? 200 : 500);
    } 
    public function getAllEmployeeTasksForDashboard()
    {
        $result = $this->agendaService->getAllEmployeeTasksForDashboard();

        return response()->json($result, $result['success'] ? 200 : 500);
    }
 public function getYesterdayAllTasks()
    {
        $result = $this->agendaService->getYesterdayUserTasks();

        return response()->json($result, $result['success'] ? 200 : 500);
    }
    /**
     * Get tasks for a specific user
     */
    public function getUserTasks($userId)
    {
        $result = $this->agendaService->getUserTasks($userId);

        return response()->json($result, $result['success'] ? 200 : 404);
    }
 public function getUserLongTermTasks($userId)
    {
        $result = $this->agendaService->getUserLongTermTasks($userId);

        return response()->json($result, $result['success'] ? 200 : 404);
    }
    /**
     * Delete a task by its ID
     */
    public function deleteTask($id)
    {
        $result = $this->agendaService->deleteTaskbyId($id);

        return response()->json($result, $result['success'] ? 200 : 404);
    }

public function getMyEvaluation(Request $request)
{
    $result = $this->agendaService->getMyTaskEvaluation($request->id);

    return response()->json(
        $result,
        $result['success'] ? 200 : 500
    );
}  



public function updateToAddCalendar(Request $request, $id)
{
    $data = $request->all();
    $data['task_id'] = $id;

    $result = $this->agendaService->updateToAddCalendar($data);

    if (!$result['success']) {
        return response()->json($result, 400);
    }

    return response()->json($result, 200);
}
}