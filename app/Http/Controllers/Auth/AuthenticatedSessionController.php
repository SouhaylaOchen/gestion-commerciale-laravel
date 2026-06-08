<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\LoginAttempt;
use App\Models\LoginHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthenticatedSessionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        $ip = $request->ip();

        // بلوكاج
        $attempt = LoginAttempt::where('email', $request->email)
                               ->where('ip_address', $ip)
                               ->first();

        if ($attempt && $attempt->isBlocked()) {
            return back()->withErrors([
                'email' => 'Compte bloqué. Réessayez dans ' . $attempt->remainingMinutes() . ' minute(s).',
            ])->onlyInput('email');
        }

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();

            if ($user->isPending()) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Votre compte est en attente de validation par l\'administrateur.',
                ])->onlyInput('email');
            }

            if ($user->isRejected()) {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Votre compte a été refusé. Veuillez contacter l\'administrateur.',
                ])->onlyInput('email');
            }

            // reset محاولات
            if ($attempt) $attempt->delete();

            // سجل الدخول + last_login_at
            LoginHistory::create([
                'user_id'    => $user->id,
                'ip_address' => $ip,
                'user_agent' => $request->userAgent(),
                'browser'    => LoginHistory::parseBrowser($request->userAgent() ?? ''),
                'status'     => 'success',
            ]);

            $user->update(['last_login_at' => now()]);

            $request->session()->regenerate();
            session(['last_activity_at' => now()]);

            return redirect()->intended(route('dashboard'));
        }

        // فشل الدخول
        $attempt = LoginAttempt::firstOrCreate(
            ['email' => $request->email, 'ip_address' => $ip],
            ['attempts' => 0]
        );

        $attempt->increment('attempts');
        $attempt->last_attempt_at = now();

        if ($attempt->attempts >= LoginAttempt::MAX_ATTEMPTS) {
            $attempt->blocked_until = now()->addMinutes(LoginAttempt::BLOCK_MINUTES);
            $attempt->save();
            return back()->withErrors([
                'email' => 'Trop de tentatives. Compte bloqué pendant ' . LoginAttempt::BLOCK_MINUTES . ' minutes.',
            ])->onlyInput('email');
        }

        $attempt->save();
        $remaining = LoginAttempt::MAX_ATTEMPTS - $attempt->attempts;

        return back()->withErrors([
            'email' => 'Identifiants incorrects. ' . $remaining . ' tentative(s) restante(s).',
        ])->onlyInput('email');
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}