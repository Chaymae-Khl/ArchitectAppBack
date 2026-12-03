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
public function presences()
{
    return $this->hasMany(ProjectAgendaEventPresence::class, 'agenda_event_id');
}
    protected $casts = [
        'event_date' => 'date:Y-m-d',
    ];
}
