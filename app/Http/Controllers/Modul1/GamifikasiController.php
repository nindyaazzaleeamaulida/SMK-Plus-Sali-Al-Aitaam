<?php

namespace App\Http\Controllers\Modul1;

use App\Http\Controllers\Controller;
use App\Models\AturanPoin;
use App\Models\KonfigurasiGamifikasi;
use App\Services\GamifikasiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Validator;
use Illuminate\View\View;

/**
 * Konfigurasi poin per jenis aktivitas dan periodenya.
 * Materi dan tugas memakai satu nilai poin. Kuis memakai beberapa rentang skor.
 * Dalam satu periode, hanya satu konfigurasi aktif per jenis aktivitas.
 */
class GamifikasiController extends Controller
{
    public function __construct(protected GamifikasiService $layanan)
    {
    }

    public function index(): View
    {
        $this->layanan->tandaiExpired();

        return view('modul1.gamifikasi.index', [
            'konfigurasi' => KonfigurasiGamifikasi::with('aturanPoin')->withCount('riwayatPoin')
                ->orderByRaw("FIELD(status, 'aktif', 'draft', 'nonaktif', 'expired')")->latest('tanggal_mulai')->get(),
        ]);
    }

    public function create(): View
    {
        return view('modul1.gamifikasi.form', ['konfigurasi' => new KonfigurasiGamifikasi(['jenis_aktivitas' => request('jenis', 'materi')]), 'aturan' => collect()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($request, $data) {
            $k = KonfigurasiGamifikasi::create($data['konfigurasi'] + ['dibuat_oleh' => $request->user()->id]);
            $k->aturanPoin()->createMany($data['aturan']);
        });

        return redirect()->route('admin.gamifikasi.index')->with('sukses', 'Konfigurasi poin disimpan.');
    }

    public function edit(KonfigurasiGamifikasi $konfigurasi): View
    {
        return view('modul1.gamifikasi.form', ['konfigurasi' => $konfigurasi, 'aturan' => $konfigurasi->aturanPoin]);
    }

    public function update(Request $request, KonfigurasiGamifikasi $konfigurasi): RedirectResponse
    {
        $data = $this->validasi($request, $konfigurasi);

        DB::transaction(function () use ($konfigurasi, $data) {
            $konfigurasi->update($data['konfigurasi']);
            $konfigurasi->aturanPoin()->delete();
            $konfigurasi->aturanPoin()->createMany($data['aturan']);
        });

        return redirect()->route('admin.gamifikasi.index')->with('sukses', 'Konfigurasi poin diperbarui. Poin yang sudah diberikan tidak berubah.');
    }

    public function ubahStatus(Request $request, KonfigurasiGamifikasi $konfigurasi): RedirectResponse
    {
        $tujuan = $request->validate(['status' => ['required', 'in:aktif,nonaktif']])['status'];

        if ($tujuan === 'aktif') {
            if ($konfigurasi->tanggal_akhir->lt(today())) {
                return back()->with('galat', 'Periode konfigurasi ini sudah lewat. Ubah tanggalnya dulu.');
            }
            if ($bentrok = $this->layanan->tumpangTindih($konfigurasi->jenis_aktivitas, $konfigurasi->tanggal_mulai->toDateString(), $konfigurasi->tanggal_akhir->toDateString(), $konfigurasi->id)) {
                return back()->with('galat', "Periode bertumpang tindih dengan konfigurasi aktif \"{$bentrok->nama}\". Nonaktifkan konfigurasi itu dulu.");
            }
        }

        $konfigurasi->update(['status' => $tujuan]);

        return back()->with('sukses', "Konfigurasi \"{$konfigurasi->nama}\" ".($tujuan === 'aktif' ? 'diaktifkan.' : 'dinonaktifkan.'));
    }

    protected function validasi(Request $request, ?KonfigurasiGamifikasi $k = null): array
    {
        $kuis = $request->input('jenis_aktivitas') === 'kuis';
        // Baris rentang yang dikosongkan diabaikan. Untuk materi dan tugas, rentang tidak dipakai sama sekali.
        $request->merge(['rentang' => $kuis
            ? array_values(array_filter((array) $request->input('rentang', []), fn ($r) => implode('', array_map('strval', (array) $r)) !== ''))
            : null]);

        $v = validator($request->all(), [
            'nama' => ['required', 'max:150'],
            'jenis_aktivitas' => ['required', 'in:materi,tugas,kuis'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_akhir' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'poin' => [$kuis ? 'nullable' : 'required', 'integer', 'min:1', 'max:1000'],
            'rentang' => $kuis ? ['required', 'array', 'min:1'] : ['nullable'],
            'rentang.*.skor_min' => ['required', 'numeric', 'min:0', 'max:100'],
            'rentang.*.skor_maks' => ['required', 'numeric', 'min:0', 'max:100', 'gte:rentang.*.skor_min'],
            'rentang.*.poin' => ['required', 'integer', 'min:0', 'max:1000'],
        ], ['rentang.required' => 'Isi minimal satu rentang skor untuk kuis.', 'rentang.*.skor_maks.gte' => 'Skor maksimal harus lebih besar atau sama dengan skor minimal.'],
            ['tanggal_akhir' => 'tanggal akhir', 'jenis_aktivitas' => 'jenis aktivitas']);

        $v->after(function (Validator $v) use ($request, $kuis) {
            if (! $kuis || $v->errors()->isNotEmpty()) {
                return;
            }
            $r = collect($request->rentang)->sortBy('skor_min')->values();
            for ($i = 1; $i < $r->count(); $i++) {
                if ((float) $r[$i]['skor_min'] <= (float) $r[$i - 1]['skor_maks']) {
                    $v->errors()->add('rentang', 'Rentang skor tidak boleh bertumpang tindih.');
                    break;
                }
            }
        });

        $data = $v->validate();

        return [
            'konfigurasi' => [
                'nama' => $data['nama'],
                'jenis_aktivitas' => $data['jenis_aktivitas'],
                'tanggal_mulai' => $data['tanggal_mulai'],
                'tanggal_akhir' => $data['tanggal_akhir'],
                'status' => $k?->status === 'aktif' ? 'aktif' : ($k?->status ?? 'draft'),
            ],
            'aturan' => $kuis
                ? collect($data['rentang'])->map(fn ($r) => ['poin' => $r['poin'], 'skor_min' => $r['skor_min'], 'skor_maks' => $r['skor_maks']])->values()->all()
                : [['poin' => $data['poin'], 'skor_min' => null, 'skor_maks' => null]],
        ];
    }
}
