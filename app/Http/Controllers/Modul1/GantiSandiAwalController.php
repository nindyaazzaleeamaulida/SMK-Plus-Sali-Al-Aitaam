<?php

namespace App\Http\Controllers\Modul1;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class GantiSandiAwalController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        if (! $request->user()->wajib_ganti_sandi) {
            return redirect()->route('dashboard');
        }

        return view('modul1.auth.ganti-sandi-awal');
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $request->validate([
            'kata_sandi_baru' => ['required', 'confirmed', Password::min(8)->letters()->numbers(), 'different:kata_sandi_lama'],
            'kata_sandi_lama' => ['required', 'current_password'],
        ], [
            'kata_sandi_baru.different' => 'Kata sandi baru harus berbeda dari kata sandi awal.',
        ], ['kata_sandi_lama' => 'kata sandi awal']);

        $user->update(['kata_sandi' => $request->kata_sandi_baru, 'wajib_ganti_sandi' => false]);

        return redirect()->route('dashboard')->with('sukses', 'Kata sandi berhasil diganti.');
    }
}
