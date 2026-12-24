<?php

namespace App\Http\Controllers\Modul1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/**
 * Lupa kata sandi: identitas login, lalu kode OTP ke email pemulihan terverifikasi, lalu kata sandi baru.
 * Pengguna tanpa email terverifikasi diarahkan menghubungi admin untuk reset.
 */
class LupaSandiController extends Controller
{
    public function __construct(protected OtpService $otp)
    {
    }

    public function formIdentitas(): View
    {
        return view('modul1.auth.lupa-sandi', ['langkah' => 1]);
    }

    public function kirimKode(Request $request): RedirectResponse
    {
        $request->validate(['identitas_login' => ['required', 'string', 'max:30']], [], ['identitas_login' => 'NISN/NIP/username']);

        $user = User::where('identitas_login', $request->identitas_login)->where('status_akun', 'aktif')->first();

        if (! $user || ! $user->emailTerverifikasi()) {
            return back()->withInput()->withErrors([
                'identitas_login' => 'Akun ini belum memiliki email pemulihan terverifikasi. Hubungi admin sekolah untuk reset kata sandi.',
            ]);
        }

        $this->otp->kirim($user, $user->email_pemulihan, OtpService::TUJUAN_RESET);
        $request->session()->put('reset.user_id', $user->id);
        $request->session()->forget('reset.terverifikasi');

        return redirect()->route('sandi.kode')->with('sukses', 'Kode dikirim ke '.OtpService::samarkan($user->email_pemulihan).'.');
    }

    public function formKode(Request $request): View|RedirectResponse
    {
        $user = User::find($request->session()->get('reset.user_id'));

        if (! $user) {
            return redirect()->route('sandi.lupa');
        }

        return view('modul1.auth.lupa-sandi', ['langkah' => 2, 'email' => OtpService::samarkan($user->email_pemulihan)]);
    }

    public function periksaKode(Request $request): RedirectResponse
    {
        $request->validate(['kode' => ['required', 'digits:6']], [], ['kode' => 'kode']);
        $user = User::find($request->session()->get('reset.user_id'));

        if (! $user) {
            return redirect()->route('sandi.lupa');
        }

        if ($galat = $this->otp->periksa($user, OtpService::TUJUAN_RESET, $request->kode)) {
            return back()->withErrors(['kode' => $galat]);
        }

        $request->session()->put('reset.terverifikasi', true);

        return redirect()->route('sandi.baru');
    }

    public function formSandiBaru(Request $request): View|RedirectResponse
    {
        if (! $request->session()->get('reset.terverifikasi')) {
            return redirect()->route('sandi.lupa');
        }

        return view('modul1.auth.lupa-sandi', ['langkah' => 3]);
    }

    public function simpanSandiBaru(Request $request): RedirectResponse
    {
        if (! $request->session()->get('reset.terverifikasi')) {
            return redirect()->route('sandi.lupa');
        }

        $request->validate(['kata_sandi_baru' => ['required', 'confirmed', Password::min(8)->letters()->numbers()]]);

        User::findOrFail($request->session()->get('reset.user_id'))
            ->update(['kata_sandi' => $request->kata_sandi_baru, 'wajib_ganti_sandi' => false]);

        $request->session()->forget('reset');

        return redirect()->route('login')->with('sukses', 'Kata sandi berhasil diatur ulang. Silakan masuk.');
    }
}
