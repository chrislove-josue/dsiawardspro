<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $table = 'payments';
    protected $fillable = [
        'transaction_id',
        'statut',
        'montant',
        'email',
        'phone',
        'name',
        'formule',
    ];

    public function programme()
    {
        return $this->belongsTo(Programme::class);
    }

    public function assistants()
    {
        return $this->hasMany(Assistant::class);
    }

}
