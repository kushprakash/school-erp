@extends('layouts.school')

@section('title', 'Inventory Reports & Ledger - Inventory Management')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <h5 class="fw-bold text-dark mb-1"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Inventory Reports & Audit Ledger</h5>
            <p class="text-secondary small mb-0">Monitor stock levels, category-wise distributions, and track every single stock movement in the system.</p>
        </div>
    </div>

    <!-- KPI Summary Row -->
    <div class="col-12">
        <div class="row g-4">
            <div class="col-md-3 col-sm-6">
                <div class="card-modern shadow-sm border-0 p-4 bg-white d-flex align-items-center justify-content-between" style="border-radius: 12px; height: 100%;">
                    <div>
                        <h6 class="text-muted small fw-bold mb-1">TOTAL UNIQUE ITEMS</h6>
                        <h3 class="fw-bold text-dark mb-0">{{ $totalItems }}</h3>
                    </div>
                    <div class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 20px;">
                        <i class="bi bi-box-seam"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card-modern shadow-sm border-0 p-4 bg-white d-flex align-items-center justify-content-between" style="border-radius: 12px; height: 100%;">
                    <div>
                        <h6 class="text-muted small fw-bold mb-1">TOTAL CATEGORIES</h6>
                        <h3 class="fw-bold text-dark mb-0">{{ $totalCategories }}</h3>
                    </div>
                    <div class="rounded-circle bg-info-subtle text-info d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 20px;">
                        <i class="bi bi-tags"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card-modern shadow-sm border-0 p-4 bg-white d-flex align-items-center justify-content-between" style="border-radius: 12px; height: 100%;">
                    <div>
                        <h6 class="text-muted small fw-bold mb-1">OUT OF STOCK ITEMS</h6>
                        <h3 class="fw-bold text-danger mb-0">{{ $outOfStockCount }}</h3>
                    </div>
                    <div class="rounded-circle bg-danger-subtle text-danger d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 20px;">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="card-modern shadow-sm border-0 p-4 bg-white d-flex align-items-center justify-content-between" style="border-radius: 12px; height: 100%;">
                    <div>
                        <h6 class="text-muted small fw-bold mb-1">TOTAL PURCHASES COST</h6>
                        <h3 class="fw-bold text-success mb-0">₹{{ number_format($totalPurchasesValue, 2) }}</h3>
                    </div>
                    <div class="rounded-circle bg-success-subtle text-success d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; font-size: 20px;">
                        <i class="bi bi-cart-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="col-12">
        <div class="row g-4 justify-content-center">
            <!-- Category breakdown chart -->
            <div class="col-lg-6">
                <div class="card-modern shadow-sm border-0 p-4 bg-white" style="border-radius: 12px; height: 100%;">
                    <h6 class="fw-bold text-dark mb-4"><i class="bi bi-pie-chart me-2 text-primary"></i>Category-wise Stock Levels</h6>
                    <div class="chart-container" style="position: relative; height: 280px;">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Advanced Filter & Logs -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4 bg-white mb-4" style="border-radius: 12px;">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-funnel me-2 text-primary"></i>Filter Stock Ledger</h6>
            <form action="/school/inventory/reports" method="GET">
                <div class="row g-3">
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label text-muted small fw-bold">SELECT ITEM</label>
                        <select name="item_id" class="form-select form-control-modern">
                            <option value="">All Items</option>
                            @foreach($itemsList as $itm)
                                <option value="{{ $itm->id }}" {{ request('item_id') == $itm->id ? 'selected' : '' }}>{{ $itm->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label text-muted small fw-bold">MOVEMENT TYPE</label>
                        <select name="type" class="form-select form-control-modern">
                            <option value="">All Movements</option>
                            <option value="in" {{ request('type') === 'in' ? 'selected' : '' }}>Stock In (+)</option>
                            <option value="out" {{ request('type') === 'out' ? 'selected' : '' }}>Stock Out (-)</option>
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
                        <a href="/school/inventory/reports" class="btn btn-outline-secondary me-2 fw-bold px-4 py-2.5">Clear Filters</a>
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
                            <th class="ps-4">Date</th>
                            <th>Item Name</th>
                            <th>Transaction Type</th>
                            <th>Quantity</th>
                            <th>Reference / Source</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ledgerLogs as $log)
                            <tr>
                                <td class="ps-4 text-dark small fw-semibold">
                                    {{ $log->date->format('d M, Y') }}
                                </td>
                                <td class="fw-semibold text-dark">{{ $log->item->name }}</td>
                                <td>
                                    @if($log->type === 'in')
                                        <span class="badge bg-success-light text-success fw-bold px-2.5 py-1.5"><i class="bi bi-arrow-up-short"></i>STOCK IN</span>
                                    @else
                                        <span class="badge bg-danger-light text-danger fw-bold px-2.5 py-1.5"><i class="bi bi-arrow-down-short"></i>STOCK OUT</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="fw-bold {{ $log->type === 'in' ? 'text-success' : 'text-danger' }}">
                                        {{ $log->type === 'in' ? '+' : '-' }}{{ $log->quantity }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1 fw-bold">{{ $log->reference ?: 'N/A' }}</span>
                                </td>
                                <td class="text-secondary small">{{ $log->description ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">No stock ledger transactions found matching the filter query.</td>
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
    // --- Chart: Category Breakdown ---
    const categoryCtx = document.getElementById('categoryChart').getContext('2d');
    const categoryLabels = {!! json_encode($categoryBreakdown->pluck('category_name')) !!};
    const categoryData = {!! json_encode($categoryBreakdown->pluck('total_qty')) !!};
    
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
        categoryCtx.font = "14px Inter, sans-serif";
        categoryCtx.fillStyle = "#858796";
        categoryCtx.textAlign = "center";
        categoryCtx.fillText("No item stock data available", 150, 130);
    }
</script>
@endsection
