<?php

namespace App\Http\Controllers\Modul1;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\PenempatanSiswa;
use App\Models\TahunAjaran;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenempatanSiswaController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $ta = TahunAjaran::where('status_aktif', true)->first();

        if (! $ta) {
            return redirect()->route('admin.tahun-ajaran.index')->with('galat', 'Aktifkan tahun ajaran terlebih dahulu.');
        }

        $kelas = Kelas::where('status', 'aktif')->withCount(['penempatanSiswa' => fn ($q) => $q->where('tahun_ajaran_id', $ta->id)])
            ->orderByRaw("FIELD(tingkat, 'X', 'XI', 'XII')")->orderBy('nama')->get();
        $kelasDipilih = $kelas->firstWhere('id', $request->query('kelas')) ?? $kelas->first();

        return view('modul1.penempatan', [
            'ta' => $ta,
            'kelas' => $kelas,
            'kelasDipilih' => $kelasDipilih,
            'anggota' => $kelasDipilih ? User::whereHas('penempatan', fn ($q) => $q->where('kelas_id', $kelasDipilih->id)->where('tahun_ajaran_id', $ta->id))->orderBy('nama')->get() : collect(),
            'belum' => User::peran('siswa')->where('status_akun', 'aktif')
                ->whereDoesntHave('penempatan', fn ($q) => $q->where('tahun_ajaran_id', $ta->id))->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $ta = TahunAjaran::where('status_aktif', true)->firstOrFail();
        $data = $request->validate([
            'kelas_id' => ['required', Rule::exists('kelas', 'id')->where('status', 'aktif')],
            'siswa' => ['required', 'array', 'min:1'],
            'siswa.*' => [Rule::exists('users', 'id')->where('peran', 'siswa')],
        ], ['siswa.required' => 'Pilih minimal satu siswa.']);

        DB::transaction(function () use ($data, $ta) {
            foreach ($data['siswa'] as $id) {
                PenempatanSiswa::updateOrCreate(['siswa_id' => $id, 'tahun_ajaran_id' => $ta->id], ['kelas_id' => $data['kelas_id'], 'ditetapkan_pada' => now()]);
            }
        });

        return redirect()->route('admin.penempatan.index', ['kelas' => $data['kelas_id']])->with('sukses', count($data['siswa']).' siswa ditempatkan.');
    }

    public function formKenaikan(): View
    {
        $aktif = TahunAjaran::where('status_aktif', true)->first();

        return view('modul1.kenaikan-kelas', [
            'asal' => $aktif,
            'tujuanPilihan' => TahunAjaran::when($aktif, fn ($q) => $q->where('tanggal_mulai', '>', $aktif->tanggal_mulai))->orderBy('tanggal_mulai')->get(),
            'kelas' => Kelas::with('jurusan')->where('status', 'aktif')->orderByRaw("FIELD(tingkat, 'X', 'XI', 'XII')")->orderBy('nama')->get(),
        ]);
    }

    /**
     * Menyalin penempatan dari tahun ajaran aktif ke tahun ajaran berikutnya
     * sesuai pemetaan kelas asal ke kelas tujuan. Kelas XII yang tidak dipetakan dianggap lulus.
     */
    public function prosesKenaikan(Request $request): RedirectResponse
    {
        $asal = TahunAjaran::where('status_aktif', true)->firstOrFail();
        $data = $request->validate([
            'tahun_ajaran_tujuan' => ['required', Rule::exists('tahun_ajaran', 'id'), Rule::notIn([$asal->id])],
            'peta' => ['required', 'array'],
            'peta.*' => ['nullable', Rule::exists('kelas', 'id')],
        ], [], ['tahun_ajaran_tujuan' => 'tahun ajaran tujuan']);

        $jumlah = DB::transaction(function () use ($asal, $data) {
            $n = 0;
            foreach (array_filter($data['peta']) as $kelasAsal => $kelasTujuan) {
                $siswa = PenempatanSiswa::where('tahun_ajaran_id', $asal->id)->where('kelas_id', $kelasAsal)->pluck('siswa_id');
                foreach ($siswa as $id) {
                    PenempatanSiswa::updateOrCreate(['siswa_id' => $id, 'tahun_ajaran_id' => $data['tahun_ajaran_tujuan']], ['kelas_id' => $kelasTujuan, 'ditetapkan_pada' => now()]);
                    $n++;
                }
            }

            return $n;
        });

        return redirect()->route('admin.penempatan.index')->with('sukses', "{$jumlah} siswa dinaikkan ke tahun ajaran tujuan. Penempatan tersebut berlaku setelah tahun ajaran tujuan diaktifkan.");
    }
}
