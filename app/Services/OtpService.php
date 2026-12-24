<?php

namespace App\Services;

use App\Mail\KodeOtpMail;
use App\Models\KodeOtp;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

/**
 * Kode OTP 6 digit untuk verifikasi email pemulihan dan reset kata sandi.
 * Berlaku 5 menit, maksimal 3 kali salah. Kode disimpan dalam bentuk hash.
 */
class OtpService
{
    public const MASA_BERLAKU_MENIT = 5;
    public const MAKS_PERCOBAAN = 3;

    public const TUJUAN_VERIFIKASI = 'verifikasi_email';
    public const TUJUAN_RESET = 'reset_sandi';

    public function kirim(User $user, string $email, string $tujuan): KodeOtp
    {
        // Kode lama untuk tujuan yang sama tidak berlaku lagi
        KodeOtp::where('user_id', $user->id)->where('tujuan', $tujuan)->whereNull('dipakai_pada')
            ->update(['dipakai_pada' => now()]);

        $kode = (string) random_int(100000, 999999);

        $otp = KodeOtp::create([
            'user_id' => $user->id,
            'email_tujuan' => $email,
            'kode_hash' => Hash::make($kode),
            'tujuan' => $tujuan,
            'kedaluwarsa_pada' => now()->addMinutes(self::MASA_BERLAKU_MENIT),
            'jumlah_percobaan' => 0,
        ]);

        Mail::to($email)->send(new KodeOtpMail($user, $kode, $tujuan));

        return $otp;
    }

    /**
     * Memeriksa kode. Mengembalikan null bila benar, atau pesan galat bila salah.
     */
    public function periksa(User $user, string $tujuan, string $kode): ?string
    {
        $otp = KodeOtp::where('user_id', $user->id)->where('tujuan', $tujuan)->whereNull('dipakai_pada')->latest('id')->first();

        if (! $otp) {
            return 'Kode tidak ditemukan. Minta kode baru.';
        }
        if ($otp->kedaluwarsa_pada->isPast()) {
            return 'Kode sudah kedaluwarsa. Minta kode baru.';
        }
        if ($otp->jumlah_percobaan >= self::MAKS_PERCOBAAN) {
            return 'Kode salah 3 kali. Minta kode baru.';
        }
        if (! Hash::check($kode, $otp->kode_hash)) {
            $otp->increment('jumlah_percobaan');
            $sisa = self::MAKS_PERCOBAAN - $otp->jumlah_percobaan;

            return $sisa > 0 ? "Kode salah. Sisa percobaan: {$sisa}." : 'Kode salah 3 kali. Minta kode baru.';
        }

        $otp->update(['dipakai_pada' => now()]);

        return null;
    }

    /** Menyamarkan alamat email, contoh: si***@gmail.com */
    public static function samarkan(string $email): string
    {
        [$nama, $domain] = array_pad(explode('@', $email, 2), 2, '');

        return mb_substr($nama, 0, 2).str_repeat('*', max(3, mb_strlen($nama) - 2)).'@'.$domain;
    }
}
