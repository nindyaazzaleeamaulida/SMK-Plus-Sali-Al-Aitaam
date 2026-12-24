@extends('layouts.app')
@php $baru = ! $akun->exists; $siswa = $akun->peran === 'siswa'; @endphp
@section('judul', $baru ? 'Tambah Akun' : 'Ubah Akun')
@section('remah', 'Pengguna / Manajemen Akun / '.($baru ? 'Tambah' : 'Ubah'))
@section('isi')
<div class="grid lg:grid-cols-[1.5fr_1fr] gap-5 items-start">
    <form method="POST" action="{{ $baru ? route('admin.akun.store') : route('admin.akun.update', $akun) }}" class="kartu flex flex-col gap-4">
        @csrf
        @unless ($baru) @method('PUT') @endunless
        <div class="flex items-center justify-between gap-3">
            <div>
                <h2 class="kartu-judul">Data akun</h2>
                <p class="text-xs text-teks-2">{{ $baru ? 'Akun baru otomatis berstatus aktif.' : 'Peran akun tidak bisa diubah.' }}</p>
            </div>
            @if ($baru)
                <div class="inline-flex rounded-lg border border-garis bg-gray-50 p-1" role="group" aria-label="Peran">
                    @foreach (['siswa' => 'Siswa', 'guru' => 'Guru'] as $k => $l)
                        <a href="{{ route('admin.akun.create', ['peran' => $k]) }}" @class(['px-3 py-1.5 rounded-md text-[13px] font-semibold', 'bg-white shadow-sm text-primer' => $akun->peran === $k, 'text-teks-2' => $akun->peran !== $k])>{{ $l }}</a>
                    @endforeach
                </div>
                <input type="hidden" name="peran" value="{{ $akun->peran }}">
            @endif
        </div>
        <div>
            <label for="nama" class="label">Nama lengkap</label>
            <input id="nama" name="nama" value="{{ old('nama', $akun->nama) }}" @class(['input', 'border-red-400' => $errors->has('nama')]) required>
            @error('nama')<p class="galat">{{ $message }}</p>@enderror
        </div>
        <div class="grid sm:grid-cols-2 gap-4">
            <div>
                <label for="identitas_login" class="label">{{ $siswa ? 'NISN' : 'NIP / kode guru' }}</label>
                <input id="identitas_login" name="identitas_login" value="{{ old('identitas_login', $akun->identitas_login) }}" @class(['input font-mono', 'border-red-400' => $errors->has('identitas_login')]) required>
                <p class="petunjuk">Dipakai sebagai identitas login</p>
                @error('identitas_login')<p class="galat">{{ $message }}</p>@enderror
            </div>
            @if ($siswa)
                <div>
                    <label for="kelas_id" class="label">Kelas (tahun ajaran aktif)</label>
                    <select id="kelas_id" name="kelas_id" class="input">
                        <option value="">Belum ditempatkan</option>
                        @foreach ($kelas as $k)
                            <option value="{{ $k->id }}" @selected(old('kelas_id', $kelasId) == $k->id)>{{ $k->nama }}</option>
                        @endforeach
                    </select>
                    <p class="petunjuk">Boleh dikosongkan, lalu diatur di menu Penempatan Siswa</p>
                    @error('kelas_id')<p class="galat">{{ $message }}</p>@enderror
                </div>
            @endif
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('admin.akun.index', ['peran' => $akun->peran]) }}" class="btn-hantu">Batal</a>
            <button type="submit" class="btn-primer">{{ $baru ? 'Simpan akun' : 'Simpan perubahan' }}</button>
        </div>
    </form>
    <aside class="kartu text-sm">
        <h2 class="kartu-judul mb-2">{{ $baru ? 'Yang terjadi setelah disimpan' : 'Catatan' }}</h2>
        <ol class="list-decimal pl-5 space-y-1.5 text-teks-2">
            @if ($baru)
                <li>Sistem membuat kata sandi awal acak dan menyimpannya dalam bentuk hash.</li>
                <li>Admin mencetak kartu akun lalu membagikannya kepada pengguna.</li>
                <li>Pengguna wajib mengganti kata sandi awal saat login pertama.</li>
                <li>Pengguna dapat mendaftarkan email pemulihan di halaman Profil.</li>
            @else
                <li>Untuk kata sandi baru, pakai tombol Reset sandi di daftar akun.</li>
                <li>Akun nonaktif tidak bisa login, tetapi data belajarnya tetap tersimpan.</li>
            @endif
        </ol>
    </aside>
</div>
@endsection
