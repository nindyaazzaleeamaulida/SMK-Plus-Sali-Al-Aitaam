<?php

namespace App\Http\Controllers\Modul1;

use App\Http\Controllers\Controller;
use App\Models\Semester;
use App\Models\TahunAjaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Tahun ajaran beserta dua semesternya. Hanya satu tahun ajaran dan satu semester yang aktif. */
class TahunAjaranController extends Controller
{
    public function index(): View
    {
        return view('modul1.tahun-ajaran', [
            'daftar' => TahunAjaran::with(['semester' => fn ($q) => $q->orderBy('nomor')])->orderByDesc('tanggal_mulai')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);

        DB::transaction(function () use ($data) {
            $ta = TahunAjaran::create($data + ['status_aktif' => false]);
            $mulai = Carbon::parse($data['tanggal_mulai']);
            $tengah = Carbon::create($mulai->year, 12, 31);
            Semester::create(['tahun_ajaran_id' => $ta->id, 'nomor' => 1, 'tanggal_mulai' => $mulai, 'tanggal_selesai' => $tengah, 'status_aktif' => false]);
            Semester::create(['tahun_ajaran_id' => $ta->id, 'nomor' => 2, 'tanggal_mulai' => $tengah->copy()->addDay(), 'tanggal_selesai' => $data['tanggal_selesai'], 'status_aktif' => false]);
        });

        return back()->with('sukses', "Tahun ajaran {$data['nama']} ditambahkan beserta semester ganjil dan genap.");
    }

    public function update(Request $request, TahunAjaran $tahunAjaran): RedirectResponse
    {
        $tahunAjaran->update($this->validasi($request, $tahunAjaran));

        return back()->with('sukses', 'Tahun ajaran diperbarui.');
    }

    public function aktifkan(TahunAjaran $tahunAjaran): RedirectResponse
    {
        DB::transaction(function () use ($tahunAjaran) {
            TahunAjaran::query()->update(['status_aktif' => false]);
            Semester::query()->update(['status_aktif' => false]);
            $tahunAjaran->update(['status_aktif' => true]);
            $tahunAjaran->semester()->where('nomor', 1)->update(['status_aktif' => true]);
        });

        return back()->with('sukses', "Tahun ajaran {$tahunAjaran->nama} aktif dengan semester ganjil.");
    }

    public function aktifkanSemester(Semester $semester): RedirectResponse
    {
        if (! $semester->tahunAjaran->status_aktif) {
            return back()->with('galat', 'Aktifkan tahun ajarannya terlebih dahulu.');
        }

        DB::transaction(function () use ($semester) {
            Semester::query()->update(['status_aktif' => false]);
            $semester->update(['status_aktif' => true]);
        });

        return back()->with('sukses', 'Semester '.($semester->nomor === 1 ? 'ganjil' : 'genap').' diaktifkan.');
    }

    protected function validasi(Request $request, ?TahunAjaran $ta = null): array
    {
        return $request->validate([
            'nama' => ['required', 'regex:/^\d{4}\/\d{4}$/', Rule::unique('tahun_ajaran')->ignore($ta?->id)],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after:tanggal_mulai'],
        ], ['nama.regex' => 'Nama tahun ajaran ditulis seperti 2027/2028.'], ['nama' => 'nama tahun ajaran']);
    }
}
