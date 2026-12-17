@php
    $map = [
        'Menunggu'  => ['menunggu', 'bi-hourglass-split'],
        'Disetujui' => ['disetujui', 'bi-check-circle'],
        'Ditolak'   => ['ditolak', 'bi-x-circle'],
        'Selesai'   => ['selesai', 'bi-flag'],
    ];
    [$kelas, $ikon] = $map[$status] ?? ['selesai', 'bi-circle'];
@endphp
<span class="badge-status status-{{ $kelas }}"><i class="bi {{ $ikon }}"></i>{{ $status }}</span>
