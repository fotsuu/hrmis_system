@extends('layouts.app')

@section('page-title', 'Analytics Dashboard')

@section('content')
<div class="row g-4">
    <!-- Stats Cards -->
    <div class="col-md-4">
        <div class="card p-3">
            <div class="d-flex align-items-center">
                <div class="bg-success bg-opacity-10 p-3 rounded text-success me-3">
                    <i class="bi bi-people h4 mb-0"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0 lh-1">{{ $stats['total_employees'] }}</h3>
                    <p class="text-muted mb-0 small mt-1">Total Employees</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3">
            <div class="d-flex align-items-center">
                <div class="bg-primary bg-opacity-10 p-3 rounded text-primary me-3">
                    <i class="bi bi-person-check h4 mb-0"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0 lh-1">{{ $stats['regular'] }}</h3>
                    <p class="text-muted mb-0 small mt-1">Regular Status</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card p-3">
            <div class="d-flex align-items-center">
                <div class="bg-warning bg-opacity-10 p-3 rounded text-warning me-3">
                    <i class="bi bi-person-plus h4 mb-0"></i>
                </div>
                <div>
                    <h3 class="fw-bold mb-0 lh-1">{{ $stats['probationary'] }}</h3>
                    <p class="text-muted mb-0 small mt-1">Probationary</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 p-3">
            <h6 class="fw-bold mb-3">Gender Distribution</h6>
            <canvas id="genderChart" height="150"></canvas>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 p-3">
            <h6 class="fw-bold mb-3">Attendance Overview</h6>
            <canvas id="attendanceChart" height="150"></canvas>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100 p-3">
            <h6 class="fw-bold mb-3">Average Salary by Position</h6>
            <canvas id="salaryChart" height="150"></canvas>
        </div>
    </div>

    <!-- Prescriptive Analytics -->
    <div class="col-md-6">
        <div class="card p-3 h-100">
            <div class="d-flex align-items-center mb-3">
                <i class="bi bi-exclamation-triangle-fill text-danger me-2 mb-0"></i>
                <h6 class="fw-bold mb-0">Attendance Issues (Warnings)</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-sm align-middle mb-0" style="font-size: 0.85rem;">
                    <thead class="table-light">
                        <tr>
                            <th>Employee</th>
                            <th class="text-center">Late</th>
                            <th class="text-center">Absent</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($disciplinary as $item)
                        <tr>
                            <td>{{ $item->employee->first_name ?? 'Unknown' }} {{ $item->employee->last_name ?? 'User' }}</td>
                            <td class="text-center"><span class="badge bg-danger bg-opacity-10 text-danger rounded-pill">{{ $item->total_late }}</span></td>
                            <td class="text-center"><span class="badge bg-danger rounded-pill">{{ $item->total_absent }}</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted">No attendance issues detected</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card p-3 h-100">
            <div class="d-flex align-items-center mb-3">
                <i class="bi bi-stars text-warning me-2 mb-0"></i>
                <h6 class="fw-bold mb-0">Promotion Recommendations</h6>
            </div>
            <div class="table-responsive">
                <table class="table table-hover table-sm align-middle mb-0" style="font-size: 0.85rem;">
                    <thead class="table-light">
                        <tr>
                            <th>Employee</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recommendations as $item)
                        <tr>
                            <td>{{ $item->employee->first_name ?? 'Unknown' }} {{ $item->employee->last_name ?? 'User' }}</td>
                            <td><span class="badge bg-warning bg-opacity-10 text-warning px-3 rounded-pill">{{ $item->employee->status ?? 'N/A' }}</span></td>
                            <td><button class="btn btn-sm btn-outline-success border-0"><i class="bi bi-check2-circle"></i> Promote</button></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-4 text-muted">No recommendations available</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Gender Chart
    const genderCtx = document.getElementById('genderChart').getContext('2d');
    new Chart(genderCtx, {
        type: 'doughnut',
        data: {
            labels: {!! json_encode($genderData->pluck('gender')) !!},
            datasets: [{
                data: {!! json_encode($genderData->pluck('count')) !!},
                backgroundColor: ['#2d6a4f', '#74c69d', '#b7e4c7'],
                borderWidth: 0
            }]
        },
        options: {
            cutout: '70%',
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } } }
        }
    });

    // Attendance Chart
    const attendCtx = document.getElementById('attendanceChart').getContext('2d');
    new Chart(attendCtx, {
        type: 'pie',
        data: {
            labels: {!! json_encode($attendanceData->pluck('status')) !!},
            datasets: [{
                data: {!! json_encode($attendanceData->pluck('count')) !!},
                backgroundColor: ['#2d6a4f', '#ffc107', '#dc3545'],
                borderWidth: 0
            }]
        },
        options: {
            plugins: { legend: { position: 'bottom', labels: { usePointStyle: true, padding: 20 } } }
        }
    });

    // Salary Chart
    const salaryCtx = document.getElementById('salaryChart').getContext('2d');
    new Chart(salaryCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($salaryData->pluck('position_name')) !!},
            datasets: [{
                label: 'Avg Daily Rate',
                data: {!! json_encode($salaryData->pluck('avg_rate')) !!},
                backgroundColor: '#2d6a4f',
                borderRadius: 8,
                borderWidth: 0
            }]
        },
        options: {
            aspectRatio: 1,
            plugins: { legend: { display: false } },
            scales: {
                y: { 
                    beginAtZero: true, 
                    grid: { color: 'rgba(0,0,0,0.05)' },
                    ticks: { callback: function(value) { return '₱' + value; } }
                },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endpush
@endsection
