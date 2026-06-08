<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SessionTimeout
{
    // مدة عدم النشاط بالدقائق
    const TIMEOUT_MINUTES = 30;

    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $lastActivity = session('last_activity_at');

            if ($lastActivity && now()->diffInMinutes($lastActivity) >= self::TIMEOUT_MINUTES) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->with('status', 'Vous avez été déconnecté automatiquement après '
                        . self::TIMEOUT_MINUTES . ' minutes d\'inactivité.');
            }

            session(['last_activity_at' => now()]);
        }

        return $next($request);
    }
}