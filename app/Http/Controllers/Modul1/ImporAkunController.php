<?php

namespace App\Http\Controllers\Modul1;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\PenempatanSiswa;
use App\Models\TahunAjaran;
use App\Models\User;
use App\Support\SandiSementara;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Impor akun dari Excel/CSV. Kolom: peran, nama, identitas_login, kelas.
 * Semua baris diperiksa dulu. Bila ada satu baris salah, tidak ada yang disimpan.
 */
class ImporAkunController extends Controller
{
    public const KOLOM = ['peran', 'nama', 'identitas_login', 'kelas'];

    public function create(): View
    {
        return view('modul1.akun.impor');
    }

    public function templat(): StreamedResponse
    {
        return response()->streamDownload(function () {
            $f = fopen('php://output', 'w');
            fputcsv($f, self::KOLOM);
            fputcsv($f, ['siswa', 'Nabila Putri Azzahra', '0095678901', 'X TJKT 1']);
            fputcsv($f, ['guru', 'Dedi Kurniawan', 'GR-030', '']);
            fclose($f);
        }, 'templat-impor-akun.csv', ['Content-Type' => 'text/csv']);
    }

    public function store(Request $request): RedirectResponse|View
    {
        $request->validate(['berkas' => ['required', 'file', 'mimes:xlsx,xls,csv,txt', 'max:2048']], [], ['berkas' => 'berkas']);

        $baris = Excel::toArray(new \App\Imports\BarisMentah, $request->file('berkas'))[0] ?? [];
        $kepala = array_map(fn ($k) => strtolower(trim((string) $k)), array_shift($baris) ?? []);

        if (array_diff(self::KOLOM, $kepala)) {
            return back()->withErrors(['berkas' => 'Baris pertama harus berisi kolom: '.implode(', ', self::KOLOM).'.']);
        }

        $kelas = Kelas::where('status', 'aktif')->pluck('id', 'nama')->mapWithKeys(fn ($id, $nama) => [strtolower($nama) => $id]);
        $sudahAda = User::pluck('identitas_login')->map(fn ($v) => strtolower($v))->flip();
        $dalamBerkas = [];
        $galat = [];
        $data = [];

        foreach ($baris as $i => $isi) {
            $r = array_combine($kepala, array_pad(array_slice($isi, 0, count($kepala)), count($kepala), null));
            $r = array_map(fn ($v) => is_string($v) ? trim($v) : (is_null($v) ? '' : trim((string) $v)), $r);

            if (implode('', $r) === '') {
                continue;
            }

            $nomor = $i + 2;
            $r['peran'] = strtolower($r['peran']);
            $v = Validator::make($r, [
                'peran' => ['required', 'in:siswa,guru'],
                'nama' => ['required', 'max:150'],
                'identitas_login' => ['required', 'max:30', 'regex:/^[A-Za-z0-9.\-_]+$/'],
            ], [], ['identitas_login' => 'identitas login']);

            $pesan = $v->errors()->all();
            $login = strtolower($r['identitas_login']);

            if ($login !== '' && isset($sudahAda[$login])) {
                $pesan[] = "identitas login {$r['identitas_login']} sudah terdaftar";
            }
            if ($login !== '' && isset($dalamBerkas[$login])) {
                $pesan[] = "identitas login {$r['identitas_login']} ganda dengan baris {$dalamBerkas[$login]}";
            }
            if ($r['peran'] === 'siswa' && $r['kelas'] !== '' && ! isset($kelas[strtolower($r['kelas'])])) {
                $pesan[] = "kelas {$r['kelas']} tidak ditemukan";
            }

            $dalamBerkas[$login] = $nomor;

            if ($pesan) {
                $galat[] = ['baris' => $nomor, 'pesan' => implode('; ', $pesan)];
            } else {
                $r['kelas_id'] = $r['peran'] === 'siswa' ? ($kelas[strtolower($r['kelas'])] ?? null) : null;
                $data[] = $r;
            }
        }

        if ($galat || ! $data) {
            return view('modul1.akun.impor', ['galat' => $galat, 'kosong' => ! $data && ! $galat]);
        }

        $ta = TahunAjaran::where('status_aktif', true)->first();

        $kartu = DB::transaction(fn () => collect($data)->map(function ($r) use ($ta) {
            $sandi = SandiSementara::buat();
            $u = User::create(['peran' => $r['peran'], 'nama' => $r['nama'], 'identitas_login' => $r['identitas_login'],
                'kata_sandi' => $sandi, 'wajib_ganti_sandi' => true, 'status_akun' => 'aktif']);

            if ($r['kelas_id'] && $ta) {
                PenempatanSiswa::create(['siswa_id' => $u->id, 'kelas_id' => $r['kelas_id'], 'tahun_ajaran_id' => $ta->id, 'ditetapkan_pada' => now()]);
            }

            return ['nama' => $u->nama, 'identitas_login' => $u->identitas_login, 'peran' => $u->peran, 'sandi' => $sandi, 'kelas' => $r['kelas'] ?: null];
        })->all());

        KartuAkunController::simpanUntukCetak($kartu);

        return redirect()->route('admin.akun.index')->with('sukses', count($kartu).' akun berhasil diimpor. Cetak kartu akunnya sekarang, karena kata sandi awal tidak bisa dilihat lagi.');
    }
}
