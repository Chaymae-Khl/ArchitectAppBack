<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Relations\HasOne;

class NoteHonoraire extends Model
{
        protected $table = 'note_honoraires__public__project'; 

    protected $fillable = [
        'uuid', 'project_id', 'numero_note', 'base_calcul', 'montant_base_ht',
        'taux_honoraire', 'montant_honoraire_base_ht', 'tva_base', 'montant_honoraire_base_ttc',
        'appliquer_ras_ir', 'appliquer_ras_tva', 'taux_ir', 'taux_tva', 'taux_ras_tva',
        'decomptes_provisoires', 'tableau_honoraires',
        'total_honoraires_ht', 'montant_ir', 'honoraires_apres_ir', 'montant_tva',
        'montant_ras_tva', 'tva_nette_a_percevoir', 'deja_percu_ht', 'a_percevoir_ht', 'total_ttc','noteHonoraireFile'
    ];

    protected $casts = [
        'decomptes_provisoires' => 'array',
        'tableau_honoraires'    => 'array',
        'appliquer_ras_ir'      => 'boolean',
        'appliquer_ras_tva'     => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(fn ($n) => $n->uuid = (string) Str::uuid());
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

public function facture(): HasOne
{
    return $this->hasOne(Facture::class, 'note_honoraire_id', 'id');
}
}