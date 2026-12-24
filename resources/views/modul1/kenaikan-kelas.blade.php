@extends('layouts.app')
@section('judul', 'Kenaikan Kelas')
@section('remah', 'Akademik / Penempatan Siswa / Kenaikan Kelas')
@section('isi')
    @if (! $asal || $tujuanPilihan->isEmpty())
        <x-pesan jenis="peringatan">Tambahkan dulu tahun ajaran berikutnya di menu Tahun Ajaran. Kenaikan kelas memindahkan siswa dari tahun ajaran aktif ke tahun ajaran berikutnya.</x-pesan>
    @else
        <form method="POST" action="{{ route('admin.penempatan.kenaikan.proses') }}" class="kartu flex flex-col gap-4 max-w-3xl" data-konfirmasi="Proses kenaikan kelas sekarang?">
            @csrf
            <div class="grid sm:grid-cols-2 gap-4">
                <div><p class="label">Dari</p><p class="input bg-gray-50 flex items-center">{{ $asal->nama }} (aktif)</p></div>
                <div>
                    <label for="tahun_ajaran_tujuan" class="label">Ke tahun ajaran</label>
                    <select id="tahun_ajaran_tujuan" name="tahun_ajaran_tujuan" class="input">
                        @foreach ($tujuanPilihan as $t)<option value="{{ $t->id }}">{{ $t->nama }}</option>@endforeach
                    </select>
                </div>
            </div>
            <div class="tabel-bungkus">
                <table class="tabel min-w-[480px]!">
                    <thead><tr><th>Kelas asal</th><th>Kelas tujuan</th></tr></thead>
                    <tbody>
                    @foreach ($kelas as $k)
                        @php
                            $naik = ['X' => 'XI', 'XI' => 'XII'][$k->tingkat] ?? null;
                            $saran = $naik ? $kelas->first(fn ($t) => $t->tingkat === $naik && $t->jurusan_id === $k->jurusan_id && str_ends_with($t->nama, (string) str($k->nama)->afterLast(' '))) : null;
                        @endphp
                        <tr>
                            <td class="font-semibold">{{ $k->nama }}</td>
                            <td>
                                <select name="peta[{{ $k->id }}]" class="input h-9" aria-label="Tujuan {{ $k->nama }}">
                                    <option value="">{{ $k->tingkat === 'XII' ? 'Lulus (tidak ditempatkan)' : 'Tidak diproses' }}</option>
                                    @foreach ($kelas as $t)<option value="{{ $t->id }}" @selected($saran?->id === $t->id)>{{ $t->nama }}</option>@endforeach
                                </select>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="flex justify-end"><button class="btn-primer">Proses kenaikan kelas</button></div>
        </form>
    @endif
@endsection
