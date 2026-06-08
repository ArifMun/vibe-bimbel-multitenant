@extends('layouts.app')

@section('title', 'Data Tables')

@section('content')
    <x-page-header title="Data Tables" description="Data-table style layout with search, filters, bulk actions, and pagination.">
        <button class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Record</button>
    </x-page-header>

    <x-section-card title="Customer Records">
        <x-data-toolbar search-placeholder="Search customers">
            <button class="btn btn-light"><i class="bi bi-funnel me-1"></i> Segment</button>
            <button class="btn btn-light"><i class="bi bi-download me-1"></i> Export</button>
            <button class="btn btn-light"><i class="bi bi-three-dots"></i></button>
        </x-data-toolbar>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead><tr><th><input type="checkbox" class="form-check-input"></th><th>Customer</th><th>Plan</th><th>MRR</th><th>Health</th><th class="text-end">Action</th></tr></thead>
                <tbody>
                    @foreach ([['Nadia Putri','Growth','$840','Active'],['Raka Pratama','Starter','$220','Pending'],['Maya Santoso','Enterprise','$2,400','Active'],['Dimas Wijaya','Starter','$180','Inactive']] as $row)
                        <tr>
                            <td><input type="checkbox" class="form-check-input"></td>
                            <td><div class="fw-semibold">{{ $row[0] }}</div><small class="text-secondary">{{ strtolower(str_replace(' ', '.', $row[0])) }}@example.com</small></td>
                            <td>{{ $row[1] }}</td>
                            <td>{{ $row[2] }}</td>
                            <td><x-status-badge :status="$row[3]" /></td>
                            <td class="text-end"><button class="btn btn-light btn-sm"><i class="bi bi-three-dots"></i></button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <nav class="mt-4"><ul class="pagination mb-0"><li class="page-item disabled"><span class="page-link">Previous</span></li><li class="page-item active"><span class="page-link">1</span></li><li class="page-item"><a class="page-link" href="#">2</a></li><li class="page-item"><a class="page-link" href="#">Next</a></li></ul></nav>
    </x-section-card>
@endsection
