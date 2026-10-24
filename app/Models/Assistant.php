<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assistant extends Model
{
    use HasFactory;
        protected $table = 'assistants';

    protected $fillable = [
        'nom',
        'profil',
        'nom_sponsor',
        'email',
        'edition',
        'telephone',
      //  'programme_id',
        'formule',
        'statut',
        'payment_id',
        'user_id',
    ];

 /*    public function programme()
    {
        return $this->belongsTo(Programme::class);
    }
 */
public function programmes()
{
    return $this->belongsToMany(Programme::class, 'assistant_programmes');
}
    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }



}
