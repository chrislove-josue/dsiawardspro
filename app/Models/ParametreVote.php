<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParametreVote extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'date_debut',
        'date_fin',
        'statut',
    ];
}
