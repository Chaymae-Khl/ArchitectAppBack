<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectAgendaEvent extends Model
{
      protected $fillable = [
        'project_id',
        'title',
        'description',
        'event_date',
        'start_time',
        'end_time',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    protected $casts = [
        'event_date' => 'date:Y-m-d',
    ];
}
