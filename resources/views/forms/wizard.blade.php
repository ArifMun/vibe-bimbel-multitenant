@extends('layouts.app')

@section('title', 'Form Wizard')

@section('content')
    <x-page-header title="Form Wizard" description="Multi-step form layout for onboarding, checkout, or setup flows." />

    <x-section-card title="Company Setup">
        <div class="row g-4 mb-4">
            @foreach ([['1', 'Company'], ['2', 'Billing'], ['3', 'Review']] as $step)
                <div class="col-md-4"><div class="wizard-step {{ $loop->first ? 'active' : '' }}"><span class="wizard-step-number">{{ $step[0] }}</span><span class="fw-semibold">{{ $step[1] }}</span></div></div>
            @endforeach
        </div>
        <form method="POST" action="#">
            @csrf
            <div class="row">
                <div class="col-md-6"><x-form.input name="company" label="Company Name" placeholder="Acme Studio" /></div>
                <div class="col-md-6"><x-form.select name="plan" label="Plan" :options="['starter' => 'Starter', 'growth' => 'Growth', 'enterprise' => 'Enterprise']" /></div>
                <div class="col-md-6"><x-form.input name="billing_email" label="Billing Email" type="email" /></div>
                <div class="col-md-6"><x-form.input name="tax_id" label="Tax ID" /></div>
                <div class="col-12"><x-form.textarea name="summary" label="Setup Notes" /></div>
            </div>
            <div class="d-flex justify-content-between"><button class="btn btn-light" type="button">Previous</button><button class="btn btn-primary" type="submit">Continue</button></div>
        </form>
    </x-section-card>
@endsection
