@extends('layouts.school')

@section('title', 'HR Reports & Analytics - Human Resource')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <h5 class="fw-bold text-dark mb-1"><i class="bi bi-bar-chart-line-fill text-primary me-2"></i>HR Reports & Analytics</h5>
            <p class="text-secondary small mb-0">Overview statistics of employment, department-wise breakdowns, and salary expenditures.</p>
        </div>
    </div>

    <!-- Stats Row -->
    <div class="col-md-3">
        <div class="card-stat-modern bg-white p-4 d-flex align-items-center shadow-sm border-0" style="border-radius: 12px;">
            <div class="stat-icon bg-primary text-white me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; border-radius: 10px; font-size: 20px;">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <h6 class="text-muted small fw-bold mb-1">TOTAL EMPLOYEES</h6>
                <h3 class="fw-bold mb-0 text-dark">{{ $totalEmployees }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-stat-modern bg-white p-4 d-flex align-items-center shadow-sm border-0" style="border-radius: 12px;">
            <div class="stat-icon bg-success text-white me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; border-radius: 10px; font-size: 20px;">
                <i class="bi bi-person-check-fill"></i>
            </div>
            <div>
                <h6 class="text-muted small fw-bold mb-1">ACTIVE STAFF</h6>
                <h3 class="fw-bold mb-0 text-success">{{ $activeEmployees }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-stat-modern bg-white p-4 d-flex align-items-center shadow-sm border-0" style="border-radius: 12px;">
            <div class="stat-icon bg-warning text-dark me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; border-radius: 10px; font-size: 20px;">
                <i class="bi bi-person-dash-fill"></i>
            </div>
            <div>
                <h6 class="text-muted small fw-bold mb-1">SUSPENDED</h6>
                <h3 class="fw-bold mb-0 text-warning">{{ $suspendedEmployees }}</h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-stat-modern bg-white p-4 d-flex align-items-center shadow-sm border-0" style="border-radius: 12px;">
            <div class="stat-icon bg-danger text-white me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; border-radius: 10px; font-size: 20px;">
                <i class="bi bi-person-x-fill"></i>
            </div>
            <div>
                <h6 class="text-muted small fw-bold mb-1">RESIGNED</h6>
                <h3 class="fw-bold mb-0 text-danger">{{ $resignedEmployees }}</h3>
            </div>
        </div>
    </div>

    <!-- Breakdown Grid -->
    <div class="col-md-6">
        <div class="card-modern shadow-sm border-0 p-4 bg-white" style="border-radius: 12px; min-height: 350px;">
            <h6 class="fw-bold text-dark mb-4"><i class="bi bi-building text-primary me-2"></i>Department-wise Staffing</h6>
            <div class="d-flex flex-column gap-3">
                @forelse($departmentBreakdown as $db)
                    @php
                        $percentage = $totalEmployees > 0 ? round(($db->total / $totalEmployees) * 100) : 0;
                    @endphp
                    <div>
                        <div class="d-flex justify-content-between mb-1 small fw-semibold">
                            <span>{{ $db->department_name }}</span>
                            <span class="text-muted">{{ $db->total }} Staff ({{ $percentage }}%)</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $percentage }}%" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-5 small">No department statistics available.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card-modern shadow-sm border-0 p-4 bg-white" style="border-radius: 12px; min-height: 350px;">
            <h6 class="fw-bold text-dark mb-4"><i class="bi bi-currency-dollar text-success me-2"></i>Salary Expenditure Logs (Last 12 Months)</h6>
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Period</th>
                            <th class="text-end">Total Expenditure</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($monthlyExpenditure as $exp)
                            <tr>
                                <td class="fw-bold text-dark">{{ date('F Y', mktime(0, 0, 0, $exp->month, 1, $exp->year)) }}</td>
                                <td class="text-end fw-bold text-success">${{ number_format($exp->total, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center py-5 text-muted">No salary payouts recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
