@php
    $toneClass = match ($tone ?? 'primary') {
        'success' => 'is-success',
        'warning' => 'is-warning',
        'danger' => 'is-danger',
        'info' => 'is-info',
        'purple' => 'is-purple',
        default => 'is-primary',
    };
@endphp

<article class="stat-card {{ $toneClass }}">
    <div>
        <p>{{ $label }}</p>
        <strong>{{ $value }}</strong>
        <span>{{ $meta }}</span>
    </div>
    <div class="stat-card__icon">
        <iconify-icon icon="{{ $icon }}"></iconify-icon>
    </div>
</article>
