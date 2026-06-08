@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
    <x-page-header title="Notifications" description="Notification center layout for system, billing, and account events.">
        <button class="btn btn-outline-primary"><i class="bi bi-check2-all me-1"></i> Mark All Read</button>
    </x-page-header>

    <div class="row g-4">
        <div class="col-xl-8">
            <x-section-card title="Inbox">
                <div class="vstack gap-3">
                    @foreach ([['bi-credit-card','Invoice paid','Acme Studio completed payment for INV-2048.','Active'],['bi-shield-lock','Security review','New login detected from Jakarta.','Pending'],['bi-cloud-check','Backup complete','Daily database backup completed successfully.','Active'],['bi-person-plus','New invitation','Maya invited 3 new teammates.','Inactive']] as $item)
                        <div class="mini-card d-flex gap-3">
                            <span class="stat-icon flex-shrink-0"><i class="bi {{ $item[0] }}"></i></span>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between gap-3"><div class="fw-semibold">{{ $item[1] }}</div><x-status-badge :status="$item[3]" /></div>
                                <p class="text-secondary mb-0">{{ $item[2] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </x-section-card>
        </div>
        <div class="col-xl-4">
            <x-section-card title="Notification Settings">
                @foreach (['Email digest', 'Billing alert', 'Security alert', 'Product updates'] as $setting)
                    <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" @checked(!$loop->last)><label class="form-check-label">{{ $setting }}</label></div>
                @endforeach
            </x-section-card>
        </div>
    </div>
@endsection
