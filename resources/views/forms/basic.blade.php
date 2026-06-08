@extends('layouts.app')

@section('title', 'Basic Forms')

@section('content')
    <x-page-header title="Basic Forms" description="Reusable Bootstrap form controls with Laravel error states." />

    <div class="row g-4">
        <div class="col-xl-8">
            <x-section-card title="Account Form">
                <form method="POST" action="#" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-6"><x-form.input name="first_name" label="First Name" placeholder="Nadia" /></div>
                        <div class="col-md-6"><x-form.input name="last_name" label="Last Name" placeholder="Putri" /></div>
                        <div class="col-md-6"><x-form.input name="email" label="Email" type="email" placeholder="name@example.com" /></div>
                        <div class="col-md-6"><x-form.input name="phone" label="Phone" placeholder="+62 812 0000 0000" /></div>
                        <div class="col-md-6"><x-form.select name="department" label="Department" :options="['product' => 'Product', 'sales' => 'Sales', 'finance' => 'Finance']" /></div>
                        <div class="col-md-6"><x-form.input name="birthday" label="Birthday" type="date" /></div>
                        <div class="col-12"><x-form.textarea name="notes" label="Notes" placeholder="Internal notes" /></div>
                    </div>
                    <x-form.checkbox name="active" label="Mark as active" checked />
                    <button class="btn btn-primary">Save</button>
                    <button class="btn btn-light" type="reset">Reset</button>
                </form>
            </x-section-card>
        </div>
        <div class="col-xl-4">
            <x-section-card title="Validation Example">
                <div class="alert alert-warning">Gunakan <code>@@error</code> di komponen form untuk menampilkan error Laravel.</div>
                <x-form.input name="invalid_demo" label="Field with Error Style" value="Example" class="is-invalid" />
            </x-section-card>
        </div>
    </div>
@endsection
