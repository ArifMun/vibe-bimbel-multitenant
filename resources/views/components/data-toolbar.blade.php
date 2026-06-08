@props(['searchPlaceholder' => 'Search'])

<div class="data-toolbar mb-4">
    <div class="input-group" style="max-width: 360px;">
        <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
        <input class="form-control border-start-0" type="search" placeholder="{{ $searchPlaceholder }}">
    </div>
    <div class="d-flex flex-wrap gap-2">
        {{ $slot }}
    </div>
</div>
