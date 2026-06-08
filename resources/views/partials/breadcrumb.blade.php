@php
    $breadcrumbs = $breadcrumbs ?? [
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => trim($__env->yieldContent('title', 'Dashboard')), 'url' => null],
    ];
@endphp

<nav aria-label="breadcrumb">
    <ol class="breadcrumb mb-4">
        @foreach ($breadcrumbs as $item)
            @if ($loop->last || empty($item['url']))
                <li class="breadcrumb-item active" aria-current="page">{{ $item['label'] }}</li>
            @else
                <li class="breadcrumb-item"><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
            @endif
        @endforeach
    </ol>
</nav>
