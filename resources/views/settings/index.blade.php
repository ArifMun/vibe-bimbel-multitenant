@extends('layouts.app')

@section('title', 'Settings')

@section('content')
    <div class="app-card p-4">
        <h1 class="h4 fw-bold mb-4">Settings</h1>
        <form method="POST" action="#">
            @csrf
            <x-form.input name="app_name" label="Application Name" value="Laravel Admin" />
            <x-form.select name="timezone" label="Timezone" value="Asia/Jakarta" :options="['Asia/Jakarta' => 'Asia/Jakarta', 'UTC' => 'UTC', 'Asia/Singapore' => 'Asia/Singapore']" />
            <x-form.checkbox name="maintenance_alert" label="Enable maintenance alerts" checked />
            <button class="btn btn-primary" type="submit">Save Settings</button>
        </form>
    </div>
@endsection
