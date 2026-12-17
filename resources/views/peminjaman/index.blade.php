@extends('layouts.app')

@section('title', 'Data Peminjaman')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <p class="text-muted mb-0">
            Menampilkan <strong>{{ $peminjamans->total() }}</strong> data peminjaman ruangan.
        </p>
        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Peminjaman
        </a>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <form action="{{ route('peminjaman.index') }}" method="GET" class="row g-2 align-items-end">
                <div class="col-12 col-lg-5">
                    <label class="form-label small mb-1">Cari</label>
                    <input type="text" name="q" value="{{ $search }}" class="form-control"
                           placeholder="Nama peminjam atau ruangan...">
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label small mb-1">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua</option>
                        @foreach ($statusList as $s)
                            <option value="{{ $s }}" {{ $status === $s ? 'selected' : '' }}>{{ $s }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-lg-2">
                    <label class="form-label small mb-1">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ $tanggal }}" class="form-control">
                </div>
                <div class="col-12 col-lg-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1"><i class="bi bi-funnel me-1"></i>Terapkan</button>
                    @if ($search !== '' || $status || $tanggal)
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-soft">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        @if ($peminjamans->count())
            {{-- Tampilan tabel (laptop / tablet) --}}
            <div class="table-responsive d-none d-md-block">
                <table class="table table-modern align-middle">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Peminjam</th>
                            <th>Ruangan</th>
                            <th>Jadwal</th>
                            <th>Keperluan</th>
                            <th>Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($peminjamans as $p)
                            <tr>
                                <td class="text-muted">{{ $peminjamans->firstItem() + $loop->index }}</td>
                                <td class="cell-title">{{ $p->nama_peminjam }}</td>
                                <td>{{ $p->nama_ruangan }}</td>
                                <td class="text-nowrap">
                                    <div class="fw-semibold">{{ $p->tanggal->format('d/m/Y') }}</div>
                                    <div class="cell-sub">{{ substr($p->waktu_mulai, 0, 5) }} - {{ substr($p->waktu_selesai, 0, 5) }}</div>
                                </td>
                                <td style="max-width:220px">{{ \Illuminate\Support\Str::limit($p->keperluan, 45) }}</td>
                                <td>@include('peminjaman._status', ['status' => $p->status])</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('peminjaman.show', $p->id) }}" class="btn-icon" title="Detail"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('peminjaman.edit', $p->id) }}" class="btn-icon edit" title="Edit"><i class="bi bi-pencil"></i></a>
                                    <button type="button" class="btn-icon del" title="Hapus"
                                            data-bs-toggle="modal" data-bs-target="#deleteModal"
                                            data-action="{{ route('peminjaman.destroy', $p->id) }}"
                                            data-name="{{ $p->nama_ruangan }} ({{ $p->nama_peminjam }})">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Tampilan kartu (HP) --}}
            <div class="d-md-none">
                @foreach ($peminjamans as $p)
                    <div class="booking-card">
                        <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                            <div>
                                <div class="cell-title">{{ $p->nama_ruangan }}</div>
                                <div class="cell-sub">{{ $p->nama_peminjam }}</div>
                            </div>
                            @include('peminjaman._status', ['status' => $p->status])
                        </div>
                        <div class="cell-sub mb-2">
                            <i class="bi bi-calendar3 me-1"></i>{{ $p->tanggal->format('d/m/Y') }}
                            &nbsp;<i class="bi bi-clock me-1"></i>{{ substr($p->waktu_mulai, 0, 5) }} - {{ substr($p->waktu_selesai, 0, 5) }}
                        </div>
                        <div class="small mb-3">{{ \Illuminate\Support\Str::limit($p->keperluan, 70) }}</div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('peminjaman.show', $p->id) }}" class="btn btn-soft btn-sm flex-fill"><i class="bi bi-eye me-1"></i>Detail</a>
                            <a href="{{ route('peminjaman.edit', $p->id) }}" class="btn btn-soft btn-sm flex-fill"><i class="bi bi-pencil me-1"></i>Edit</a>
                            <button type="button" class="btn btn-soft btn-sm flex-fill text-danger"
                                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                                    data-action="{{ route('peminjaman.destroy', $p->id) }}"
                                    data-name="{{ $p->nama_ruangan }} ({{ $p->nama_peminjam }})">
                                <i class="bi bi-trash3 me-1"></i>Hapus
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>

            @if ($peminjamans->hasPages())
                <div class="card-body border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <small class="text-muted">
                        Data {{ $peminjamans->firstItem() }}-{{ $peminjamans->lastItem() }} dari {{ $peminjamans->total() }}
                    </small>
                    {{ $peminjamans->links('pagination::bootstrap-5') }}
                </div>
            @endif
        @else
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                @if ($search !== '' || $status || $tanggal)
                    Tidak ada data yang cocok dengan pencarian atau filter.
                @else
                    Belum ada data peminjaman. Klik "Tambah Peminjaman" untuk memulai.
                @endif
            </div>
        @endif
    </div>
@endsection
