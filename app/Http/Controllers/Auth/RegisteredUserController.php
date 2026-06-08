<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    /**
     * عرض صفحة التسجيل
     */
    public function create()
    {
        return view('auth.register');
    }

    /**
     * معالجة طلب التسجيل
     * status = 'pending' — ينتظر موافقة المدير
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:' . User::class,
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'status'   => 'pending',   // <-- ينتظر موافقة المدير
        ]);

        // لا نسجل دخوله — نعيد توجيهه لصفحة الانتظار
        return redirect()->route('login')
            ->with('status', 'Votre compte est en attente de validation par l\'administrateur.');
    }
}