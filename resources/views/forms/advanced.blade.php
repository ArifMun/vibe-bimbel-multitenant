@extends('layouts.app')

@section('title', 'Advanced Forms')

@section('content')
    <x-page-header title="Advanced Forms" description="Input groups, switches, ranges, uploads, and repeatable settings." />

    <div class="row g-4">
        <div class="col-lg-6">
            <x-section-card title="Controls">
                <label class="form-label">Website</label>
                <div class="input-group mb-3">
                    <span class="input-group-text">https://</span>
                    <input class="form-control" placeholder="example.com">
                </div>
                <label class="form-label">Budget Range</label>
                <input type="range" class="form-range mb-3" min="0" max="100">
                <x-form.input name="document" label="Document Upload" type="file" />
                <div class="form-check form-switch mb-3"><input class="form-check-input" type="checkbox" checked><label class="form-check-label">Enable auto approval</label></div>
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox"><label class="form-check-label">Send summary email</label></div>
            </x-section-card>
        </div>
        <div class="col-lg-6">
            <x-section-card title="Preference Matrix">
                @foreach (['Dashboard access', 'Billing emails', 'Weekly reports', 'Security alerts'] as $item)
                    @php($key = \Illuminate\Support\Str::slug($item))
                    <div class="mini-card d-flex align-items-center justify-content-between mb-3">
                        <span class="fw-semibold">{{ $item }}</span>
                        <div class="btn-group" role="group">
                            <input type="radio" class="btn-check" name="{{ $key }}" id="{{ $key }}-yes" checked>
                            <label class="btn btn-outline-primary btn-sm" for="{{ $key }}-yes">On</label>
                            <input type="radio" class="btn-check" name="{{ $key }}" id="{{ $key }}-no">
                            <label class="btn btn-outline-primary btn-sm" for="{{ $key }}-no">Off</label>
                        </div>
                    </div>
                @endforeach
            </x-section-card>
        </div>
    </div>
@endsection
