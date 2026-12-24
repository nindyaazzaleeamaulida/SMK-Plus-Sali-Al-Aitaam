@extends('layouts.app')
@section('judul', 'Dashboard')
@section('isi')
    <div class="kartu">
        <p class="kartu-judul">Selamat datang, {{ auth()->user()->nama }}.</p>
        <p class="mt-1 text-sm text-teks-2">Fitur admin ditambahkan oleh tiap modul.</p>
    </div>
@endsection
