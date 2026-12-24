<?php

namespace App\Http\Controllers\Modul1;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\KonfigurasiGamifikasi;
use App\Models\MataPelajaran;
use App\Models\Pengumuman;
use App\Models\Semester;
use App\Models\User;
use App\Services\GamifikasiService;
use Illuminate\View\View;

class DashboardAdminController extends Controller
{
    public function __invoke(GamifikasiService $gamifikasi): View
    {
        $gamifikasi->tandaiExpired();

        $hitung = fn (string $peran) => User::peran($peran)->selectRaw("COUNT(*) as total, SUM(status_akun = 'aktif') as aktif")->first();

        return view('modul1.dashboard-admin', [
            'semester' => Semester::with('tahunAjaran')->where('status_aktif', true)->first(),
            'guru' => $hitung('guru'),
            'siswa' => $hitung('siswa'),
            'jurusan' => Jurusan::where('status', 'aktif')->pluck('kode'),
            'jumlahKelas' => Kelas::where('status', 'aktif')->count(),
            'jumlahMapel' => MataPelajaran::where('status', 'aktif')->count(),
            'pengumuman' => Pengumuman::latest('updated_at')->limit(3)->get(),
            'ringkasPengumuman' => Pengumuman::selectRaw("SUM(status = 'dipublikasikan') as terbit, SUM(status = 'draft') as draft")->first(),
            'konfigurasi' => collect(GamifikasiService::JENIS)->map(fn ($label, $jenis) => [
                'label' => $label,
                'aktif' => KonfigurasiGamifikasi::where('jenis_aktivitas', $jenis)->where('status', 'aktif')->exists(),
            ]),
            'belumGantiSandi' => User::whereIn('peran', ['guru', 'siswa'])->where('status_akun', 'aktif')->where('wajib_ganti_sandi', true)->count(),
        ]);
    }
}
