@props(['label', 'value', 'icon' => 'bi-activity', 'trend' => null])

<div class="app-card stat-card p-4 h-100">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <p class="text-secondary mb-1">{{ $label }}</p>
            <h2 class="h4 fw-bold mb-0">{{ $value }}</h2>
        </div>
        <span class="stat-icon"><i class="bi {{ $icon }}"></i></span>
    </div>
    @if ($trend)
        <div class="d-flex align-items-center justify-content-between mt-3">
            <span class="badge text-bg-success">{{ $trend }}</span>
            <small class="text-secondary">vs last month</small>
        </div>
        <div class="progress progress-thin mt-3">
            <div class="progress-bar" style="width: {{ str_contains($trend, '18') ? '82' : (str_contains($trend, '9') ? '68' : '56') }}%"></div>
        </div>
    @endif
</div>
