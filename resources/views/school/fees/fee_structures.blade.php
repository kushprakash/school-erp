@extends('layouts.school')
@section('title', 'Fee Structure Master')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-diagram-3 me-2"></i>Fee Structure Master</h5>
                <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addModal"><i class="bi bi-plus"></i> Add Fee Structure</button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Structure Name</th>
                                <th>Class</th>
                                <th>Fee Group</th>
                                <th>Total Amount</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($feeStructures as $item)
                            <tr>
                                <td>
                                    <div class="fw-bold">{{ $item->name }}</div>
                                    <div class="small text-muted">{{ $item->feeTypes->count() }} Fee Heads</div>
                                </td>
                                <td>{{ $item->schoolClass ? $item->schoolClass->name : 'All Classes' }}</td>
                                <td>{{ $item->feeGroup ? $item->feeGroup->name : 'N/A' }}</td>
                                <td class="fw-bold text-primary">₹{{ number_format($item->total_amount, 2) }}</td>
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
                                        <form action="{{ route('school.fee.structures.delete', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this Fee Structure?');">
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
                                        No Fee Structures found. Click 'Add Fee Structure' to create one.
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

@foreach($feeStructures as $item)
<!-- Edit Modal -->
<div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 0 !important;">
            <div class="modal-header card-header-modern m-0 rounded-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Fee Structure</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.fee.structures.update') }}" method="POST">
                @csrf
                <input type="hidden" name="id" value="{{ $item->id }}">
                <div class="modal-body" style="padding: 2.5rem 2rem;">
                    <div class="row g-4 text-start">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="color: #475569;">Structure Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control form-control-modern bg-light" value="{{ $item->name }}" required placeholder="e.g. Class 1 Full Year">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="color: #475569;">Class <span class="text-danger">*</span></label>
                            <select name="class_id" class="form-control form-control-modern bg-light" required>
                                <option value="">Select Class</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}" {{ $item->class_id == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="color: #475569;">Fee Group <span class="text-danger">*</span></label>
                            <select name="fee_group_id" class="form-control form-control-modern bg-light" required>
                                <option value="">Select Group</option>
                                @foreach($feeGroups as $group)
                                    <option value="{{ $group->id }}" {{ $item->fee_group_id == $group->id ? 'selected' : '' }}>{{ $group->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold mb-3 border-bottom pb-2">Fee Components Allocation</h6>
                            <div class="row g-3">
                                @foreach($feeTypes as $type)
                                    @php
                                        // Check if this type is attached to the item
                                        $attached = $item->feeTypes->where('id', $type->id)->first();
                                        $amount = $attached ? $attached->pivot->amount : '';
                                    @endphp
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center bg-light p-2 rounded border">
                                            <div class="form-check me-3">
                                                <input class="form-check-input" type="checkbox" name="fee_types[]" value="{{ $type->id }}" id="edit_type_{{ $item->id }}_{{ $type->id }}" {{ $attached ? 'checked' : '' }} onchange="toggleEditInput(this, '{{ $item->id }}', '{{ $type->id }}')">
                                                <label class="form-check-label fw-semibold" for="edit_type_{{ $item->id }}_{{ $type->id }}">{{ $type->name }}</label>
                                            </div>
                                            <div class="ms-auto">
                                                <input type="number" step="0.01" class="form-control form-control-sm text-end" name="amounts[{{ $type->id }}]" id="edit_amount_{{ $item->id }}_{{ $type->id }}" placeholder="0.00" value="{{ $amount }}" style="width: 120px;" {{ $attached ? '' : 'disabled' }}>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-md-12 mt-4">
                            <label class="form-label fw-semibold" style="color: #475569;">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-control form-control-modern bg-light" required>
                                <option value="active" {{ $item->status == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $item->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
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
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 0 !important;">
            <div class="modal-header card-header-modern m-0 rounded-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Add Fee Structure</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.fee.structures.store') }}" method="POST">
                @csrf
                <div class="modal-body" style="padding: 2.5rem 2rem;">
                    <div class="row g-4 text-start">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="color: #475569;">Structure Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control form-control-modern bg-light" required placeholder="e.g. Class 1 Full Year">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="color: #475569;">Class <span class="text-danger">*</span></label>
                            <select name="class_id" class="form-control form-control-modern bg-light" required>
                                <option value="">Select Class</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="color: #475569;">Fee Group <span class="text-danger">*</span></label>
                            <select name="fee_group_id" class="form-control form-control-modern bg-light" required>
                                <option value="">Select Group</option>
                                @foreach($feeGroups as $group)
                                    <option value="{{ $group->id }}">{{ $group->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-12 mt-4">
                            <h6 class="fw-bold mb-3 border-bottom pb-2">Fee Components Allocation</h6>
                            <div class="row g-3">
                                @foreach($feeTypes as $type)
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center bg-light p-2 rounded border">
                                            <div class="form-check me-3">
                                                <input class="form-check-input" type="checkbox" name="fee_types[]" value="{{ $type->id }}" id="type_{{ $type->id }}" onchange="toggleInput(this, '{{ $type->id }}')">
                                                <label class="form-check-label fw-semibold" for="type_{{ $type->id }}">{{ $type->name }}</label>
                                            </div>
                                            <div class="ms-auto">
                                                <input type="number" step="0.01" class="form-control form-control-sm text-end" name="amounts[{{ $type->id }}]" id="amount_{{ $type->id }}" placeholder="0.00" style="width: 120px;" disabled>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="col-md-12 mt-4">
                            <label class="form-label fw-semibold" style="color: #475569;">Status <span class="text-danger">*</span></label>
                            <select name="status" class="form-control form-control-modern bg-light" required>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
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

<script>
    function toggleInput(checkbox, typeId) {
        let input = document.getElementById('amount_' + typeId);
        if(checkbox.checked) {
            input.disabled = false;
            input.required = true;
            input.focus();
        } else {
            input.disabled = true;
            input.required = false;
            input.value = '';
        }
    }
    
    function toggleEditInput(checkbox, itemId, typeId) {
        let input = document.getElementById('edit_amount_' + itemId + '_' + typeId);
        if(checkbox.checked) {
            input.disabled = false;
            input.required = true;
            input.focus();
        } else {
            input.disabled = true;
            input.required = false;
            input.value = '';
        }
    }
</script>
@endsection
