<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectAgendaEventPresence extends Model
{
    protected $table = 'project_agenda_event_presences';

    protected $fillable = [
        'agenda_event_id',
        'user_id',
        'user_name',
        'status',
        'responded_at',
    ];

    protected $casts = [
        'responded_at' => 'datetime',
    ];

    public function event()
    {
        return $this->belongsTo(ProjectAgendaEvent::class, 'agenda_event_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}