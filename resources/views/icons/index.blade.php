@extends('layouts.app')

@section('title', 'Icons')

@section('content')
    @php
        $categories = [
            'Navigation' => ['speedometer2', 'house', 'list', 'grid-1x2', 'window-stack', 'layout-sidebar-inset', 'arrows-fullscreen', 'box-arrow-right', 'three-dots', 'chevron-down', 'chevron-right', 'arrow-left', 'arrow-right', 'search'],
            'Users' => ['person', 'person-badge', 'person-circle', 'person-plus', 'person-check', 'people', 'people-fill', 'shield-check', 'key', 'lock', 'unlock', 'fingerprint'],
            'Actions' => ['plus-lg', 'pencil', 'trash', 'save', 'download', 'upload', 'send', 'printer', 'copy', 'clipboard', 'check2', 'x-lg', 'funnel', 'sliders', 'gear'],
            'Data' => ['table', 'bar-chart', 'graph-up', 'pie-chart', 'activity', 'database', 'server', 'cloud-check', 'hdd-stack', 'folder', 'file-earmark', 'file-earmark-text'],
            'Commerce' => ['cart', 'cart-check', 'bag-check', 'basket', 'box-seam', 'cash-stack', 'credit-card', 'receipt', 'wallet2', 'truck', 'tag', 'shop'],
            'Status' => ['bell', 'bell-fill', 'info-circle', 'check-circle', 'exclamation-triangle', 'x-circle', 'clock', 'calendar3', 'flag', 'star', 'heart', 'bookmark'],
        ];
    @endphp

    <x-page-header title="Icons" description="Browse Bootstrap Icons untuk menu, button, card, status, dan custom module.">
        <a class="btn btn-outline-primary" href="https://icons.getbootstrap.com/" target="_blank" rel="noopener">
            <i class="bi bi-box-arrow-up-right me-1"></i> Full Library
        </a>
    </x-page-header>

    <div class="app-card p-4 mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-lg-6">
                <label class="form-label" for="iconSearch">Search icon</label>
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                    <input class="form-control border-start-0" id="iconSearch" type="search" placeholder="Search: user, chart, invoice, settings">
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <label class="form-label" for="iconCategory">Category</label>
                <select class="form-select" id="iconCategory">
                    <option value="all">All categories</option>
                    @foreach (array_keys($categories) as $category)
                        <option value="{{ Str::slug($category) }}">{{ $category }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-lg-3">
                <label class="form-label" for="iconSizePreview">Preview size</label>
                <select class="form-select" id="iconSizePreview">
                    <option value="normal">Normal</option>
                    <option value="large">Large</option>
                    <option value="xlarge">Extra large</option>
                </select>
            </div>
        </div>
    </div>

    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="iconCopyToast" class="toast" role="alert" aria-live="polite" aria-atomic="true">
            <div class="toast-header">
                <strong class="me-auto">Icon copied</strong>
                <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">Class icon berhasil dicopy.</div>
        </div>
    </div>

    <div class="icon-grid" id="iconGrid">
        @foreach ($categories as $category => $icons)
            @foreach ($icons as $icon)
                @php($class = 'bi bi-' . $icon)
                <button
                    class="icon-picker-card"
                    type="button"
                    data-icon-name="{{ $icon }}"
                    data-icon-category="{{ Str::slug($category) }}"
                    data-icon-class="{{ $class }}"
                    data-copy-icon
                >
                    <i class="{{ $class }}"></i>
                    <span>{{ $icon }}</span>
                    <code>{{ $class }}</code>
                </button>
            @endforeach
        @endforeach
    </div>

    <div class="mt-4 d-none" id="iconEmptyState">
        <x-empty-state title="No icons found" description="Try another keyword or choose all categories." icon="bi-search" />
    </div>
@endsection
