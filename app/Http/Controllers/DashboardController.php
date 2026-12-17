<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $total = $user->peminjamans()->count();
        $menunggu = $user->peminjamans()->where('status', 'Menunggu')->count();
        $disetujui = $user->peminjamans()->where('status', 'Disetujui')->count();
        $selesai = $user->peminjamans()->where('status', 'Selesai')->count();

        $terbaru = $user->peminjamans()->latest()->take(5)->get();

        return view('dashboard', compact('total', 'menunggu', 'disetujui', 'selesai', 'terbaru'));
    }
}