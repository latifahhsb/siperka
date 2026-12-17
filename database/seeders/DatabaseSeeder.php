<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Akun demo: demo@siperka.test / password123
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@siperka.test'],
            ['name' => 'Pengguna Demo', 'password' => Hash::make('password123')]
        );

        if ($user->peminjamans()->count() > 0) {
            return;
        }

        $hari = fn (int $n) => now('Asia/Jakarta')->addDays($n)->toDateString();

        $contoh = [
            ['Aulia Rahma', 'Lab Komputer 1', $hari(1), '08:00', '10:00', 'Praktikum Pemrograman Web', 'Disetujui'],
            ['Budi Santoso', 'Ruang Seminar A', $hari(2), '13:00', '16:00', 'Seminar proposal skripsi', 'Menunggu'],
            ['Citra Dewi', 'Ruang Rapat Fakultas', $hari(3), '09:00', '11:00', 'Rapat himpunan mahasiswa', 'Menunggu'],
            ['Dian Pratama', 'Aula Utama', $hari(-2), '08:00', '12:00', 'Workshop Laravel', 'Selesai'],
            ['Eka Putri', 'Lab Jaringan', $hari(-1), '14:00', '16:00', 'Latihan praktikum jaringan', 'Ditolak'],
            ['Fajar Maulana', 'Ruang Kelas 204', $hari(5), '10:00', '12:00', 'Kuliah pengganti', 'Disetujui'],
        ];

        foreach ($contoh as [$peminjam, $ruangan, $tanggal, $mulai, $selesai, $keperluan, $status]) {
            $user->peminjamans()->create([
                'nama_peminjam' => $peminjam,
                'nama_ruangan' => $ruangan,
                'tanggal' => $tanggal,
                'waktu_mulai' => $mulai,
                'waktu_selesai' => $selesai,
                'keperluan' => $keperluan,
                'status' => $status,
            ]);
        }
    }
}
