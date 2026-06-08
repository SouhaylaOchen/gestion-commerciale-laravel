<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use Notifiable, HasRoles;

    protected $fillable = [
        'name', 'email', 'password', 'avatar', 'status',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password'          => 'hashed',
    ];

    public function isPending(): bool  { return $this->status === 'pending'; }
    public function isActive(): bool   { return $this->status === 'active'; }
    public function isRejected(): bool { return $this->status === 'rejected'; }

    public function orders()         { return $this->hasMany(Order::class); }
    public function stockMovements() { return $this->hasMany(StockMovement::class); }
    public function auditLogs()      { return $this->hasMany(AuditLog::class); }
    public function loginHistories() { return $this->hasMany(LoginHistory::class); }
    public function notifications()  { return $this->hasMany(Notification::class); }
}