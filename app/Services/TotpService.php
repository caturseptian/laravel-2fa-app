<?php

namespace App\Services;

class TotpService
{
    private string $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    public function generateSecret(int $bytes = 20): string
    {
        return $this->base32Encode(random_bytes($bytes));
    }

    public function provisioningUri(
        string $accountLabel,
        string $issuer,
        string $secret,
        int $digits = 6,
        int $period = 30,
        string $algo = 'SHA1'
    ): string {
        $label = rawurlencode($issuer . ':' . $accountLabel);
        $qs = http_build_query([
            'secret' => $secret,
            'issuer' => $issuer,
            'algorithm' => strtoupper($algo),
            'digits' => $digits,
            'period' => $period,
        ]);

        return "otpauth://totp/{$label}?{$qs}";
    }

    public function verify(
        string $code,
        string $base32Secret,
        int $window = 1,
        int $digits = 6,
        int $period = 30,
        string $algo = 'sha1'
    ): bool {
        $code = preg_replace('/\s+/', '', $code);
        if (!preg_match('/^\d{6,8}$/', $code)) {
            return false;
        }

        $key = $this->base32Decode($base32Secret);
        $time = time();
        $t = intdiv($time, $period);

        for ($i = -$window; $i <= $window; $i++) {
            if ($this->hotp($key, $t + $i, $digits, $algo) === $code) {
                return true;
            }
        }

        return false;
    }

    private function hotp(string $key, int $counter, int $digits = 6, string $algo = 'sha1'): string
    {
        $binCounter = pack('N*', 0) . pack('N*', $counter);
        $hash = hash_hmac($algo, $binCounter, $key, true);
        $offset = ord(substr($hash, -1)) & 0x0F;
        $truncated = unpack('N', substr($hash, $offset, 4))[1] & 0x7FFFFFFF;
        $code = $truncated % (10 ** $digits);
        return str_pad((string)$code, $digits, '0', STR_PAD_LEFT);
    }

    private function base32Encode(string $data): string
    {
        $bits = '';
        foreach (str_split($data) as $char) {
            $bits .= str_pad(decbin(ord($char)), 8, '0', STR_PAD_LEFT);
        }

        $output = '';
        foreach (str_split($bits, 5) as $chunk) {
            if (strlen($chunk) < 5) {
                $chunk = str_pad($chunk, 5, '0');
            }
            $output .= $this->alphabet[bindec($chunk)];
        }

        return $output;
    }

    private function base32Decode(string $b32): string
    {
        $b32 = strtoupper(preg_replace('/[^A-Z2-7]/', '', $b32));
        $bits = '';

        for ($i = 0; $i < strlen($b32); $i++) {
            $val = strpos($this->alphabet, $b32[$i]);
            if ($val === false) {
                continue;
            }
            $bits .= str_pad(decbin($val), 5, '0', STR_PAD_LEFT);
        }

        $out = '';
        foreach (str_split($bits, 8) as $chunk) {
            if (strlen($chunk) < 8) continue;
            $out .= chr(bindec($chunk));
        }

        return $out;
    }
}
