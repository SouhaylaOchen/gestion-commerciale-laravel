<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class LoginAttempt extends Model
{
    protected $fillable = [
        'email', 'ip_address', 'attempts', 'last_attempt_at', 'blocked_until',
    ];

    protected $casts = [
        'last_attempt_at' => 'datetime',
        'blocked_until'   => 'datetime',
    ];

    const MAX_ATTEMPTS  = 5;
    const BLOCK_MINUTES = 15;

    public function isBlocked(): bool
    {
        return $this->blocked_until && $this->blocked_until->isFuture();
    }

    public function remainingMinutes(): int
    {
        return (int) now()->diffInMinutes($this->blocked_until, false);
    }
}