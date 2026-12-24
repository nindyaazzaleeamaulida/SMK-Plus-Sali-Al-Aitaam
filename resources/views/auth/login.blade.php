@extends('layouts.auth')
@section('judul', 'Masuk')
@section('isi')
    <h1 class="text-2xl font-bold">Masuk ke LMS</h1>
    <p class="mt-1 text-sm text-teks-2">Gunakan NISN untuk siswa, NIP atau kode guru untuk guru.</p>

    <form method="POST" action="{{ route('login') }}" class="mt-7 flex flex-col gap-4" novalidate>
        @csrf
        @if (session('sukses'))
            <x-pesan jenis="ok">{{ session('sukses') }}</x-pesan>
        @endif
        <div>
            <label for="identitas_login" class="label">NISN / NIP / Username</label>
            <input id="identitas_login" name="identitas_login" value="{{ old('identitas_login') }}" class="input @error('identitas_login') border-red-400 @enderror" autocomplete="username" autofocus required>
            @error('identitas_login')<p class="galat">{{ $message }}</p>@enderror
        </div>
        <div>
            <div class="flex items-center justify-between">
                <label for="kata_sandi" class="label">Kata sandi</label>
                @if (Route::has('sandi.lupa'))
                    <a href="{{ route('sandi.lupa') }}" class="text-xs tautan">Lupa kata sandi?</a>
                @endif
            </div>
            <input id="kata_sandi" name="kata_sandi" type="password" class="input @error('kata_sandi') border-red-400 @enderror" autocomplete="current-password" required>
            @error('kata_sandi')<p class="galat">{{ $message }}</p>@enderror
        </div>
        <label class="flex items-center gap-2 text-sm text-teks-2 cursor-pointer">
            <input type="checkbox" name="ingat" value="1" class="size-4 accent-primer"> Ingat saya di perangkat ini
        </label>
        <button type="submit" class="btn-primer w-full mt-1">Masuk</button>
    </form>
@endsection
