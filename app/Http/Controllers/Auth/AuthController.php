<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function create()
    {
        return view('auth.login'); // tampilan form login
    }

    public function store(Request $request)
    {
        $cred = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($cred, $request->boolean('remember'))) {
            $request->session()->regenerate();

            session(['2fa_passed' => false]);
            $user = Auth::user();

            // kalau 2FA aktif, alihkan ke challenge
            if ($user->two_factor_enabled) {
                return redirect()->route('twofactor.challenge.create');
            }

            session(['2fa_passed' => true]);
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'Kredensial salah atau akun tidak ditemukan.',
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
