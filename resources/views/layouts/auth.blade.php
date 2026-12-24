<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Masuk') · LMS SMK Plus Sali Al-Aitaam</title>
    <link rel="icon" href="{{ asset('img/logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white">
<div class="min-h-screen grid lg:grid-cols-[1fr_1.1fr]">
    <section class="hidden lg:flex flex-col justify-between bg-hijau-tua text-green-50 p-12">
        <div class="flex items-center gap-3">
            <img src="{{ asset('img/logo.png') }}" alt="" class="size-12 rounded-xl bg-white p-1">
            <div>
                <p class="font-bold text-white text-lg leading-tight">SMK Plus Sali Al-Aitaam</p>
                <p class="text-sm text-green-200">Learning Management System</p>
            </div>
        </div>
        <div>
            <p class="text-3xl font-bold text-white leading-snug max-w-md">Belajar, mengumpulkan tugas, dan memantau nilai dalam satu tempat.</p>
            <p class="mt-4 text-green-200 max-w-md">Masuk memakai akun yang diberikan admin sekolah.</p>
        </div>
        <p class="text-sm text-green-300">Tahun Ajaran {{ \App\Models\TahunAjaran::where('status_aktif', true)->value('nama') ?? '-' }}</p>
    </section>
    <main class="flex items-center justify-center p-6 sm:p-12 bg-latar lg:bg-white">
        <div class="w-full max-w-sm">
            <div class="lg:hidden flex items-center gap-3 mb-8">
                <img src="{{ asset('img/logo.png') }}" alt="" class="size-11 rounded-xl">
                <p class="font-bold">SMK Plus Sali Al-Aitaam</p>
            </div>
            @yield('isi')
        </div>
    </main>
</div>
</body>
</html>
