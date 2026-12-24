@php
    $user = auth()->user();
    $menu = config('menu.'.$user->peran, []);
    $wali = $user->isGuru() ? $user->kelasWalian() : null;
    $notifikasi = \App\Support\Notifikasi::untuk($user);
    $belumDibaca = $notifikasi->where('baru', true)->count();
    $labelPeran = match ($user->peran) {
        'admin' => 'Admin',
        'guru' => $wali ? 'Guru, Wali Kelas '.$wali->kelas->nama : 'Guru',
        default => 'Siswa '.($user->penempatanAktif()?->kelas?->nama ?? ''),
    };
@endphp
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul', 'Dashboard') · LMS SMK Plus Sali Al-Aitaam</title>
    <link rel="icon" href="{{ asset('img/logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
<div class="lg:flex min-h-screen">
    {{-- Navigasi samping --}}
    <aside class="bg-hijau-tua text-green-50 lg:w-64 lg:shrink-0 lg:min-h-screen lg:sticky lg:top-0 lg:h-screen lg:overflow-y-auto">
        <div class="flex items-center gap-3 px-4 py-4 lg:py-5 border-b border-white/10">
            <img src="{{ asset('img/logo.png') }}" alt="Logo SMK Plus Sali Al-Aitaam" class="size-10 rounded-lg bg-white p-0.5">
            <div class="min-w-0 flex-1">
                <p class="font-bold text-white text-[15px] leading-tight">LMS Al-Aitaam</p>
                <p class="text-xs text-green-200 capitalize">{{ $user->peran === 'admin' ? 'Panel Admin' : $user->peran }}</p>
            </div>
            <button type="button" class="lg:hidden size-10 grid place-items-center rounded-lg border border-white/20 text-white" data-toggle="menu-utama" aria-expanded="false" aria-label="Buka menu">
                <x-ikon nama="menu" />
            </button>
        </div>
        <nav id="menu-utama" class="hidden lg:block px-3 py-3" aria-label="Navigasi utama">
            @foreach ($menu as $grup)
                @continue(($grup['hanya_wali'] ?? false) && ! $wali)
                @if ($grup['grup'])
                    <p class="px-3 pt-4 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-green-300/80">
                        {{ ($grup['hanya_wali'] ?? false) ? 'Wali Kelas '.$wali->kelas->nama : $grup['grup'] }}
                    </p>
                @endif
                @foreach ($grup['item'] as $item)
                    @php $ada = Route::has($item['rute']); $aktif = $ada && request()->routeIs($item['aktif']); @endphp
                    <a href="{{ $ada ? route($item['rute']) : '#' }}"
                       @class([
                           'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition-colors',
                           'bg-aksen text-hijau-tua font-semibold' => $aktif,
                           'hover:bg-white/10 text-green-50' => ! $aktif && $ada,
                           'opacity-50 cursor-not-allowed text-green-50' => ! $ada,
                       ])
                       @if ($aktif) aria-current="page" @endif
                       @unless ($ada) aria-disabled="true" @endunless>
                        <x-ikon :nama="$item['ikon']" />
                        <span class="flex-1">{{ $item['label'] }}</span>
                        @unless ($ada)<span class="text-[10px] uppercase tracking-wide">Segera</span>@endunless
                    </a>
                @endforeach
            @endforeach
            <div class="mt-4 pt-3 border-t border-white/10">
                @if (Route::has('profil.show'))
                    <a href="{{ route('profil.show') }}" @class(['flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition-colors', 'bg-aksen text-hijau-tua font-semibold' => request()->routeIs('profil.*'), 'hover:bg-white/10' => ! request()->routeIs('profil.*')])>
                        <x-ikon nama="profil" /> Profil
                    </a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm hover:bg-white/10 transition-colors cursor-pointer">
                        <x-ikon nama="keluar" /> Keluar
                    </button>
                </form>
            </div>
        </nav>
    </aside>

    <div class="flex-1 min-w-0 flex flex-col">
        {{-- Bilah atas --}}
        <header class="bg-white border-b border-garis px-4 sm:px-8 py-3.5 flex items-center gap-4">
            <div class="flex-1 min-w-0">
                <p class="text-xs text-teks-2 truncate">@yield('remah', 'Beranda')</p>
                <h1 class="text-lg sm:text-xl font-bold text-teks truncate">@yield('judul', 'Dashboard')</h1>
            </div>
            <div class="relative">
                <button type="button" data-toggle="panel-notif" aria-expanded="false" aria-label="Notifikasi, {{ $belumDibaca }} belum dibaca"
                        class="relative size-10 grid place-items-center rounded-full border border-garis text-teks-2 hover:text-primer hover:border-primer hover:bg-latar transition cursor-pointer">
                    <x-ikon nama="lonceng" />
                    @if ($belumDibaca)
                        <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-red-700 text-white text-[11px] font-bold grid place-items-center border-2 border-white">{{ $belumDibaca }}</span>
                    @endif
                </button>
                <div id="panel-notif" data-panel class="hidden absolute right-0 top-12 z-50 w-[340px] max-w-[calc(100vw-28px)] bg-white border border-garis rounded-xl shadow-xl p-1.5">
                    <p class="px-2.5 pt-2 pb-1.5 text-sm font-bold">Notifikasi</p>
                    @forelse ($notifikasi as $n)
                        <a href="{{ $n['url'] }}" class="flex gap-2.5 p-2.5 rounded-lg hover:bg-latar transition-colors">
                            <span @class(['size-2 rounded-full mt-1.5 shrink-0', 'bg-primer' => $n['baru'], 'bg-transparent' => ! $n['baru']])></span>
                            <span class="min-w-0">
                                <span @class(['block text-[13px] leading-snug', 'font-bold' => $n['baru'], 'font-medium' => ! $n['baru']])>{{ $n['judul'] }}</span>
                                <span class="block text-xs text-teks-2 mt-0.5">{{ $n['keterangan'] }}</span>
                            </span>
                        </a>
                    @empty
                        <p class="px-2.5 pb-3 text-[13px] text-teks-2">Belum ada notifikasi.</p>
                    @endforelse
                </div>
            </div>
            <a href="{{ Route::has('profil.show') ? route('profil.show') : '#' }}" class="flex items-center gap-2.5 rounded-full border border-garis pl-1.5 pr-3 py-1.5 hover:border-primer hover:bg-latar transition">
                <span class="size-8 rounded-full bg-latar text-hijau-tua text-xs font-bold grid place-items-center">{{ $user->inisial() }}</span>
                <span class="hidden sm:block leading-tight">
                    <span class="block text-[13px] font-semibold">{{ $user->nama }}</span>
                    <span class="block text-[11px] text-teks-2">{{ trim($labelPeran) }}</span>
                </span>
            </a>
        </header>

        <main class="flex-1 px-4 sm:px-8 py-6 flex flex-col gap-5">
            @if (session('sukses'))
                <x-pesan jenis="ok">{{ session('sukses') }}</x-pesan>
            @endif
            @if (session('galat'))
                <x-pesan jenis="bahaya">{{ session('galat') }}</x-pesan>
            @endif
            @foreach (\App\Support\Banner::untuk($user) as $banner)
                <x-pesan :jenis="$banner['jenis']" class="items-center flex-wrap">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="flex-1 min-w-60">{!! $banner['pesan'] !!}</span>
                        @if ($banner['tombol'] ?? null)
                            <a href="{{ $banner['url'] }}" class="btn-garis btn-sm">{{ $banner['tombol'] }}</a>
                        @endif
                    </div>
                </x-pesan>
            @endforeach
            @yield('isi')
        </main>
    </div>
</div>
</body>
</html>
