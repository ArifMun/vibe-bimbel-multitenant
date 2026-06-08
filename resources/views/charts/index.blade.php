@extends('layouts.app')

@section('title', 'Charts')

@section('content')
    <x-page-header title="Charts" description="Chart.js examples for line, bar, and doughnut-style dashboard cards." />

    <div class="row g-4">
        <div class="col-xl-8"><x-section-card title="Revenue Trend"><div class="chart-box"><canvas id="chartLine"></canvas></div></x-section-card></div>
        <div class="col-xl-4"><x-section-card title="Plan Split"><div class="chart-box"><canvas id="chartDoughnut"></canvas></div></x-section-card></div>
        <div class="col-12"><x-section-card title="Regional Sales"><div class="chart-box"><canvas id="chartBar"></canvas></div></x-section-card></div>
    </div>
@endsection
