<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class vote extends Model
{
    use HasFactory;

    protected $fillable = [
        'nominee_id',
        'type',
        'nombre',
        'statut',
        'phone',
        'montant',
        'ip_address',
        'browser_id',
        'transaction_id'
    ];

    public function nominee()
    {
        return $this->belongsTo(nominee::class);
    }
}
