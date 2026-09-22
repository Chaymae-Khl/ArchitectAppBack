<?php

namespace App\Services;

use App\Interfaces\AgendaInterface;
use App\Models\Tasks;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;

class AgendaService implements AgendaInterface
{
    public function getAllAuthUserTasks()
    {
        try {
            $user = Auth::user();
            $tasks = Tasks::with(['user', 'Project.offer'])
                        ->where('userTask', $user->id)
                        ->where('StatusTypeTache', 'normale') // Filter for long-term tasks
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
                                'priorite' => $task->priorite,
                                'TypeTache' => $task->TypeTache,
                                'StatusTypeTache' => $task->StatusTypeTache,
                                'status' => $task->status,
                                'project_name' => $task->Project?->offer ? $task->Project?->offer->project_title_prov : null,
                                'taskCreatedBy' => $task->TaskCreatedByUser ? $task->TaskCreatedByUser->name : null,
                                'AdvancementDoc_Attache' => $task->AdvancementDoc_Attache,
                                'AdvancementAudio_Attache' => $task->AdvancementAudio_Attache,
                                'AdvancementComment' => $task->AdvancementComment,
                                'start_date' => $task->start_date ? Carbon::parse($task->start_date)->format('Y-m-d\TH:i:s') : null,
                                'end_date' => $task->end_date ? Carbon::parse($task->end_date)->format('Y-m-d\TH:i:s') : null,
                                'created_at' => $task->created_at ? Carbon::parse($task->created_at)->format('Y-m-d\TH:i:s') : null,
                                'updated_at' => $task->updated_at ? Carbon::parse($task->updated_at)->format('Y-m-d\TH:i:s') : null,
                            ];
                        });

            return [
                'success' => true,
                'tasks' => $tasks,
                'total' => $tasks->count()
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error retrieving tasks',
                'error' => $e->getMessage()
            ];
        }
    }
  public function getAllAuthUserLongTermTasks()
    {
        try {
            $user = Auth::user();
            $tasks = Tasks::with(['user', 'Project.offer'])
                        ->where('userTask', $user->id)
                        ->where('StatusTypeTache', 'longTerme') // Filter for long-term tasks
                        ->orderBy('created_at', 'desc')
                        ->get()
                        ->map(function ($task) {
                            return [
                                'id' => $task->id,
                                'Task' => $task->Task,
                                'Description' => $task->Description, 
                                'userTask' => $task->userTask,
                                'priorite' => $task->priorite, 
                                'StatusTypeTache' => $task->StatusTypeTache,
                                'status' => $task->status, 
                            ];
                        });

            return [
                'success' => true,
                'tasks' => $tasks,
                'total' => $tasks->count()
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error retrieving tasks',
                'error' => $e->getMessage()
            ];
        }
    }
    
public function getAllAuthUserTasksForDashboard()
{
    try {
        $user = Auth::user();

        $yesterday = Carbon::yesterday()->startOfDay();
        $tomorrow = Carbon::tomorrow()->endOfDay();

        $tasks = Tasks::with(['user', 'Project.offer'])
            ->where('userTask', $user->id)
            ->where(function ($query) use ($yesterday, $tomorrow) {
                $query->whereBetween('start_date', [$yesterday, $tomorrow])
                      ->orWhereBetween('end_date', [$yesterday, $tomorrow]);
            })
            ->orderBy('start_date', 'asc')
            ->get()
            ->map(function ($task) {
                return [
                    'id' => $task->id,
                    'Task' => $task->Task,
                    'userTask' => $task->userTask,
                    'priorite' => $task->priorite,
                    'TypeTache' => $task->TypeTache,
                    'StatusTypeTache' => $task->StatusTypeTache,
                    'status' => $task->status,
                    'start_date' => $task->start_date 
                        ? Carbon::parse($task->start_date)->format('Y-m-d\TH:i:s') 
                        : null,
                    'end_date' => $task->end_date 
                        ? Carbon::parse($task->end_date)->format('Y-m-d\TH:i:s') 
                        : null,
                ];
            });

        return [
            'success' => true,
            'tasks' => $tasks,
            'total' => $tasks->count()
        ];

    } catch (\Exception $e) {
        return [
            'success' => false,
            'message' => 'Error retrieving tasks',
            'error' => $e->getMessage()
        ];
    }
}

    public function getAllEmployeeTasks()
    {
        try {
            $tasks = Tasks::with('user')
                        ->orderBy('created_at', 'desc')
                        ->get();

            return [
                'success' => true,
                'tasks' => $tasks,
                'total' => $tasks->count()
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error retrieving all tasks',
                'error' => $e->getMessage()
            ];
        }
    }
public function getAllEmployeeTasksForDashboard()
{
    try {
        $yesterday = Carbon::yesterday()->startOfDay();
        $tomorrow  = Carbon::tomorrow()->endOfDay();

        $tasks = Tasks::with('user')
            ->whereBetween('created_at', [$yesterday, $tomorrow])
            ->where('userTask', '!=', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return [
            'success' => true,
            'tasks' => $tasks,
            'total' => $tasks->count()
        ];

    } catch (\Exception $e) {
        return [
            'success' => false,
            'message' => 'Error retrieving filtered tasks',
            'error' => $e->getMessage()
        ];
    }
}
    public function getUserTasks($id)
    {
        try {
            $user = User::findOrFail($id);
            $tasks = Tasks::with('Project.offer')
                        ->where('userTask', $id)
                        ->where('StatusTypeTache', 'normale')
                        ->orderBy('created_at', 'desc')
                        ->get()
                        ->map(function ($task) {
                            return [
                                'id' => $task->id,
                                'Task' => $task->Task,
                                'Description' => $task->Description,
                                'status' => $task->status,
                                'priorite' => $task->priorite,
                                'TypeTache' => $task->TypeTache,
                                'StatusTypeTache' => $task->StatusTypeTache,
                                'Doc_Attache' => $task->Doc_Attache,
                                'Audio_Attache' => $task->Audio_Attache,
                                  'AdvancementDoc_Attache' => $task->AdvancementDoc_Attache,
                                'AdvancementAudio_Attache' => $task->AdvancementAudio_Attache,
                                'AdvancementComment' => $task->AdvancementComment,
                                'userTask' => $task->userTask,
                                'taskCreatedBy' => $task->TaskCreatedByUser ? $task->TaskCreatedByUser->name : null,
                                'project_name' => $task->Project && $task->Project->offer ? $task->Project->offer->project_title_prov : null,
                                'start_date' => $task->start_date ? Carbon::parse($task->start_date)->format('Y-m-d\TH:i:s') : null,
                                'end_date' => $task->end_date ? Carbon::parse($task->end_date)->format('Y-m-d\TH:i:s') : null,
                                'created_at' => $task->created_at ? Carbon::parse($task->created_at)->format('Y-m-d\TH:i:s') : null,
                                'updated_at' => $task->updated_at ? Carbon::parse($task->updated_at)->format('Y-m-d\TH:i:s') : null,
                            ];
                        });

            return [
                'success' => true,
                'user' => $user->name,
                'user_id' => $user->id,
                'tasks' => $tasks,
                'total' => $tasks->count()
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'User not found or error retrieving tasks',
                'error' => $e->getMessage()
            ];
        }
    }


 public function getUserLongTermTasks($id)
    {
        try {
            $user = User::findOrFail($id);
            $tasks = Tasks::with('Project.offer')
                        ->where('userTask', $id)
                        ->where('StatusTypeTache', 'longTerme')
                        ->orderBy('created_at', 'desc')
                        ->get()
                        ->map(function ($task) {
                            return [
                                'id' => $task->id,
                                'Task' => $task->Task,
                                'Description' => $task->Description,
                                'status' => $task->status,
                                'priorite' => $task->priorite,
                                'TypeTache' => $task->TypeTache,
                                'StatusTypeTache' => $task->StatusTypeTache,
                           
                                'userTask' => $task->userTask,
                             
                            ];
                        });

            return [
                'success' => true,
                'user' => $user->name,
                'user_id' => $user->id,
                'tasks' => $tasks,
                'total' => $tasks->count()
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'User not found or error retrieving tasks',
                'error' => $e->getMessage()
            ];
        }
    }







    public function addNewTask(array $data)
    {
        try {
            $user = Auth::user();
            $userId = $user->id;

            // Parse dates
            $start = isset($data['start_date']) ? Carbon::parse($data['start_date']) : null;
            $end = isset($data['end_date']) ? Carbon::parse($data['end_date']) : null;

            $taskData = [
                'Task' => $data['Task'],
                'project_id' => $data['project_id'] ?? null,
                'Description' => $data['Description'] ?? null,
                'status' => $data['status'] ?? null,
                'priorite' => $data['priorite'] ?? null,
                'TypeTache' => $data['TypeTache'] ?? null,
                'StatusTypeTache' => $data['StatusTypeTache'] ?? null,
                'start_date' => $start,
                'end_date' => $end,
                'userTask' => $data['user_id'] ?? $userId,
                'Created_by_user' => $userId
            ];

            // Handle file uploads
            $fileFields = [
                'Doc_Attache' => 'documents/Agenda/Tasks/documents',
                'Audio_Attache' => 'documents/Agenda/Tasks/audio',
            ];

            foreach ($fileFields as $field => $path) {
                if (isset($data[$field]) && $data[$field] instanceof \Illuminate\Http\UploadedFile) {
                    $file = $data[$field];
                    $fileName = $file->getClientOriginalName();
                    $fileUserId = $data['user_id'] ?? $userId;

                    $file->move(public_path($path . '/' . $fileUserId), $fileName);
                    $taskData[$field] = $path . '/' . $fileUserId . '/' . $fileName;
                }
            }

            $task = Tasks::create($taskData);

            return [
                'success' => true,
                'message' => '✅ Task created successfully',
                'task' => $task
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => '❌ Error creating task',
                'error' => $e->getMessage()
            ];
        }
    }


public function UpdateAdvancementFields(array $data)
{
    try {
        // Validate that we have a task ID to update
        if (!isset($data['task_id']) || empty($data['task_id'])) {
            return [
                'success' => false,
                'message' => '❌ Task ID is required for update'
            ];
        }
        
        $taskId = $data['task_id'];
        
        // Find the existing task
        $task = Tasks::find($taskId);
        
        if (!$task) {
            return [
                'success' => false,
                'message' => '❌ Task not found'
            ];
        }
        
        // Prepare update data
        $updateData = [];
        
        // Update comment if provided
        if (isset($data['AdvancementComment'])) {
            $updateData['AdvancementComment'] = $data['AdvancementComment'];
        }
        
        // Handle file uploads
        $fileFields = [
            'AdvancementAudio_Attache' => 'documents/Agenda/Tasks/audio',
            'AdvancementDoc_Attache' => 'documents/Agenda/Tasks/documents',
        ];
        
        foreach ($fileFields as $field => $path) {
            if (isset($data[$field]) && $data[$field] instanceof \Illuminate\Http\UploadedFile) {
                $file = $data[$field];
                $fileName = $file->getClientOriginalName();
                $fileUserId = $data['user_id'] ?? ($task->user_id ?? null);
                
                // Optional: Delete old file if exists
                if ($task->$field && file_exists(public_path($task->$field))) {
                    unlink(public_path($task->$field));
                }
                
                // Ensure directory exists
                $fullPath = public_path($path . '/' . $fileUserId);
                if (!file_exists($fullPath)) {
                    mkdir($fullPath, 0755, true);
                }
                
                $file->move($fullPath, $fileName);
                $updateData[$field] = $path . '/' . $fileUserId . '/' . $fileName;
            }
        }
        
        // Only update if there's something to update
        if (!empty($updateData)) {
            $task->update($updateData);
            
            // Refresh the model to get updated attributes
            $task->refresh();
            
            return [
                'success' => true,
                'message' => '✅ Task updated successfully',
                'task' => $task
            ];
        } else {
            return [
                'success' => true,
                'message' => 'ℹ️ No changes to update',
                'task' => $task
            ];
        }
        
    } catch (\Exception $e) {
        return [
            'success' => false,
            'message' => '❌ Error updating task',
            'error' => $e->getMessage()
        ];
    }
}


    public function updateTaskStatus($id, array $data)
    {
        try {
            $task = Tasks::findOrFail($id);
            $task->status = $data['status'];
           
    if ( $data['status']  === 'done' || $data['status']  === 'Terminée' )
       
     {
        $task->completed_at = now();
    }

    $task->save();
            return [
                'success' => true,
                'message' => 'Task status updated successfully',
                'task' => $task
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Error updating task status',
                'error' => $e->getMessage()
            ];
        }
    }

    public function deleteTaskbyId($id)
    {
        try {
            $task = Tasks::findOrFail($id);

            // File fields to delete
            $fileFields = ['Doc_Attache', 'Audio_Attache'];

            foreach ($fileFields as $field) {
                if (!empty($task->$field)) {
                    $filePath = public_path($task->$field);
                    if (File::exists($filePath)) {
                        File::delete($filePath);
                    }
                }
            }

            $task->delete();

            return [
                'success' => true,
                'message' => '✅ Task deleted successfully'
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => '❌ Error deleting task',
                'error' => $e->getMessage()
            ];
        }
    }
public function getYesterdayUserTasks()
{
    try {
        $yesterdayStart = Carbon::yesterday()->startOfDay();
        $yesterdayEnd   = Carbon::yesterday()->endOfDay();
        $yesterdayDate  = Carbon::yesterday()->toDateString(); // ← added

        $tasks = Tasks::with(['User.employee', 'Project.offer', 'TaskCreatedByUser'])
            ->whereBetween('created_at', [$yesterdayStart, $yesterdayEnd])
            ->orderBy('created_at', 'desc')
            ->get();

        $groupedTasks = $tasks->groupBy('userTask')->map(function ($userTasks) {

            $user = $userTasks->first()->User;

            return [
                'user_id'    => $user->id,
                'user_name'  => $user->name,
                'user_image' => optional($user->employee)->Photo,
                'tasks'      => $userTasks->map(function ($task) {
                    return [
                        'id' => $task->id,
                        'Task' => $task->Task,
                        'Description' => $task->Description,
                        'Doc_Attache' => $task->Doc_Attache,
                        'Audio_Attache' => $task->Audio_Attache,
                        'userTask' => $task->userTask,
                        'priorite' => $task->priorite,
                        'TypeTache' => $task->TypeTache,
                         'StatusTypeTache' => $task->StatusTypeTache,
                        'status' => $task->status,
                          'AdvancementDoc_Attache' => $task->AdvancementDoc_Attache,
                                'AdvancementAudio_Attache' => $task->AdvancementAudio_Attache,
                                'AdvancementComment' => $task->AdvancementComment,
                        'project_name' => $task->Project?->offer?->project_title_prov,
                        'taskCreatedBy' => $task->TaskCreatedByUser?->name,
                        'start_date' => $task->start_date
                            ? Carbon::parse($task->start_date)->format('Y-m-d\TH:i:s')
                            : null,
                        'end_date' => $task->end_date
                            ? Carbon::parse($task->end_date)->format('Y-m-d\TH:i:s')
                            : null,
                        'created_at' => Carbon::parse($task->created_at)->format('Y-m-d\TH:i:s'),
                        'updated_at' => Carbon::parse($task->updated_at)->format('Y-m-d\TH:i:s'),
                    ];
                })->values()
            ];
        })->values();

        return [
            'success'        => true,
            'yesterday_date' => $yesterdayDate, // ← added
            'users'          => $groupedTasks,
            'total_users'    => $groupedTasks->count()
        ];

    } catch (\Exception $e) {
        return [
            'success' => false,
            'message' => 'Error retrieving yesterday tasks',
            'error' => $e->getMessage()
        ];
    }
}
public function getMyTaskEvaluation()
{
    $userId = Auth::id();

    $tasks = Tasks::where('userTask', $userId)
        ->whereNotNull('end_date')
        ->get();

    $totalTasks = $tasks->count();

    if ($totalTasks === 0) {
        return [
            'success' => true,
            'data' => [
                'total_tasks' => 0,
                'completed_tasks' => 0,
                'on_time_tasks' => 0,
                'late_tasks' => 0,
                'pending_tasks' => 0,
                'respect_rate' => 0,
            ]
        ];
    }

    $completedTasks = 0;
    $onTimeTasks = 0;
    $lateTasks = 0;
    $pendingTasks = 0;

    // Grace period for completed tasks: 5 minutes
    $graceMinutes = 5;

    // Task becomes "late" only 1 full day after the deadline
    $lateAfterDays = 1;

    foreach ($tasks as $task) {

        $endDate = \Carbon\Carbon::parse($task->end_date);

        $isCompleted = strtolower($task->status) === 'Terminée';

        if ($isCompleted && $task->completed_at) {

            $completedTasks++;

            $completedAt = \Carbon\Carbon::parse($task->completed_at);

            // 5-minute grace period for completion
            $deadlineWithGrace = $endDate->copy()->addMinutes($graceMinutes);

            if ($completedAt->lte($deadlineWithGrace)) {
                $onTimeTasks++;
            } else {
                $lateTasks++;
            }

        } else {

            // Task is not completed yet

            // It becomes late only after 1 full day has passed
            $lateDate = $endDate->copy()->addDays($lateAfterDays);

            if (now()->gt($lateDate)) {
                $lateTasks++;
            } else {
                $pendingTasks++;
            }
        }
    }

    $evaluatedTasks = $onTimeTasks + $lateTasks;

    $respectRate = $evaluatedTasks > 0
        ? round(($onTimeTasks / $evaluatedTasks) * 100, 1)
        : 0;

    return [
        'success' => true,
        'data' => [
            'total_tasks' => $totalTasks,
            'completed_tasks' => $completedTasks,
            'on_time_tasks' => $onTimeTasks,
            'late_tasks' => $lateTasks,
            'pending_tasks' => $pendingTasks,
            'respect_rate' => $respectRate,
        ]
    ];
}
public function updateToAddCalendar(array $data)
{
    try {
        // Validate task ID
        if (!isset($data['task_id']) || empty($data['task_id'])) {
            return [
                'success' => false,
                'message' => '❌ Task ID is required for update'
            ];
        }

        $taskId = $data['task_id'];

        // Find the existing task
        $task = Tasks::find($taskId);

        if (!$task) {
            return [
                'success' => false,
                'message' => '❌ Task not found'
            ];
        }

        // Validate dates
        if (empty($data['start_date']) || empty($data['end_date'])) {
            return [
                'success' => false,
                'message' => '❌ Start date and end date are required'
            ];
        }

        $startDate = Carbon::parse($data['start_date']);
        $endDate   = Carbon::parse($data['end_date']);
        $StatusTypeTache=$data['StatusTypeTache'];
        if ($endDate->lessThan($startDate)) {
            return [
                'success' => false,
                'message' => '❌ End date must be after start date'
            ];
        }

        // Update only the calendar-related fields
        $task->start_date = $startDate;
        $task->end_date   = $endDate;
        $task->StatusTypeTache=$StatusTypeTache;
        $task->save();

        $task->refresh();

        return [
            'success' => true,
            'message' => '✅ Task dates updated successfully',
            'task'    => [
                'id'         => $task->id,
                'Task'       => $task->Task,
                'Description'=> $task->Description,
                'status'     => $task->status,
                'priorite'   => $task->priorite,
                'TypeTache'  => $task->TypeTache,
                'StatusTypeTache' => $task->StatusTypeTache,
                'userTask'   => $task->userTask,
                'start_date' => $task->start_date
                    ? Carbon::parse($task->start_date)->format('Y-m-d\TH:i:s')
                    : null,
                'end_date'   => $task->end_date
                    ? Carbon::parse($task->end_date)->format('Y-m-d\TH:i:s')
                    : null,
                'updated_at' => $task->updated_at
                    ? Carbon::parse($task->updated_at)->format('Y-m-d\TH:i:s')
                    : null,
            ]
        ];

    } catch (\Exception $e) {
        return [
            'success' => false,
            'message' => '❌ Error updating task dates',
            'error'   => $e->getMessage()
        ];
    }
}
}