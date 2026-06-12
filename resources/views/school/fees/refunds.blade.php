@extends('layouts.school')
@section('title', 'Refund Management')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card-modern mb-4">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-arrow-return-left me-2"></i>Refund Management
                </h5>
                <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                    <i class="bi bi-plus"></i> Process Refund
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Student</th>
                                <th>Receipt Ref</th>
                                <th>Refund Amount</th>
                                <th>Refund Date</th>
                                <th>Reason</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($refunds as $refund)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ optional(optional($refund->feeCollection)->student)->name ?? 'N/A' }}</div>
                                        <small class="text-muted">{{ optional(optional($refund->feeCollection)->student)->admission_no ?? 'N/A' }}</small>
                                    </td>
                                    <td><span class="badge bg-secondary">{{ optional($refund->feeCollection)->receipt_no ?? 'N/A' }}</span></td>
                                    <td><span class="text-danger fw-bold">-₹{{ number_format($refund->refund_amount, 2) }}</span></td>
                                    <td>{{ \Carbon\Carbon::parse($refund->refund_date)->format('d M Y') }}</td>
                                    <td>{{ $refund->refund_reason }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">No refunds processed yet.</td>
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
                <h5 class="modal-title">Process Refund</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('school.fee.refunds.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label text-secondary fw-semibold">Select Receipt <span class="text-danger">*</span></label>
                        <select class="form-select form-control-modern bg-light" name="fee_collection_id" required>
                            <option value="">Choose Receipt...</option>
                            @foreach($collections as $collection)
                                <option value="{{ $collection->id }}">
                                    {{ $collection->receipt_no }} - {{ optional($collection->student)->name }} (Paid: ₹{{ number_format($collection->total_amount, 2) }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary fw-semibold">Refund Amount <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="refund_amount" class="form-control form-control-modern bg-light" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary fw-semibold">Refund Date <span class="text-danger">*</span></label>
                        <input type="date" name="refund_date" class="form-control form-control-modern bg-light" required value="{{ date('Y-m-d') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-secondary fw-semibold">Refund Reason <span class="text-danger">*</span></label>
                        <textarea name="refund_reason" class="form-control form-control-modern bg-light" rows="3" required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Process Refund</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
