<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApplicationAnalysis extends Model
{
    use HasFactory;

    protected $table = 'application_analyses';

    protected $fillable = [
        'soumission_id',
        'project_score',
        'document_quality_score',
        'category_alignment_score',
        'coherence_score',
        'impact_score',
        'innovation_score',
        'feasibility_score',
        'evidence_score',
        'originality_score',
        'reproducibility_score',
        'status',
        'eligible_for_jury_review',
        'category_requirements_met',
        'critical_inconsistency',
        'strengths',
        'weaknesses',
        'inconsistencies',
        'category_analysis',
        'recommendations',
        'analysis_data',
        'analysis_version',
    ];

    protected $casts = [
        'strengths' => 'array',
        'weaknesses' => 'array',
        'inconsistencies' => 'array',
        'category_analysis' => 'array',
        'recommendations' => 'array',
        'analysis_data' => 'array',
        'eligible_for_jury_review' => 'boolean',
        'category_requirements_met' => 'boolean',
        'critical_inconsistency' => 'boolean',
    ];

    /**
     * Relation avec la soumission analysée
     */
    public function soumission(): BelongsTo
    {
        return $this->belongsTo(Soumission::class);
    }

    /**
     * Scope pour les analyses éligibles au jury
     */
    public function scopeEligibleForJury($query)
    {
        return $query->where('eligible_for_jury_review', true);
    }

    /**
     * Scope pour les analyses par statut
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope pour les analyses récentes
     */
    public function scopeRecent($query)
    {
        return $query->latest('created_at');
    }
}
