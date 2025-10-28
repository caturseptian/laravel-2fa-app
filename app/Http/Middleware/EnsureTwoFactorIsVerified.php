<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureTwoFactorIsVerified
{
    /**
     * Kunci akses web jika user mengaktifkan 2FA tapi sesi belum lolos challenge.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        // Jika user login & 2FA aktif tapi sesi belum lolos
        if ($user && $user->two_factor_enabled && !session('2fa_passed')) {

            // izinkan hanya rute challenge 2FA & logout agar tidak loop
            $allowed = [
                'twofactor.challenge.create',
                'twofactor.challenge.store',
                'logout',
            ];

            if (! $request->routeIs($allowed)) {
                return redirect()->route('twofactor.challenge.create');
            }
        }

        return $next($request);
    }
}
