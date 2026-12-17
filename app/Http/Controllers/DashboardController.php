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
        $ditolak = $user->peminjamans()->where('status', 'Ditolak')->count();
        $selesai = $user->peminjamans()->where('status', 'Selesai')->count();

        $terbaru = $user->peminjamans()->latest()->take(5)->get();

        // Jadwal yang akan datang (hari ini dan seterusnya, belum ditolak/selesai)
        $mendatang = $user->peminjamans()
            ->whereDate('tanggal', '>=', now('Asia/Jakarta')->toDateString())
            ->whereIn('status', ['Menunggu', 'Disetujui'])
            ->orderBy('tanggal')
            ->orderBy('waktu_mulai')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'total', 'menunggu', 'disetujui', 'ditolak', 'selesai', 'terbaru', 'mendatang'
        ));
    }
}
