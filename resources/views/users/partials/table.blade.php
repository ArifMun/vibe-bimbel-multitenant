@php
    $users = [
        ['name' => 'Nadia Putri', 'email' => 'nadia@example.com', 'role' => 'Admin', 'status' => 'Active'],
        ['name' => 'Raka Pratama', 'email' => 'raka@example.com', 'role' => 'Manager', 'status' => 'Active'],
        ['name' => 'Maya Santoso', 'email' => 'maya@example.com', 'role' => 'Editor', 'status' => 'Pending'],
        ['name' => 'Dimas Wijaya', 'email' => 'dimas@example.com', 'role' => 'Viewer', 'status' => 'Inactive'],
    ];
@endphp

<div class="table-responsive">
    <table class="table align-middle mb-0">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th class="text-end">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td class="fw-semibold">{{ $user['name'] }}</td>
                    <td>{{ $user['email'] }}</td>
                    <td>{{ $user['role'] }}</td>
                    <td><x-status-badge :status="$user['status']" /></td>
                    <td class="text-end">
                        <a class="btn btn-light btn-sm" href="{{ route('users.edit') }}"><i class="bi bi-pencil"></i></a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
