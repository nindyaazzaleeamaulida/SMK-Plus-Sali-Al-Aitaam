@extends('layouts.auth')
@section('judul', 'Ganti Kata Sandi Awal')
@section('isi')
    <span class="lencana-peringatan">Wajib sebelum melanjutkan</span>
    <h1 class="mt-3 text-2xl font-bold">Ganti kata sandi awal</h1>
    <p class="mt-1 text-sm text-teks-2">Halo {{ auth()->user()->nama }}. Kata sandi dari admin hanya untuk login pertama. Buat kata sandi milik Anda sendiri.</p>

    <form method="POST" action="{{ route('sandi.awal.update') }}" class="mt-7 flex flex-col gap-4">
        @csrf
        <x-kolom-sandi nama="kata_sandi_lama" label="Kata sandi awal" otomatis="current-password" :galat="$errors->first('kata_sandi_lama')" />
        <x-kolom-sandi nama="kata_sandi_baru" label="Kata sandi baru" :galat="$errors->first('kata_sandi_baru')" petunjuk="Minimal 8 karakter, berisi huruf dan angka." />
        <x-kolom-sandi nama="kata_sandi_baru_confirmation" label="Ulangi kata sandi baru" />
        <button type="submit" class="btn-primer w-full mt-1">Simpan kata sandi</button>
    </form>
    <form method="POST" action="{{ route('logout') }}" class="mt-4 text-center">
        @csrf
        <button type="submit" class="text-sm tautan cursor-pointer">Keluar</button>
    </form>
@endsection
