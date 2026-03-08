@php
    $status = strtolower($value);

    $class = match (true) {
        str_contains($status, 'diterima'), str_contains($status, 'lolos'), str_contains($status, 'published'), str_contains($status, 'selesai') => 'badge badge--success',
        str_contains($status, 'cadangan') => 'badge badge--purple',
        str_contains($status, 'tidak'), str_contains($status, 'ditolak'), str_contains($status, 'rejected') => 'badge badge--danger',
        str_contains($status, 'draft') => 'badge badge--info',
        default => 'badge badge--warning',
    };
@endphp

<span class="{{ $class }}">{{ $value }}</span>
