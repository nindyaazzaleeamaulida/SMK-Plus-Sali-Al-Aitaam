<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Wadah notifikasi di lonceng bilah atas. Setiap modul mendaftarkan sumbernya
 * sendiri di service provider-nya, misalnya Modul 1 (pengumuman baru) dan
 * Modul 2 (tenggat tugas). Setiap sumber mengembalikan daftar array:
 * ['judul' => string, 'keterangan' => string, 'url' => string, 'baru' => bool].
 */
class Notifikasi
{
    /** @var array<int, callable(User): iterable> */
    protected static array $sumber = [];

    public static function daftarkan(callable $sumber): void
    {
        static::$sumber[] = $sumber;
    }

    public static function untuk(User $user): Collection
    {
        return collect(static::$sumber)
            ->flatMap(fn (callable $s) => $s($user))
            ->values();
    }
}
