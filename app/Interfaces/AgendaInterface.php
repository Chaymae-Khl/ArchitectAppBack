<?php

namespace App\Interfaces;

interface AgendaInterface
{
    public function getAllAuthUserTasks();
    public function getAllAuthUserLongTermTasks();
    public function getAllAuthUserTasksForDashboard();
    public function getAllEmployeeTasksForDashboard();
    public function getAllEmployeeTasks();
    public function getUserTasks($id);
    public function getUserLongTermTasks($id);
    public function addNewTask(array $data);
    public function updateTaskStatus($id, array $data);
    public function deleteTaskbyId($id);
    public function getYesterdayUserTasks();
    public function UpdateAdvancementFields(array $data);
public function getMyTaskEvaluation($id);
public function updateToAddCalendar(array $data);

}