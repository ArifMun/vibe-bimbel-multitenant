<nav class="topbar sticky-top">
    <div class="container-fluid px-3 px-lg-4">
        <div class="d-flex align-items-center justify-content-between py-3">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                    <i class="bi bi-list"></i>
                </button>
                <button class="btn btn-light d-none d-lg-inline-flex" type="button" id="sidebarToggle" data-bs-toggle="tooltip" data-bs-title="Toggle sidebar">
                    <i class="bi bi-layout-sidebar-inset"></i>
                </button>
                <div>
                    <div class="fw-bold">@yield('title', 'Dashboard')</div>
                    <small class="text-secondary">
                        {{ auth()->user()->isSuperAdmin() ? 'Super Admin · Global platform' : (auth()->user()->tenant?->name ?? 'Tenant belum dipilih') }}
                    </small>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-light" type="button" data-bs-toggle="offcanvas" data-bs-target="#appearancePanel" aria-controls="appearancePanel" aria-label="Appearance settings">
                    <i class="bi bi-palette"></i>
                </button>
                <a class="d-flex align-items-center gap-2 text-dark" href="{{ route('profile.index') }}">
                    <span class="avatar avatar-sm">
                        @if (auth()->user()->photoUrl())
                            <img src="{{ auth()->user()->photoUrl() }}" alt="{{ auth()->user()->name }}">
                        @else
                            {{ auth()->user()->initials() }}
                        @endif
                    </span>
                    <span class="d-none d-md-inline fw-semibold">{{ auth()->user()->name }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button class="btn btn-outline-danger" type="submit">
                        <i class="bi bi-box-arrow-right me-1"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<div class="offcanvas offcanvas-end" tabindex="-1" id="appearancePanel" aria-labelledby="appearancePanelLabel">
    <div class="offcanvas-header">
        <div>
            <h5 class="offcanvas-title fw-bold" id="appearancePanelLabel">Appearance</h5>
            <small class="text-secondary">Customize sidebar color.</small>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div class="mb-4">
            <label class="form-label" for="sidebarColorPicker">Sidebar color</label>
            <input class="form-control form-control-color w-100" id="sidebarColorPicker" type="color" value="#111827" title="Choose sidebar color">
        </div>

        <div class="mb-4">
            <div class="form-label">Presets</div>
            <div class="sidebar-color-presets">
                @foreach ([
                    '#111827' => 'Ink',
                    '#172033' => 'Midnight',
                    '#1e1b4b' => 'Indigo',
                    '#122c39' => 'Cyan',
                ] as $color => $label)
                    <button class="sidebar-color-swatch" type="button" data-sidebar-color="{{ $color }}" style="background: {{ $color }}" aria-label="{{ $label }}"></button>
                @endforeach
            </div>
        </div>

        <button class="btn btn-light w-100 mt-4" type="button" id="resetSidebarColor">
            <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Color
        </button>
    </div>
</div>
