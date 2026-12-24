<?php

namespace App\Http\Controllers\Modul1;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Models\WaliKelas;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Satu kelas punya satu wali kelas per tahun ajaran. Menetapkan ulang mengganti wali sebelumnya. */
class WaliKelasController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $ta = TahunAjaran::where('status_aktif', true)->first();

        if (! $ta) {
            return redirect()->route('admin.tahun-ajaran.index')->with('galat', 'Aktifkan tahun ajaran terlebih dahulu.');
        }

        return view('modul1.wali-kelas', [
            'ta' => $ta,
            'kelas' => Kelas::where('status', 'aktif')->with(['waliKelas' => fn ($q) => $q->where('tahun_ajaran_id', $ta->id)->with('guru')])
                ->orderByRaw("FIELD(tingkat, 'X', 'XI', 'XII')")->orderBy('nama')->get(),
            'guru' => User::peran('guru')->where('status_akun', 'aktif')->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $ta = TahunAjaran::where('status_aktif', true)->firstOrFail();
        $data = $request->validate([
            'kelas_id' => ['required', Rule::exists('kelas', 'id')->where('status', 'aktif')],
            'guru_id' => ['required', Rule::exists('users', 'id')->where('peran', 'guru')->where('status_akun', 'aktif'),
                Rule::unique('wali_kelas')->where('tahun_ajaran_id', $ta->id)->whereNot('kelas_id', $request->kelas_id)],
        ], ['guru_id.unique' => 'Guru ini sudah menjadi wali kelas lain pada tahun ajaran ini.'], ['guru_id' => 'guru', 'kelas_id' => 'kelas']);

        WaliKelas::updateOrCreate(['kelas_id' => $data['kelas_id'], 'tahun_ajaran_id' => $ta->id], ['guru_id' => $data['guru_id'], 'ditetapkan_pada' => now()]);

        return back()->with('sukses', 'Wali kelas ditetapkan.');
    }
}
