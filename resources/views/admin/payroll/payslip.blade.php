@php /** @var \App\Models\Employee $employee */ @endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payslip - {{ $employee->first_name }} {{ $employee->last_name }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            @page { margin: 0; }
            .no-print, .bottom-nav { display: none !important; }
            body { background: white; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; margin: 1.6cm; }
            .payslip-container { border: 1px solid #eee; padding: 40px; box-shadow: none; width: 100%; margin: 0; }
            * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        }
        body { background: #f8faf9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .payslip-container {
            max-width: 850px;
            margin: 50px auto;
            background: white;
            padding: 50px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.05);
            border-radius: 16px;
            border-top: 8px solid #1b4332;
        }
        .header-logo { color: #1b4332; font-weight: 800; font-size: 28px; letter-spacing: -1px; }
        .table-summary td { padding: 12px; }
        .text-success { color: #2d6a4f !important; }
        .bg-light { background-color: #f8faf9 !important; }
    </style>
</head>
<body>

<div class="container no-print mt-4 mb-4 text-center">
    <button onclick="window.print()" class="btn btn-primary px-4">
        <i class="bi bi-printer"></i> Print Payslip
    </button>
    <a href="{{ route('payroll.index') }}" class="btn btn-outline-secondary px-4">Back</a>
</div>

<div class="payslip-container">
    <div class="row mb-5 align-items-center">
        <div class="col-6 d-flex align-items-center">
            <img src="{{ asset('images/logo.jpg') }}" alt="HRMIS Logo" style="width: 80px; height: 80px; margin-right: 20px;">
            <div>
                <div class="header-logo">HRMIS</div>
                <p class="text-muted small mb-0">Davao del Sur Transport Cooperative<br>Davao City, Philippines</p>
            </div>
        </div>
        <div class="col-6 text-end">
            <h4 class="fw-bold">PAYSLIP</h4>
            <p class="text-muted">Period: {{ \Carbon\Carbon::parse($currentMonth)->format('F Y') }}</p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-6">
            <h6 class="text-muted small fw-bold">EMPLOYEE DETAILS</h6>
            <h5 class="fw-bold mb-1">{{ $employee->first_name }} {{ $employee->last_name }}</h5>
            <p class="text-muted">{{ $employee->position->position_name ?? 'N/A' }}</p>
        </div>
        <div class="col-6 text-end">
            <h6 class="text-muted small fw-bold">EMPLOYEE ID</h6>
            <h5 class="fw-bold">#{{ str_pad($employee->id, 5, '0', STR_PAD_LEFT) }}</h5>
        </div>
    </div>

    <hr>

    <div class="row mt-4 mb-4">
        <div class="col-6">
            <h6 class="fw-bold">EARNINGS</h6>
            <table class="table table-borderless table-sm">
                <tr>
                    <td>Basic Pay (Attendance based)</td>
                    <td class="text-end">₱{{ number_format($basicPay, 2) }}</td>
                </tr>
                @foreach($employee->allowances as $allowance)
                <tr>
                    <td>{{ $allowance->type }}</td>
                    <td class="text-end">₱{{ number_format($allowance->amount, 2) }}</td>
                </tr>
                @endforeach
                <tr class="table-light">
                    <td class="fw-bold">Gross Earnings</td>
                    <td class="text-end fw-bold">₱{{ number_format($totalEarned, 2) }}</td>
                </tr>
            </table>
        </div>
        <div class="col-6">
            <h6 class="fw-bold">DEDUCTIONS</h6>
            <table class="table table-borderless table-sm">
                @foreach($employee->deductions as $deduction)
                <tr>
                    <td>{{ $deduction->type }}</td>
                    <td class="text-end">₱{{ number_format($deduction->amount, 2) }}</td>
                </tr>
                @endforeach
                @if($employee->deductions->isEmpty())
                <tr>
                    <td colspan="2" class="text-muted small italic">No deductions</td>
                </tr>
                @endif
                <tr class="table-light">
                    <td class="fw-bold">Total Deductions</td>
                    <td class="text-end fw-bold">₱{{ number_format($totalDeductions, 2) }}</td>
                </tr>
            </table>
        </div>
    </div>

    <div class="bg-light p-4 rounded-3 d-flex justify-content-between align-items-center">
        <div>
            <h5 class="fw-bold mb-0 text-success">NET PAY</h5>
            <p class="text-muted small mb-0">Payable amount for this period</p>
        </div>
        <h2 class="fw-bold text-success mb-0">₱{{ number_format($netPay, 2) }}</h2>
    </div>

    <div class="mt-5 pt-5 text-center small text-muted">
        <p>This is a computer-generated document and does not require a physical signature.</p>
        <p>&copy; {{ date('Y') }} HRMIS Management System</p>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</body>
</html>
