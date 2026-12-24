<?php

namespace App\Http\Controllers\Modul1;

use App\Http\Controllers\Controller;
use App\Models\KonfigurasiGamifikasi;
use App\Models\Lencana;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/** Lencana dan kriterianya. Kriteria terikat pada satu konfigurasi gamifikasi. */
class LencanaController extends Controller
{
    public const IKON = ['buku', 'jam', 'bintang', 'grafik', 'piala', 'medali', 'centang', 'dokumen'];

    public function index(Request $request): View
    {
        return view('modul1.lencana', [
            'lencana' => Lencana::with('kriteria.konfigurasi')->withCount('perolehan')->orderBy('nama')->get(),
            'konfigurasi' => KonfigurasiGamifikasi::whereIn('status', ['aktif', 'draft'])->orderBy('nama')->get(),
            'ubah' => $request->filled('ubah') ? Lencana::with('kriteria')->find($request->ubah) : null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($data) {
            $l = Lencana::create($data['lencana']);
            $l->kriteria()->create($data['kriteria']);
        });

        return redirect()->route('admin.lencana.index')->with('sukses', 'Lencana ditambahkan.');
    }

    public function update(Request $request, Lencana $lencana): RedirectResponse
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($lencana, $data) {
            $lencana->update($data['lencana']);
            $kriteria = $lencana->kriteria()->first();
            $kriteria ? $kriteria->update($data['kriteria']) : $lencana->kriteria()->create($data['kriteria']);
        });

        return redirect()->route('admin.lencana.index')->with('sukses', 'Lencana diperbarui. Lencana yang sudah diraih siswa tetap tersimpan.');
    }

    protected function validasi(Request $request): array
    {
        $d = $request->validate([
            'nama' => ['required', 'max:100'],
            'deskripsi' => ['nullable', 'max:500'],
            'ikon' => ['required', 'in:'.implode(',', self::IKON)],
            'konfigurasi_id' => ['required', 'exists:konfigurasi_gamifikasi,id'],
            'jenis_kriteria' => ['required', 'in:jumlah_aktivitas,total_poin'],
            'nilai_minimal' => ['required', 'integer', 'min:1', 'max:100000'],
        ], [], ['konfigurasi_id' => 'konfigurasi', 'jenis_kriteria' => 'jenis kriteria', 'nilai_minimal' => 'nilai minimal']);

        return [
            'lencana' => ['nama' => $d['nama'], 'deskripsi' => $d['deskripsi'] ?? null, 'ikon' => $d['ikon']],
            'kriteria' => ['konfigurasi_id' => $d['konfigurasi_id'], 'jenis_kriteria' => $d['jenis_kriteria'], 'nilai_minimal' => $d['nilai_minimal']],
        ];
    }
}
