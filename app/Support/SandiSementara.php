<?php

namespace App\Support;

/** Kata sandi sementara 8 karakter tanpa huruf/angka yang mudah tertukar (l, 1, o, 0). */
class SandiSementara
{
    public static function buat(int $panjang = 8): string
    {
        $huruf = 'abcdefghjkmnpqrstuvwxyz';
        $angka = '23456789';
        $semua = $huruf.strtoupper($huruf).$angka;

        $sandi = $huruf[random_int(0, strlen($huruf) - 1)].$angka[random_int(0, strlen($angka) - 1)];
        for ($i = 2; $i < $panjang; $i++) {
            $sandi .= $semua[random_int(0, strlen($semua) - 1)];
        }

        return str_shuffle($sandi);
    }
}
