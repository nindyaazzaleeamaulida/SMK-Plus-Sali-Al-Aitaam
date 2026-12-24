<?php

namespace App\Providers;

use App\Models\Pengumuman;
use App\Models\User;
use App\Support\Banner;
use App\Support\Notifikasi;
use Illuminate\Support\ServiceProvider;

class Modul1ServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Lonceng: pengumuman terbit yang belum dibaca (guru dan siswa)
        Notifikasi::daftarkan(function (User $user) {
            if ($user->isAdmin()) {
                return [];
            }

            return Pengumuman::where('status', 'dipublikasikan')
                ->whereDoesntHave('statusBaca', fn ($q) => $q->where('user_id', $user->id))
                ->latest('dipublikasikan_pada')->limit(5)->get()
                ->map(fn (Pengumuman $p) => [
                    'judul' => 'Pengumuman baru: '.$p->judul,
                    'keterangan' => $p->dipublikasikan_pada?->translatedFormat('j M Y'),
                    'url' => route('pengumuman.show', $p),
                    'baru' => true,
                ]);
        });

        // Pengingat email pemulihan sampai pengguna mendaftarkan dan memverifikasinya
        Banner::daftarkan(function (User $user) {
            if ($user->isAdmin() || $user->emailTerverifikasi() || request()->routeIs('profil.*')) {
                return null;
            }

            return [
                'jenis' => 'peringatan',
                'pesan' => '<b>Email pemulihan belum didaftarkan.</b> Daftarkan email agar Anda bisa mengatur ulang kata sandi sendiri.',
                'tombol' => 'Daftarkan email',
                'url' => route('profil.show').'#email',
            ];
        });
    }
}
