<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
     protected $fillable = [
        'offer_id',
        'offerPub_id',
        'OfferPubExtraInfos_id',
        'uuid',
        'chantier_id',
        'coordinates',
        'surface_batie',
        'surface_plancher',
        'estimation_Project',
        'agent_Resp',
        'agentBatiment',
        'agentChentiers',
        'Hauteur_Constru',
        'surface_Utile',
        'prix_Surface_Utile',
        'Totale_Prix_Utile',
        'Taux_Intere_moratoire',
        'Taux_Indemnite',
        'Taux_Indemnite_Resiliation',
        'delai_estimatif_projet',
        'delai_phase_etude',
        'cos',
        'cus',
        'Architectcontractfilepath',
        'AttestaionEnregistremantActeConvetion',
        'contratSigne',
        'dateSignatureContrat',
        'IsContractSigned',
        'status'
    ];
 
    protected $casts = [
        'coordinates' => 'array',
    ];

    public function getProjectIdAttribute()
    {
        $date = now()->format('Y');
        $paddedId = str_pad($this->id, 4, '0', STR_PAD_LEFT);
        return "{$paddedId}/{$date}";
    }

    public function getProjectIdFormatAttribute()
    {
        $year = $this->created_at?->format('y');

        $paddedId = str_pad($this->id, 3, '0', STR_PAD_LEFT);
        return "PR-{$year}-{$paddedId}";
    }

    protected $appends = ['project_id', 'project_id_Format'];

    public function AdminDocs()
    {
        return $this->hasMany(AdminDocs::class);
    }

    public function offer()
    {
        return $this->belongsTo(Offer::class);
    }
   public function offerPublic()
{
    return $this->belongsTo(OfferPublic::class, 'offerPub_id');
}
    public function intervenants()
    {
        return $this->belongsToMany(Intervenant::class, 'intervenant_project');
    }

    public function phaseEtude()
    {
        return $this->hasOne(ProjectphaseEtude::class);
    }

    public function Autorisation()
    {
        return $this->hasOne(Autorisation::class);
    }
    public function Collaboration()
    {
        return $this->hasOne(Collaboration::class);
    }
    public function chantier()
    {
        return $this->belongsTo(Chantier::class);
    }

      public function Tasks()
    {
        return $this->hasMany(Tasks::class);
    }
     // Relationships with User model
    public function agentResponsable()
    {
        return $this->belongsTo(User::class, 'agent_Resp');
    }

    public function agentBatiment()
    {
        return $this->belongsTo(User::class, 'agentBatiment');
    }

    public function agentChantiers()
    {
        return $this->belongsTo(User::class, 'agentChentiers');
    }
public function OfferPubExtraInfos()
{
    return $this->belongsTo(
        OfferPubExtraInfos::class,
        'OfferPubExtraInfos_id'
    );
}
public function notesHonoraires()
{
    return $this->hasMany(NoteHonoraire::class);
}

    public static function boot()
    {
        parent::boot();

        static::creating(function ($project) {
            $project->uuid = Str::uuid();
        });
    }


//this agenda its for the chantier aevents (meetings, appointments, deadlines, etc.) 
    public function agendaEvents()
{
    return $this->hasMany(ProjectAgendaEvent::class);
}
}