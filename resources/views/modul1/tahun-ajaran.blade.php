@extends('layouts.app')
@section('judul', 'Tahun Ajaran dan Semester')
@section('remah', 'Akademik / Tahun Ajaran')
@section('isi')
<div class="grid lg:grid-cols-[1.6fr_1fr] gap-5 items-start">
    <div class="flex flex-col gap-4">
        @forelse ($daftar as $ta)
            <section @class(['kartu flex flex-col gap-3', 'border-primer ring-1 ring-primer/30' => $ta->status_aktif])>
                <div class="flex flex-wrap items-center gap-3">
                    <h2 class="text-lg font-bold flex-1">{{ $ta->nama }}</h2>
                    @if ($ta->status_aktif)
                        <span class="lencana-ok">Aktif</span>
                    @else
                        <form method="POST" action="{{ route('admin.tahun-ajaran.aktifkan', $ta) }}" data-konfirmasi="Aktifkan tahun ajaran {{ $ta->nama }}? Tahun ajaran lain akan dinonaktifkan dan semester ganjil menjadi aktif.">
                            @csrf @method('PATCH')
                            <button class="btn-garis btn-sm">Aktifkan</button>
                        </form>
                    @endif
                </div>
                <p class="text-sm text-teks-2">{{ $ta->tanggal_mulai->translatedFormat('j F Y') }} sampai {{ $ta->tanggal_selesai->translatedFormat('j F Y') }}</p>
                <div class="grid sm:grid-cols-2 gap-3">
                    @foreach ($ta->semester as $s)
                        <div class="rounded-lg border border-garis p-3 flex items-center gap-3">
                            <div class="flex-1">
                                <p class="font-semibold text-sm">Semester {{ $s->nomor === 1 ? 'Ganjil' : 'Genap' }}</p>
                                <p class="text-xs text-teks-2">{{ $s->tanggal_mulai->translatedFormat('j M Y') }} sampai {{ $s->tanggal_selesai->translatedFormat('j M Y') }}</p>
                            </div>
                            @if ($s->status_aktif)
                                <span class="lencana-ok">Aktif</span>
                            @elseif ($ta->status_aktif)
                                <form method="POST" action="{{ route('admin.tahun-ajaran.semester.aktifkan', $s) }}" data-konfirmasi="Aktifkan semester {{ $s->nomor === 1 ? 'ganjil' : 'genap' }}?">
                                    @csrf @method('PATCH')
                                    <button class="btn-hantu btn-sm">Aktifkan</button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @empty
            <div class="kartu text-teks-2 text-sm">Belum ada tahun ajaran.</div>
        @endforelse
    </div>
    <form method="POST" action="{{ route('admin.tahun-ajaran.store') }}" class="kartu flex flex-col gap-4">
        @csrf
        <h2 class="kartu-judul">Tambah tahun ajaran</h2>
        <div>
            <label for="nama" class="label">Nama</label>
            <input id="nama" name="nama" value="{{ old('nama') }}" placeholder="2027/2028" class="input" required>
            @error('nama')<p class="galat">{{ $message }}</p>@enderror
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label for="tanggal_mulai" class="label">Mulai</label>
                <input id="tanggal_mulai" name="tanggal_mulai" type="date" value="{{ old('tanggal_mulai') }}" class="input" required>
                @error('tanggal_mulai')<p class="galat">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="tanggal_selesai" class="label">Selesai</label>
                <input id="tanggal_selesai" name="tanggal_selesai" type="date" value="{{ old('tanggal_selesai') }}" class="input" required>
                @error('tanggal_selesai')<p class="galat">{{ $message }}</p>@enderror
            </div>
        </div>
        <p class="petunjuk">Semester ganjil dan genap dibuat otomatis, dengan batas 31 Desember.</p>
        <button type="submit" class="btn-primer">Simpan</button>
        <a href="{{ route('admin.penempatan.kenaikan') }}" class="tautan text-sm text-center">Proses kenaikan kelas</a>
    </form>
</div>
@endsection
