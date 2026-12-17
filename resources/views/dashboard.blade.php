@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $badge = [
            'Menunggu'  => 'warning text-dark',
            'Disetujui' => 'success',
            'Ditolak'   => 'danger',
            'Selesai'   => 'secondary',
        ];
    @endphp

    <div class="card mb-4">
        <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h1 class="h4 fw-bold mb-1">Halo, {{ auth()->user()->name }}!</h1>
                <p class="text-muted mb-0">
                    Selamat datang di SIPERKA, Sistem Informasi Peminjaman Ruangan Kampus.
                </p>
            </div>
            <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>Tambah Peminjaman
            </a>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-journal-text"></i></span>
                    <div>
                        <div class="text-muted small">Total Peminjaman</div>
                        <div class="h4 fw-bold mb-0">{{ $total }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon bg-warning-subtle text-warning"><i class="bi bi-hourglass-split"></i></span>
                    <div>
                        <div class="text-muted small">Menunggu</div>
                        <div class="h4 fw-bold mb-0">{{ $menunggu }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon bg-success-subtle text-success"><i class="bi bi-check-circle"></i></span>
                    <div>
                        <div class="text-muted small">Disetujui</div>
                        <div class="h4 fw-bold mb-0">{{ $disetujui }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="stat-icon bg-secondary-subtle text-secondary"><i class="bi bi-flag"></i></span>
                    <div>
                        <div class="text-muted small">Selesai</div>
                        <div class="h4 fw-bold mb-0">{{ $selesai }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Peminjaman Terbaru</h2>
                <a href="{{ route('peminjaman.index') }}" class="small text-decoration-none">Lihat semua</a>
            </div>

            @forelse ($terbaru as $p)
                <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                    <div>
                        <div class="fw-semibold">{{ $p->nama_ruangan }}</div>
                        <div class="text-muted small">
                            {{ $p->nama_peminjam }} &bull; {{ $p->tanggal->format('d/m/Y') }}
                            &bull; {{ substr($p->waktu_mulai, 0, 5) }}-{{ substr($p->waktu_selesai, 0, 5) }}
                        </div>
                    </div>
                    <span class="badge bg-{{ $badge[$p->status] ?? 'secondary' }}">{{ $p->status }}</span>
                </div>
            @empty
                <div class="text-center text-muted py-4">
                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                    Belum ada data peminjaman.
                </div>
            @endforelse
        </div>
    </div>
@endsection