# SIPERKA - Sistem Informasi Peminjaman Ruangan Kampus

Aplikasi web UAS Pemrograman Web (Laravel + MySQL + Blade + Bootstrap 5).

## Fitur
- Register, Login, Logout (Middleware `auth` dan `guest`)
- Dashboard dengan statistik dan jadwal mendatang
- CRUD Data Peminjaman Ruangan (tambah, lihat, detail, ubah, hapus)
- Pencarian, filter status dan tanggal, pagination
- Profil pengguna (ubah nama, email, password)
- Tampilan responsif (laptop dan HP)

## Cara menjalankan
1. Pastikan PHP 8.3+, Composer, dan MySQL (XAMPP/Laragon) sudah terpasang.
2. Clone repository lalu masuk ke foldernya:
   ```bash
   git clone https://github.com/latifahhsb/siperka.git
   cd siperka
   composer install
   ```
3. Salin file environment dan buat app key:
   ```bash
   copy .env.example .env
   php artisan key:generate
   ```
4. Buat database MySQL bernama `siperka_db`, lalu atur `.env`:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=siperka_db
   DB_USERNAME=root
   DB_PASSWORD=
   ```
5. Jalankan migration (dan seeder untuk data contoh):
   ```bash
   php artisan migrate
   php artisan db:seed
   ```
6. Jalankan server: `php artisan serve`, lalu buka http://127.0.0.1:8000

Akun demo (dari seeder): `demo@siperka.test` / `password123`

## Struktur database
- `users` (id, name, email, password, timestamps)
- `peminjamans` (id, user_id, nama_peminjam, nama_ruangan, tanggal, waktu_mulai, waktu_selesai, keperluan, status, timestamps)
- Relasi: 1 user memiliki banyak peminjaman (1 - N)

Migration ada di folder `database/migrations`.
