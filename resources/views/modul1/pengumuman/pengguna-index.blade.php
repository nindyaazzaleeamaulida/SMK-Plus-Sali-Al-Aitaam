@extends('layouts.app')
@section('judul', 'Pengumuman')
@section('remah', 'Pengumuman')
@section('isi')
    <div class="flex flex-col gap-3 max-w-3xl">
        @forelse ($pengumuman as $p)
            <a href="{{ route('pengumuman.show', $p) }}" @class(['kartu flex gap-3 hover:border-primer transition-colors', 'border-l-4 border-l-primer' => ! $p->sudah_dibaca])>
                <span @class(['size-2 rounded-full mt-2 shrink-0', 'bg-primer' => ! $p->sudah_dibaca, 'bg-transparent' => $p->sudah_dibaca])></span>
                <div class="min-w-0">
                    <h2 @class(['text-[15px]', 'font-bold' => ! $p->sudah_dibaca, 'font-semibold' => $p->sudah_dibaca])>{{ $p->judul }}</h2>
                    <p class="text-sm text-teks-2 mt-1 line-clamp-2">{{ $p->isi }}</p>
                    <p class="text-xs text-teks-2 mt-2">{{ $p->diperbarui_pada ? 'Diperbarui '.$p->diperbarui_pada->translatedFormat('j M Y') : $p->dipublikasikan_pada->translatedFormat('j M Y') }}</p>
                </div>
            </a>
        @empty
            <div class="kartu text-sm text-teks-2">Belum ada pengumuman.</div>
        @endforelse
        {{ $pengumuman->links() }}
    </div>
@endsection
