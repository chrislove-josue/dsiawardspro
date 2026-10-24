<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CandidatureExpert extends Model
{
    protected $table = 'candidatures_experts';

    protected $fillable = [
        'panel_id',
        'nom',
        'prenom',
        'email',
        'telephone',
        'pays',
        'ville',
        'organisation',
        'fonction_actuelle',
        'domaine_expertise',
        'annees_experience',
        'biographie',
        'linkedin',
        'site_web',
        'photo_path',
        'cv_path',
        'role_souhaite',
        'motivation',
        'statut',
        'note_interne',
        'note_jury',
        'commentaire_jury',
        'experience'
    ];

    public function panel()
    {
        return $this->belongsTo(Panel::class);
    }
}
