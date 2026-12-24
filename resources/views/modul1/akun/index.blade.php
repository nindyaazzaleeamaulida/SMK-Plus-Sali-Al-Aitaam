@extends('layouts.app')
@section('judul', 'Manajemen Akun')
@section('remah', 'Pengguna / Manajemen Akun')
@section('isi')
    @if (session()->has('kartu_terakhir'))
        <x-pesan jenis="info">
            <div class="flex flex-wrap items-center gap-3">
                <span class="flex-1 min-w-60"><b>Kartu akun siap dicetak.</b> Kata sandi awal hanya bisa dicetak sekali dan berlaku 1 jam di sesi ini.</span>
                <a href="{{ route('admin.akun.kartu.terakhir') }}" target="_blank" class="btn-primer btn-sm"><x-ikon nama="cetak" kelas="size-4" /> Cetak kartu</a>
            </div>
        </x-pesan>
    @endif

    <div class="flex gap-1 border-b border-garis" role="tablist">
        @foreach (['siswa' => 'Siswa', 'guru' => 'Guru'] as $k => $label)
            <a href="{{ route('admin.akun.index', ['peran' => $k]) }}" role="tab" aria-selected="{{ $peran === $k ? 'true' : 'false' }}"
               @class(['px-4 py-2.5 text-sm font-semibold border-b-2 -mb-px transition-colors', 'border-primer text-primer' => $peran === $k, 'border-transparent text-teks-2 hover:text-teks' => $peran !== $k])>
                {{ $label }} ({{ $jumlah[$k] }})
            </a>
        @endforeach
    </div>

    <form method="GET" class="flex flex-wrap gap-3 items-center">
        <input type="hidden" name="peran" value="{{ $peran }}">
        <div class="relative w-full sm:w-64">
            <x-ikon nama="cari" kelas="size-4 absolute left-3 top-3 text-teks-2" />
            <input name="cari" value="{{ request('cari') }}" placeholder="Cari nama atau {{ $peran === 'siswa' ? 'NISN' : 'NIP' }}" class="input pl-9" aria-label="Cari akun">
        </div>
        <select name="status" class="input w-auto" aria-label="Status" onchange="this.form.submit()">
            <option value="">Semua status</option>
            <option value="aktif" @selected(request('status') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(request('status') === 'nonaktif')>Nonaktif</option>
        </select>
        @if ($peran === 'siswa')
            <select name="kelas" class="input w-auto" aria-label="Kelas" onchange="this.form.submit()">
                <option value="">Semua kelas</option>
                @foreach ($kelas as $k)
                    <option value="{{ $k->id }}" @selected(request('kelas') == $k->id)>{{ $k->nama }}</option>
                @endforeach
            </select>
        @endif
        <span class="flex-1"></span>
        <a href="{{ route('admin.akun.kartu.create') }}" class="btn-hantu"><x-ikon nama="cetak" kelas="size-4" /> Cetak kartu akun</a>
        <a href="{{ route('admin.akun.impor.create') }}" class="btn-garis"><x-ikon nama="unggah" kelas="size-4" /> Impor Excel/CSV</a>
        <a href="{{ route('admin.akun.create', ['peran' => $peran]) }}" class="btn-primer"><x-ikon nama="tambah" kelas="size-4" /> Tambah akun</a>
    </form>

    <div class="tabel-bungkus">
        <table class="tabel">
            <thead>
            <tr>
                <th>Nama</th>
                <th>{{ $peran === 'siswa' ? 'NISN' : 'NIP / Kode' }}</th>
                <th>Email pemulihan</th>
                <th>Status</th>
                <th class="text-right!">Aksi</th>
            </tr>
            </thead>
            <tbody>
            @forelse ($akun as $a)
                <tr>
                    <td>
                        <p class="font-semibold">{{ $a->nama }}</p>
                        <p class="text-xs text-teks-2">
                            {{ $peran === 'siswa' ? ($a->penempatan->first()?->kelas?->nama ?? 'Belum ditempatkan') : 'Guru' }}
                            @if ($a->wajib_ganti_sandi) · <span class="text-amber-700">belum ganti sandi awal</span>@endif
                        </p>
                    </td>
                    <td class="font-mono">{{ $a->identitas_login }}</td>
                    <td>
                        @if ($a->emailTerverifikasi())
                            <span class="text-green-800 font-semibold text-[13px]">Terverifikasi</span>
                        @else
                            <span class="text-amber-700 font-semibold text-[13px]">Belum didaftarkan</span>
                        @endif
                    </td>
                    <td><span class="{{ $a->isAktif() ? 'lencana-ok' : 'lencana-netral' }}">{{ $a->isAktif() ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td>
                        <div class="flex justify-end gap-1.5">
                            <a href="{{ route('admin.akun.edit', $a) }}" class="btn-hantu btn-sm">Ubah</a>
                            <form method="POST" action="{{ route('admin.akun.reset', $a) }}" data-konfirmasi="Reset kata sandi {{ $a->nama }}? Kata sandi sementara baru akan dibuat.">
                                @csrf
                                <button class="btn-hantu btn-sm">Reset sandi</button>
                            </form>
                            <form method="POST" action="{{ route('admin.akun.status', $a) }}" data-konfirmasi="{{ $a->isAktif() ? 'Nonaktifkan' : 'Aktifkan' }} akun {{ $a->nama }}?">
                                @csrf @method('PATCH')
                                <button class="{{ $a->isAktif() ? 'btn-bahaya' : 'btn-garis' }} btn-sm">{{ $a->isAktif() ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-teks-2 py-10!">Tidak ada akun yang cocok.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $akun->links() }}
@endsection
