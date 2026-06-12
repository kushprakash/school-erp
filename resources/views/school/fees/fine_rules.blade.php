@extends('layouts.school')
@section('title', 'Fine Rules Master')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Fine Rules Master</h5>
                <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addModal"><i class="bi bi-plus"></i> Add Fine Rule</button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Fine Type</th>
                                <th>Due Date</th>
                                <th>Grace Period</th>
                                <th>Fine Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($fineRules as $item)
                            <tr>
                                <td>
                                    <span class="badge bg-secondary text-capitalize">{{ $item->fine_type }}</span>
                                </td>
                                <td>{{ $item->due_date_day }}{{ date('S', mktime(0, 0, 0, 1, $item->due_date_day)) }} of Month</td>
                                <td>{{ $item->grace_days }} Day(s)</td>
                                <td class="fw-bold text-danger">₹{{ number_format($item->fine_amount, 2) }}</td>
                                <td>
                                    @if($item->status == 'active')
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}"><i class="bi bi-pencil"></i></button>
                                        <form action="{{ route('school.fee.fine_rules.delete', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this Fine Rule?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        No Fine Rules configured. Click 'Add Fine Rule' to create one.
                                    </div>
                                </td>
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

@foreach($fineRules as $item)
<!-- Edit Modal -->
<div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 0 !important;">
            <div class="modal-header card-header-modern m-0 rounded-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Fine Rule</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.fee.fine_rules.update') }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{ $item->id }}">
                <div class="modal-body" style="padding: 2.5rem 2rem;">
                    <div class="row g-4 text-start">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Fine Type <span class="text-danger">*</span></label>
                            <select name="fine_type" class="form-control form-control-modern bg-light" required>
                                <option value="fixed" {{ $item->fine_type == 'fixed' ? 'selected' : '' }}>Fixed Amount</option>
                                <option value="daily" {{ $item->fine_type == 'daily' ? 'selected' : '' }}>Per Day</option>
                                <option value="monthly" {{ $item->fine_type == 'monthly' ? 'selected' : '' }}>Per Month</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Due Date Day <span class="text-danger">*</span></label>
                            <input type="number" name="due_date_day" class="form-control form-control-modern bg-light" value="{{ $item->due_date_day }}" min="1" max="31" required placeholder="e.g. 10">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Grace Days <span class="text-danger">*</span></label>
                            <input type="number" name="grace_days" class="form-control form-control-modern bg-light" value="{{ $item->grace_days }}" min="0" required placeholder="e.g. 5">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Fine Amount (₹) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="fine_amount" class="form-control form-control-modern bg-light" value="{{ $item->fine_amount }}" min="0" required placeholder="0.00">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold" style="color: #475569;">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-control form-control-modern bg-light" required>
                                <option value="active" {{ $item->status == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $item->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            <small class="text-muted d-block mt-1">Note: Only one Fine Rule can be active at a time.</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="padding: 1.5rem 2rem; background-color: #f8fafc; border-top: 1px solid #e2e8f0;">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal" style="border-radius: 0 !important; font-weight: 500;">Cancel</button>
                    <button type="submit" class="btn btn-primary px-5" style="border-radius: 0 !important; font-weight: 500;"><i class="bi bi-check2-circle me-2"></i> Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

<!-- Add Modal -->  
<div class="modal fade text-start" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 0 !important;">
            <div class="modal-header card-header-modern m-0 rounded-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Add Fine Rule</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.fee.fine_rules.store') }}" method="POST">
                @csrf
                <div class="modal-body" style="padding: 2.5rem 2rem;">
                    <div class="row g-4 text-start">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Fine Type <span class="text-danger">*</span></label>
                            <select name="fine_type" class="form-control form-control-modern bg-light" required>
                                <option value="fixed">Fixed Amount</option>
                                <option value="daily">Per Day</option>
                                <option value="monthly">Per Month</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Due Date Day <span class="text-danger">*</span></label>
                            <input type="number" name="due_date_day" class="form-control form-control-modern bg-light" min="1" max="31" required placeholder="e.g. 10">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Grace Days <span class="text-danger">*</span></label>
                            <input type="number" name="grace_days" class="form-control form-control-modern bg-light" min="0" required placeholder="e.g. 5">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Fine Amount (₹) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="fine_amount" class="form-control form-control-modern bg-light" min="0" required placeholder="0.00">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold" style="color: #475569;">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-control form-control-modern bg-light" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                            <small class="text-muted d-block mt-1">Note: Activating this rule will deactivate any currently active rule.</small>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="padding: 1.5rem 2rem; background-color: #f8fafc; border-top: 1px solid #e2e8f0;">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal" style="border-radius: 0 !important; font-weight: 500;">Cancel</button>
                    <button type="submit" class="btn btn-primary px-5" style="border-radius: 0 !important; font-weight: 500;"><i class="bi bi-check2-circle me-2"></i> Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
