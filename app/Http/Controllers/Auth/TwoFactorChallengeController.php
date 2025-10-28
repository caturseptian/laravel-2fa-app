<?php
// app/Http/Controllers/Auth/TwoFactorChallengeController.php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\TotpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TwoFactorChallengeController extends Controller
{
    public function __construct(private TotpService $totp) {}

    public function create()
    {
        // tampilkan form kode 2FA (setelah login sukses tapi belum “fully authenticated”)
        return view('twofactor.challenge');
    }

    public function store(Request $request)
    {
        $request->validate(['code' => 'required|string']);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!$user || !$user->two_factor_enabled) {
            // kalau user tidak mengaktifkan 2FA, langsung lolos
            session(['2fa_passed' => true]);
            return redirect()->intended('/');
        }

        // TOTP
        if ($this->totp->verify($request->code, $user->two_factor_secret)) {
            session(['2fa_passed' => true]);
            return redirect()->intended('/');
        }

        // Recovery code (sekali pakai)
        $codes = $user->two_factor_recovery_codes ?? [];
        $clean = strtoupper(str_replace([' ', '_'], '-', $request->code));
        if (in_array($clean, $codes, true)) {
            $user->two_factor_recovery_codes = array_values(array_diff($codes, [$clean]));
            $user->save();
            session(['2fa_passed' => true]);
            return redirect()->intended('/')->with('ok', 'Logged in with a recovery code.');
        }

        return back()->withErrors(['code' => 'Kode 2FA tidak valid']);
    }
}
