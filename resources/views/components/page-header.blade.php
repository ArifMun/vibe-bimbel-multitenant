@props(['title', 'description' => null])

<div class="page-header">
    <div>
        <h1 class="h4 fw-bold mb-1">{{ $title }}</h1>
        @if ($description)
            <p class="text-secondary mb-0">{{ $description }}</p>
        @endif
    </div>
    @if (trim($slot))
        <div class="mt-3 mt-md-0">{{ $slot }}</div>
    @endif
</div>
