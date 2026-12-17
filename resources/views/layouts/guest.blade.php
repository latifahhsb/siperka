<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - SIPERKA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            font-family: 'Segoe UI', system-ui, sans-serif;
            background: linear-gradient(135deg, #0d6efd 0%, #6610f2 100%);
            display: flex;
            align-items: center;
            padding: 1.5rem 0;
        }
        .auth-card {
            border: 0;
            border-radius: 1.25rem;
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, .25);
        }
        .brand-icon {
            width: 64px;
            height: 64px;
            border-radius: 1rem;
            background: linear-gradient(135deg, #0d6efd, #6610f2);
            color: #fff;
            font-size: 2rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-7 col-lg-5">
                <div class="text-center text-white mb-4">
                    <h1 class="h3 fw-bold mb-1">SIPERKA</h1>
                    <p class="mb-0 opacity-75">Sistem Informasi Peminjaman Ruangan Kampus</p>
                </div>

                <div class="card auth-card">
                    <div class="card-body p-4 p-md-5">
                        @if (session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        @endif

                        @yield('content')
                    </div>
                </div>

                <p class="text-center text-white-50 small mt-4 mb-0">
                    UAS Pemrograman Web &bull; UIN Ar-Raniry Banda Aceh
                </p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
