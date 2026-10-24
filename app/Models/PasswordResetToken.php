<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class PasswordResetToken extends Model
{
    use HasFactory;
    protected $fillable = ['email', 'token_hash', 'expires_at'];

    // 👇 forcer expires_at en datetime
    protected $casts = [
        'expires_at' => 'datetime',
    ];

    public function isExpired(): bool
    {
        return $this->expires_at->lt(now());
    }
}
