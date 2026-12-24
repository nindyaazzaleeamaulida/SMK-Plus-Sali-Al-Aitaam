@extends('layouts.app')
@section('judul', 'Dashboard Admin')
@section('isi')
    <div class="flex flex-wrap items-center gap-3">
        <div class="flex-1">
            <p class="font-bold">Tahun Ajaran {{ $semester?->tahunAjaran->nama ?? '-' }}, Semester {{ $semester ? ($semester->nomor === 1 ? 'Ganjil' : 'Genap') : '-' }}</p>
            <p class="text-sm text-teks-2">Ringkasan data sekolah yang dikelola admin.</p>
        </div>
        <a href="{{ route('admin.akun.impor.create') }}" class="btn-garis"><x-ikon nama="unggah" kelas="size-4" /> Impor akun</a>
        <a href="{{ route('admin.akun.create') }}" class="btn-primer"><x-ikon nama="tambah" kelas="size-4" /> Tambah akun</a>
    </div>
    <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <a href="{{ route('admin.akun.index', ['peran' => 'guru']) }}" class="stat"><span class="text-xs text-teks-2">Guru</span><span class="text-3xl font-bold">{{ $guru->total }}</span><span class="text-xs text-teks-2">{{ (int) $guru->aktif }} aktif, {{ $guru->total - $guru->aktif }} nonaktif</span></a>
        <a href="{{ route('admin.akun.index') }}" class="stat"><span class="text-xs text-teks-2">Siswa</span><span class="text-3xl font-bold">{{ $siswa->total }}</span><span class="text-xs text-teks-2">{{ (int) $siswa->aktif }} aktif, {{ $siswa->total - $siswa->aktif }} nonaktif</span></a>
        <a href="{{ route('admin.master.index', ['tab' => 'kelas']) }}" class="stat"><span class="text-xs text-teks-2">Jurusan dan kelas</span><span class="text-3xl font-bold">{{ $jurusan->count() }} / {{ $jumlahKelas }}</span><span class="text-xs text-teks-2">{{ $jurusan->implode(', ') }}</span></a>
        <a href="{{ route('admin.master.index', ['tab' => 'mapel']) }}" class="stat"><span class="text-xs text-teks-2">Mata pelajaran</span><span class="text-3xl font-bold">{{ $jumlahMapel }}</span><span class="text-xs text-teks-2">Aktif</span></a>
    </div>
    @if ($belumGantiSandi)
        <x-pesan jenis="info"><b>{{ $belumGantiSandi }} akun</b> belum mengganti kata sandi awal. <a href="{{ route('admin.akun.kartu.create') }}" class="tautan">Cetak ulang kartu akun</a> bila kartunya hilang.</x-pesan>
    @endif
    <div class="grid lg:grid-cols-[1.6fr_1fr] gap-5 items-start">
        <section class="kartu">
            <div class="flex items-start justify-between mb-3">
                <div>
                    <h2 class="kartu-judul">Pengumuman</h2>
                    <p class="text-xs text-teks-2">{{ (int) $ringkasPengumuman->terbit }} dipublikasikan, {{ (int) $ringkasPengumuman->draft }} draft</p>
                </div>
                <a href="{{ route('admin.pengumuman.index') }}" class="btn-hantu btn-sm">Lihat semua</a>
            </div>
            <div class="flex flex-col gap-2.5">
                @forelse ($pengumuman as $p)
                    <a href="{{ route('admin.pengumuman.edit', $p) }}" class="flex items-center gap-3 rounded-lg border border-garis p-3.5 hover:border-primer hover:bg-latar/50 transition">
                        <div class="flex-1 min-w-0">
                            <p class="font-semibold text-sm truncate">{{ $p->judul }}</p>
                            <p class="text-xs text-teks-2">{{ $p->status === 'dipublikasikan' ? 'Diperbarui' : 'Disimpan' }} {{ $p->updated_at->translatedFormat('j M Y, H.i') }}</p>
                        </div>
                        <span class="{{ $p->status === 'dipublikasikan' ? 'lencana-ok' : 'lencana-peringatan' }}">{{ $p->status === 'dipublikasikan' ? 'Dipublikasikan' : 'Draft' }}</span>
                    </a>
                @empty
                    <p class="text-sm text-teks-2">Belum ada pengumuman.</p>
                @endforelse
            </div>
        </section>
        <div class="flex flex-col gap-5">
            <section class="kartu">
                <div class="flex justify-between mb-3"><h2 class="kartu-judul">Konfigurasi gamifikasi</h2><a href="{{ route('admin.gamifikasi.index') }}" class="tautan text-sm">Kelola</a></div>
                <ul class="flex flex-col gap-2 text-sm">
                    @foreach ($konfigurasi as $k)
                        <li class="flex justify-between items-center"><span>{{ $k['label'] }}</span><span class="{{ $k['aktif'] ? 'lencana-ok' : 'lencana-peringatan' }}">{{ $k['aktif'] ? 'Aktif' : 'Belum aktif' }}</span></li>
                    @endforeach
                </ul>
            </section>
            <section class="kartu">
                <h2 class="kartu-judul mb-3">Pintasan</h2>
                <div class="flex flex-col gap-2">
                    <a href="{{ route('admin.penempatan.index') }}" class="rounded-lg border border-garis px-3.5 py-2.5 text-sm font-medium hover:border-primer hover:text-primer transition">Penempatan siswa ke kelas</a>
                    <a href="{{ route('admin.penugasan.index') }}" class="rounded-lg border border-garis px-3.5 py-2.5 text-sm font-medium hover:border-primer hover:text-primer transition">Penugasan guru pengampu</a>
                    <a href="{{ route('admin.pengumuman.create') }}" class="rounded-lg border border-garis px-3.5 py-2.5 text-sm font-medium hover:border-primer hover:text-primer transition">Buat pengumuman baru</a>
                </div>
            </section>
        </div>
    </div>
@endsection
