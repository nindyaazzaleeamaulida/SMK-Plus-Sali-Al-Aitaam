@extends('layouts.app')
@section('judul', 'Penugasan Guru')
@section('remah', 'Akademik / Penugasan Guru')
@section('isi')
    <p class="text-sm text-teks-2">Tahun Ajaran {{ $semester->tahunAjaran->nama }}, Semester {{ $semester->nomor === 1 ? 'Ganjil' : 'Genap' }}.</p>
    <div class="grid lg:grid-cols-[1.7fr_1fr] gap-5 items-start">
        <div class="flex flex-col gap-3">
            <form method="GET">
                <select name="guru" class="input w-auto" onchange="this.form.submit()" aria-label="Saring guru">
                    <option value="">Semua guru</option>
                    @foreach ($guru as $g)<option value="{{ $g->id }}" @selected(request('guru') == $g->id)>{{ $g->nama }}</option>@endforeach
                </select>
            </form>
            <div class="tabel-bungkus">
                <table class="tabel">
                    <thead><tr><th>Guru</th><th>Mata pelajaran</th><th>Kelas</th><th>Status</th><th class="text-right!">Aksi</th></tr></thead>
                    <tbody>
                    @forelse ($penugasan as $p)
                        <tr>
                            <td class="font-semibold">{{ $p->guru->nama }}</td>
                            <td>{{ $p->mataPelajaran->nama }}</td>
                            <td>{{ $p->kelas->nama }}</td>
                            <td><span class="{{ $p->status === 'aktif' ? 'lencana-ok' : 'lencana-netral' }}">{{ ucfirst($p->status) }}</span></td>
                            <td class="text-right">
                                <form method="POST" action="{{ route('admin.penugasan.status', $p) }}">
                                    @csrf @method('PATCH')
                                    <button class="{{ $p->status === 'aktif' ? 'btn-bahaya' : 'btn-garis' }} btn-sm">{{ $p->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-teks-2 py-8!">Belum ada penugasan.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <form method="POST" action="{{ route('admin.penugasan.store') }}" class="kartu flex flex-col gap-4">
            @csrf
            <h2 class="kartu-judul">Tambah penugasan</h2>
            @foreach ([['guru_id', 'Guru', $guru, 'nama'], ['mata_pelajaran_id', 'Mata pelajaran', $mapel, 'nama'], ['kelas_id', 'Kelas', $kelas, 'nama']] as [$nama, $label, $opsi, $kolom])
                <div>
                    <label for="{{ $nama }}" class="label">{{ $label }}</label>
                    <select id="{{ $nama }}" name="{{ $nama }}" class="input" required>
                        <option value="">Pilih {{ strtolower($label) }}</option>
                        @foreach ($opsi as $o)<option value="{{ $o->id }}" @selected(old($nama) == $o->id)>{{ $o->$kolom }}</option>@endforeach
                    </select>
                    @error($nama)<p class="galat">{{ $message }}</p>@enderror
                </div>
            @endforeach
            <button class="btn-primer">Simpan penugasan</button>
            <p class="petunjuk">Satu mata pelajaran di satu kelas hanya diampu satu guru per semester.</p>
        </form>
    </div>
@endsection
