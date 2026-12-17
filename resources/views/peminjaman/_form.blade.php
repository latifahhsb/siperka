@php
    $peminjaman = $peminjaman ?? null;
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="nama_peminjam" class="form-label">Nama Peminjam</label>
        <input type="text" name="nama_peminjam" id="nama_peminjam"
               class="form-control @error('nama_peminjam') is-invalid @enderror"
               value="{{ old('nama_peminjam', $peminjaman->nama_peminjam ?? auth()->user()->name) }}"
               placeholder="Nama orang yang meminjam" required>
        @error('nama_peminjam')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="nama_ruangan" class="form-label">Nama Ruangan</label>
        <input type="text" name="nama_ruangan" id="nama_ruangan"
               class="form-control @error('nama_ruangan') is-invalid @enderror"
               value="{{ old('nama_ruangan', $peminjaman->nama_ruangan ?? '') }}"
               placeholder="Contoh: Lab Komputer 1" required>
        @error('nama_ruangan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="tanggal" class="form-label">Tanggal</label>
        <input type="date" name="tanggal" id="tanggal"
               class="form-control @error('tanggal') is-invalid @enderror"
               value="{{ old('tanggal', optional($peminjaman?->tanggal)->format('Y-m-d')) }}" required>
        @error('tanggal')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 col-6">
        <label for="waktu_mulai" class="form-label">Waktu Mulai</label>
        <input type="time" name="waktu_mulai" id="waktu_mulai"
               class="form-control @error('waktu_mulai') is-invalid @enderror"
               value="{{ old('waktu_mulai', $peminjaman ? substr($peminjaman->waktu_mulai, 0, 5) : '') }}" required>
        @error('waktu_mulai')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 col-6">
        <label for="waktu_selesai" class="form-label">Waktu Selesai</label>
        <input type="time" name="waktu_selesai" id="waktu_selesai"
               class="form-control @error('waktu_selesai') is-invalid @enderror"
               value="{{ old('waktu_selesai', $peminjaman ? substr($peminjaman->waktu_selesai, 0, 5) : '') }}" required>
        @error('waktu_selesai')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="keperluan" class="form-label">Keperluan</label>
        <textarea name="keperluan" id="keperluan" rows="3"
                  class="form-control @error('keperluan') is-invalid @enderror"
                  placeholder="Tujuan penggunaan ruangan" required>{{ old('keperluan', $peminjaman->keperluan ?? '') }}</textarea>
        @error('keperluan')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="status" class="form-label">Status</label>
        <select name="status" id="status"
                class="form-select @error('status') is-invalid @enderror" required>
            @foreach ($statusList as $s)
                <option value="{{ $s }}"
                    {{ old('status', $peminjaman->status ?? 'Menunggu') === $s ? 'selected' : '' }}>
                    {{ $s }}
                </option>
            @endforeach
        </select>
        @error('status')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
