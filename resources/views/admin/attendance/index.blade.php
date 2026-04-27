@extends('layouts.app')

@section('page-title', 'Daily Attendance Tracking')

@push('styles')
<style>
    @media print {
        @page { margin: 0; }
        body { margin: 1.6cm !important; background: white !important; }
        .print-hide, .bottom-nav, .sidebar, .navbar, #mobileSidebarToggle { display: none !important; }
        * { -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
        .card { border: 1px solid #eee !important; box-shadow: none !important; color: #333 !important; }
        .card[style*="background"] { background: #f8f9fa !important; color: #1b4332 !important; border: 1px solid #1b4332 !important; }
    }
</style>
@endpush

@section('content')
<div class="card p-4 mb-4 text-center border-0 shadow-lg" style="border-radius: 24px; background: linear-gradient(135deg, #1b4332 0%, #2d6a4f 100%); color: white;">
    <h4 class="fw-bold mb-1"><i class="bi bi-calendar2-check-fill me-2"></i> {{ \Carbon\Carbon::parse($today)->format('l, F j, Y') }}</h4>
    <p class="text-white-50 small mb-0" style="letter-spacing: 0.5px;">Record and manage daily cooperative attendance</p>
</div>

@if(session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    </div>
@endif

<div class="card overflow-hidden border-0 shadow-lg" style="border-radius: 24px;">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="border-collapse: separate; border-spacing: 0;">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4 py-3 text-uppercase text-muted small fw-bold" style="letter-spacing: 1px;">Employee</th>
                    <th class="py-3 text-uppercase text-muted small fw-bold" style="letter-spacing: 1px;">Recorded Status</th>
                    <th class="text-end pe-4 py-3 text-uppercase text-muted small fw-bold" style="letter-spacing: 1px;">Quick Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employees as $employee)
                @php $record = $employee->attendance->first(); @endphp
                <tr style="transition: all 0.2s ease;">
                    <td class="ps-4 py-3">
                        <div class="d-flex align-items-center">
                            <img src="https://ui-avatars.com/api/?name={{ $employee->first_name }}+{{ $employee->last_name }}&background=2d6a4f&color=fff" class="rounded-circle me-3 shadow-sm" width="45" height="45">
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">{{ $employee->first_name }} {{ $employee->last_name }}</h6>
                                <small class="text-muted">{{ $employee->status }}</small>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($record)
                            <span class="badge {{ $record->status == 'Present' ? 'bg-success' : ($record->status == 'Late' ? 'bg-warning' : 'bg-danger') }} bg-opacity-10 {{ $record->status == 'Present' ? 'text-success' : ($record->status == 'Late' ? 'text-warning' : 'text-danger') }} px-3 py-2 rounded-pill fw-bold border {{ $record->status == 'Present' ? 'border-success' : ($record->status == 'Late' ? 'border-warning' : 'border-danger') }} d-inline-flex align-items-center justify-content-center" style="min-width: 170px;">
                                <i class="bi bi-clock-history me-2"></i> {{ $record->status }} at {{ \Carbon\Carbon::parse($record->time_in)->format('h:i A') }}
                            </span>
                        @else
                            <div class="d-inline-flex align-items-center justify-content-center text-muted small italic" style="min-width: 170px;">
                                <i class="bi bi-dash-circle me-2"></i> Not recorded
                            </div>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        <form action="{{ route('attendance.store') }}" method="POST" class="d-inline">
                            @csrf
                            <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                            <div class="d-flex gap-2 justify-content-end">
                                <button type="submit" name="status" value="Present" class="btn btn-sm btn-success rounded-pill px-3 fw-bold shadow-sm" style="transition: all 0.2s;">Present</button>
                                <button type="submit" name="status" value="Late" class="btn btn-sm btn-warning text-dark rounded-pill px-3 fw-bold shadow-sm" style="transition: all 0.2s;">Late</button>
                                <button type="submit" name="status" value="Absent" class="btn btn-sm btn-danger rounded-pill px-3 fw-bold shadow-sm" style="transition: all 0.2s;">Absent</button>
                            </div>
                        </form>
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
