@extends('layouts.app')
@php $baru = ! $pengumuman->exists; $terbit = $pengumuman->status === 'dipublikasikan'; @endphp
@section('judul', $baru ? 'Buat Pengumuman' : 'Ubah Pengumuman')
@section('remah', 'Informasi / Pengumuman / '.($baru ? 'Buat' : 'Ubah'))
@section('isi')
<div class="grid lg:grid-cols-[1.6fr_1fr] gap-5 items-start">
    <form method="POST" action="{{ $baru ? route('admin.pengumuman.store') : route('admin.pengumuman.update', $pengumuman) }}" class="kartu flex flex-col gap-4">
        @csrf
        @unless ($baru) @method('PUT') @endunless
        <div>
            <label for="judul" class="label">Judul</label>
            <input id="judul" name="judul" value="{{ old('judul', $pengumuman->judul) }}" @class(['input', 'border-red-400' => $errors->has('judul')]) required>
            @error('judul')<p class="galat">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="isi" class="label">Isi pengumuman</label>
            <textarea id="isi" name="isi" rows="10" @class(['textarea', 'border-red-400' => $errors->has('isi')]) required>{{ old('isi', $pengumuman->isi) }}</textarea>
            @error('isi')<p class="galat">{{ $message }}</p>@enderror
        </div>
        <div class="flex flex-wrap justify-end gap-2">
            <a href="{{ route('admin.pengumuman.index') }}" class="btn-hantu">Batal</a>
            @if ($terbit)
                <button type="submit" class="btn-primer">Simpan perubahan</button>
            @else
                <button type="submit" name="aksi" value="draft" class="btn-garis">Simpan draft</button>
                <button type="submit" name="aksi" value="terbit" class="btn-primer">Terbitkan</button>
            @endif
        </div>
    </form>
    <aside class="kartu text-sm text-teks-2 flex flex-col gap-2">
        <h2 class="kartu-judul text-teks">Penerima</h2>
        <p>Pengumuman terbit tampil untuk semua guru dan siswa, dan muncul di lonceng notifikasi sampai dibaca.</p>
        @if ($terbit)<p>Mengubah judul atau isi akan menandai pengumuman ini sebagai belum dibaca lagi.</p>@endif
    </aside>
</div>
@endsection
