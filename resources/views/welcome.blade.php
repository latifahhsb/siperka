<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b1f33">
    <meta name="description" content="SIPERKA - Sistem Informasi Peminjaman Ruangan Kampus. Kelola jadwal dan status peminjaman ruangan dalam satu aplikasi web.">
    <title>SIPERKA - Sistem Informasi Peminjaman Ruangan Kampus</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/siperka.css') }}" rel="stylesheet">
</head>
<body>
    <nav class="lp-nav">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-mark"><i class="bi bi-building"></i></span>SIPERKA
            </a>
            <div class="d-flex gap-2">
                <a href="{{ route('login') }}" class="btn btn-soft btn-sm">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar Gratis</a>
            </div>
        </div>
    </nav>

    <section class="lp-hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <span class="lp-pill"><i class="bi bi-stars"></i>Peminjaman ruangan kampus</span>
                    <h1>Jadwal ruangan rapi, <span>tanpa catatan berserakan.</span></h1>
                    <p class="lead">SIPERKA membantu Anda mencatat, memantau, dan mengelola peminjaman ruangan kampus dalam satu aplikasi web yang sederhana.</p>
                    <div class="d-flex flex-wrap gap-2 mt-4">
                        <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4">Mulai Sekarang</a>
                        <a href="{{ route('login') }}" class="btn btn-soft btn-lg px-4">Sudah punya akun? Masuk</a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="preview-card">
                        <div class="preview-head">
                            <span class="preview-dots"><span></span><span></span><span></span></span>
                            <span class="ms-2">Peminjaman Terbaru</span>
                        </div>
                        <div class="preview-row">
                            <div><div class="cell-title">Lab Komputer 1</div><div class="cell-sub">Aulia &bull; 08:00-10:00</div></div>
                            <span class="badge-status status-disetujui"><i class="bi bi-check-circle"></i>Disetujui</span>
                        </div>
                        <div class="preview-row">
                            <div><div class="cell-title">Ruang Seminar A</div><div class="cell-sub">Budi &bull; 13:00-16:00</div></div>
                            <span class="badge-status status-menunggu"><i class="bi bi-hourglass-split"></i>Menunggu</span>
                        </div>
                        <div class="preview-row mb-0">
                            <div><div class="cell-title">Aula Utama</div><div class="cell-sub">Dian &bull; 08:00-12:00</div></div>
                            <span class="badge-status status-selesai"><i class="bi bi-flag"></i>Selesai</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="lp-section">
        <div class="container">
            <h2>Kenapa SIPERKA?</h2>
            <p class="lp-sub">Dirancang sederhana agar pencatatan peminjaman ruangan terasa ringan.</p>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature">
                        <div class="stat-icon teal"><i class="bi bi-calendar2-week"></i></div>
                        <h3>Jadwal Terpusat</h3>
                        <p class="text-muted mb-0">Semua data peminjaman tersimpan dalam satu sistem, tidak tersebar di chat atau catatan.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature">
                        <div class="stat-icon amber"><i class="bi bi-hourglass-split"></i></div>
                        <h3>Status Jelas</h3>
                        <p class="text-muted mb-0">Pantau status Menunggu, Disetujui, Ditolak, dan Selesai lewat badge berwarna.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature">
                        <div class="stat-icon green"><i class="bi bi-search"></i></div>
                        <h3>Cari &amp; Filter Cepat</h3>
                        <p class="text-muted mb-0">Temukan peminjaman berdasarkan nama, ruangan, tanggal, atau status dalam hitungan detik.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="lp-section pt-0">
        <div class="container">
            <h2>Cara Menggunakan</h2>
            <p class="lp-sub">Tiga langkah singkat untuk mulai mengelola peminjaman.</p>
            <div class="row g-4 text-center">
                <div class="col-md-4"><div class="step-num">1</div><h3 class="h5 fw-bold">Daftar &amp; Login</h3><p class="text-muted">Buat akun lalu masuk ke dashboard.</p></div>
                <div class="col-md-4"><div class="step-num">2</div><h3 class="h5 fw-bold">Catat Peminjaman</h3><p class="text-muted">Isi ruangan, tanggal, waktu, dan keperluan.</p></div>
                <div class="col-md-4"><div class="step-num">3</div><h3 class="h5 fw-bold">Pantau &amp; Kelola</h3><p class="text-muted">Ubah, hapus, dan lihat statistik kapan saja.</p></div>
            </div>
        </div>
    </section>

    <section class="pb-5">
        <div class="container">
            <div class="lp-cta">
                <h2 class="fw-bold text-white">Siap merapikan jadwal ruangan?</h2>
                <p class="mb-4">Buat akun dan mulai mencatat peminjaman pertama Anda.</p>
                <a href="{{ route('register') }}" class="btn btn-light btn-lg px-4 fw-bold" style="color:#0f766e">Daftar Gratis</a>
            </div>
        </div>
    </section>

    <footer class="lp-footer">
        &copy; {{ date('Y') }} SIPERKA &bull; UAS Pemrograman Web &bull; Teknologi Informasi UIN Ar-Raniry Banda Aceh
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
