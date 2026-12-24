@extends('layouts.app')
@section('judul', 'Pengumuman')
@section('remah', 'Pengumuman / Detail')
@section('isi')
    <article class="kartu max-w-3xl flex flex-col gap-3">
        <h2 class="text-xl font-bold">{{ $pengumuman->judul }}</h2>
        <p class="text-xs text-teks-2">
            {{ $pengumuman->pembuat->nama }} · {{ $pengumuman->dipublikasikan_pada->translatedFormat('j F Y, H.i') }}
            @if ($pengumuman->diperbarui_pada) · diperbarui {{ $pengumuman->diperbarui_pada->translatedFormat('j F Y') }}@endif
        </p>
        <div class="text-[15px] leading-relaxed whitespace-pre-line">{{ $pengumuman->isi }}</div>
        <a href="{{ route('pengumuman.index') }}" class="tautan text-sm mt-2">Kembali ke daftar pengumuman</a>
    </article>
@endsection
