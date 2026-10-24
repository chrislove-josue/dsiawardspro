<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SoumissionFileRecoveryRequest extends Model
{
    protected $fillable = [
        'soumission_id',
        'token_hash',
        'requested_files',
        'status',
        'expires_at',
        'sent_at',
        'completed_at',
    ];

    protected $casts = [
        'requested_files' => 'array',
        'expires_at' => 'datetime',
        'sent_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function soumission(): BelongsTo
    {
        return $this->belongsTo(Soumission::class);
    }
}
