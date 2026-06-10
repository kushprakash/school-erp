@extends('layouts.school')

@section('title', 'Library Analytics & Reports - Library Management')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <h5 class="fw-bold text-dark mb-1"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Library Analytics & Reports</h5>
            <p class="text-secondary small mb-0">Monitor library collections, lending distributions, overdue alerts, and run comprehensive audit logs.</p>
        </div>
    </div>

    <!-- KPI Summary Row -->
    <div class="col-12">
        <div class="row g-4">
            <div class="col-md-3 col-sm-6">
                <div class="card-modern shadow-sm border-0 p-4 bg-white d-flex align-items-center justify-content-between" style="border-radius: 12px; height: 100%;">
                    <div>
                        <h6 class="text-muted small fw-bold mb-1">TOTAL COPIES IN CATALOG</h6>
                        <h3 class="fw-bold text-dark mb-0">{{ $totalBooksCount }}</h3>
                    </div>
                    <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 20px;">
                        <i class="bi bi-book"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card-modern shadow-sm border-0 p-4 bg-white d-flex align-items-center justify-content-between" style="border-radius: 12px; height: 100%;">
                    <div>
                        <h6 class="text-muted small fw-bold mb-1">CURRENTLY BORROWED</h6>
                        <h3 class="fw-bold text-dark mb-0">{{ $activeIssuesCount }}</h3>
                    </div>
                    <div class="rounded-circle bg-info-subtle text-info d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 20px;">
                        <i class="bi bi-journal-check"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card-modern shadow-sm border-0 p-4 bg-white d-flex align-items-center justify-content-between" style="border-radius: 12px; height: 100%;">
                    <div>
                        <h6 class="text-muted small fw-bold mb-1">OVERDUE PENDING</h6>
                        <h3 class="fw-bold text-danger mb-0">{{ $overdueCount }}</h3>
                    </div>
                    <div class="rounded-circle bg-danger-subtle text-danger d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 20px;">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card-modern shadow-sm border-0 p-4 bg-white d-flex align-items-center justify-content-between" style="border-radius: 12px; height: 100%;">
                    <div>
                        <h6 class="text-muted small fw-bold mb-1">TOTAL FINES COLLECTED</h6>
                        <h3 class="fw-bold text-success mb-0">₹{{ number_format($totalFinesCollected, 2) }}</h3>
                    </div>
                    <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 20px;">
                        <i class="bi bi-currency-rupee"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="col-12">
        <div class="row g-4 justify-content-center">
            <!-- Subject breakdown chart -->
            <div class="col-lg-6">
                <div class="card-modern shadow-sm border-0 p-4 bg-white" style="border-radius: 12px; height: 100%;">
                    <h6 class="fw-bold text-dark mb-4"><i class="bi bi-pie-chart me-2 text-primary"></i>Subject-wise Book Volume</h6>
                    <div class="chart-container" style="position: relative; height: 280px;">
                        <canvas id="subjectChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Advanced Filter & Logs -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4 bg-white mb-4" style="border-radius: 12px;">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-funnel me-2 text-primary"></i>Filter Lending Ledger</h6>
            <form action="/school/library/reports" method="GET">
                <div class="row g-3">
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label text-muted small fw-bold">SELECT BOOK</label>
                        <select name="book_id" class="form-select form-control-modern">
                            <option value="">All Books</option>
                            @foreach($booksList as $bk)
                                <option value="{{ $bk->id }}" {{ request('book_id') == $bk->id ? 'selected' : '' }}>{{ $bk->title }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label text-muted small fw-bold">STATUS</label>
                        <select name="status" class="form-select form-control-modern">
                            <option value="">All Statuses</option>
                            <option value="issued" {{ request('status') === 'issued' ? 'selected' : '' }}>Issued</option>
                            <option value="returned" {{ request('status') === 'returned' ? 'selected' : '' }}>Returned</option>
                        </select>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label text-muted small fw-bold">START DATE</label>
                        <input type="date" name="start_date" class="form-control form-control-modern" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label text-muted small fw-bold">END DATE</label>
                        <input type="date" name="end_date" class="form-control form-control-modern" value="{{ request('end_date') }}">
                    </div>
                    <div class="col-md-12 text-end mt-3">
                        <a href="/school/library/reports" class="btn btn-outline-secondary me-2 fw-bold px-4 py-2.5">Clear Filters</a>
                        <button type="submit" class="btn btn-primary fw-bold px-4 py-2.5"><i class="bi bi-search me-1"></i>Search Ledger</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="card-modern shadow-sm border-0 p-0 overflow-hidden bg-white" style="border-radius: 12px;">
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Book Details</th>
                            <th>Issued To</th>
                            <th>Lending Date</th>
                            <th>Due Date</th>
                            <th>Return Check-in</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ledgerLogs as $log)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark">{{ $log->book->title }}</div>
                                    <small class="text-secondary">ISBN: <code>{{ $log->book->isbn ?: 'N/A' }}</code></small>
                                </td>
                                <td>
                                    @if($log->student)
                                        <div class="fw-semibold text-dark">{{ $log->student->name }}</div>
                                        <small class="text-primary fw-bold">Student</small>
                                    @elseif($log->employee)
                                        <div class="fw-semibold text-dark">{{ $log->employee->name }}</div>
                                        <small class="text-info fw-bold">Staff</small>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="small text-secondary">{{ $log->issue_date->format('d M, Y') }}</td>
                                <td class="small text-secondary">{{ $log->due_date->format('d M, Y') }}</td>
                                <td class="small text-secondary">
                                    @if($log->return_date)
                                        <span class="text-success fw-bold">{{ $log->return_date->format('d M, Y') }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($log->status === 'returned')
                                        <span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i>Returned</span>
                                    @else
                                        @if($log->due_date->isPast())
                                            <span class="badge bg-danger"><i class="bi bi-exclamation-circle-fill me-1"></i>Overdue</span>
                                        @else
                                            <span class="badge bg-warning text-dark"><i class="bi bi-clock-history me-1"></i>Issued</span>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">No library ledger transactions found matching the filter query.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // --- Chart: Subject Breakdown ---
    const subjectCtx = document.getElementById('subjectChart').getContext('2d');
    const subjectLabels = {!! json_encode($subjectDistribution->pluck('subject')) !!};
    const subjectData = {!! json_encode($subjectDistribution->pluck('total_qty')) !!};
    
    if (subjectData.length > 0) {
        new Chart(subjectCtx, {
            type: 'doughnut',
            data: {
                labels: subjectLabels,
                datasets: [{
                    data: subjectData,
                    backgroundColor: [
                        '#4e73df', '#1cc88a', '#36b9cc', '#f6c23e', '#e74a3b', 
                        '#858796', '#5a5c69', '#a370f7', '#f770a3', '#70f7a3'
                    ],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right',
                        labels: {
                            boxWidth: 12,
                            font: { size: 11 }
                        }
                    }
                }
            }
        });
    } else {
        subjectCtx.font = "14px Inter, sans-serif";
        subjectCtx.fillStyle = "#858796";
        subjectCtx.textAlign = "center";
        subjectCtx.fillText("No book subject data available", 150, 130);
    }
</script>
@endsection
