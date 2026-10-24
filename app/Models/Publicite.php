<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publicite extends Model
{
    use HasFactory;

    protected $fillable = [
        'titre',
        'description',
        'url',
        'url_redirect',
        'type',
        'emplacement',
        'date_debut',
        'date_fin',
        'statut',
    ];

    public function scopeActives($query)
    {
        return $query->where('statut', 'Activé')
            ->whereDate('date_debut', '<=', now())
            ->whereDate('date_fin', '>=', now());
    }
}
