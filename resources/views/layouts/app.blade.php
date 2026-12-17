<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b1f33">
    <title>@yield('title', 'Dashboard') - SIPERKA</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/siperka.css') }}" rel="stylesheet">
</head>
<body class="app-body">

    <aside class="sidebar" id="sidebar">
        <a href="{{ route('dashboard') }}" class="sidebar-brand">
            <span class="brand-mark"><i class="bi bi-building"></i></span>SIPERKA
        </a>

        <div class="sidebar-label">Menu Utama</div>
        <nav>
            <a href="{{ route('dashboard') }}" class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-grid-1x2"></i>Dashboard
            </a>
            <a href="{{ route('peminjaman.index') }}"
               class="side-link {{ request()->routeIs('peminjaman.index', 'peminjaman.show', 'peminjaman.edit') ? 'active' : '' }}">
                <i class="bi bi-calendar-check"></i>Data Peminjaman
            </a>
            <a href="{{ route('peminjaman.create') }}" class="side-link {{ request()->routeIs('peminjaman.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle"></i>Tambah Peminjaman
            </a>
        </nav>

        <div class="sidebar-label">Akun</div>
        <nav>
            <a href="{{ route('profile.edit') }}" class="side-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i>Profil Saya
            </a>
        </nav>

        <div class="side-user">
            <div class="d-flex align-items-center gap-2">
                <span class="avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                <div class="min-w-0">
                    <div class="name">{{ auth()->user()->name }}</div>
                    <div class="mail">{{ auth()->user()->email }}</div>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-logout btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i>Logout
                </button>
            </form>
        </div>
    </aside>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="app-main">
        <header class="topbar">
            <button class="menu-btn d-lg-none" type="button" data-sidebar-toggle aria-label="Buka menu">
                <i class="bi bi-list"></i>
            </button>
            <h1 class="topbar-title">@yield('title', 'Dashboard')</h1>
            <span class="topbar-date d-none d-md-inline">
                <i class="bi bi-calendar3 me-1"></i>{{ now('Asia/Jakarta')->translatedFormat('l, d F Y') }}
            </span>
        </header>

        <main class="app-content">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show alert-auto" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="app-footer">
            SIPERKA &bull; UAS Pemrograman Web &bull; UIN Ar-Raniry Banda Aceh
        </footer>
    </div>

    {{-- Modal konfirmasi hapus (dipakai semua halaman) --}}
    <div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0" style="border-radius:16px">
                <form method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body text-center p-4">
                        <div class="stat-icon red mx-auto mb-3"><i class="bi bi-trash3"></i></div>
                        <h5 class="fw-bold">Hapus peminjaman?</h5>
                        <p class="text-muted mb-0">
                            Data <strong data-delete-name></strong> akan dihapus permanen dan tidak bisa dikembalikan.
                        </p>
                    </div>
                    <div class="modal-footer border-0 justify-content-center pb-4 pt-0 gap-2">
                        <button type="button" class="btn btn-soft" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger"><i class="bi bi-trash3 me-1"></i>Ya, Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const toggle = function () {
                sidebar.classList.toggle('open');
                backdrop.classList.toggle('show');
            };
            document.querySelectorAll('[data-sidebar-toggle]').forEach(function (b) { b.addEventListener('click', toggle); });
            backdrop.addEventListener('click', toggle);

            const modal = document.getElementById('deleteModal');
            modal.addEventListener('show.bs.modal', function (e) {
                const btn = e.relatedTarget;
                modal.querySelector('form').action = btn.dataset.action;
                modal.querySelector('[data-delete-name]').textContent = btn.dataset.name;
            });

            document.querySelectorAll('.alert-auto').forEach(function (a) {
                setTimeout(function () { bootstrap.Alert.getOrCreateInstance(a).close(); }, 5000);
            });
        })();
    </script>
</body>
</html>
