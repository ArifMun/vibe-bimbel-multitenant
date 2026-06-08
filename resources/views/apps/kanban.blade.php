@extends('layouts.app')

@section('title', 'Kanban Board')

@section('content')
    <x-page-header title="Kanban Board" description="Simple project board pattern for tasks and workflow states.">
        <button class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Add Task</button>
    </x-page-header>

    <div class="row g-4">
        @foreach ([
            'Backlog' => ['Audit navigation states', 'Prepare seed data', 'Review settings copy'],
            'In Progress' => ['Build invoice print style', 'Refine chart colors'],
            'Done' => ['Create layout partials', 'Add auth screens'],
        ] as $column => $tasks)
            <div class="col-lg-4">
                <div class="kanban-column">
                    <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h6 fw-bold mb-0">{{ $column }}</h2><span class="badge text-bg-secondary">{{ count($tasks) }}</span></div>
                    <div class="vstack gap-3">
                        @foreach ($tasks as $task)
                            <div class="kanban-card">
                                <div class="fw-semibold mb-2">{{ $task }}</div>
                                <small class="text-secondary"><i class="bi bi-clock me-1"></i> Due this week</small>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
