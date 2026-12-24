<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kartu Akun LMS</title>
    @vite(['resources/css/app.css'])
    <style>@page { size: A4; margin: 12mm; } @media print { .tanpa-cetak { display: none; } }</style>
</head>
<body class="bg-white p-6 print:p-0">
<div class="tanpa-cetak flex items-center gap-3 mb-6">
    <p class="flex-1 text-sm text-teks-2">{{ count($kartu) }} kartu. Gunting per kartu setelah dicetak. Halaman ini tidak bisa dibuka ulang.</p>
    <button onclick="window.print()" class="btn-primer">Cetak</button>
</div>
<div class="grid grid-cols-2 gap-4">
    @foreach ($kartu as $k)
        <div class="border-2 border-dashed border-gray-300 rounded-xl p-4 break-inside-avoid">
            <div class="flex items-center gap-2.5 pb-2.5 mb-2.5 border-b border-garis">
                <img src="{{ asset('img/logo.png') }}" alt="" class="size-8">
                <div class="leading-tight">
                    <p class="text-[13px] font-bold">Kartu Akun LMS</p>
                    <p class="text-[11px] text-teks-2">SMK Plus Sali Al-Aitaam</p>
                </div>
            </div>
            <dl class="grid grid-cols-[96px_1fr] gap-y-1 text-[13px]">
                <dt class="text-teks-2">Nama</dt><dd class="font-semibold">{{ $k['nama'] }}</dd>
                @if (! empty($k['kelas']))<dt class="text-teks-2">Kelas</dt><dd>{{ $k['kelas'] }}</dd>@endif
                <dt class="text-teks-2">{{ $k['peran'] === 'siswa' ? 'NISN' : 'NIP / Kode' }}</dt><dd class="font-mono font-bold">{{ $k['identitas_login'] }}</dd>
                <dt class="text-teks-2">Sandi awal</dt><dd class="font-mono font-bold">{{ $k['sandi'] }}</dd>
            </dl>
            <p class="mt-2.5 text-[11px] text-teks-2">Buka {{ url('/') }}, masuk, lalu ganti kata sandi awal ini.</p>
        </div>
    @endforeach
</div>
</body>
</html>
