@props(['title', 'description' => null])

<section {{ $attributes->class('app-card p-4 h-100') }}>
    <div class="mb-3">
        <h2 class="h5 fw-bold mb-1">{{ $title }}</h2>
        @if ($description)
            <p class="text-secondary mb-0">{{ $description }}</p>
        @endif
    </div>
    {{ $slot }}
</section>
