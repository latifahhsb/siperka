@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a href="{{ route('peminjaman.index') }}" class="btn btn-soft btn-sm"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
        <div class="d-flex gap-2">
            <a href="{{ route('peminjaman.edit', $peminjaman->id) }}" class="btn btn-primary btn-sm">
                <i class="bi bi-pencil me-1"></i>Edit
            </a>
            <button type="button" class="btn btn-outline-danger btn-sm"
                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                    data-action="{{ route('peminjaman.destroy', $peminjaman->id) }}"
                    data-name="{{ $peminjaman->nama_ruangan }} ({{ $peminjaman->nama_peminjam }})">
                <i class="bi bi-trash3 me-1"></i>Hapus
            </button>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <h2 class="h4 fw-bold mb-1">{{ $peminjaman->nama_ruangan }}</h2>
                            <div class="text-muted">Dipinjam oleh {{ $peminjaman->nama_peminjam }}</div>
                        </div>
                        @include('peminjaman._status', ['status' => $peminjaman->status])
                    </div>

                    <dl class="mb-0 mt-3">
                        <div class="detail-row">
                            <dt><i class="bi bi-person me-2"></i>Nama Peminjam</dt>
                            <dd>{{ $peminjaman->nama_peminjam }}</dd>
                        </div>
                        <div class="detail-row">
                            <dt><i class="bi bi-door-open me-2"></i>Nama Ruangan</dt>
                            <dd>{{ $peminjaman->nama_ruangan }}</dd>
                        </div>
                        <div class="detail-row">
                            <dt><i class="bi bi-calendar3 me-2"></i>Tanggal</dt>
                            <dd>{{ $peminjaman->tanggal->translatedFormat('l, d F Y') }}</dd>
                        </div>
                        <div class="detail-row">
                            <dt><i class="bi bi-clock me-2"></i>Waktu</dt>
                            <dd>{{ substr($peminjaman->waktu_mulai, 0, 5) }} - {{ substr($peminjaman->waktu_selesai, 0, 5) }}</dd>
                        </div>
                        <div class="detail-row">
                            <dt><i class="bi bi-card-text me-2"></i>Keperluan</dt>
                            <dd>{!! nl2br(e($peminjaman->keperluan)) !!}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body p-4">
                    <h3 class="card-title-sm mb-3">Informasi Data</h3>
                    <div class="cell-sub">Dibuat</div>
                    <div class="fw-semibold mb-3">{{ $peminjaman->created_at->translatedFormat('d F Y, H:i') }}</div>
                    <div class="cell-sub">Terakhir diperbarui</div>
                    <div class="fw-semibold">{{ $peminjaman->updated_at->translatedFormat('d F Y, H:i') }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection
