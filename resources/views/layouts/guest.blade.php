<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b1f33">
    <title>@yield('title') - SIPERKA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/siperka.css') }}" rel="stylesheet">
</head>
<body>
    <div class="auth-wrap">
        <aside class="auth-brand d-none d-lg-flex">
            <a href="{{ route('home') }}" class="auth-logo">
                <span class="brand-mark"><i class="bi bi-building"></i></span>SIPERKA
            </a>
            <div style="position:relative;z-index:1">
                <h2>Kelola peminjaman ruangan kampus tanpa ribet.</h2>
                <p>Catat, pantau, dan atur jadwal penggunaan ruangan dalam satu tempat yang rapi.</p>
                <ul class="auth-points">
                    <li><i class="bi bi-check-circle-fill"></i>Jadwal peminjaman tersimpan terpusat</li>
                    <li><i class="bi bi-check-circle-fill"></i>Status peminjaman jelas dan mudah dipantau</li>
                    <li><i class="bi bi-check-circle-fill"></i>Cari dan filter data dalam hitungan detik</li>
                </ul>
            </div>
            <small style="position:relative;z-index:1;color:#7c8da0">UAS Pemrograman Web &bull; UIN Ar-Raniry Banda Aceh</small>
        </aside>

        <main class="auth-panel">
            <div class="auth-box">
                <a href="{{ route('home') }}" class="auth-logo d-lg-none mb-4" style="color:var(--sp-navy)">
                    <span class="brand-mark"><i class="bi bi-building"></i></span>SIPERKA
                </a>

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const input = document.querySelector(btn.dataset.togglePassword);
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
            });
        });
    </script>
</body>
</html>
