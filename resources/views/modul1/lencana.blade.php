@extends('layouts.app')
@section('judul', 'Lencana')
@section('remah', 'Gamifikasi / Lencana')
@php
    $ikon = \App\Http\Controllers\Modul1\LencanaController::IKON;
    $kr = $ubah?->kriteria->first();
@endphp
@section('isi')
<div class="grid lg:grid-cols-[1.6fr_1fr] gap-5 items-start">
    <div class="grid sm:grid-cols-2 gap-4">
        @forelse ($lencana as $l)
            @php $k = $l->kriteria->first(); @endphp
            <article class="kartu flex flex-col gap-3 hover:border-primer transition-colors">
                <div class="flex items-center gap-3">
                    <span class="size-12 rounded-xl bg-latar text-hijau-tua grid place-items-center"><x-ikon :nama="$l->ikon" kelas="size-6" /></span>
                    <div class="flex-1">
                        <h2 class="font-bold">{{ $l->nama }}</h2>
                        <p class="text-xs text-teks-2">Diraih {{ $l->perolehan_count }} siswa</p>
                    </div>
                </div>
                @if ($l->deskripsi)<p class="text-sm text-teks-2">{{ $l->deskripsi }}</p>@endif
                @if ($k)
                    <p class="text-xs rounded-lg bg-gray-50 px-3 py-2">
                        {{ $k->jenis_kriteria === 'total_poin' ? 'Total poin' : 'Jumlah aktivitas' }} minimal <b>{{ $k->nilai_minimal }}</b> pada konfigurasi "{{ $k->konfigurasi->nama }}"
                    </p>
                @endif
                <a href="{{ route('admin.lencana.index', ['ubah' => $l->id]) }}" class="btn-hantu btn-sm self-start">Ubah</a>
            </article>
        @empty
            <div class="kartu text-sm text-teks-2 sm:col-span-2">Belum ada lencana.</div>
        @endforelse
    </div>
    <form method="POST" action="{{ $ubah ? route('admin.lencana.update', $ubah) : route('admin.lencana.store') }}" class="kartu flex flex-col gap-4">
        @csrf
        @if ($ubah) @method('PUT') @endif
        <h2 class="kartu-judul">{{ $ubah ? 'Ubah lencana' : 'Tambah lencana' }}</h2>
        <div>
            <label for="nama" class="label">Nama lencana</label>
            <input id="nama" name="nama" value="{{ old('nama', $ubah?->nama) }}" class="input" required>
            @error('nama')<p class="galat">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="deskripsi" class="label">Deskripsi</label>
            <input id="deskripsi" name="deskripsi" value="{{ old('deskripsi', $ubah?->deskripsi) }}" class="input">
        </div>
        <fieldset>
            <legend class="label">Ikon</legend>
            <div class="grid grid-cols-4 gap-2">
                @foreach ($ikon as $i)
                    <label class="rounded-lg border border-garis h-11 grid place-items-center cursor-pointer text-teks-2 hover:border-primer has-checked:border-primer has-checked:bg-latar has-checked:text-hijau-tua">
                        <input type="radio" name="ikon" value="{{ $i }}" class="sr-only" @checked(old('ikon', $ubah?->ikon ?? 'medali') === $i)>
                        <x-ikon :nama="$i" kelas="size-5" /><span class="sr-only">{{ $i }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>
        <div>
            <label for="konfigurasi_id" class="label">Berlaku untuk konfigurasi</label>
            <select id="konfigurasi_id" name="konfigurasi_id" class="input" required>
                @foreach ($konfigurasi as $k)<option value="{{ $k->id }}" @selected(old('konfigurasi_id', $kr?->konfigurasi_id) == $k->id)>{{ $k->nama }} ({{ $k->status }})</option>@endforeach
            </select>
            @error('konfigurasi_id')<p class="galat">{{ $message }}</p>@enderror
        </div>
        <div class="grid grid-cols-[1.4fr_1fr] gap-3">
            <div>
                <label for="jenis_kriteria" class="label">Kriteria</label>
                <select id="jenis_kriteria" name="jenis_kriteria" class="input">
                    @foreach (\App\Services\GamifikasiService::KRITERIA as $k => $l)<option value="{{ $k }}" @selected(old('jenis_kriteria', $kr?->jenis_kriteria) === $k)>{{ $l }}</option>@endforeach
                </select>
            </div>
            <div>
                <label for="nilai_minimal" class="label">Minimal</label>
                <input id="nilai_minimal" name="nilai_minimal" type="number" min="1" value="{{ old('nilai_minimal', $kr?->nilai_minimal ?? 5) }}" class="input" required>
            </div>
        </div>
        <div class="flex justify-end gap-2">
            @if ($ubah)<a href="{{ route('admin.lencana.index') }}" class="btn-hantu">Batal</a>@endif
            <button class="btn-primer">Simpan</button>
        </div>
    </form>
</div>
@endsection
