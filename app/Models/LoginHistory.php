<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoginHistory extends Model
{
    protected $fillable = [
        'user_id', 'ip_address', 'user_agent', 'browser', 'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // استخراج اسم المتصفح من User-Agent
    public static function parseBrowser(string $userAgent): string
    {
        if (str_contains($userAgent, 'Edg'))    return 'Edge';
        if (str_contains($userAgent, 'Chrome'))  return 'Chrome';
        if (str_contains($userAgent, 'Firefox')) return 'Firefox';
        if (str_contains($userAgent, 'Safari'))  return 'Safari';
        if (str_contains($userAgent, 'Opera'))   return 'Opera';
        return 'Inconnu';
    }
}