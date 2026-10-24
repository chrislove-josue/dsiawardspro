<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Parrainage extends Model
{
    use HasFactory;

    protected $table = 'parrainages';

    protected $fillable = [
        'nom',
        'prenom',
        'email',
        'entreprise',
        'numero',
    ];
}
