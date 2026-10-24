<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\CandidatureExpert;

class Panel extends Model
{
    protected $fillable = [
        'titre',
        'objectif',
        'axes_discussion',
        'statut'
    ];

    protected $casts = [
        'axes_discussion' => 'array',
    ];

    public function candidatures()
    {
        return $this->hasMany(CandidatureExpert::class);
    }

    public function panelistesSelectionnes()
    {
        return $this->hasMany(CandidatureExpert::class)
            ->where('role_souhaite', 'paneliste')
            ->where('statut', 'selectionne');
    }

    public function moderateurSelectionne()
    {
        return $this->hasOne(CandidatureExpert::class)
            ->where('role_souhaite', 'moderateur')
            ->where('statut', 'selectionne');
    }
}
