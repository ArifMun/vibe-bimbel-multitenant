@extends('layouts.app')

@section('title', 'Basic Tables')

@section('content')
    <x-page-header title="Basic Tables" description="Simple responsive table patterns for common CRUD screens." />

    <div class="row g-4">
        <div class="col-xl-8">
            <x-section-card title="Striped Table">
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead><tr><th>Invoice</th><th>Client</th><th>Amount</th><th>Status</th></tr></thead>
                        <tbody>
                            @foreach ([['INV-2048','PT Sinar Data','$2,840','Active'],['INV-2049','Acme Studio','$1,280','Pending'],['INV-2050','Northwind','$4,120','Inactive']] as $row)
                                <tr><td class="fw-semibold">{{ $row[0] }}</td><td>{{ $row[1] }}</td><td>{{ $row[2] }}</td><td><x-status-badge :status="$row[3]" /></td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </x-section-card>
        </div>
        <div class="col-xl-4">
            <x-section-card title="Compact Table">
                <table class="table table-sm align-middle mb-0">
                    <tbody>
                        @foreach (['API', 'Database', 'Queue', 'Storage'] as $service)
                            <tr><td class="fw-semibold">{{ $service }}</td><td class="text-end"><span class="status-dot success me-1"></span> Online</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </x-section-card>
        </div>
    </div>
@endsection
