@extends('layouts.app')
@section('judul', 'Impor Akun')
@section('remah', 'Pengguna / Manajemen Akun / Impor')
@section('isi')
<div class="grid lg:grid-cols-[1.5fr_1fr] gap-5 items-start">
    <form method="POST" action="{{ route('admin.akun.impor.store') }}" enctype="multipart/form-data" class="kartu flex flex-col gap-4">
        @csrf
        <h2 class="kartu-judul">Unggah berkas</h2>
        @if (! empty($galat))
            <x-pesan jenis="bahaya">
                <b>{{ count($galat) }} baris bermasalah. Tidak ada akun yang disimpan.</b> Perbaiki berkas lalu unggah ulang.
                <ul class="mt-2 list-disc pl-5 space-y-0.5">
                    @foreach ($galat as $g)<li>Baris {{ $g['baris'] }}: {{ $g['pesan'] }}</li>@endforeach
                </ul>
            </x-pesan>
        @elseif (! empty($kosong))
            <x-pesan jenis="peringatan">Berkas tidak berisi data akun.</x-pesan>
        @endif
        <label class="flex flex-col items-center justify-center gap-2 border-2 border-dashed border-garis rounded-xl py-10 px-4 text-center cursor-pointer hover:border-primer hover:bg-latar transition">
            <x-ikon nama="unggah" kelas="size-7 text-primer" />
            <span class="font-semibold">Pilih berkas Excel atau CSV</span>
            <span class="text-xs text-teks-2">Format .xlsx, .xls, atau .csv, maksimal 2 MB</span>
            <input type="file" name="berkas" accept=".xlsx,.xls,.csv" class="text-sm mt-2" required>
        </label>
        @error('berkas')<p class="galat">{{ $message }}</p>@enderror
        <div class="flex justify-end gap-2">
            <a href="{{ route('admin.akun.index') }}" class="btn-hantu">Batal</a>
            <button type="submit" class="btn-primer">Impor akun</button>
        </div>
    </form>
    <aside class="kartu text-sm flex flex-col gap-3">
        <h2 class="kartu-judul">Format kolom</h2>
        <div class="tabel-bungkus">
            <table class="tabel min-w-0!">
                <thead><tr><th>Kolom</th><th>Isi</th></tr></thead>
                <tbody>
                <tr><td class="font-mono">peran</td><td>siswa atau guru</td></tr>
                <tr><td class="font-mono">nama</td><td>Nama lengkap</td></tr>
                <tr><td class="font-mono">identitas_login</td><td>NISN atau NIP/kode guru</td></tr>
                <tr><td class="font-mono">kelas</td><td>Nama kelas, khusus siswa (boleh kosong)</td></tr>
                </tbody>
            </table>
        </div>
        <a href="{{ route('admin.akun.impor.templat') }}" class="btn-garis"><x-ikon nama="unduh" kelas="size-4" /> Unduh templat CSV</a>
    </aside>
</div>
@endsection
