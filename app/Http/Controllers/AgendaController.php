<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Tasks;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
class AgendaController extends Controller
{
    /**
     * Add a task to a user
     */
    public function addTask(Request $request)
    {
        $request->validate([
            'Task' => 'required|string|max:255',
            'Description' => 'nullable|string',
            'status' => 'nullable|string',
            'priorite' => 'nullable|string',
            'Doc_Attache' => 'nullable|file|mimes:pdf,doc,docx,jpg,png|max:2048',
            'Audio_Attache' => 'nullable|file|mimes:mp3,wav,m4a|max:5120',
            'start_date' => 'nullable|date_format:Y-m-d\TH:i',
            'end_date' => 'nullable|date_format:Y-m-d\TH:i',
            'user_id' => 'required|exists:users,id'
        ]);

        try {
            // 🕒 Parse start and end dates properly
            $start = $request->start_date ? Carbon::parse($request->start_date) : null;
            $end = $request->end_date ? Carbon::parse($request->end_date) : null;

            $taskData = [
                'Task' => $request->Task,
                'Description' => $request->Description,
                'status' => $request->status,
                'priorite' => $request->priorite,
                'start_date' => $start,
                'end_date' => $end,
                'userTask' => $request->user_id
            ];

            if ($request->hasFile('Doc_Attache')) {
                $taskData['Doc_Attache'] = $request->file('Doc_Attache')->store('documents', 'public');
            }

            if ($request->hasFile('Audio_Attache')) {
                $taskData['Audio_Attache'] = $request->file('Audio_Attache')->store('audio', 'public');
            }

            $task = Tasks::create($taskData);

            return response()->json([
                'message' => 'Task created successfully',
                'task' => $task
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error creating task',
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
        $tasks = Tasks::with('user') // Eager load the user relationship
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
                            // 🆕 Add user name
                            'user_name' => $task->user ? $task->user->name : null,
                            // 🕒 Format date to valid ISO string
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
            $tasks = Tasks::where('userTask', $userId)
                        ->orderBy('created_at', 'desc')
                        ->get();

            return response()->json([
                'user' => $user->name,
                'tasks' => $tasks,
                'total' => $tasks->count()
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
            $task->delete();

            return response()->json([
                'message' => 'Task deleted successfully'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error deleting task',
                'error' => $e->getMessage()
            ], 404);
        }
    }
}