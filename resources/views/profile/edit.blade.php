@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
    <div class="row g-3">
        <div class="col-lg-4">
            <div class="card text-center">
                <div class="card-body p-4">
                    <span class="avatar mx-auto mb-3" style="width:72px;height:72px;font-size:1.8rem">
                        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                    </span>
                    <h2 class="h5 fw-bold mb-1">{{ $user->name }}</h2>
                    <div class="text-muted small mb-3">{{ $user->email }}</div>
                    <div class="d-flex justify-content-around border-top pt-3">
                        <div>
                            <div class="stat-value" style="font-size:1.3rem">{{ $total }}</div>
                            <div class="stat-label">Peminjaman</div>
                        </div>
                        <div>
                            <div class="stat-value" style="font-size:1.3rem">{{ $user->created_at->translatedFormat('M Y') }}</div>
                            <div class="stat-label">Bergabung</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card">
                <div class="card-body p-4">
                    <h3 class="card-title-sm mb-3">Ubah Data Akun</h3>

                    <form action="{{ route('profile.update') }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input type="text" name="name" id="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $user->name) }}" required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" id="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $user->email) }}" required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <hr class="my-4">
                        <h3 class="card-title-sm mb-1">Ganti Password</h3>
                        <p class="text-muted small">Kosongkan bagian ini jika tidak ingin mengganti password.</p>

                        <div class="row g-3">
                            <div class="col-12">
                                <label for="current_password" class="form-label">Password Saat Ini</label>
                                <input type="password" name="current_password" id="current_password"
                                       class="form-control @error('current_password') is-invalid @enderror"
                                       autocomplete="current-password">
                                @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password" class="form-label">Password Baru</label>
                                <input type="password" name="password" id="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       placeholder="Minimal 8 karakter" autocomplete="new-password">
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                       class="form-control" autocomplete="new-password">
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
