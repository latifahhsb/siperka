@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="card hero-welcome mb-4">
        <div class="card-body p-4 d-flex flex-wrap justify-content-between align-items-center gap-3" style="position:relative;z-index:1">
            <div>
                <h2 class="h4 fw-bold mb-1">Halo, {{ auth()->user()->name }}!</h2>
                <p class="text-muted mb-0">Berikut ringkasan peminjaman ruangan Anda hari ini.</p>
            </div>
            <a href="{{ route('peminjaman.create') }}" class="btn btn-light fw-bold" style="color:#0f766e">
                <i class="bi bi-plus-lg me-1"></i>Tambah Peminjaman
            </a>
        </div>
    </div>

    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-5 g-3 mb-4">
        <div class="col">
            <a href="{{ route('peminjaman.index') }}" class="stat-card">
                <span class="stat-icon teal"><i class="bi bi-journal-text"></i></span>
                <div><div class="stat-label">Total</div><div class="stat-value">{{ $total }}</div></div>
            </a>
        </div>
        <div class="col">
            <a href="{{ route('peminjaman.index', ['status' => 'Menunggu']) }}" class="stat-card">
                <span class="stat-icon amber"><i class="bi bi-hourglass-split"></i></span>
                <div><div class="stat-label">Menunggu</div><div class="stat-value">{{ $menunggu }}</div></div>
            </a>
        </div>
        <div class="col">
            <a href="{{ route('peminjaman.index', ['status' => 'Disetujui']) }}" class="stat-card">
                <span class="stat-icon green"><i class="bi bi-check-circle"></i></span>
                <div><div class="stat-label">Disetujui</div><div class="stat-value">{{ $disetujui }}</div></div>
            </a>
        </div>
        <div class="col">
            <a href="{{ route('peminjaman.index', ['status' => 'Ditolak']) }}" class="stat-card">
                <span class="stat-icon red"><i class="bi bi-x-circle"></i></span>
                <div><div class="stat-label">Ditolak</div><div class="stat-value">{{ $ditolak }}</div></div>
            </a>
        </div>
        <div class="col">
            <a href="{{ route('peminjaman.index', ['status' => 'Selesai']) }}" class="stat-card">
                <span class="stat-icon slate"><i class="bi bi-flag"></i></span>
                <div><div class="stat-label">Selesai</div><div class="stat-value">{{ $selesai }}</div></div>
            </a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-7">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h3 class="card-title-sm">Peminjaman Terbaru</h3>
                        <a href="{{ route('peminjaman.index') }}" class="small fw-semibold text-decoration-none">Lihat semua</a>
                    </div>

                    @forelse ($terbaru as $p)
                        <div class="list-row">
                            <div>
                                <a href="{{ route('peminjaman.show', $p->id) }}" class="cell-title text-decoration-none text-reset">{{ $p->nama_ruangan }}</a>
                                <div class="cell-sub">
                                    {{ $p->nama_peminjam }} &bull; {{ $p->tanggal->format('d/m/Y') }}
                                    &bull; {{ substr($p->waktu_mulai, 0, 5) }}-{{ substr($p->waktu_selesai, 0, 5) }}
                                </div>
                            </div>
                            @include('peminjaman._status', ['status' => $p->status])
                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="bi bi-inbox"></i>
                            Belum ada data peminjaman.
                            <div class="mt-3"><a href="{{ route('peminjaman.create') }}" class="btn btn-primary btn-sm">Tambah yang pertama</a></div>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h3 class="card-title-sm mb-2">Jadwal Mendatang</h3>

                    @forelse ($mendatang as $p)
                        <div class="list-row">
                            <div class="d-flex align-items-center gap-3">
                                <div class="text-center" style="min-width:48px">
                                    <div class="fw-bold" style="font-size:1.25rem;line-height:1">{{ $p->tanggal->format('d') }}</div>
                                    <div class="cell-sub text-uppercase">{{ $p->tanggal->translatedFormat('M') }}</div>
                                </div>
                                <div>
                                    <div class="cell-title">{{ $p->nama_ruangan }}</div>
                                    <div class="cell-sub">{{ substr($p->waktu_mulai, 0, 5) }}-{{ substr($p->waktu_selesai, 0, 5) }} &bull; {{ $p->nama_peminjam }}</div>
                                </div>
                            </div>
                            @include('peminjaman._status', ['status' => $p->status])
                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="bi bi-calendar-x"></i>
                            Tidak ada jadwal mendatang.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
