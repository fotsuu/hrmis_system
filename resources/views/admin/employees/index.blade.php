@extends('layouts.app')

@section('page-title', 'Employee Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 content-header">
    <h4 class="fw-bold mb-0">Total Employees: {{ $employees->count() }}</h4>
    <a href="{{ route('employees.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus-fill me-2"></i> Add New Employee
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="card overflow-hidden border-0 shadow-lg" style="border-radius: 24px;">
    <div class="card-header border-0 bg-white p-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0 text-success"><i class="bi bi-people-fill me-2"></i> Employee Directory</h5>
            <p class="text-muted small mb-0">Manage all registered cooperative personnel</p>
        </div>
        <span class="badge bg-success bg-opacity-10 text-success px-4 py-2 rounded-pill fw-bold">Total: {{ $employees->count() }} Employees</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="border-collapse: separate; border-spacing: 0;">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4 py-3 text-uppercase text-muted small fw-bold" style="letter-spacing: 1px;">Name</th>
                    <th class="py-3 text-uppercase text-muted small fw-bold" style="letter-spacing: 1px;">Position</th>
                    <th class="py-3 text-uppercase text-muted small fw-bold" style="letter-spacing: 1px;">Status</th>
                    <th class="py-3 text-uppercase text-muted small fw-bold" style="letter-spacing: 1px;">Email</th>
                    <th class="text-end pe-4 py-3 text-uppercase text-muted small fw-bold" style="letter-spacing: 1px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employees as $employee)
                <tr style="transition: all 0.2s ease;">
                    <td class="ps-4 py-3">
                        <div class="d-flex align-items-center">
                            @if($employee->photo)
                                <img src="{{ asset('storage/' . $employee->photo) }}" class="rounded-circle me-3 shadow-sm border" width="45" height="45" style="object-fit: cover;">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ $employee->first_name }}+{{ $employee->last_name }}&background=2d6a4f&color=fff" class="rounded-circle me-3 shadow-sm" width="45" height="45">
                            @endif
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">{{ $employee->first_name }} {{ $employee->last_name }}</h6>
                                <small class="text-muted">ID: #{{ str_pad($employee->id, 5, '0', STR_PAD_LEFT) }}</small>
                            </div>
                        </div>
                    </td>
                    <td class="fw-medium text-secondary">{{ $employee->position->position_name ?? 'N/A' }}</td>
                    <td>
                        <span class="badge {{ $employee->status == 'Regular' ? 'bg-success' : 'bg-warning' }} bg-opacity-10 {{ $employee->status == 'Regular' ? 'text-success' : 'text-warning' }} px-3 py-2 rounded-pill fw-bold border {{ $employee->status == 'Regular' ? 'border-success' : 'border-warning' }}">
                            {{ $employee->status }}
                        </span>
                    </td>
                    <td class="text-secondary">{{ $employee->email }}</td>
                    <td class="text-end pe-4">
                        <div class="btn-group shadow-sm rounded-3">
                            <a href="{{ route('deductions.index', ['employee_id' => $employee->id]) }}" class="btn btn-sm btn-white border border-end-0" title="Manage Payroll Settings">
                                <i class="bi bi-gear-fill text-secondary"></i>
                            </a>
                            <a href="{{ route('employees.edit', $employee) }}" class="btn btn-sm btn-white border border-end-0">
                                <i class="bi bi-pencil-square text-primary"></i>
                            </a>
                            <form action="{{ route('employees.destroy', $employee) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this employee?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-white border rounded-start-0 rounded-end-3">
                                    <i class="bi bi-trash3-fill text-danger"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<style>
    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
        transform: scale(1.01);
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        z-index: 10;
        position: relative;
    }
</style>
@endsection
