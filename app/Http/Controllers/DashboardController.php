<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/** Mengarahkan pengguna ke dashboard sesuai perannya. */
class DashboardController extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        return redirect()->route(match ($request->user()->peran) {
            'admin' => 'admin.dashboard',
            'guru' => 'guru.dashboard',
            default => 'siswa.dashboard',
        });
    }
}
