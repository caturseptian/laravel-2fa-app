<?php
// app/Http/Controllers/Profile/TwoFactorController.php
namespace App\Http\Controllers\Profile;

use App\Http\Controllers\Controller;
use App\Services\QrService;
use App\Services\TotpService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TwoFactorController extends Controller
{
    public function __construct(
        private TotpService $totp,
        private QrService $qr
    ) {}

    public function edit(Request $request)
    {
        $user = $request->user();

        if (!$user->two_factor_secret) {
            $user->two_factor_secret = $this->totp->generateSecret();
            $user->two_factor_recovery_codes = $this->makeRecoveryCodes();
            $user->save();
        }

        $issuer = config('app.name', 'Laravel');
        $uri = $this->totp->provisioningUri($user->email, $issuer, $user->two_factor_secret);
        $qr  = $this->qr->make($uri);

        return view('profile.twofactor.settings', [
            'secret' => $user->two_factor_secret,
            'provisioningUri' => $uri,
            'qr' => $qr,
            'recovery' => $user->two_factor_recovery_codes,
        ]);
    }

    public function enable(Request $request)
    {
        $request->validate(['code' => 'required|string']);
        $user = $request->user();

        if ($this->totp->verify($request->code, $user->two_factor_secret)) {
            $user->two_factor_enabled = true;
            $user->two_factor_confirmed_at = now();
            $user->save();
            return back()->with('ok', 'Two-factor authentication enabled.');
        }

        return back()->withErrors(['code' => 'Kode tidak valid']);
    }

    public function disable(Request $request)
    {
        $user = $request->user();
        $user->two_factor_enabled = false;
        $user->two_factor_secret = null;
        $user->two_factor_recovery_codes = null;
        $user->two_factor_confirmed_at = null;
        $user->save();
        session()->forget('2fa_passed');

        return back()->with('ok', 'Two-factor disabled.');
    }

    public function regenerateRecovery(Request $request)
    {
        $user = $request->user();
        $user->two_factor_recovery_codes = $this->makeRecoveryCodes();
        $user->save();
        return back()->with('ok', 'Recovery codes regenerated.');
    }

    private function makeRecoveryCodes(): array
    {
        $codes = [];
        for ($i = 0; $i < 10; $i++) {
            $codes[] = strtoupper(Str::random(4) . '-' . Str::random(4) . '-' . Str::random(4));
        }
        return $codes;
    }
}
