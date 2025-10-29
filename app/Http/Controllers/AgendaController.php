<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tasks;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;

class AgendaController extends Controller
{
    /**
     * Add a task to a user
     */
 public function addTask(Request $request)
{   
    $user = Auth::user();
    $userId=$user->id;
    $request->validate([
        'Task' => 'required|string|max:255',
        'project_id'=> 'nullable',
        'Description' => 'nullable|string',
        'status' => 'nullable|string',
        'priorite' => 'nullable|string',
        'Doc_Attache' => 'nullable|file',
        'Audio_Attache' => 'nullable|file',
        'start_date' => 'nullable|date_format:Y-m-d\TH:i',
        'end_date' => 'nullable|date_format:Y-m-d\TH:i',
        'user_id' => 'required|exists:users,id',
        'Created_by_user' => 'nullable'


    ]);

    try {
        $start = $request->start_date ? Carbon::parse($request->start_date) : null;
        $end = $request->end_date ? Carbon::parse($request->end_date) : null;

        // Define public file directories
        $fileFields = [
            'Doc_Attache' => 'documents/Agenda/Tasks/documents',
            'Audio_Attache' => 'documents/Agenda/Tasks/audio',
        ];

        $taskData = [
            'Task' => $request->Task,
            'project_id'=> $request->project_id,
            'Description' => $request->Description,
            'status' => $request->status,
            'priorite' => $request->priorite,
            'start_date' => $start,
            'end_date' => $end,
            'userTask' => $request->user_id,
            'Created_by_user'=>$userId
        ];

        // Handle file uploads directly into /public/documents
        foreach ($fileFields as $field => $path) {
            if ($request->hasFile($field) && $request->file($field) instanceof \Illuminate\Http\UploadedFile) {
                $file = $request->file($field);
                $fileName = $file->getClientOriginalName();

                // Store file manually in public/documents/...
                $file->move(public_path($path . '/' . $request->user_id), $fileName);

                // Save the relative path in DB (e.g. "documents/Agenda/Tasks/documents/5/file.pdf")
                $taskData[$field] = $path . '/' . $request->user_id . '/' . $fileName;
            }
        }

        $task = Tasks::create($taskData);

        return response()->json([
            'message' => '✅ Task created successfully',
            'task' => $task
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'message' => '❌ Error creating task',
            'error' => $e->getMessage()
        ], 500);
    }
}
//Add the task for the user that is authenticated 

 public function addTaskForAuthUser(Request $request)
{
    $user = Auth::user();
    $userId=$user->id;
    $request->validate([
        'Task' => 'required|string|max:255',
        'project_id'=> 'nullable',
        'Description' => 'nullable|string',
        'status' => 'nullable|string',
        'priorite' => 'nullable|string',
        'Doc_Attache' => 'nullable|file',
        'Audio_Attache' => 'nullable|file',
        'start_date' => 'nullable|date_format:Y-m-d\TH:i',
        'end_date' => 'nullable|date_format:Y-m-d\TH:i',
        'user_id' => 'nullable',
        'Created_by_user' => 'nullable'

    ]);

    try {
        $start = $request->start_date ? Carbon::parse($request->start_date) : null;
        $end = $request->end_date ? Carbon::parse($request->end_date) : null;

        // Define public file directories
        $fileFields = [
            'Doc_Attache' => 'documents/Agenda/Tasks/documents',
            'Audio_Attache' => 'documents/Agenda/Tasks/audio',
        ];

        $taskData = [
            'Task' => $request->Task,
            'project_id'=> $request->project_id,
            'Description' => $request->Description,
            'status' => $request->status,
            'priorite' => $request->priorite,
            'start_date' => $start,
            'end_date' => $end,
            'userTask' =>  $userId,
             'Created_by_user'=>$userId
        ];

        // Handle file uploads directly into /public/documents
        foreach ($fileFields as $field => $path) {
            if ($request->hasFile($field) && $request->file($field) instanceof \Illuminate\Http\UploadedFile) {
                $file = $request->file($field);
                $fileName = $file->getClientOriginalName();

                // Store file manually in public/documents/...
                $file->move(public_path($path . '/' . $request->user_id), $fileName);

                // Save the relative path in DB (e.g. "documents/Agenda/Tasks/documents/5/file.pdf")
                $taskData[$field] = $path . '/' . $request->user_id . '/' . $fileName;
            }
        }

        $task = Tasks::create($taskData);

        return response()->json([
            'message' => '✅ Task created successfully',
            'task' => $task
        ], 201);

    } catch (\Exception $e) {
        return response()->json([
            'message' => '❌ Error creating task',
            'error' => $e->getMessage()
        ], 500);
    }
}
    /**
     * Update the status of a task
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|string|max:255'
        ]);

        try {
            $task = Tasks::findOrFail($id);
            $task->status = $request->status;
            $task->save();

            return response()->json([
                'message' => 'Task status updated successfully',
                'task' => $task
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error updating task status',
                'error' => $e->getMessage()
            ], 404);
        }
    }



    /**
     * Get tasks of the authenticated user
     */
     public function getMyTasks()
{
    try {
        $user = Auth::user();
        $tasks = Tasks::with(['user','Project.offer']) // Eager load the user relationship
                    ->where('userTask', $user->id)
                    ->orderBy('created_at', 'desc')
                    ->get()
                    ->map(function ($task) {
                        return [
                            'id' => $task->id,
                            'Task' => $task->Task,
                            'Description' => $task->Description,
                            'Doc_Attache' => $task->Doc_Attache,
                            'Audio_Attache' => $task->Audio_Attache,
                            'userTask' => $task->userTask,
                            'priorite'=> $task->priorite,
                            'status'=> $task->status,
                            'project_name' => $task->Project?->offer ? $task->Project?->offer->project_title_prov : null,
                            // user name
                            'taskCreatedBy' => $task->TaskCreatedByUser ? $task->TaskCreatedByUser->name : null,

                            // Format date to valid ISO string
                            'start_date' => $task->start_date ? Carbon::parse($task->start_date)->format('Y-m-d\TH:i:s') : null,
                            'end_date' => $task->end_date ? Carbon::parse($task->end_date)->format('Y-m-d\TH:i:s') : null,
                            'created_at' => $task->created_at ? Carbon::parse($task->created_at)->format('Y-m-d\TH:i:s') : null,
                            'updated_at' => $task->updated_at ? Carbon::parse($task->updated_at)->format('Y-m-d\TH:i:s') : null,
                        ];
                    });

        return response()->json([
            'tasks' => $tasks,
            'total' => $tasks->count()
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Error retrieving tasks',
            'error' => $e->getMessage()
        ], 500);
    }
}

    /**
     * Get all tasks (for admin or managers)
     */
    public function getAllTasks()
    {
        try {
            $tasks = Tasks::with('user')
                        ->orderBy('created_at', 'desc')
                        ->get();

            return response()->json([
                'tasks' => $tasks,
                'total' => $tasks->count()
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error retrieving all tasks',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get tasks for a specific user
     */
    public function getUserTasks($userId)
    {
        try {
            $user = User::findOrFail($userId);
            $tasks = Tasks::with('Project.offer')
                        ->where('userTask', $userId)
                        ->orderBy('created_at', 'desc')
                        ->get();

            // Map tasks to include project_name for each task
            $tasksWithProjectName = $tasks->map(function ($task) {
                return [
                    'id' => $task->id,
                    'Task' => $task->Task,
                    'Description' => $task->Description,
                    'status'=> $task->status,
                    'priorite'=> $task->priorite,
                    'Doc_Attache' => $task->Doc_Attache,
                    'Audio_Attache' => $task->Audio_Attache,
                    'userTask' => $task->userTask,
                    'taskCreatedBy' => $task->TaskCreatedByUser ? $task->TaskCreatedByUser->name : null,
                    'project_name' => $task->Project && $task->Project->offer ? $task->Project->offer->project_title_prov : null,
                    'start_date' => $task->start_date ? Carbon::parse($task->start_date)->format('Y-m-d\TH:i:s') : null,
                    'end_date' => $task->end_date ? Carbon::parse($task->end_date)->format('Y-m-d\TH:i:s') : null,
                    'created_at' => $task->created_at ? Carbon::parse($task->created_at)->format('Y-m-d\TH:i:s') : null,
                    'updated_at' => $task->updated_at ? Carbon::parse($task->updated_at)->format('Y-m-d\TH:i:s') : null,
                ];
            });

            return response()->json([
                'user' => $user->name,
                'tasks' => $tasksWithProjectName,
                'total' => $tasksWithProjectName->count()
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'User not found or error retrieving tasks',
                'error' => $e->getMessage()
            ], 404);
        }
    }

    /**
     * Delete a task by its ID
     */
 public function deleteTask($id)
{
    try {
        $task = Tasks::findOrFail($id);

        // File fields to delete
        $fileFields = ['Doc_Attache', 'Audio_Attache'];

        foreach ($fileFields as $field) {
            if (!empty($task->$field)) {
                // Build the absolute path to the file in /public
                $filePath = public_path($task->$field);

                // Check and delete
                if (File::exists($filePath)) {
                    File::delete($filePath);
                }
            }
        }

        $task->delete();

        return response()->json([
            'message' => '✅ Task deleted successfully'
        ], 200);

    } catch (\Exception $e) {
        return response()->json([
            'message' => '❌ Error deleting task',
            'error' => $e->getMessage()
        ], 404);
    }
}
}