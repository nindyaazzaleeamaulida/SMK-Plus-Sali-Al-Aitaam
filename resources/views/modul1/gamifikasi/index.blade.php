@extends('layouts.app')
@section('judul', 'Konfigurasi Poin')
@section('remah', 'Gamifikasi / Konfigurasi Poin')
@php $labelJenis = \App\Services\GamifikasiService::JENIS; $gaya = ['aktif' => 'lencana-ok', 'draft' => 'lencana-peringatan', 'nonaktif' => 'lencana-netral', 'expired' => 'lencana-bahaya']; @endphp
@section('isi')
    <div class="flex flex-wrap items-center gap-3">
        <p class="text-sm text-teks-2 flex-1">Poin hanya diberikan oleh konfigurasi berstatus aktif dan masih dalam periodenya. Satu jenis aktivitas hanya punya satu konfigurasi aktif per periode.</p>
        <a href="{{ route('admin.gamifikasi.create') }}" class="btn-primer"><x-ikon nama="tambah" kelas="size-4" /> Konfigurasi baru</a>
    </div>
    <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-4">
        @forelse ($konfigurasi as $k)
            <article class="kartu flex flex-col gap-3 hover:border-primer transition-colors">
                <div class="flex items-start gap-2">
                    <div class="flex-1">
                        <p class="text-xs font-semibold text-primer uppercase tracking-wide">{{ $labelJenis[$k->jenis_aktivitas] }}</p>
                        <h2 class="font-bold">{{ $k->nama }}</h2>
                    </div>
                    <span class="{{ $gaya[$k->status] }}">{{ ucfirst($k->status) }}</span>
                </div>
                <p class="text-xs text-teks-2">{{ $k->tanggal_mulai->translatedFormat('j M Y') }} sampai {{ $k->tanggal_akhir->translatedFormat('j M Y') }}</p>
                <ul class="text-sm flex flex-col gap-1">
                    @foreach ($k->aturanPoin->sortByDesc('skor_min') as $a)
                        <li class="flex justify-between">
                            <span class="text-teks-2">{{ $k->jenis_aktivitas === 'kuis' ? 'Skor '.rtrim(rtrim($a->skor_min, '0'), '.').' sampai '.rtrim(rtrim($a->skor_maks, '0'), '.') : 'Setiap aktivitas' }}</span>
                            <b class="text-primer">+{{ $a->poin }} poin</b>
                        </li>
                    @endforeach
                </ul>
                <p class="text-xs text-teks-2">Sudah memberi poin {{ $k->riwayat_poin_count }} kali</p>
                <div class="flex gap-1.5 mt-auto pt-1">
                    @if ($k->status !== 'expired')
                        <a href="{{ route('admin.gamifikasi.edit', $k) }}" class="btn-hantu btn-sm">Ubah</a>
                    @endif
                    @if (in_array($k->status, ['draft', 'nonaktif']))
                        <form method="POST" action="{{ route('admin.gamifikasi.status', $k) }}">@csrf @method('PATCH')
                            <button name="status" value="aktif" class="btn-garis btn-sm">Aktifkan</button>
                        </form>
                    @elseif ($k->status === 'aktif')
                        <form method="POST" action="{{ route('admin.gamifikasi.status', $k) }}" data-konfirmasi="Nonaktifkan konfigurasi ini? Siswa tidak mendapat poin untuk aktivitas ini sampai ada konfigurasi aktif lain.">@csrf @method('PATCH')
                            <button name="status" value="nonaktif" class="btn-bahaya btn-sm">Nonaktifkan</button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <div class="kartu text-sm text-teks-2">Belum ada konfigurasi poin.</div>
        @endforelse
    </div>
@endsection
