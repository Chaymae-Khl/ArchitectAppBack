<?php

namespace App\Models;


// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
 
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable,HasApiTokens,HasRoles;

    /** 
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active', 
    ];
 // Inverse relationships with Project model
    public function agentRespProjects()
    {
        return $this->hasMany(Project::class, 'agent_Resp');
    }

    public function agentBatimentProjects()
    {
        return $this->hasMany(Project::class, 'agentBatiment');
    }

    public function agentChentiersProjects()
    {
        return $this->hasMany(Project::class, 'agentChentiers');
    }


    // Relationships with task model
    public function tasks() 
    {
        return $this->hasMany(Tasks::class, 'userTask');
    }
    // Relationship with Employee model

    public function employee()
    {
        return $this->hasOne(Employee::class);
    }

public function attendances()
{
    return $this->hasMany(attendances::class);
}




    
    // Combined accessor to get all projects where user is involved
    public function getAllProjectsAttribute()
    {
        return $this->responsibleProjects
            ->merge($this->buildingProjects)
            ->merge($this->siteProjects)
            ->unique('id');
    }
    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
