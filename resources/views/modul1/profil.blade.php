@extends('layouts.app')
@section('judul', 'Profil')
@section('remah', 'Akun / Profil')
@section('isi')
<div class="grid lg:grid-cols-[1fr_1.2fr] gap-5 items-start">
    <section class="kartu flex flex-col gap-4">
        <div class="flex items-center gap-4">
            <span class="size-16 rounded-full bg-latar text-hijau-tua text-xl font-bold grid place-items-center">{{ $user->inisial() }}</span>
            <div>
                <p class="text-lg font-bold">{{ $user->nama }}</p>
                <p class="text-sm text-teks-2 capitalize">{{ $user->peran }}{{ $penempatan ? ' · '.$penempatan->kelas->nama : '' }}</p>
            </div>
        </div>
        <dl class="grid grid-cols-[130px_1fr] gap-y-2 text-sm">
            <dt class="text-teks-2">{{ $user->isSiswa() ? 'NISN' : ($user->isGuru() ? 'NIP / Kode' : 'Username') }}</dt>
            <dd class="font-semibold font-mono">{{ $user->identitas_login }}</dd>
            <dt class="text-teks-2">Status akun</dt>
            <dd><span class="lencana-ok">Aktif</span></dd>
            <dt class="text-teks-2">Email pemulihan</dt>
            <dd>
                @if ($user->emailTerverifikasi())
                    <span class="font-semibold">{{ $user->email_pemulihan }}</span> <span class="lencana-ok ml-1">Terverifikasi</span>
                @else
                    <span class="lencana-peringatan">Belum didaftarkan</span>
                @endif
            </dd>
        </dl>
        <p class="text-xs text-teks-2">Nama dan nomor induk hanya bisa diubah oleh admin sekolah.</p>
    </section>

    <div class="flex flex-col gap-5">
        <section id="email" class="kartu flex flex-col gap-4 scroll-mt-6">
            <div>
                <h2 class="kartu-judul">Email pemulihan</h2>
                <p class="text-sm text-teks-2 mt-0.5">Dipakai untuk mengatur ulang kata sandi sendiri bila lupa.</p>
            </div>
            <form method="POST" action="{{ route('profil.email') }}" class="flex flex-col sm:flex-row gap-3 sm:items-end">
                @csrf
                <div class="flex-1">
                    <label for="email_pemulihan" class="label">{{ $user->emailTerverifikasi() ? 'Ganti email' : 'Alamat email' }}</label>
                    <input id="email_pemulihan" name="email_pemulihan" type="email" value="{{ old('email_pemulihan', $emailMenunggu) }}" placeholder="nama@gmail.com" @class(['input', 'border-red-400' => $errors->email->has('email_pemulihan')]) required>
                    @if ($errors->email->has('email_pemulihan'))<p class="galat">{{ $errors->email->first('email_pemulihan') }}</p>@endif
                </div>
                <button type="submit" class="btn-garis">Kirim kode</button>
            </form>
            @if ($emailMenunggu)
                <form method="POST" action="{{ route('profil.email.verifikasi') }}" class="flex flex-col sm:flex-row gap-3 sm:items-end border-t border-garis pt-4">
                    @csrf
                    <div class="flex-1">
                        <label for="kode" class="label">Kode verifikasi untuk {{ $emailMenunggu }}</label>
                        <input id="kode" name="kode" inputmode="numeric" maxlength="6" autocomplete="one-time-code" @class(['input font-bold tracking-[0.4em]', 'border-red-400' => $errors->email->has('kode')]) required>
                        @if ($errors->email->has('kode'))<p class="galat">{{ $errors->email->first('kode') }}</p>@endif
                    </div>
                    <button type="submit" class="btn-primer">Verifikasi</button>
                </form>
            @endif
        </section>

        <section class="kartu">
            <h2 class="kartu-judul mb-4">Ubah kata sandi</h2>
            <form method="POST" action="{{ route('profil.sandi') }}" class="flex flex-col gap-4">
                @csrf @method('PUT')
                <x-kolom-sandi nama="kata_sandi_lama" label="Kata sandi saat ini" otomatis="current-password" :galat="$errors->sandi->first('kata_sandi_lama')" />
                <div class="grid sm:grid-cols-2 gap-4">
                    <x-kolom-sandi nama="kata_sandi_baru" label="Kata sandi baru" :galat="$errors->sandi->first('kata_sandi_baru')" petunjuk="Minimal 8 karakter, huruf dan angka." />
                    <x-kolom-sandi nama="kata_sandi_baru_confirmation" label="Ulangi kata sandi baru" />
                </div>
                <div class="flex justify-end"><button type="submit" class="btn-primer">Simpan kata sandi</button></div>
            </form>
        </section>
    </div>
</div>
@endsection
