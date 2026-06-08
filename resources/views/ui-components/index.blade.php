@extends('layouts.app')

@section('title', 'UI Components')

@section('content')
    <x-page-header title="UI Components" description="Reusable building blocks for forms, tables, dashboards, and settings pages.">
        <button class="btn btn-outline-primary"><i class="bi bi-sliders me-1"></i> Customize</button>
    </x-page-header>

    <div class="row g-4">
        <div class="col-12">
            <x-section-card title="Natural Palette" description="Ganti nilai CSS variable di resources/css/app.css untuk menyesuaikan brand.">
                <div class="row g-3">
                    @foreach ([
                        ['name' => 'Primary', 'var' => '--app-primary', 'color' => 'var(--app-primary)'],
                        ['name' => 'Accent', 'var' => '--app-accent', 'color' => 'var(--app-accent)'],
                        ['name' => 'Sidebar', 'var' => '--app-sidebar', 'color' => 'var(--app-sidebar)'],
                        ['name' => 'Body', 'var' => '--app-body', 'color' => 'var(--app-body)'],
                        ['name' => 'Border', 'var' => '--app-border', 'color' => 'var(--app-border)'],
                        ['name' => 'Surface Soft', 'var' => '--app-surface-soft', 'color' => 'var(--app-surface-soft)'],
                    ] as $swatch)
                        <div class="col-6 col-md-4 col-xl-2">
                            <div class="color-swatch mb-2" style="background: {{ $swatch['color'] }}"></div>
                            <div class="fw-semibold small">{{ $swatch['name'] }}</div>
                            <code class="small">{{ $swatch['var'] }}</code>
                        </div>
                    @endforeach
                </div>
            </x-section-card>
        </div>

        <div class="col-12">
            <div class="row g-4">
                @foreach ([
                    ['label' => 'Net Sales', 'value' => '$28.4K', 'icon' => 'bi-wallet2', 'trend' => '+8.1%'],
                    ['label' => 'Open Tickets', 'value' => '32', 'icon' => 'bi-life-preserver', 'trend' => '-3.4%'],
                    ['label' => 'New Leads', 'value' => '148', 'icon' => 'bi-person-plus', 'trend' => '+12.2%'],
                ] as $stat)
                    <div class="col-md-4">
                        <x-stat-card :label="$stat['label']" :value="$stat['value']" :icon="$stat['icon']" :trend="$stat['trend']" />
                    </div>
                @endforeach
            </div>
        </div>

        <div class="col-lg-6">
            <x-section-card title="Buttons, Alerts, Badges">
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <button class="btn btn-primary">Primary</button>
                    <button class="btn btn-outline-primary">Outline</button>
                    <button class="btn btn-info text-white">Accent</button>
                    <button class="btn btn-light">Light</button>
                </div>
                <div class="alert alert-success">Success alert example with softer Bootstrap styling.</div>
                <x-status-badge status="Active" />
                <x-status-badge status="Pending" />
                <x-status-badge status="Inactive" />
            </x-section-card>
        </div>
        <div class="col-lg-6">
            <x-section-card title="Tabs">
                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#overview" type="button">Overview</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#details" type="button">Details</button></li>
                </ul>
                <div class="tab-content pt-3">
                    <div class="tab-pane fade show active" id="overview">Reusable tab content area.</div>
                    <div class="tab-pane fade" id="details">Secondary content for detail views.</div>
                </div>
            </x-section-card>
        </div>
        <div class="col-lg-6">
            <x-section-card title="Accordion">
                <div class="accordion" id="componentAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">Reusable partials</button></h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#componentAccordion"><div class="accordion-body">Layout dibagi menjadi partial agar mudah dicustom.</div></div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">Bootstrap only</button></h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#componentAccordion"><div class="accordion-body">Tidak memakai Tailwind atau template admin berbayar.</div></div>
                    </div>
                </div>
            </x-section-card>
        </div>
        <div class="col-lg-6">
            <x-section-card title="Modal, Toast, Pagination">
                <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#exampleModal">Open Modal</button>
                <button class="btn btn-outline-primary mb-3" onclick="bootstrap.Toast.getOrCreateInstance(document.getElementById('liveToast')).show()">Show Toast</button>
                <ul class="pagination mb-0">
                    <li class="page-item disabled"><span class="page-link">Prev</span></li>
                    <li class="page-item active"><span class="page-link">1</span></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                </ul>
            </x-section-card>
        </div>

        <div class="col-lg-6">
            <x-section-card title="Data Toolbar" description="Pattern umum untuk list page dan table page.">
                <x-data-toolbar search-placeholder="Search records">
                    <button class="btn btn-light"><i class="bi bi-calendar3 me-1"></i> Date</button>
                    <button class="btn btn-light"><i class="bi bi-funnel me-1"></i> Filter</button>
                    <button class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Create</button>
                </x-data-toolbar>
                <div class="mini-card d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-semibold">Monthly report</div>
                        <small class="text-secondary">Updated 12 minutes ago</small>
                    </div>
                    <x-status-badge status="Active" />
                </div>
            </x-section-card>
        </div>

        <div class="col-lg-6">
            <x-section-card title="Empty State" description="Cocok untuk data kosong, first-run setup, atau hasil filter.">
                <x-empty-state title="No projects yet" description="Create the first project to start organizing your workspace." icon="bi-folder-plus">
                    <button class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Create Project</button>
                </x-empty-state>
            </x-section-card>
        </div>

        <div class="col-lg-6">
            <x-section-card title="Settings List" description="Komponen sederhana untuk halaman konfigurasi.">
                <div class="vstack gap-3">
                    @foreach ([
                        ['title' => 'Email notifications', 'desc' => 'Send operational updates to admins.'],
                        ['title' => 'Two-factor login', 'desc' => 'Require extra verification for users.'],
                        ['title' => 'Audit log', 'desc' => 'Track important account actions.'],
                    ] as $setting)
                        <div class="mini-card d-flex justify-content-between gap-3">
                            <div>
                                <div class="fw-semibold">{{ $setting['title'] }}</div>
                                <small class="text-secondary">{{ $setting['desc'] }}</small>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" @checked($loop->first)>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-section-card>
        </div>

        <div class="col-lg-6">
            <x-section-card title="Timeline" description="Activity pattern untuk dashboard dan detail page.">
                <div class="vstack gap-3">
                    @foreach ([
                        ['dot' => 'success', 'title' => 'Payment received', 'time' => '5 minutes ago'],
                        ['dot' => 'warning', 'title' => 'Invoice waiting approval', 'time' => '18 minutes ago'],
                        ['dot' => 'danger', 'title' => 'Failed login attempt', 'time' => '42 minutes ago'],
                    ] as $item)
                        <div class="d-flex gap-3">
                            <span class="status-dot {{ $item['dot'] }} mt-2"></span>
                            <div>
                                <div class="fw-semibold">{{ $item['title'] }}</div>
                                <small class="text-secondary">{{ $item['time'] }}</small>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-section-card>
        </div>

        <div class="col-12">
            <x-section-card title="Pricing Cards" description="Reusable plan cards untuk billing, subscription, atau package selection.">
                <div class="row g-4">
                    @foreach ([
                        ['name' => 'Starter', 'price' => '$19', 'featured' => false],
                        ['name' => 'Growth', 'price' => '$49', 'featured' => true],
                        ['name' => 'Enterprise', 'price' => '$149', 'featured' => false],
                    ] as $plan)
                        <div class="col-md-4">
                            <div class="pricing-card {{ $plan['featured'] ? 'featured' : '' }} h-100">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <h3 class="h5 fw-bold mb-1">{{ $plan['name'] }}</h3>
                                        <p class="text-secondary mb-0">For growing teams</p>
                                    </div>
                                    @if ($plan['featured'])
                                        <span class="badge text-bg-primary">Popular</span>
                                    @endif
                                </div>
                                <div class="display-6 fw-bold mb-3">{{ $plan['price'] }}<span class="fs-6 text-secondary">/mo</span></div>
                                <ul class="list-check mb-4">
                                    <li>Dashboard access</li>
                                    <li>Team management</li>
                                    <li>Email support</li>
                                </ul>
                                <button class="btn {{ $plan['featured'] ? 'btn-primary' : 'btn-outline-primary' }} w-100">Choose Plan</button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-section-card>
        </div>

        <div class="col-lg-6">
            <x-section-card title="Stepper & Progress" description="Useful for onboarding and setup flows.">
                <div class="vstack gap-3 mb-4">
                    @foreach ([['1', 'Workspace', true], ['2', 'Team', true], ['3', 'Billing', false]] as $step)
                        <div class="wizard-step {{ $step[2] ? 'active' : '' }}">
                            <span class="wizard-step-number">{{ $step[0] }}</span>
                            <span class="fw-semibold">{{ $step[1] }}</span>
                        </div>
                    @endforeach
                </div>
                @foreach ([['Profile completion', 82], ['Security score', 64], ['Billing setup', 36]] as $progress)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2"><span class="fw-semibold">{{ $progress[0] }}</span><span>{{ $progress[1] }}%</span></div>
                        <div class="progress progress-thin"><div class="progress-bar" style="width: {{ $progress[1] }}%"></div></div>
                    </div>
                @endforeach
            </x-section-card>
        </div>

        <div class="col-lg-6">
            <x-section-card title="Action Menu & Avatars" description="Small patterns for dense admin rows and cards.">
                <div class="component-preview d-flex flex-column gap-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="fw-semibold">Project Phoenix</div>
                            <small class="text-secondary">12 members assigned</small>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-light" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="#"><i class="bi bi-pencil me-2"></i>Edit</a></li>
                                <li><a class="dropdown-item" href="#"><i class="bi bi-files me-2"></i>Duplicate</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="#"><i class="bi bi-trash me-2"></i>Delete</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="avatar-stack">
                            <span class="avatar">NA</span>
                            <span class="avatar">RA</span>
                            <span class="avatar">MY</span>
                            <span class="avatar">+4</span>
                        </div>
                        <button class="btn btn-outline-primary btn-sm">Manage Team</button>
                    </div>
                </div>
            </x-section-card>
        </div>

        <div class="col-lg-6">
            <x-section-card title="Callout & File Cards" description="Soft containers for helper messages and uploaded assets.">
                <div class="soft-callout mb-3">
                    <div class="d-flex gap-3">
                        <span class="stat-icon flex-shrink-0"><i class="bi bi-lightbulb"></i></span>
                        <div>
                            <div class="fw-semibold">Setup recommendation</div>
                            <p class="text-secondary mb-0">Use CSS variables for brand changes so every component follows the same palette.</p>
                        </div>
                    </div>
                </div>
                @foreach (['proposal.pdf', 'brand-guideline.zip'] as $file)
                    <div class="mini-card d-flex justify-content-between align-items-center mb-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="stat-icon"><i class="bi bi-file-earmark"></i></span>
                            <div><div class="fw-semibold">{{ $file }}</div><small class="text-secondary">2.4 MB</small></div>
                        </div>
                        <button class="btn btn-light btn-sm"><i class="bi bi-download"></i></button>
                    </div>
                @endforeach
            </x-section-card>
        </div>

        <div class="col-lg-6">
            <x-section-card title="Loading & Notification States" description="Skeleton, unread indicator, and compact notification row.">
                <div class="mini-card d-flex gap-3 mb-3 position-relative">
                    <span class="notification-dot"></span>
                    <span class="stat-icon flex-shrink-0"><i class="bi bi-bell"></i></span>
                    <div>
                        <div class="fw-semibold">New approval request</div>
                        <small class="text-secondary">Finance team needs your review.</small>
                    </div>
                </div>
                <div class="component-preview">
                    <div class="placeholder-glow">
                        <span class="placeholder col-7 mb-3"></span>
                        <span class="placeholder col-4 mb-3"></span>
                        <span class="placeholder col-12"></span>
                        <span class="placeholder col-10"></span>
                    </div>
                </div>
            </x-section-card>
        </div>
    </div>

    <div class="modal fade" id="exampleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Example Modal</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">Modal siap dipakai untuk konfirmasi, form pendek, atau detail data.</div>
                <div class="modal-footer"><button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button><button type="button" class="btn btn-primary">Save</button></div>
            </div>
        </div>
    </div>

    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="liveToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header"><strong class="me-auto">Laravel Admin</strong><button type="button" class="btn-close" data-bs-dismiss="toast"></button></div>
            <div class="toast-body">Toast notification is ready.</div>
        </div>
    </div>
@endsection
