@extends('layouts.app')
@php
    $baru = ! $konfigurasi->exists;
    $jenis = old('jenis_aktivitas', $konfigurasi->jenis_aktivitas);
    $rentang = old('rentang', $aturan->count() && $jenis === 'kuis'
        ? $aturan->sortByDesc('skor_min')->map(fn ($a) => ['skor_min' => (float) $a->skor_min, 'skor_maks' => (float) $a->skor_maks, 'poin' => $a->poin])->values()->all()
        : [['skor_min' => 90, 'skor_maks' => 100, 'poin' => 30], ['skor_min' => 75, 'skor_maks' => 89.99, 'poin' => 20], ['skor_min' => 0, 'skor_maks' => 74.99, 'poin' => 10]]);
@endphp
@section('judul', $baru ? 'Konfigurasi Poin Baru' : 'Ubah Konfigurasi Poin')
@section('remah', 'Gamifikasi / Konfigurasi Poin / '.($baru ? 'Baru' : 'Ubah'))
@section('isi')
<div class="grid lg:grid-cols-[1.6fr_1fr] gap-5 items-start">
    <form method="POST" action="{{ $baru ? route('admin.gamifikasi.store') : route('admin.gamifikasi.update', $konfigurasi) }}" class="kartu flex flex-col gap-4">
        @csrf
        @unless ($baru) @method('PUT') @endunless
        <div>
            <label for="nama" class="label">Nama konfigurasi</label>
            <input id="nama" name="nama" value="{{ old('nama', $konfigurasi->nama) }}" placeholder="Poin materi semester ganjil" class="input" required>
            @error('nama')<p class="galat">{{ $message }}</p>@enderror
        </div>
        <div>
            <span class="label">Jenis aktivitas</span>
            <div class="grid grid-cols-3 gap-2">
                @foreach (\App\Services\GamifikasiService::JENIS as $k => $l)
                    <label class="flex items-center gap-2 rounded-lg border border-garis px-3 py-2.5 text-sm cursor-pointer has-checked:border-primer has-checked:bg-latar has-checked:font-semibold">
                        <input type="radio" name="jenis_aktivitas" value="{{ $k }}" @checked($jenis === $k) @disabled(! $baru) class="accent-primer" onchange="document.getElementById('poin-tunggal').hidden = this.value === 'kuis'; document.getElementById('poin-kuis').hidden = this.value !== 'kuis'"> {{ $l }}
                    </label>
                @endforeach
            </div>
            @unless ($baru)<input type="hidden" name="jenis_aktivitas" value="{{ $jenis }}">@endunless
        </div>
        <div class="grid grid-cols-2 gap-3">
            <div>
                <label for="tanggal_mulai" class="label">Berlaku mulai</label>
                <input id="tanggal_mulai" name="tanggal_mulai" type="date" value="{{ old('tanggal_mulai', $konfigurasi->tanggal_mulai?->toDateString()) }}" class="input" required>
            </div>
            <div>
                <label for="tanggal_akhir" class="label">Sampai</label>
                <input id="tanggal_akhir" name="tanggal_akhir" type="date" value="{{ old('tanggal_akhir', $konfigurasi->tanggal_akhir?->toDateString()) }}" class="input" required>
                @error('tanggal_akhir')<p class="galat">{{ $message }}</p>@enderror
            </div>
        </div>
        <div id="poin-tunggal" @if ($jenis === 'kuis') hidden @endif>
            <label for="poin" class="label">Poin setiap aktivitas</label>
            <input id="poin" name="poin" type="number" min="1" value="{{ old('poin', $jenis !== 'kuis' ? ($aturan->first()?->poin ?? 10) : 10) }}" class="input max-w-40">
            @error('poin')<p class="galat">{{ $message }}</p>@enderror
        </div>
        <fieldset id="poin-kuis" class="flex flex-col gap-2" @if ($jenis !== 'kuis') hidden @endif>
            <legend class="label">Poin berdasarkan rentang skor kuis</legend>
            @foreach ($rentang as $i => $r)
                <div class="grid grid-cols-[1fr_1fr_1fr] gap-2 items-center">
                    <input name="rentang[{{ $i }}][skor_min]" type="number" step="0.01" value="{{ $r['skor_min'] }}" class="input" aria-label="Skor minimal baris {{ $i + 1 }}">
                    <input name="rentang[{{ $i }}][skor_maks]" type="number" step="0.01" value="{{ $r['skor_maks'] }}" class="input" aria-label="Skor maksimal baris {{ $i + 1 }}">
                    <input name="rentang[{{ $i }}][poin]" type="number" value="{{ $r['poin'] }}" class="input" aria-label="Poin baris {{ $i + 1 }}">
                </div>
            @endforeach
            <p class="petunjuk">Kolom: skor minimal, skor maksimal, poin. Kosongkan satu baris penuh bila tidak dipakai.</p>
            @error('rentang')<p class="galat">{{ $message }}</p>@enderror
            @foreach ($errors->get('rentang.*') as $pesan)<p class="galat">{{ $pesan[0] }}</p>@endforeach
        </fieldset>
        <div class="flex justify-end gap-2">
            <a href="{{ route('admin.gamifikasi.index') }}" class="btn-hantu">Batal</a>
            <button class="btn-primer">Simpan</button>
        </div>
    </form>
    <aside class="kartu text-sm text-teks-2 flex flex-col gap-2">
        <h2 class="kartu-judul text-teks">Cara poin diberikan</h2>
        <p><b class="text-teks">Materi:</b> saat siswa menandai materi selesai.</p>
        <p><b class="text-teks">Tugas:</b> saat siswa mengumpulkan tugas pada atau sebelum tenggat.</p>
        <p><b class="text-teks">Kuis:</b> setelah kuis selesai, sesuai rentang skor.</p>
        <p>Setiap aktivitas hanya memberi poin satu kali. Konfigurasi baru tersimpan sebagai draft sampai diaktifkan.</p>
    </aside>
</div>
@endsection
