<?php

namespace App\Http\Controllers\Modul1;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use App\Models\PenugasanGuru;
use App\Models\Semester;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenugasanGuruController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $semester = Semester::with('tahunAjaran')->where('status_aktif', true)->first();

        if (! $semester) {
            return redirect()->route('admin.tahun-ajaran.index')->with('galat', 'Aktifkan semester terlebih dahulu.');
        }

        return view('modul1.penugasan', [
            'semester' => $semester,
            'penugasan' => PenugasanGuru::with(['guru', 'kelas', 'mataPelajaran'])->where('semester_id', $semester->id)
                ->when($request->filled('guru'), fn ($q) => $q->where('guru_id', $request->guru))
                ->join('kelas', 'kelas.id', '=', 'penugasan_guru.kelas_id')->orderBy('kelas.nama')->select('penugasan_guru.*')->get(),
            'guru' => User::peran('guru')->where('status_akun', 'aktif')->orderBy('nama')->get(),
            'kelas' => Kelas::where('status', 'aktif')->orderBy('nama')->get(),
            'mapel' => MataPelajaran::where('status', 'aktif')->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $semester = Semester::where('status_aktif', true)->firstOrFail();
        $data = $request->validate([
            'guru_id' => ['required', Rule::exists('users', 'id')->where('peran', 'guru')->where('status_akun', 'aktif')],
            'kelas_id' => ['required', Rule::exists('kelas', 'id')->where('status', 'aktif')],
            'mata_pelajaran_id' => ['required', Rule::exists('mata_pelajaran', 'id')->where('status', 'aktif'),
                Rule::unique('penugasan_guru')->where('kelas_id', $request->kelas_id)->where('semester_id', $semester->id)],
        ], ['mata_pelajaran_id.unique' => 'Mata pelajaran ini sudah diampu guru lain di kelas tersebut pada semester ini.'],
            ['guru_id' => 'guru', 'kelas_id' => 'kelas', 'mata_pelajaran_id' => 'mata pelajaran']);

        PenugasanGuru::create($data + ['semester_id' => $semester->id, 'status' => 'aktif']);

        return back()->with('sukses', 'Penugasan guru ditambahkan.');
    }

    public function ubahStatus(PenugasanGuru $penugasan): RedirectResponse
    {
        $penugasan->update(['status' => $penugasan->status === 'aktif' ? 'nonaktif' : 'aktif']);

        return back()->with('sukses', 'Status penugasan diperbarui.');
    }
}
