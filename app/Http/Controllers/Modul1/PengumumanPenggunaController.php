<?php

namespace App\Http\Controllers\Modul1;

use App\Http\Controllers\Controller;
use App\Models\Pengumuman;
use App\Models\StatusBacaPengumuman;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PengumumanPenggunaController extends Controller
{
    public function index(Request $request): View
    {
        $userId = $request->user()->id;

        return view('modul1.pengumuman.pengguna-index', [
            'pengumuman' => Pengumuman::where('status', 'dipublikasikan')
                ->withExists(['statusBaca as sudah_dibaca' => fn ($q) => $q->where('user_id', $userId)])
                ->latest('dipublikasikan_pada')->paginate(10),
        ]);
    }

    public function show(Request $request, Pengumuman $pengumuman): View
    {
        abort_unless($pengumuman->status === 'dipublikasikan', 404);

        StatusBacaPengumuman::firstOrCreate(
            ['pengumuman_id' => $pengumuman->id, 'user_id' => $request->user()->id],
            ['dibaca_pada' => now()],
        );

        return view('modul1.pengumuman.detail', ['pengumuman' => $pengumuman->load('pembuat')]);
    }
}
