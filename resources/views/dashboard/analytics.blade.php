@extends('layouts.app')

@section('title', 'Analytics Dashboard')

@section('content')
    <x-page-header title="Analytics Dashboard" description="Traffic, acquisition, and conversion insights for SaaS reporting.">
        <button class="btn btn-primary"><i class="bi bi-file-earmark-arrow-down me-1"></i> Report</button>
    </x-page-header>

    <div class="row g-4 mb-4">
        @foreach ([
            ['label' => 'Sessions', 'value' => '184.2K', 'icon' => 'bi-graph-up', 'trend' => '+11.8%'],
            ['label' => 'Bounce Rate', 'value' => '32.4%', 'icon' => 'bi-arrow-left-right', 'trend' => '-4.1%'],
            ['label' => 'Avg. Duration', 'value' => '04:18', 'icon' => 'bi-clock', 'trend' => '+8.7%'],
            ['label' => 'Signups', 'value' => '6,842', 'icon' => 'bi-person-check', 'trend' => '+16.3%'],
        ] as $stat)
            <div class="col-sm-6 col-xl-3">
                <x-stat-card :label="$stat['label']" :value="$stat['value']" :icon="$stat['icon']" :trend="$stat['trend']" />
            </div>
        @endforeach
    </div>

    <div class="row g-4">
        <div class="col-xl-8">
            <x-section-card title="Traffic Sources" description="Channel performance over the last 7 months.">
                <div class="chart-box"><canvas id="trafficSourceChart"></canvas></div>
            </x-section-card>
        </div>
        <div class="col-xl-4">
            <x-section-card title="Top Channels">
                @foreach ([['Organic', 72], ['Referral', 54], ['Social', 38], ['Email', 28]] as [$name, $value])
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2"><span class="fw-semibold">{{ $name }}</span><span>{{ $value }}%</span></div>
                        <div class="progress progress-thin"><div class="progress-bar" style="width: {{ $value }}%"></div></div>
                    </div>
                @endforeach
            </x-section-card>
        </div>
    </div>
@endsection
