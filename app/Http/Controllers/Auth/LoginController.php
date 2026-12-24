<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'identitas_login' => ['required', 'string', 'max:30'],
            'kata_sandi' => ['required', 'string'],
        ], [], [
            'identitas_login' => 'NISN / NIP / username',
            'kata_sandi' => 'kata sandi',
        ]);

        $kunci = Str::lower($data['identitas_login']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($kunci, 5)) {
            throw ValidationException::withMessages([
                'identitas_login' => 'Terlalu banyak percobaan. Coba lagi dalam '.RateLimiter::availableIn($kunci).' detik.',
            ]);
        }

        $user = User::where('identitas_login', $data['identitas_login'])->first();

        if (! $user || ! Auth::attempt(['identitas_login' => $data['identitas_login'], 'password' => $data['kata_sandi']], $request->boolean('ingat'))) {
            RateLimiter::hit($kunci, 60);

            throw ValidationException::withMessages([
                'identitas_login' => 'NISN/NIP/username atau kata sandi salah.',
            ]);
        }

        if (! $user->isAktif()) {
            Auth::logout();

            throw ValidationException::withMessages([
                'identitas_login' => 'Akun Anda dinonaktifkan. Hubungi admin sekolah.',
            ]);
        }

        RateLimiter::clear($kunci);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
