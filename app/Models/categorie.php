<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class categorie extends Model
{
    use HasFactory;

    protected $table = 'categories';

    protected $fillable = [
        'nom',
        'prix',
        'statut',
    ];

    public function nominees()
    {
        return $this->hasMany(nominee::class, 'categorie_id');
    }
}
