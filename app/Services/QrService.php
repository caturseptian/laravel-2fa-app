<?php

namespace App\Services;

class QrService
{
    /**
     * Generate QR Code URL menggunakan API eksternal (tanpa CORS error).
     * 
     * @param  string  $text   Data yang akan di-encode ke QR
     * @param  int     $size   Ukuran QR (px)
     * @return string          URL atau data-uri image siap pakai
     */
    public function make(string $text, int $size = 240): string
    {
        // Gunakan QRServer API (aman dari CORS)
        $encoded = urlencode($text);
        return "https://api.qrserver.com/v1/create-qr-code/?size={$size}x{$size}&data={$encoded}";
    }
}
