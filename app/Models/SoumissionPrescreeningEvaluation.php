<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoumissionPrescreeningEvaluation extends Model
{
    protected $table = 'soumission_prescreening_evaluations';

    protected $fillable = [
        'soumission_id',
        'jury_id',
        'criteria_reviews',
        'decision',
        'commentaire',
    ];

    protected $casts = [
        'criteria_reviews' => 'array',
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