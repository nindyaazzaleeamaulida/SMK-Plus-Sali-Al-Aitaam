@extends('layouts.app')
@section('judul', 'Penempatan Siswa')
@section('remah', 'Akademik / Penempatan Siswa')
@section('isi')
    <div class="flex flex-wrap items-center gap-3">
        <p class="text-sm text-teks-2 flex-1">Tahun Ajaran {{ $ta->nama }}. {{ $belum->count() }} siswa aktif belum ditempatkan.</p>
        <a href="{{ route('admin.penempatan.kenaikan') }}" class="btn-garis">Kenaikan kelas</a>
    </div>
    <div class="grid lg:grid-cols-[240px_1fr_1fr] gap-5 items-start">
        <nav class="kartu p-2! flex flex-col" aria-label="Daftar kelas">
            @foreach ($kelas as $k)
                <a href="{{ route('admin.penempatan.index', ['kelas' => $k->id]) }}" @class(['flex justify-between rounded-lg px-3 py-2 text-sm', 'bg-latar text-primer font-semibold' => $kelasDipilih?->id === $k->id, 'hover:bg-gray-50' => $kelasDipilih?->id !== $k->id])>
                    <span>{{ $k->nama }}</span><span class="text-teks-2">{{ $k->penempatan_siswa_count }}</span>
                </a>
            @endforeach
        </nav>
        <section class="kartu">
            <h2 class="kartu-judul mb-3">Anggota {{ $kelasDipilih?->nama }} ({{ $anggota->count() }})</h2>
            <ul class="divide-y divide-garis text-sm">
                @forelse ($anggota as $s)
                    <li class="py-2 flex justify-between"><span>{{ $s->nama }}</span><span class="font-mono text-teks-2">{{ $s->identitas_login }}</span></li>
                @empty
                    <li class="py-2 text-teks-2">Belum ada siswa.</li>
                @endforelse
            </ul>
        </section>
        <form method="POST" action="{{ route('admin.penempatan.store') }}" class="kartu flex flex-col gap-3">
            @csrf
            <input type="hidden" name="kelas_id" value="{{ $kelasDipilih?->id }}">
            <h2 class="kartu-judul">Tempatkan ke {{ $kelasDipilih?->nama }}</h2>
            @error('siswa')<p class="galat">{{ $message }}</p>@enderror
            <div class="max-h-96 overflow-y-auto divide-y divide-garis">
                @forelse ($belum as $s)
                    <label class="flex items-center gap-2 py-2 text-sm cursor-pointer">
                        <input type="checkbox" name="siswa[]" value="{{ $s->id }}" class="size-4 accent-primer"> {{ $s->nama }}
                        <span class="ml-auto font-mono text-xs text-teks-2">{{ $s->identitas_login }}</span>
                    </label>
                @empty
                    <p class="text-sm text-teks-2 py-2">Semua siswa aktif sudah ditempatkan.</p>
                @endforelse
            </div>
            @if ($belum->isNotEmpty())<button class="btn-primer">Tempatkan siswa terpilih</button>@endif
        </form>
    </div>
@endsection
