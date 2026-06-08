@props(['title', 'description' => null, 'icon' => 'bi-inbox'])

<div class="empty-state">
    <span class="empty-state-icon mb-3"><i class="bi {{ $icon }}"></i></span>
    <h2 class="h5 fw-bold mb-1">{{ $title }}</h2>
    @if ($description)
        <p class="text-secondary mb-3">{{ $description }}</p>
    @endif
    @if (trim($slot))
        {{ $slot }}
    @endif
</div>
