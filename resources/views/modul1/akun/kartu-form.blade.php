@extends('layouts.app')
@section('judul', 'Cetak Kartu Akun')
@section('remah', 'Pengguna / Manajemen Akun / Kartu Akun')
@section('isi')
<div class="grid lg:grid-cols-[1.5fr_1fr] gap-5 items-start">
    <form method="POST" action="{{ route('admin.akun.kartu.cetak') }}" target="_blank" class="kartu flex flex-col gap-4"
          data-konfirmasi="Kata sandi sementara baru akan dibuat untuk semua akun yang dipilih, dan kata sandi lama tidak berlaku lagi. Lanjutkan?">
        @csrf
        <h2 class="kartu-judul">Pilih akun</h2>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="peran" class="label">Peran</label>
                <select id="peran" name="peran" class="input">
                    <option value="siswa">Siswa</option>
                    <option value="guru">Guru</option>
                </select>
            </div>
            <div>
                <label for="kelas_id" class="label">Kelas (khusus siswa)</label>
                <select id="kelas_id" name="kelas_id" class="input">
                    <option value="">Semua kelas</option>
                    @foreach ($kelas as $k)<option value="{{ $k->id }}">{{ $k->nama }}</option>@endforeach
                </select>
            </div>
        </div>
        <label class="flex items-center gap-2 text-sm cursor-pointer">
            <input type="checkbox" name="hanya_belum_ganti" value="1" checked class="size-4 accent-primer"> Hanya akun yang belum mengganti kata sandi awal
        </label>
        <div class="flex justify-end"><button type="submit" class="btn-primer"><x-ikon nama="cetak" kelas="size-4" /> Buat dan cetak kartu</button></div>
    </form>
    <aside class="flex flex-col gap-4">
        @if ($adaTerakhir)
            <x-pesan jenis="info">
                Ada kartu dari akun yang baru dibuat atau diimpor.
                <a href="{{ route('admin.akun.kartu.terakhir') }}" target="_blank" class="tautan">Cetak kartu tersebut</a>
                tanpa membuat kata sandi baru.
            </x-pesan>
        @endif
        <div class="kartu text-sm text-teks-2">
            Kata sandi disimpan dalam bentuk hash, jadi kata sandi lama tidak bisa ditampilkan lagi. Cetak kartu dari halaman ini akan membuat kata sandi sementara baru, dan pengguna wajib menggantinya saat login.
        </div>
    </aside>
</div>
@endsection
