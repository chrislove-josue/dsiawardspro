<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class nominee extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'soumission_id',
        'categorie_id',
        'url_video',
        'user_id',
        'nombre_vote',
        'user_id',
    ];


    public function soumission()
    {
        return $this->belongsTo(Soumission::class, 'soumission_id');
    }

    public function categorie()
    {
        return $this->belongsTo(categorie::class, 'categorie_id');
    }  
    
    public function vote()
    {
        return $this->hasMany(vote::class, 'nominee_id');
    }


  public static function generateCode()
    {
        do {
            $number = random_int(1000, 9999);
            $code = 'DSI-' . $number;
        } while (self::where('code', $code)->exists());

        return $code;
    }
}
