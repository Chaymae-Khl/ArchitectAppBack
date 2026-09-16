<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tasks extends Model
{
     protected $fillable = [
            'Task',
            'project_id',
            'status',
            'priorite',
            'TypeTache',
            'Description',
            'Doc_Attache',
            'Audio_Attache',
            'AdvancementDoc_Attache',
            'AdvancementAudio_Attache',
            'AdvancementComment',
            'userTask',
            'Created_by_user',
            'start_date',
            'end_date',
            'completed_at',
            'StatusTypeTache',//this to separate the task long terme and task court term 
    ];
     public function User()
    {
        return $this->belongsTo(User::class, 'userTask');
    }
    public function TaskCreatedByUser()
    {
        return $this->belongsTo(User::class, 'Created_by_user');
    }
     public function Project()
    {
        return $this->belongsTo(Project::class);
    }
}
