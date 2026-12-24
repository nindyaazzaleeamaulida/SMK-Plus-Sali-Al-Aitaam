@extends('layouts.app')
@section('judul', 'Wali Kelas')
@section('remah', 'Akademik / Wali Kelas')
@section('isi')
    <p class="text-sm text-teks-2">Tahun Ajaran {{ $ta->nama }}. Wali kelas mendapat menu pemantauan nilai dan tugas kelasnya.</p>
    <div class="tabel-bungkus">
        <table class="tabel">
            <thead><tr><th>Kelas</th><th>Wali kelas saat ini</th><th>Tetapkan wali kelas</th></tr></thead>
            <tbody>
            @foreach ($kelas as $k)
                @php $wali = $k->waliKelas->first(); @endphp
                <tr>
                    <td class="font-semibold">{{ $k->nama }}</td>
                    <td>{!! $wali ? e($wali->guru->nama) : '<span class="text-amber-700 font-semibold">Belum ditetapkan</span>' !!}</td>
                    <td>
                        <form method="POST" action="{{ route('admin.wali-kelas.store') }}" class="flex gap-2">
                            @csrf
                            <input type="hidden" name="kelas_id" value="{{ $k->id }}">
                            <select name="guru_id" class="input h-9" aria-label="Wali kelas {{ $k->nama }}">
                                @foreach ($guru as $g)<option value="{{ $g->id }}" @selected($wali?->guru_id === $g->id)>{{ $g->nama }}</option>@endforeach
                            </select>
                            <button class="btn-garis btn-sm h-9!">Simpan</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @error('guru_id')<x-pesan jenis="bahaya">{{ $message }}</x-pesan>@enderror
@endsection
