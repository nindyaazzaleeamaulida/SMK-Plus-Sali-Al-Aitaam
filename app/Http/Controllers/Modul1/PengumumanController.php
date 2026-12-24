<?php

namespace App\Http\Controllers\Modul1;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Pengumuman sekolah oleh admin. Draft tidak terlihat pengguna. Perubahan pada pengumuman terbit menandainya belum dibaca lagi. */
class PengumumanController extends Controller
{
    public function index(Request $request): View
    {
        return view('modul1.pengumuman.admin-index', [
            'pengumuman' => Pengumuman::withCount('statusBaca')
                ->when(in_array($request->status, ['draft', 'dipublikasikan'], true), fn ($q) => $q->where('status', $request->status))
                ->latest('updated_at')->paginate(10)->withQueryString(),
            'penerima' => \App\Models\User::whereIn('peran', ['guru', 'siswa'])->where('status_akun', 'aktif')->count(),
        ]);
    }

    public function create(): View
    {
        return view('modul1.pengumuman.form', ['pengumuman' => new Pengumuman]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);
        $terbit = $request->input('aksi') === 'terbit';

        Pengumuman::create($data + [
            'dibuat_oleh' => $request->user()->id,
            'status' => $terbit ? 'dipublikasikan' : 'draft',
            'dipublikasikan_pada' => $terbit ? now() : null,
        ]);

        return redirect()->route('admin.pengumuman.index')->with('sukses', $terbit ? 'Pengumuman diterbitkan untuk semua guru dan siswa.' : 'Pengumuman disimpan sebagai draft.');
    }

    public function edit(Pengumuman $pengumuman): View
    {
        return view('modul1.pengumuman.form', ['pengumuman' => $pengumuman]);
    }

    public function update(Request $request, Pengumuman $pengumuman): RedirectResponse
    {
        $data = $this->validasi($request);
        $sudahTerbit = $pengumuman->status === 'dipublikasikan';
        $terbit = $request->input('aksi') === 'terbit' || $sudahTerbit;

        $pengumuman->update($data + [
            'status' => $terbit ? 'dipublikasikan' : 'draft',
            'dipublikasikan_pada' => $pengumuman->dipublikasikan_pada ?? ($terbit ? now() : null),
            'diperbarui_pada' => $sudahTerbit ? now() : null,
        ]);

        if ($sudahTerbit && $pengumuman->wasChanged(['judul', 'isi'])) {
            // Pengguna diberi tahu lagi bahwa pengumuman diperbarui
            $pengumuman->statusBaca()->delete();
        }

        return redirect()->route('admin.pengumuman.index')->with('sukses', 'Pengumuman diperbarui.');
    }

    public function publikasikan(Pengumuman $pengumuman): RedirectResponse
    {
        $pengumuman->update(['status' => 'dipublikasikan', 'dipublikasikan_pada' => now()]);

        return back()->with('sukses', 'Pengumuman diterbitkan.');
    }

    public function destroy(Pengumuman $pengumuman): RedirectResponse
    {
        $pengumuman->delete();

        return back()->with('sukses', 'Pengumuman dihapus.');
    }

    protected function validasi(Request $request): array
    {
        return $request->validate([
            'judul' => ['required', 'string', 'max:200'],
            'isi' => ['required', 'string', 'max:10000'],
        ]);
    }
}
