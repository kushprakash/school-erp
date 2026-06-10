@extends('layouts.school')

@section('title', 'Expense Reports & Analytics - Office Expense')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <h5 class="fw-bold text-dark mb-1"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Expense Analytics & Reports</h5>
            <p class="text-secondary small mb-0">Track visual breakdowns, monthly trends, and run detailed audit reports for school expenses.</p>
        </div>
    </div>

    <!-- KPI Summary Row -->
    <div class="col-12">
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card-modern shadow-sm border-0 p-4 bg-white d-flex align-items-center justify-content-between" style="border-radius: 12px;">
                    <div>
                        <h6 class="text-muted small fw-bold mb-1">TOTAL APPROVED EXPENDITURE</h6>
                        <h3 class="fw-bold text-success mb-0">₹{{ number_format($totalApproved, 2) }}</h3>
                    </div>
                    <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 20px;">
                        <i class="bi bi-cash-coin"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card-modern shadow-sm border-0 p-4 bg-white d-flex align-items-center justify-content-between" style="border-radius: 12px;">
                    <div>
                        <h6 class="text-muted small fw-bold mb-1">PENDING REVIEW ENTRIES</h6>
                        <h3 class="fw-bold text-warning mb-0">{{ $pendingCount }}</h3>
                    </div>
                    <div class="rounded-circle bg-warning-subtle text-warning d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 20px;">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="col-12">
        <div class="row g-4">
            <!-- Category breakdown -->
            <div class="col-lg-5">
                <div class="card-modern shadow-sm border-0 p-4 bg-white" style="border-radius: 12px; height: 100%;">
                    <h6 class="fw-bold text-dark mb-4"><i class="bi bi-pie-chart me-2 text-primary"></i>Category-wise Share</h6>
                    <div class="chart-container" style="position: relative; height: 260px;">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
            </div>
            <!-- Monthly trend -->
            <div class="col-lg-7">
                <div class="card-modern shadow-sm border-0 p-4 bg-white" style="border-radius: 12px; height: 100%;">
                    <h6 class="fw-bold text-dark mb-4"><i class="bi bi-bar-chart-line me-2 text-success"></i>Monthly Expense Trend</h6>
                    <div class="chart-container" style="position: relative; height: 260px;">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Advanced Filter & Logs -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4 bg-white mb-4" style="border-radius: 12px;">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-funnel me-2 text-primary"></i>Filter Transaction Logs</h6>
            <form action="/school/expense/reports" method="GET">
                <div class="row g-3">
                    <div class="col-md-2.5 col-sm-6">
                        <label class="form-label text-muted small fw-bold">START DATE</label>
                        <input type="date" name="start_date" class="form-control form-control-modern" value="{{ request('start_date') }}">
                    </div>
                    <div class="col-md-2.5 col-sm-6">
                        <label class="form-label text-muted small fw-bold">END DATE</label>
                        <input type="date" name="end_date" class="form-control form-control-modern" value="{{ request('end_date') }}">
                    </div>
                    <div class="col-md-2.5 col-sm-6">
                        <label class="form-label text-muted small fw-bold">CATEGORY</label>
                        <select name="category_id" class="form-select form-control-modern">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2.5 col-sm-6">
                        <label class="form-label text-muted small fw-bold">PAYMENT METHOD</label>
                        <select name="payment_method" class="form-select form-control-modern">
                            <option value="">All Methods</option>
                            <option value="Cash" {{ request('payment_method') === 'Cash' ? 'selected' : '' }}>Cash</option>
                            <option value="Bank Transfer" {{ request('payment_method') === 'Bank Transfer' ? 'selected' : '' }}>Bank Transfer</option>
                            <option value="Cheque" {{ request('payment_method') === 'Cheque' ? 'selected' : '' }}>Cheque</option>
                            <option value="POS / Card" {{ request('payment_method') === 'POS / Card' ? 'selected' : '' }}>POS / Card</option>
                        </select>
                    </div>
                    <div class="col-md-2 col-sm-6">
                        <label class="form-label text-muted small fw-bold">STATUS</label>
                        <select name="status" class="form-select form-control-modern">
                            <option value="">All Statuses</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>
                    <div class="col-md-12 text-end mt-3">
                        <a href="/school/expense/reports" class="btn btn-outline-secondary me-2 fw-bold px-4 py-2.5">Clear Filters</a>
                        <button type="submit" class="btn btn-primary fw-bold px-4 py-2.5"><i class="bi bi-search me-1"></i>Search Logs</button>
                    </div>
                </div>
            </form>
        </div>

        <div class="card-modern shadow-sm border-0 p-0 overflow-hidden bg-white" style="border-radius: 12px;">
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Expense details</th>
                            <th>Category</th>
                            <th>Vendor</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Method</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $exp)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $exp->title }}</div>
                                    @if($exp->reference_no)
                                        <small class="text-muted">Ref: <code>{{ $exp->reference_no }}</code></small>
                                    @endif
                                </td>
                                <td><span class="badge bg-light text-dark border px-2.5 py-1 rounded-pill">{{ $exp->category->name ?? 'N/A' }}</span></td>
                                <td>{{ $exp->vendor->name ?? '-' }}</td>
                                <td class="fw-bold text-dark">₹{{ number_format($exp->amount, 2) }}</td>
                                <td class="small text-secondary">{{ $exp->expense_date->format('d M, Y') }}</td>
                                <td class="small text-secondary">{{ $exp->payment_method }}</td>
                                <td>
                                    @if($exp->status === 'approved')
                                        <span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i>Approved</span>
                                    @elseif($exp->status === 'rejected')
                                        <span class="badge bg-danger"><i class="bi bi-x-circle-fill me-1"></i>Rejected</span>
                                    @else
                                        <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i>Pending</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">No transactions found matching the filter query.</td>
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
    // --- Chart 1: Category Breakdown ---
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    const categoryLabels = {!! json_encode($categoryBreakdown->pluck('category_name')) !!};
    const categoryData = {!! json_encode($categoryBreakdown->pluck('total')) !!};
    
    if (categoryData.length > 0) {
        new Chart(categoryCtx, {
            type: 'doughnut',
            data: {
                labels: categoryLabels,
                datasets: [{
                    data: categoryData,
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
        // Show placeholder message when no data is available
        categoryCtx.font = "14px Inter, sans-serif";
        categoryCtx.fillStyle = "#858796";
        categoryCtx.textAlign = "center";
        categoryCtx.fillText("No approved expense data available", 150, 130);
    }

    // --- Chart 2: Monthly Trends ---
    const trendCtx = document.getElementById('trendChart').getContext('2d');
    @php
        // Prepare monthly trend data logically chronologically (reverse of latest order)
        $trendMonths = [];
        $trendTotals = [];
        foreach (array_reverse($monthlyExpenditure->toArray()) as $item) {
            $trendMonths[] = date('F Y', mktime(0, 0, 0, $item['month'], 1, $item['year']));
            $trendTotals[] = $item['total'];
        }
    @endphp
    const trendLabels = {!! json_encode($trendMonths) !!};
    const trendData = {!! json_encode($trendTotals) !!};

    if (trendData.length > 0) {
        new Chart(trendCtx, {
            type: 'bar',
            data: {
                labels: trendLabels,
                datasets: [{
                    label: 'Expenditure (₹)',
                    data: trendData,
                    backgroundColor: 'rgba(28, 200, 138, 0.8)',
                    borderColor: 'rgb(28, 200, 138)',
                    borderWidth: 1.5,
                    borderRadius: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { drawBorder: false }
                    },
                    x: {
                        grid: { display: false }
                    }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });
    } else {
        trendCtx.font = "14px Inter, sans-serif";
        trendCtx.fillStyle = "#858796";
        trendCtx.textAlign = "center";
        trendCtx.fillText("No approved expense data available", 250, 130);
    }
</script>
@endsection
