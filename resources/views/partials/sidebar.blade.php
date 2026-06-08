@php
    $user = auth()->user();
    $isSuperAdmin = $user?->isSuperAdmin() ?? false;

    $globalMenus = [
        [
            'label' => 'Dashboard',
            'icon' => 'bi-speedometer2',
            'route' => 'dashboard',
        ],
        [
            'label' => 'Kelola Tenant',
            'icon' => 'bi-buildings',
            'route' => 'platform.tenants.index',
            'permission' => 'tenants.manage',
        ],
        [
            'label' => 'Role & Permission',
            'icon' => 'bi-shield-lock',
            'route' => 'admin.user-access.index',
            'permission' => 'users.manage',
        ],
    ];

    $tenantMenus = [
        [
            'label' => 'Dashboard',
            'icon' => 'bi-speedometer2',
            'route' => 'dashboard',
        ],
        [
            'label' => 'Role & Permission',
            'icon' => 'bi-shield-lock',
            'route' => 'admin.user-access.index',
            'permission' => 'users.manage',
        ],
        [
            'label' => 'Tenant',
            'icon' => 'bi-building-gear',
            'route' => 'master-data.tenant.edit',
            'permission' => 'tenants.manage',
        ],
        [
            'label' => 'User',
            'icon' => 'bi-people',
            'route' => 'master-data.users.index',
            'active' => 'master-data.users.*',
            'permission' => 'users.manage',
        ],
        [
            'label' => 'Cabang',
            'icon' => 'bi-buildings',
            'route' => 'master-data.branches.index',
            'active' => 'master-data.branches.*',
            'permission' => 'branches.manage',
        ],
        [
            'label' => 'Siswa',
            'icon' => 'bi-mortarboard',
            'route' => 'master-data.students.index',
            'active' => 'master-data.students.*',
            'permission' => 'students.manage',
        ],
        [
            'label' => 'Orang Tua',
            'icon' => 'bi-person-hearts',
            'route' => 'master-data.parents.index',
            'active' => 'master-data.parents.*',
            'permission' => 'parents.manage',
        ],
        [
            'label' => 'Tutor',
            'icon' => 'bi-person-workspace',
            'route' => 'master-data.tutors.index',
            'active' => 'master-data.tutors.*',
            'permission' => 'tutors.manage',
        ],
        [
            'label' => 'Program',
            'icon' => 'bi-journal-bookmark',
            'route' => 'academic.programs.index',
            'active' => 'academic.programs.*',
            'permission' => 'programs.manage',
        ],
        [
            'label' => 'Mapel',
            'icon' => 'bi-book',
            'route' => 'academic.subjects.index',
            'active' => 'academic.subjects.*',
            'permission' => 'programs.manage',
        ],
        [
            'label' => 'Ruangan',
            'icon' => 'bi-door-open',
            'route' => 'academic.rooms.index',
            'active' => 'academic.rooms.*',
            'permission' => 'classes.manage',
        ],
        [
            'label' => 'Kelas',
            'icon' => 'bi-easel',
            'route' => 'academic.classes.index',
            'active' => 'academic.classes.*',
            'permission' => 'classes.manage',
        ],
        [
            'label' => 'Jadwal',
            'icon' => 'bi-calendar-week',
            'route' => 'scheduling.schedules.index',
            'active' => 'scheduling.schedules.*',
            'permission' => 'schedules.manage',
        ],
        [
            'label' => 'Sesi',
            'icon' => 'bi-calendar-check',
            'route' => 'scheduling.sessions.index',
            'active' => 'scheduling.sessions.*',
            'permission' => 'schedules.view',
            'can' => ($user?->hasPermission('schedules.manage') ?? false) || (bool) $user?->tutor,
        ],
        [
            'label' => 'Presensi',
            'icon' => 'bi-clipboard-check',
            'route' => 'attendance.records.index',
            'active' => 'attendance.records.*',
            'permission' => 'attendance.manage',
        ],
        [
            'label' => 'Presensi Saya',
            'icon' => 'bi-geo-alt',
            'route' => 'attendance.self.index',
            'active' => 'attendance.self.*',
            'permission' => 'attendance.self',
        ],
    ];

    $menus = $isSuperAdmin ? $globalMenus : $tenantMenus;
@endphp

<div class="sidebar-brand d-flex align-items-center gap-3 mb-4">
    <span class="avatar sidebar-brand-icon">BM</span>
    <div class="sidebar-label">
        <div class="fw-bold text-white">Bimbel</div>
        <small class="text-white-50">{{ $isSuperAdmin ? 'Platform Admin' : 'Tenant Admin' }}</small>
    </div>
</div>

<div class="sidebar-section-label sidebar-label">{{ $isSuperAdmin ? 'Super Admin' : 'Modul 7' }}</div>

<nav class="nav flex-column gap-1">
    @foreach ($menus as $menu)
        @continue(isset($menu['permission']) && ! $user?->hasPermission($menu['permission']))
        @continue(isset($menu['can']) && ! $menu['can'])
        <a class="nav-link {{ request()->routeIs($menu['active'] ?? $menu['route']) ? 'active' : '' }}" href="{{ route($menu['route']) }}">
            <i class="bi {{ $menu['icon'] }}"></i>
            <span class="sidebar-label">{{ $menu['label'] }}</span>
        </a>
    @endforeach

    <a class="nav-link {{ request()->routeIs('profile.index') ? 'active' : '' }}" href="{{ route('profile.index') }}">
        <i class="bi bi-person-badge"></i>
        <span class="sidebar-label">Profile</span>
    </a>
</nav>

<div class="sidebar-footer mt-auto pt-4">
    <div class="sidebar-status-card">
        <div class="d-flex align-items-center gap-2 mb-2">
            <span class="status-dot success"></span>
            <span class="small text-white-50">{{ $isSuperAdmin ? 'Global Access' : 'Tenant Access' }}</span>
        </div>
        <div class="d-flex align-items-center justify-content-between gap-2">
            <span class="fw-semibold text-white">{{ $isSuperAdmin ? 'Super Admin' : 'Ready' }}</span>
            <span class="sidebar-version">{{ $isSuperAdmin ? 'SA' : 'M7' }}</span>
        </div>
    </div>
</div>
