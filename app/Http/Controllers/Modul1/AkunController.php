<?php

namespace App\Http\Controllers\Modul1;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\LogResetKataSandi;
use App\Models\PenempatanSiswa;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Support\SandiSementara;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AkunController extends Controller
{
    public function index(Request $request): View
    {
        $peran = $request->query('peran', 'siswa') === 'guru' ? 'guru' : 'siswa';
        $ta = TahunAjaran::where('status_aktif', true)->first();

        $akun = User::peran($peran)
            ->when($request->filled('cari'), fn ($q) => $q->where(fn ($q) => $q
                ->where('nama', 'like', '%'.$request->cari.'%')
                ->orWhere('identitas_login', 'like', '%'.$request->cari.'%')))
            ->when($request->filled('status'), fn ($q) => $q->where('status_akun', $request->status))
            ->when($peran === 'siswa' && $request->filled('kelas') && $ta, fn ($q) => $q->whereHas('penempatan', fn ($p) => $p
                ->where('kelas_id', $request->kelas)->where('tahun_ajaran_id', $ta->id)))
            ->with(['penempatan' => fn ($q) => $q->when($ta, fn ($q) => $q->where('tahun_ajaran_id', $ta->id))->with('kelas')])
            ->orderBy('nama')
            ->paginate(15)->withQueryString();

        return view('modul1.akun.index', [
            'akun' => $akun,
            'peran' => $peran,
            'jumlah' => ['siswa' => User::peran('siswa')->count(), 'guru' => User::peran('guru')->count()],
            'kelas' => Kelas::where('status', 'aktif')->orderBy('nama')->get(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('modul1.akun.form', [
            'akun' => new User(['peran' => $request->query('peran', 'siswa')]),
            'kelas' => Kelas::where('status', 'aktif')->orderBy('nama')->get(),
            'kelasId' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $sandi = SandiSementara::buat();

        DB::transaction(function () use ($data, $sandi, &$akun) {
            $akun = User::create([
                'peran' => $data['peran'],
                'nama' => $data['nama'],
                'identitas_login' => $data['identitas_login'],
                'kata_sandi' => $sandi,
                'wajib_ganti_sandi' => true,
                'status_akun' => 'aktif',
            ]);
            $this->tempatkan($akun, $data['kelas_id'] ?? null);
        });

        KartuAkunController::simpanUntukCetak([[
            'nama' => $akun->nama, 'identitas_login' => $akun->identitas_login, 'peran' => $akun->peran, 'sandi' => $sandi,
        ]]);

        return redirect()->route('admin.akun.index', ['peran' => $akun->peran])->with('sukses', "Akun {$akun->nama} dibuat. Catat atau cetak kata sandi awalnya sekarang, karena tidak bisa dilihat lagi.");
    }

    public function edit(User $akun): View
    {
        abort_if($akun->isAdmin(), 404);

        return view('modul1.akun.form', [
            'akun' => $akun,
            'kelas' => Kelas::where('status', 'aktif')->orderBy('nama')->get(),
            'kelasId' => $akun->penempatanAktif()?->kelas_id,
        ]);
    }

    public function update(Request $request, User $akun): RedirectResponse
    {
        abort_if($akun->isAdmin(), 404);
        $data = $this->validasi($request, $akun);

        DB::transaction(function () use ($akun, $data) {
            $akun->update(['nama' => $data['nama'], 'identitas_login' => $data['identitas_login']]);
            $this->tempatkan($akun, $data['kelas_id'] ?? null);
        });

        return redirect()->route('admin.akun.index', ['peran' => $akun->peran])->with('sukses', "Data {$akun->nama} diperbarui.");
    }

    public function ubahStatus(User $akun): RedirectResponse
    {
        abort_if($akun->isAdmin(), 404);
        $akun->update(['status_akun' => $akun->isAktif() ? 'nonaktif' : 'aktif']);

        return back()->with('sukses', "Akun {$akun->nama} ".($akun->isAktif() ? 'diaktifkan.' : 'dinonaktifkan. Data belajarnya tetap tersimpan.'));
    }

    public function resetSandi(Request $request, User $akun): RedirectResponse
    {
        abort_if($akun->isAdmin(), 404);
        $sandi = SandiSementara::buat();

        DB::transaction(function () use ($request, $akun, $sandi) {
            $akun->update(['kata_sandi' => $sandi, 'wajib_ganti_sandi' => true]);
            LogResetKataSandi::create(['admin_id' => $request->user()->id, 'user_id' => $akun->id, 'direset_pada' => now()]);
        });

        KartuAkunController::simpanUntukCetak([[
            'nama' => $akun->nama, 'identitas_login' => $akun->identitas_login, 'peran' => $akun->peran, 'sandi' => $sandi,
        ]]);

        return back()->with('sukses', "Kata sandi {$akun->nama} direset. Pengguna wajib menggantinya saat login.");
    }

    protected function validasi(Request $request, ?User $akun = null): array
    {
        $peran = $akun?->peran ?? $request->input('peran');

        return $request->validate([
            'peran' => [$akun ? 'nullable' : 'required', Rule::in(['siswa', 'guru'])],
            'nama' => ['required', 'string', 'max:150'],
            'identitas_login' => ['required', 'string', 'max:30', 'regex:/^[A-Za-z0-9.\-_]+$/', Rule::unique('users')->ignore($akun?->id)],
            'kelas_id' => [$peran === 'siswa' ? 'nullable' : 'prohibited', Rule::exists('kelas', 'id')->where('status', 'aktif')],
        ], [
            'identitas_login.regex' => ':attribute hanya boleh huruf, angka, titik, strip, dan garis bawah.',
        ], [
            'identitas_login' => $peran === 'siswa' ? 'NISN' : 'NIP/kode guru',
            'kelas_id' => 'kelas',
        ]);
    }

    protected function tempatkan(User $akun, ?int $kelasId): void
    {
        $ta = TahunAjaran::where('status_aktif', true)->first();

        if (! $akun->isSiswa() || ! $ta || ! $kelasId) {
            return;
        }

        PenempatanSiswa::updateOrCreate(
            ['siswa_id' => $akun->id, 'tahun_ajaran_id' => $ta->id],
            ['kelas_id' => $kelasId, 'ditetapkan_pada' => now()],
        );
    }
}
