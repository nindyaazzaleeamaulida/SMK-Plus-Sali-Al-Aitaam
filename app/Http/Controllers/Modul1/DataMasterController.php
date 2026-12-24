<?php

namespace App\Http\Controllers\Modul1;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\MataPelajaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Jurusan, kelas, dan mata pelajaran. Data tidak dihapus, hanya dinonaktifkan. */
class DataMasterController extends Controller
{
    protected const MODEL = ['jurusan' => Jurusan::class, 'kelas' => Kelas::class, 'mapel' => MataPelajaran::class];

    protected const LABEL = ['jurusan' => 'Jurusan', 'kelas' => 'Kelas', 'mapel' => 'Mata pelajaran'];

    public function index(Request $request): View
    {
        $tab = array_key_exists($request->query('tab'), self::MODEL) ? $request->query('tab') : 'jurusan';

        return view('modul1.data-master', [
            'tab' => $tab,
            'jurusan' => Jurusan::withCount('kelas')->orderBy('kode')->get(),
            'kelas' => Kelas::with('jurusan')->orderByRaw("FIELD(tingkat, 'X', 'XI', 'XII')")->orderBy('nama')->get(),
            'mapel' => MataPelajaran::orderBy('nama')->get(),
            'ubah' => $request->filled('ubah') ? (self::MODEL[$tab])::find($request->ubah) : null,
        ]);
    }

    public function store(Request $request, string $jenis): RedirectResponse
    {
        (self::MODEL[$jenis])::create($this->validasi($request, $jenis) + ['status' => 'aktif']);

        return redirect()->route('admin.master.index', ['tab' => $jenis])->with('sukses', self::LABEL[$jenis].' ditambahkan.');
    }

    public function update(Request $request, string $jenis, int $id): RedirectResponse
    {
        $data = (self::MODEL[$jenis])::findOrFail($id);
        $data->update($this->validasi($request, $jenis, $id));

        return redirect()->route('admin.master.index', ['tab' => $jenis])->with('sukses', self::LABEL[$jenis].' diperbarui.');
    }

    public function ubahStatus(string $jenis, int $id): RedirectResponse
    {
        $data = (self::MODEL[$jenis])::findOrFail($id);
        $data->update(['status' => $data->status === 'aktif' ? 'nonaktif' : 'aktif']);

        return back()->with('sukses', self::LABEL[$jenis].' '.($data->status === 'aktif' ? 'diaktifkan.' : 'dinonaktifkan.'));
    }

    protected function validasi(Request $request, string $jenis, ?int $id = null): array
    {
        return match ($jenis) {
            'jurusan' => $request->validate([
                'kode' => ['required', 'max:10', Rule::unique('jurusan')->ignore($id)],
                'nama' => ['required', 'max:100'],
            ]),
            'kelas' => $request->validate([
                'jurusan_id' => ['required', Rule::exists('jurusan', 'id')->where('status', 'aktif')],
                'tingkat' => ['required', 'in:X,XI,XII'],
                'nama' => ['required', 'max:30', Rule::unique('kelas')->ignore($id)],
            ], [], ['jurusan_id' => 'jurusan', 'nama' => 'nama kelas']),
            'mapel' => $request->validate([
                'kode' => ['required', 'max:15', Rule::unique('mata_pelajaran')->ignore($id)],
                'nama' => ['required', 'max:100'],
            ]),
        };
    }
}
