@php /** @var \App\Models\Employee $employee */ @endphp
@extends('layouts.app')

@section('page-title', 'Manage Payroll Adjustments')

@section('content')
<div class="row">
    <div class="col-md-4">
        <div class="card p-4 mb-4">
            <h5 class="fw-bold mb-4 text-success">Add Benefit/Allowance</h5>
            <form action="{{ route('allowances.store') }}" method="POST">
                @csrf
                <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Benefit Type</label>
                    <select name="type" class="form-select" required>
                        <option value="Rice Subsidy">Rice Subsidy</option>
                        <option value="Laundry Allowance">Laundry Allowance</option>
                        <option value="Travel Allowance">Travel Allowance</option>
                        <option value="Medical Allowance">Medical Allowance</option>
                        <option value="Other">Other Benefit</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Amount</label>
                    <div class="input-group">
                        <span class="input-group-text">₱</span>
                        <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-success w-100">Add Benefit</button>
            </form>
        </div>

        <div class="card p-4">
            <h5 class="fw-bold mb-4 text-danger">Add Deduction</h5>
            <form action="{{ route('deductions.store') }}" method="POST">
                @csrf
                <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Deduction Type</label>
                    <select name="type" class="form-select" required>
                        <option value="SSS">SSS Contribution</option>
                        <option value="PhilHealth">PhilHealth</option>
                        <option value="Pag-IBIG">Pag-IBIG</option>
                        <option value="Tax">Income Tax</option>
                        <option value="Cash Advance">Cash Advance</option>
                        <option value="Other">Other Deduction</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">Amount</label>
                    <div class="input-group">
                        <span class="input-group-text">₱</span>
                        <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-danger w-100 border-0">Add Deduction</button>
            </form>
        </div>
    </div>
    <div class="col-md-8">
        <h4 class="fw-bold mb-4">Payroll Settings for {{ $employee->first_name }} {{ $employee->last_name }}</h4>
        
        <!-- Benefits Table -->
        <div class="card overflow-hidden mb-4">
            <div class="card-header bg-white p-3 d-flex justify-content-between align-items-center border-0">
                <h6 class="fw-bold mb-0 text-success"><i class="bi bi-plus-circle-fill me-2"></i> Active Benefits/Allowances</h6>
                <span class="badge bg-success">Total: ₱{{ number_format($employee->allowances->sum('amount'), 2) }}</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Benefit Type</th>
                            <th>Amount</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employee->allowances as $allowance)
                        <tr>
                            <td class="ps-4 fw-bold">{{ $allowance->type }}</td>
                            <td class="text-success fw-bold">+₱{{ number_format($allowance->amount, 2) }}</td>
                            <td class="text-end pe-4">
                                <form action="{{ route('allowances.destroy', $allowance) }}" method="POST" onsubmit="return confirm('Remove this benefit?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border-0">
                                        <i class="bi bi-trash3-fill text-danger"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted small italic">No active benefits found for this employee.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Deductions Table -->
        <div class="card overflow-hidden">
            <div class="card-header bg-white p-3 d-flex justify-content-between align-items-center border-0">
                <h6 class="fw-bold mb-0 text-danger"><i class="bi bi-dash-circle-fill me-2"></i> Active Deductions</h6>
                <span class="badge bg-danger">Total: ₱{{ number_format($employee->deductions->sum('amount'), 2) }}</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="ps-4">Deduction Type</th>
                            <th>Amount</th>
                            <th class="text-end pe-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employee->deductions as $deduction)
                        <tr>
                            <td class="ps-4 fw-bold">{{ $deduction->type }}</td>
                            <td class="text-danger fw-bold">-₱{{ number_format($deduction->amount, 2) }}</td>
                            <td class="text-end pe-4">
                                <form action="{{ route('deductions.destroy', $deduction) }}" method="POST" onsubmit="return confirm('Remove this deduction?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border-0">
                                        <i class="bi bi-trash3-fill text-danger"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted small italic">No active deductions found for this employee.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
