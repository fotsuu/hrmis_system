@extends('layouts.app')

@section('page-title', 'Monthly Payroll Report')

@push('styles')
<style>
    @media print {
        @page { margin: 0; }
        body { margin: 1.6cm !important; background: white !important; }
        .print-hide, .bottom-nav, .sidebar, .navbar, #mobileSidebarToggle { display: none !important; }
        * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        .text-success { color: #2d6a4f !important; }
        .text-danger { color: #d00000 !important; }
        .bg-light { background-color: #f8f9fa !important; }
        .table-light { background-color: #f8f9fa !important; }
        .card { border: none !important; box-shadow: none !important; }
    }
</style>
@endpush

@section('content')
<div class="card p-4">
    <!-- Print Header -->
    <div class="d-none d-print-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
        <div class="d-flex align-items-center">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo" style="width: 80px; height: 80px; object-fit: cover;" class="rounded-circle me-3">
            <div>
                <h3 class="fw-bold mb-0 text-success">HRMIS Management System</h3>
                <p class="text-muted mb-0">Consolidated Cooperative Payroll Report</p>
                <p class="small text-muted mb-0">Generated on: {{ now()->format('F j, Y h:i A') }}</p>
            </div>
        </div>
        <div class="text-end">
            <h5 class="fw-bold mb-1">PAYROLL REPORT</h5>
            <p class="text-muted mb-0">Period: {{ date('F Y', strtotime($currentMonth)) }}</p>
        </div>
    </div>

    <!-- Web Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 print-hide">
        <div>
            <h5 class="fw-bold mb-0 text-success">Consolidated Payroll: {{ date('F Y', strtotime($currentMonth)) }}</h5>
            <p class="text-muted small">Comprehensive summary of gross earnings, deductions, and net payouts.</p>
        </div>
        <button onclick="window.print()" class="btn btn-primary">
            <i class="bi bi-printer-fill me-2"></i> Print Official Report
        </button>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4">Employee Name</th>
                    <th class="text-end">Gross Salary</th>
                    <th class="text-end">Total Deductions</th>
                    <th class="text-end pe-4 text-success">Net Payout</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reportData as $data)
                <tr>
                    <td class="ps-4 fw-bold">{{ $data['name'] }}</td>
                    <td class="text-end text-muted">₱{{ number_format($data['gross'], 2) }}</td>
                    <td class="text-end text-danger">₱{{ number_format($data['deductions'], 2) }}</td>
                    <td class="text-end pe-4 fw-bold text-success">₱{{ number_format($data['net'], 2) }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="table-light">
                <tr class="fw-bold">
                    <td class="ps-4">TOTAL COMPANY PAYOUT</td>
                    <td class="text-end">₱{{ number_format(collect($reportData)->sum('gross'), 2) }}</td>
                    <td class="text-end text-danger">₱{{ number_format(collect($reportData)->sum('deductions'), 2) }}</td>
                    <td class="text-end pe-4 text-success">₱{{ number_format(collect($reportData)->sum('net'), 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- Print Footer (Signatures) -->
    <div class="d-none d-print-block mt-5 pt-5">
        <div class="row text-center mt-4">
            <div class="col-4">
                <div class="border-bottom border-dark w-75 mx-auto mb-2"></div>
                <p class="fw-bold mb-0">Prepared By</p>
                <p class="small text-muted">HR / Payroll Officer</p>
            </div>
            <div class="col-4">
                <div class="border-bottom border-dark w-75 mx-auto mb-2"></div>
                <p class="fw-bold mb-0">Verified By</p>
                <p class="small text-muted">Finance Manager</p>
            </div>
            <div class="col-4">
                <div class="border-bottom border-dark w-75 mx-auto mb-2"></div>
                <p class="fw-bold mb-0">Approved By</p>
                <p class="small text-muted">Cooperative Chairman</p>
            </div>
        </div>
    </div>
</div>
@endsection
