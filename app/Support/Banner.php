<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Wadah banner pengingat di atas konten halaman, misalnya pengingat email
 * pemulihan (Modul 1). Setiap sumber mengembalikan null atau array:
 * ['jenis' => 'peringatan|info', 'pesan' => string(HTML aman), 'tombol' => ?string, 'url' => ?string].
 */
class Banner
{
    /** @var array<int, callable(User): ?array> */
    protected static array $sumber = [];

    public static function daftarkan(callable $sumber): void
    {
        static::$sumber[] = $sumber;
    }

    public static function untuk(User $user): Collection
    {
        return collect(static::$sumber)->map(fn (callable $s) => $s($user))->filter()->values();
    }
}
