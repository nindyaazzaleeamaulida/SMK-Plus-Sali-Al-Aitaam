@extends('layouts.app')
@section('judul', 'Jurusan, Kelas, dan Mata Pelajaran')
@section('remah', 'Akademik / Data Master')
@php
    $label = ['jurusan' => 'Jurusan', 'kelas' => 'Kelas', 'mapel' => 'Mata Pelajaran'];
    $daftar = ['jurusan' => $jurusan, 'kelas' => $kelas, 'mapel' => $mapel][$tab];
    $aksi = $ubah ? route('admin.master.update', [$tab, $ubah->id]) : route('admin.master.store', $tab);
@endphp
@section('isi')
    <div class="flex gap-1 border-b border-garis" role="tablist">
        @foreach ($label as $k => $l)
            <a href="{{ route('admin.master.index', ['tab' => $k]) }}" role="tab" aria-selected="{{ $tab === $k ? 'true' : 'false' }}"
               @class(['px-4 py-2.5 text-sm font-semibold border-b-2 -mb-px transition-colors', 'border-primer text-primer' => $tab === $k, 'border-transparent text-teks-2 hover:text-teks' => $tab !== $k])>{{ $l }}</a>
        @endforeach
    </div>
    <div class="grid lg:grid-cols-[1.6fr_1fr] gap-5 items-start">
        <div class="tabel-bungkus">
            <table class="tabel min-w-[520px]!">
                <thead><tr>
                    @if ($tab === 'kelas')<th>Kelas</th><th>Jurusan</th><th>Tingkat</th>@else<th>Kode</th><th>Nama</th>@endif
                    @if ($tab === 'jurusan')<th>Kelas</th>@endif
                    <th>Status</th><th class="text-right!">Aksi</th>
                </tr></thead>
                <tbody>
                @foreach ($daftar as $d)
                    <tr>
                        @if ($tab === 'kelas')
                            <td class="font-semibold">{{ $d->nama }}</td><td>{{ $d->jurusan->kode }}</td><td>{{ $d->tingkat }}</td>
                        @else
                            <td class="font-mono font-semibold">{{ $d->kode }}</td><td>{{ $d->nama }}</td>
                        @endif
                        @if ($tab === 'jurusan')<td>{{ $d->kelas_count }}</td>@endif
                        <td><span class="{{ $d->status === 'aktif' ? 'lencana-ok' : 'lencana-netral' }}">{{ ucfirst($d->status) }}</span></td>
                        <td><div class="flex justify-end gap-1.5">
                            <a href="{{ route('admin.master.index', ['tab' => $tab, 'ubah' => $d->id]) }}" class="btn-hantu btn-sm">Ubah</a>
                            <form method="POST" action="{{ route('admin.master.status', [$tab, $d->id]) }}">
                                @csrf @method('PATCH')
                                <button class="{{ $d->status === 'aktif' ? 'btn-bahaya' : 'btn-garis' }} btn-sm">{{ $d->status === 'aktif' ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                            </form>
                        </div></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <form method="POST" action="{{ $aksi }}" class="kartu flex flex-col gap-4">
            @csrf
            @if ($ubah) @method('PUT') @endif
            <h2 class="kartu-judul">{{ $ubah ? 'Ubah' : 'Tambah' }} {{ strtolower($label[$tab]) }}</h2>
            @if ($tab === 'kelas')
                <div>
                    <label for="jurusan_id" class="label">Jurusan</label>
                    <select id="jurusan_id" name="jurusan_id" class="input" required>
                        @foreach ($jurusan->where('status', 'aktif') as $j)
                            <option value="{{ $j->id }}" @selected(old('jurusan_id', $ubah?->jurusan_id) == $j->id)>{{ $j->kode }}, {{ $j->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-[110px_1fr] gap-3">
                    <div>
                        <label for="tingkat" class="label">Tingkat</label>
                        <select id="tingkat" name="tingkat" class="input">
                            @foreach (['X', 'XI', 'XII'] as $t)<option @selected(old('tingkat', $ubah?->tingkat) === $t)>{{ $t }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label for="nama" class="label">Nama kelas</label>
                        <input id="nama" name="nama" value="{{ old('nama', $ubah?->nama) }}" placeholder="XI TJKT 2" class="input" required>
                        @error('nama')<p class="galat">{{ $message }}</p>@enderror
                    </div>
                </div>
            @else
                <div>
                    <label for="kode" class="label">Kode</label>
                    <input id="kode" name="kode" value="{{ old('kode', $ubah?->kode) }}" class="input font-mono" required>
                    @error('kode')<p class="galat">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="nama" class="label">Nama</label>
                    <input id="nama" name="nama" value="{{ old('nama', $ubah?->nama) }}" class="input" required>
                    @error('nama')<p class="galat">{{ $message }}</p>@enderror
                </div>
            @endif
            <div class="flex justify-end gap-2">
                @if ($ubah)<a href="{{ route('admin.master.index', ['tab' => $tab]) }}" class="btn-hantu">Batal</a>@endif
                <button type="submit" class="btn-primer">Simpan</button>
            </div>
            <p class="petunjuk">Data yang sudah dipakai tidak dihapus, cukup dinonaktifkan supaya riwayat tetap utuh.</p>
        </form>
    </div>
@endsection
