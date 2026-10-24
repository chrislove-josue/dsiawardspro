<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoumissionEvaluation extends Model
{
    protected $table = 'soumission_evaluations';

    protected $fillable = [
        'soumission_id',
        'jury_id',
        'criteria_scores',
        'note',
        'total_note',
        'decision',
        'commentaire',
    ];

    protected $casts = [
        'criteria_scores' => 'array',
        'note' => 'integer',
        'total_note' => 'decimal:2',
    ];

    public function soumission()
    {
        return $this->belongsTo(Soumission::class);
    }

    public function jury()
    {
        return $this->belongsTo(User::class, 'jury_id');
    }
}
