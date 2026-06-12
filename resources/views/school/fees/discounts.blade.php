@extends('layouts.school')
@section('title', ucwords(str_replace('_', ' ', $type)))

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card-modern mb-4">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-percent me-2"></i>{{ ucwords(str_replace('_', ' ', $type)) }} Management
                </h5>
                <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="bi bi-plus"></i> Add {{ ucwords(str_replace('_', ' ', $type)) }}
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Student</th>
                                <th>Mode</th>
                                <th>Amount / Percentage</th>
                                <th>Applicable Month</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($discounts as $discount)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $discount->student->name }}</div>
                                        <small class="text-muted">{{ $discount->student->admission_no }}</small>
                                    </td>
                                    <td><span class="badge bg-info text-dark">{{ ucfirst($discount->mode) }}</span></td>
                                    <td>
                                        @if($discount->mode == 'fixed')
                                            ₹{{ number_format($discount->amount, 2) }}
                                        @else
                                            {{ number_format($discount->amount, 2) }}%
                                        @endif
                                    </td>
                                    <td>
                                        @if($discount->applicable_month)
                                            Month {{ $discount->applicable_month }} {{ $discount->applicable_year ? '('.$discount->applicable_year.')' : '' }}
                                        @else
                                            <span class="badge bg-secondary">All Months</span>
                                        @endif
                                    </td>
                                    <td>
                                        <form action="{{ route('school.fee.discounts.delete', $discount->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to remove this discount?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Remove Discount">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No discounts assigned yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modals')
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-light border-0">
                <h5 class="modal-title">Add {{ ucwords(str_replace('_', ' ', $type)) }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('school.fee.discounts.store') }}" method="POST">
                @csrf
                <input type="hidden" name="type" value="{{ $type }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-secondary fw-semibold">Select Student <span class="text-danger">*</span></label>
                        <select class="form-select form-control-modern bg-light" name="student_id" required>
                            <option value="">Choose Student...</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->admission_no }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary fw-semibold">Discount Mode <span class="text-danger">*</span></label>
                        <select class="form-select form-control-modern bg-light" name="mode" required>
                            <option value="fixed">Fixed Amount</option>
                            <option value="percentage">Percentage</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary fw-semibold">Amount / Percentage <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="amount" class="form-control form-control-modern bg-light" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary fw-semibold">Applicable Month (Optional)</label>
                        <select class="form-select form-control-modern bg-light" name="applicable_month">
                            <option value="">All Months</option>
                            @foreach([4=>'April', 5=>'May', 6=>'June', 7=>'July', 8=>'August', 9=>'September', 10=>'October', 11=>'November', 12=>'December', 1=>'January', 2=>'February', 3=>'March'] as $num => $name)
                                <option value="{{ $num }}">{{ $name }}</option>
                            @endforeach
                        </select>
                        <small class="text-muted">Leave blank to apply to all months in the session.</small>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Discount</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
