<?php

namespace App\Services;

use App\Models\KonfigurasiGamifikasi;
use App\Models\PerolehanLencana;
use App\Models\RiwayatPoin;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Aturan gamifikasi (Modul 1) yang dipakai modul lain untuk memberi poin.
 *
 * Contoh pemakaian:
 * - Modul 2, siswa menandai materi selesai:
 *   app(GamifikasiService::class)->catatPoin($siswa, 'materi', 'materi', $materi->id);
 * - Modul 2, siswa mengumpulkan tugas tepat waktu:
 *   app(GamifikasiService::class)->catatPoin($siswa, 'tugas', 'pengumpulan_tugas', $pengumpulan->id);
 * - Modul 3, siswa selesai mengerjakan kuis:
 *   app(GamifikasiService::class)->catatPoin($siswa, 'kuis', 'percobaan_kuis', $percobaan->id, $skor);
 *
 * Poin untuk satu aktivitas hanya dicatat sekali.
 */
class GamifikasiService
{
    public const JENIS = ['materi' => 'Materi selesai', 'tugas' => 'Tugas tepat waktu', 'kuis' => 'Kuis selesai'];

    public const KRITERIA = ['jumlah_aktivitas' => 'Jumlah aktivitas', 'total_poin' => 'Total poin'];

    /** Mengubah konfigurasi aktif yang masa berlakunya sudah lewat menjadi expired. */
    public function tandaiExpired(): int
    {
        return KonfigurasiGamifikasi::where('status', 'aktif')
            ->whereDate('tanggal_akhir', '<', today())
            ->update(['status' => 'expired']);
    }

    public function konfigurasiAktif(string $jenis, ?Carbon $pada = null): ?KonfigurasiGamifikasi
    {
        $pada ??= now();

        return KonfigurasiGamifikasi::with('aturanPoin')
            ->where('jenis_aktivitas', $jenis)
            ->where('status', 'aktif')
            ->whereDate('tanggal_mulai', '<=', $pada)
            ->whereDate('tanggal_akhir', '>=', $pada)
            ->first();
    }

    /** Konfigurasi aktif lain dengan jenis yang sama dan periode yang bertumpang tindih. */
    public function tumpangTindih(string $jenis, string $mulai, string $akhir, ?int $kecualiId = null): ?KonfigurasiGamifikasi
    {
        return KonfigurasiGamifikasi::where('jenis_aktivitas', $jenis)
            ->where('status', 'aktif')
            ->when($kecualiId, fn ($q) => $q->whereKeyNot($kecualiId))
            ->whereDate('tanggal_mulai', '<=', $akhir)
            ->whereDate('tanggal_akhir', '>=', $mulai)
            ->first();
    }

    public function hitungPoin(KonfigurasiGamifikasi $konfigurasi, ?float $skor = null): int
    {
        $aturan = $konfigurasi->aturanPoin;

        if ($konfigurasi->jenis_aktivitas !== 'kuis') {
            return (int) ($aturan->first()->poin ?? 0);
        }

        if ($skor === null) {
            return 0;
        }

        $cocok = $aturan->first(fn ($a) => $skor >= (float) $a->skor_min && $skor <= (float) $a->skor_maks);

        return (int) ($cocok->poin ?? 0);
    }

    public function catatPoin(User $siswa, string $jenis, string $referensiTipe, int $referensiId, ?float $skor = null): ?RiwayatPoin
    {
        $this->tandaiExpired();

        $konfigurasi = $this->konfigurasiAktif($jenis);
        $semester = Semester::where('status_aktif', true)->first();

        if (! $konfigurasi || ! $semester) {
            return null;
        }

        $poin = $this->hitungPoin($konfigurasi, $skor);

        if ($poin <= 0) {
            return null;
        }

        $riwayat = RiwayatPoin::firstOrCreate(
            ['siswa_id' => $siswa->id, 'referensi_tipe' => $referensiTipe, 'referensi_id' => $referensiId],
            [
                'konfigurasi_id' => $konfigurasi->id,
                'semester_id' => $semester->id,
                'jenis_aktivitas' => $jenis,
                'poin' => $poin,
                'diperoleh_pada' => now(),
            ],
        );

        if ($riwayat->wasRecentlyCreated) {
            $this->periksaLencana($siswa, $konfigurasi, $riwayat);
        }

        return $riwayat;
    }

    /** Memberi lencana bila kriteria pada konfigurasi tersebut terpenuhi. Mengembalikan lencana baru. */
    public function periksaLencana(User $siswa, KonfigurasiGamifikasi $konfigurasi, ?RiwayatPoin $pemicu = null): Collection
    {
        $baru = collect();

        foreach ($konfigurasi->kriteriaLencana()->with('lencana')->get() as $kriteria) {
            $riwayat = RiwayatPoin::where('siswa_id', $siswa->id)->where('konfigurasi_id', $konfigurasi->id);

            $capaian = $kriteria->jenis_kriteria === 'total_poin'
                ? (int) $riwayat->sum('poin')
                : $riwayat->count();

            if ($capaian < $kriteria->nilai_minimal) {
                continue;
            }

            $perolehan = PerolehanLencana::firstOrCreate(
                ['siswa_id' => $siswa->id, 'kriteria_lencana_id' => $kriteria->id],
                [
                    'lencana_id' => $kriteria->lencana_id,
                    'referensi_tipe' => $pemicu?->referensi_tipe,
                    'referensi_id' => $pemicu?->referensi_id,
                    'diperoleh_pada' => now(),
                ],
            );

            if ($perolehan->wasRecentlyCreated) {
                $baru->push($kriteria->lencana);
            }
        }

        return $baru;
    }

    public function totalPoin(User $siswa, ?int $semesterId = null): int
    {
        $semesterId ??= Semester::where('status_aktif', true)->value('id');

        return (int) RiwayatPoin::where('siswa_id', $siswa->id)->where('semester_id', $semesterId)->sum('poin');
    }

    /**
     * Peringkat poin siswa dalam satu kelas pada satu semester.
     * Mengembalikan koleksi berisi siswa_id, nama, total_poin, jumlah_lencana, peringkat.
     */
    public function peringkatKelas(int $kelasId, int $tahunAjaranId, int $semesterId): Collection
    {
        $baris = DB::table('penempatan_siswa as p')
            ->join('users as u', 'u.id', '=', 'p.siswa_id')
            ->leftJoin('riwayat_poin as r', fn ($j) => $j->on('r.siswa_id', '=', 'u.id')->where('r.semester_id', $semesterId))
            ->where('p.kelas_id', $kelasId)
            ->where('p.tahun_ajaran_id', $tahunAjaranId)
            ->where('u.status_akun', 'aktif')
            ->groupBy('u.id', 'u.nama')
            ->select('u.id as siswa_id', 'u.nama', DB::raw('COALESCE(SUM(r.poin), 0) as total_poin'))
            ->orderByDesc('total_poin')->orderBy('u.nama')
            ->get();

        $lencana = PerolehanLencana::whereIn('siswa_id', $baris->pluck('siswa_id'))
            ->selectRaw('siswa_id, COUNT(*) as jumlah')->groupBy('siswa_id')->pluck('jumlah', 'siswa_id');

        return $baris->values()->map(function ($b, $i) use ($lencana) {
            $b->total_poin = (int) $b->total_poin;
            $b->jumlah_lencana = (int) ($lencana[$b->siswa_id] ?? 0);
            $b->peringkat = $i + 1;

            return $b;
        });
    }
}
