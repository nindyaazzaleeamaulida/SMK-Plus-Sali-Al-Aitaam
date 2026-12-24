<?php

namespace App\Http\Controllers\Modul1;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\LogResetKataSandi;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Support\SandiSementara;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Kartu akun berisi identitas login dan kata sandi awal untuk dibagikan.
 * Kata sandi disimpan dalam bentuk hash, sehingga kata sandi asli hanya tersedia
 * sesaat setelah akun dibuat, diimpor, atau direset. Cetak ulang kartu
 * berarti membuat kata sandi sementara baru.
 */
class KartuAkunController extends Controller
{
    public static function simpanUntukCetak(array $kartu): void
    {
        session()->put('kartu_terakhir', ['dibuat' => now()->timestamp, 'data' => $kartu]);
    }

    public function create(): View
    {
        return view('modul1.akun.kartu-form', [
            'kelas' => Kelas::where('status', 'aktif')->orderBy('nama')->get(),
            'adaTerakhir' => session()->has('kartu_terakhir'),
        ]);
    }

    public function terakhir(): View|RedirectResponse
    {
        $simpan = session()->pull('kartu_terakhir');

        if (! $simpan || now()->timestamp - $simpan['dibuat'] > 3600) {
            return redirect()->route('admin.akun.kartu.create')->with('galat', 'Data kartu sudah tidak tersedia. Pilih akun dan cetak ulang dengan kata sandi baru.');
        }

        return view('modul1.akun.kartu-cetak', ['kartu' => $simpan['data']]);
    }

    public function cetak(Request $request): View|RedirectResponse
    {
        $data = $request->validate([
            'peran' => ['required', 'in:siswa,guru'],
            'kelas_id' => ['nullable', 'exists:kelas,id'],
            'hanya_belum_ganti' => ['nullable', 'boolean'],
        ]);

        $ta = TahunAjaran::where('status_aktif', true)->first();

        $akun = User::peran($data['peran'])->where('status_akun', 'aktif')
            ->when($request->boolean('hanya_belum_ganti'), fn ($q) => $q->where('wajib_ganti_sandi', true))
            ->when($data['peran'] === 'siswa' && ! empty($data['kelas_id']) && $ta, fn ($q) => $q->whereHas('penempatan', fn ($p) => $p
                ->where('kelas_id', $data['kelas_id'])->where('tahun_ajaran_id', $ta->id)))
            ->orderBy('nama')->get();

        if ($akun->isEmpty()) {
            return back()->withInput()->with('galat', 'Tidak ada akun yang cocok dengan pilihan ini.');
        }

        $kartu = DB::transaction(fn () => $akun->map(function (User $u) use ($request) {
            $sandi = SandiSementara::buat();
            $u->update(['kata_sandi' => $sandi, 'wajib_ganti_sandi' => true]);
            LogResetKataSandi::create(['admin_id' => $request->user()->id, 'user_id' => $u->id, 'direset_pada' => now()]);

            return ['nama' => $u->nama, 'identitas_login' => $u->identitas_login, 'peran' => $u->peran, 'sandi' => $sandi,
                'kelas' => $u->penempatanAktif()?->kelas?->nama];
        })->all());

        return view('modul1.akun.kartu-cetak', ['kartu' => $kartu]);
    }
}
