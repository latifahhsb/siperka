@extends('layouts.guest')

@section('title', 'Login')

@section('content')
    <div class="text-center mb-4">
        <span class="brand-icon"><i class="bi bi-box-arrow-in-right"></i></span>
        <h2 class="h4 fw-bold mt-3 mb-1">Masuk ke Akun</h2>
        <p class="text-muted small mb-0">Silakan login untuk mengelola peminjaman ruangan.</p>
    </div>

    <form action="{{ route('login.store') }}" method="POST" novalidate>
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" placeholder="nama@email.com" autofocus required>
            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" id="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Masukkan password" required>
            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label" for="remember">Ingat saya</label>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-2">
            <i class="bi bi-box-arrow-in-right me-1"></i>Login
        </button>
    </form>

    <p class="text-center small mt-4 mb-0">
        Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Daftar di sini</a>
    </p>
@endsection