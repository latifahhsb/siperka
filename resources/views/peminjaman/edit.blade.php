@extends('layouts.app')

@section('title', 'Edit Peminjaman')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 fw-bold mb-0"><i class="bi bi-pencil-square me-2"></i>Edit Peminjaman</h1>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST" novalidate>
                @csrf
                @method('PUT')

                @include('peminjaman._form')

                <div class="mt-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>Simpan Perubahan
                    </button>
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-light">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
