@extends('layouts.app')

@section('page-title', 'Payroll Management')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 content-header">
    <h4 class="fw-bold mb-0">Payroll Period: {{ \Carbon\Carbon::parse($currentMonth)->format('F Y') }}</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('payroll.report') }}" class="btn btn-outline-success border-0">
            <i class="bi bi-file-earmark-bar-graph-fill me-2"></i> Payroll Report
        </a>
        <form action="{{ route('payroll.process') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-gear-fill me-2"></i> Process Monthly Payroll
            </button>
        </form>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger border-0 shadow-sm rounded-4 mb-4">
        {{ session('error') }}
    </div>
@endif

<div class="card overflow-hidden border-0 shadow-lg" style="border-radius: 24px;">
    <div class="card-header border-0 bg-white p-4 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0 text-success"><i class="bi bi-wallet2 me-2"></i> Salary Distribution</h5>
            <p class="text-muted small mb-0">Overview of basic pay and monthly earnings</p>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="border-collapse: separate; border-spacing: 0;">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4 py-3 text-uppercase text-muted small fw-bold" style="letter-spacing: 1px;">Employee</th>
                    <th class="py-3 text-uppercase text-muted small fw-bold" style="letter-spacing: 1px;">Position</th>
                    <th class="py-3 text-uppercase text-muted small fw-bold" style="letter-spacing: 1px;">Daily Rate</th>
                    <th class="py-3 text-uppercase text-muted small fw-bold" style="letter-spacing: 1px;">Total Earned (MTD)</th>
                    <th class="text-end pe-4 py-3 text-uppercase text-muted small fw-bold" style="letter-spacing: 1px;">Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($employees as $employee)
                <tr style="transition: all 0.2s ease;">
                    <td class="ps-4 py-3">
                        <div class="d-flex align-items-center">
                            <img src="https://ui-avatars.com/api/?name={{ $employee->first_name }}+{{ $employee->last_name }}&background=2d6a4f&color=fff"
                                 class="rounded-circle me-3 shadow-sm" width="45" height="45">
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">{{ $employee->first_name }} {{ $employee->last_name }}</h6>
                                <small class="text-muted">ID: #{{ str_pad($employee->id, 5, '0', STR_PAD_LEFT) }}</small>
                            </div>
                        </div>
                    </td>
                    <td class="fw-medium text-secondary">{{ $employee->position->position_name ?? 'N/A' }}</td>
                    <td class="fw-medium text-secondary">₱{{ number_format($employee->position->salary_rate ?? 0, 2) }}</td>
                    <td>
                        <span class="fw-bold text-success bg-success bg-opacity-10 px-3 py-2 rounded-pill border border-success">
                            ₱{{ number_format($payrollSummary[$employee->id] ?? 0, 2) }}
                        </span>
                    </td>
                    <td class="text-end pe-4">
                        <a href="{{ route('payroll.payslip', $employee) }}" class="btn btn-sm btn-outline-primary rounded-pill px-4 shadow-sm fw-bold">
                            <i class="bi bi-file-earmark-pdf-fill me-1"></i> Payslip
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center py-5 text-muted italic">No employees found in the payroll system.</td>
                </tr>
                @endforelse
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
