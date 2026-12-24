@extends('layouts.auth')
@section('judul', 'Lupa Kata Sandi')
@section('isi')
    <div class="flex gap-2 mb-6" aria-hidden="true">
        @foreach ([1, 2, 3] as $i)
            <span @class(['h-1 flex-1 rounded-full', 'bg-primer' => $i <= $langkah, 'bg-garis' => $i > $langkah])></span>
        @endforeach
    </div>

    @if (session('sukses'))
        <x-pesan jenis="ok" class="mb-4">{{ session('sukses') }}</x-pesan>
    @endif

    @if ($langkah === 1)
        <h1 class="text-2xl font-bold">Lupa kata sandi</h1>
        <p class="mt-1 text-sm text-teks-2">Kami kirim kode ke email pemulihan yang sudah Anda verifikasi.</p>
        <form method="POST" action="{{ route('sandi.lupa') }}" class="mt-7 flex flex-col gap-4">
            @csrf
            <div>
                <label for="identitas_login" class="label">NISN / NIP / Username</label>
                <input id="identitas_login" name="identitas_login" value="{{ old('identitas_login') }}" @class(['input', 'border-red-400' => $errors->has('identitas_login')]) required autofocus>
                @error('identitas_login')<p class="galat">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="btn-primer w-full">Kirim kode</button>
        </form>
    @elseif ($langkah === 2)
        <h1 class="text-2xl font-bold">Masukkan kode</h1>
        <p class="mt-1 text-sm text-teks-2">Kode 6 digit dikirim ke {{ $email }}. Berlaku 5 menit, maksimal 3 kali salah.</p>
        <form method="POST" action="{{ route('sandi.kode') }}" class="mt-7 flex flex-col gap-4">
            @csrf
            <div>
                <label for="kode" class="label">Kode verifikasi</label>
                <input id="kode" name="kode" inputmode="numeric" maxlength="6" autocomplete="one-time-code" @class(['input text-center text-xl font-bold tracking-[0.5em]', 'border-red-400' => $errors->has('kode')]) required autofocus>
                @error('kode')<p class="galat">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="btn-primer w-full">Verifikasi</button>
        </form>
        <p class="mt-4 text-center text-sm text-teks-2">Kode tidak masuk? <a href="{{ route('sandi.lupa') }}" class="tautan">Kirim ulang</a></p>
    @else
        <h1 class="text-2xl font-bold">Buat kata sandi baru</h1>
        <form method="POST" action="{{ route('sandi.baru') }}" class="mt-7 flex flex-col gap-4">
            @csrf
            <x-kolom-sandi nama="kata_sandi_baru" label="Kata sandi baru" :galat="$errors->first('kata_sandi_baru')" petunjuk="Minimal 8 karakter, berisi huruf dan angka." />
            <x-kolom-sandi nama="kata_sandi_baru_confirmation" label="Ulangi kata sandi baru" />
            <button type="submit" class="btn-primer w-full">Simpan kata sandi</button>
        </form>
    @endif

    <p class="mt-6 text-center text-sm"><a href="{{ route('login') }}" class="tautan">Kembali ke halaman masuk</a></p>
@endsection
