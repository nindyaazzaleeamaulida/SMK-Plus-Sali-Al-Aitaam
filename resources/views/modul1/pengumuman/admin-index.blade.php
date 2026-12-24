@extends('layouts.app')
@section('judul', 'Pengumuman')
@section('remah', 'Informasi / Pengumuman')
@section('isi')
    <div class="flex flex-wrap items-center gap-3">
        <div class="inline-flex rounded-lg border border-garis bg-white p-1" role="group" aria-label="Saring status">
            @foreach (['' => 'Semua', 'dipublikasikan' => 'Dipublikasikan', 'draft' => 'Draft'] as $k => $l)
                <a href="{{ route('admin.pengumuman.index', array_filter(['status' => $k])) }}" @class(['px-3 py-1.5 rounded-md text-[13px] font-semibold', 'bg-latar text-primer' => request('status', '') === $k, 'text-teks-2 hover:text-teks' => request('status', '') !== $k])>{{ $l }}</a>
            @endforeach
        </div>
        <span class="flex-1"></span>
        <a href="{{ route('admin.pengumuman.create') }}" class="btn-primer"><x-ikon nama="tambah" kelas="size-4" /> Buat pengumuman</a>
    </div>
    <div class="flex flex-col gap-3">
        @forelse ($pengumuman as $p)
            <article class="kartu flex flex-wrap items-center gap-4 hover:border-primer transition-colors">
                <div class="flex-1 min-w-64">
                    <div class="flex items-center gap-2">
                        <h2 class="font-bold">{{ $p->judul }}</h2>
                        <span class="{{ $p->status === 'dipublikasikan' ? 'lencana-ok' : 'lencana-peringatan' }}">{{ $p->status === 'dipublikasikan' ? 'Dipublikasikan' : 'Draft' }}</span>
                    </div>
                    <p class="text-sm text-teks-2 mt-1 line-clamp-2">{{ $p->isi }}</p>
                    <p class="text-xs text-teks-2 mt-2">
                        @if ($p->status === 'dipublikasikan')
                            Terbit {{ $p->dipublikasikan_pada->translatedFormat('j M Y, H.i') }}{{ $p->diperbarui_pada ? ', diperbarui '.$p->diperbarui_pada->translatedFormat('j M Y') : '' }}
                            · Dibaca {{ $p->status_baca_count }} dari {{ $penerima }} pengguna
                        @else
                            Disimpan {{ $p->updated_at->translatedFormat('j M Y, H.i') }}
                        @endif
                    </p>
                </div>
                <div class="flex gap-1.5">
                    @if ($p->status === 'draft')
                        <form method="POST" action="{{ route('admin.pengumuman.publikasikan', $p) }}" data-konfirmasi="Terbitkan pengumuman ini untuk semua guru dan siswa?">
                            @csrf @method('PATCH')
                            <button class="btn-garis btn-sm">Terbitkan</button>
                        </form>
                    @endif
                    <a href="{{ route('admin.pengumuman.edit', $p) }}" class="btn-hantu btn-sm">Ubah</a>
                    <form method="POST" action="{{ route('admin.pengumuman.destroy', $p) }}" data-konfirmasi="Hapus pengumuman ini? Tindakan ini tidak bisa dibatalkan.">
                        @csrf @method('DELETE')
                        <button class="btn-bahaya btn-sm">Hapus</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="kartu text-sm text-teks-2">Belum ada pengumuman.</div>
        @endforelse
    </div>
    {{ $pengumuman->links() }}
@endsection
