@extends('layouts.app')

@section('title', 'Data Peminjaman')

@section('content')
    @php
        $badge = [
            'Menunggu'  => 'warning text-dark',
            'Disetujui' => 'success',
            'Ditolak'   => 'danger',
            'Selesai'   => 'secondary',
        ];
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="h4 fw-bold mb-0"><i class="bi bi-calendar-check me-2"></i>Data Peminjaman Ruangan</h1>
        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>Tambah Peminjaman
        </a>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <form action="{{ route('peminjaman.index') }}" method="GET" class="row g-2">
                <div class="col">
                    <input type="text" name="q" value="{{ $search }}" class="form-control"
                           placeholder="Cari nama peminjam atau nama ruangan...">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-outline-primary">
                        <i class="bi bi-search"></i>
                    </button>
                    @if ($search)
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-light">Reset</a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Peminjam</th>
                        <th>Ruangan</th>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Keperluan</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peminjamans as $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $p->nama_peminjam }}</td>
                            <td>{{ $p->nama_ruangan }}</td>
                            <td>{{ $p->tanggal->format('d/m/Y') }}</td>
                            <td class="text-nowrap">{{ substr($p->waktu_mulai, 0, 5) }} - {{ substr($p->waktu_selesai, 0, 5) }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($p->keperluan, 40) }}</td>
                            <td>
                                <span class="badge bg-{{ $badge[$p->status] ?? 'secondary' }}">{{ $p->status }}</span>
                            </td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('peminjaman.edit', $p->id) }}" class="btn btn-sm btn-outline-primary">
                                    <i class="bi bi-pencil"></i> Edit
                                </a>
                                <form action="{{ route('peminjaman.destroy', $p->id) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data peminjaman ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                @if ($search)
                                    Tidak ada data yang cocok dengan pencarian.
                                @else
                                    Belum ada data peminjaman. Klik "Tambah Peminjaman" untuk memulai.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
