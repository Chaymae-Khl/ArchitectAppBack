<?php

namespace App\Interfaces;

interface AgendaInterface
{
    public function getAllAuthUserTasks();
    public function getAllEmployeeTasks();
    public function getUserTasks($id);
    public function addNewTask(array $data);
    public function updateTaskStatus($id, array $data);
    public function deleteTaskbyId($id);
    public function getYesterdayUserTasks();
    public function UpdateAdvancementFields(array $data);

}