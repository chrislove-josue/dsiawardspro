<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Keynote extends Model
{
    protected $fillable = [
        'titre',
        'type',
        'organisateur',
        'nom_intervenant',
        'email',
        'biographie',
        'photo_path',
        'probleme_aborde',
        'solution_presentee',
        'cas_utilisation',
        'grands_points',
        'duree',
        'format',
        'statut',
        'note_jury',
        'commentaire_jury'
    ];
}
