@extends('layouts.app')

@section('page-title', 'System User Management')

@section('content')
<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">User</th>
                    <th>Associated Employee</th>
                    <th>Current Role</th>
                    <th class="text-end pe-4">Change Role</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr>
                    <td class="ps-4">
                        <h6 class="mb-0 fw-bold">{{ $user->username }}</h6>
                    </td>
                    <td>
                        @if($user->employee)
                            {{ $user->employee->first_name }} {{ $user->employee->last_name }}
                        @else
                            <span class="text-muted small">System Admin</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $user->role == 'superadmin' ? 'bg-danger' : ($user->role == 'admin' ? 'bg-primary' : 'bg-secondary') }} px-3 rounded-pill">
                            {{ strtoupper($user->role) }}
                        </span>
                    </td>
                    <td class="text-end pe-4">
                        <form action="{{ route('users.updateRole', $user) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <select name="role" onchange="this.form.submit()" class="form-select form-select-sm d-inline-block w-auto rounded-pill border-0 bg-light">
                                <option value="superadmin" {{ $user->role == 'superadmin' ? 'selected' : '' }}>Super Admin</option>
                                <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                <option value="employee" {{ $user->role == 'employee' ? 'selected' : '' }}>Employee</option>
                            </select>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
