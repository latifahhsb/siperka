@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')
    <div class="row">
        <div class="col-xl-9">
            <div class="card">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div>
                            <h2 class="h5 fw-bold mb-1">Form Peminjaman Ruangan</h2>
                            <p class="text-muted small mb-0">Lengkapi data di bawah ini lalu simpan.</p>
                        </div>
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-soft btn-sm">
                            <i class="bi bi-arrow-left me-1"></i>Kembali
                        </a>
                    </div>

                    <form action="{{ route('peminjaman.store') }}" method="POST" novalidate>
                        @csrf

                        @include('peminjaman._form')

                        <div class="mt-4 d-flex gap-2">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button>
                            <a href="{{ route('peminjaman.index') }}" class="btn btn-soft">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
