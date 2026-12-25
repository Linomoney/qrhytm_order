<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class OtpService
{
    private const TTL_MINUTES = 5;

    /**
     * Normalisasi nomor telepon Indonesia menjadi format standar +628xxxxxxxxxx.
     */
    public function normalizePhone(string $rawPhone): string
    {
        $digits = preg_replace('/\D/', '', $rawPhone);

        if (str_starts_with($digits, '62')) {
            $digits = substr($digits, 2);
        } elseif (str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        return '+62' . $digits;
    }

    /**
     * Generate & simpan OTP 6 digit di cache, lalu log untuk keperluan development.
     */
    public function generate(string $normalizedPhone): string
    {
        $otp = str_pad((string) random_int(100000, 999999), 6, '0', STR_PAD_LEFT);

        Cache::put($this->cacheKey($normalizedPhone), $otp, now()->addMinutes(self::TTL_MINUTES));
        Log::info("[QRHYTM OTP DEV] Nomor: {$normalizedPhone} | Kode OTP: {$otp}");

        return $otp;
    }

    /**
     * Verifikasi kode OTP 6 digit yang dimasukkan pelanggan.
     */
    public function verify(string $normalizedPhone, string $code): bool
    {
        $cached = Cache::get($this->cacheKey($normalizedPhone));

        if (! $cached || $cached !== $code) {
            return false;
        }

        Cache::forget($this->cacheKey($normalizedPhone));

        return true;
    }

    private function cacheKey(string $phone): string
    {
        return 'otp_customer_' . md5($phone);
    }
}

