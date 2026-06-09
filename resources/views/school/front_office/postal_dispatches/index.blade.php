@extends('layouts.school')
@section('title', 'Postal Dispatch')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-send me-2"></i>Postal Dispatch List</h5>
                <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addModal"><i class="bi bi-plus"></i> Add Postal Dispatch</button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>To Title</th>
                                <th>Reference No</th>
                                <th>From Title</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($postal_dispatches as $item)
                            <tr>
                                <td>{{ $item->to_title }}</td>
                                <td>{{ $item->reference_no }}</td>
                                <td>{{ $item->from_title }}</td>
                                <td>{{ $item->date }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}"><i class="bi bi-pencil"></i></button>
                                        <form action="{{ route('school.front_office.postal_dispatches.delete', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this record?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg" style="border-radius: 0 !important;">
                                        <div class="modal-header card-header-modern m-0 rounded-0">
                                            <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Postal Dispatch</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('school.front_office.postal_dispatches.update', $item->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-body" style="padding: 2.5rem 2rem;">
                                                <div class="row g-4 text-start">
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold" style="color: #475569;">To Title <span class="text-danger">*</span></label>
                                                        <input type="text" name="to_title" class="form-control form-control-modern bg-light" value="{{ $item->to_title }}" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold" style="color: #475569;">Reference No</label>
                                                        <input type="text" name="reference_no" class="form-control form-control-modern bg-light" value="{{ $item->reference_no }}">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold" style="color: #475569;">From Title</label>
                                                        <input type="text" name="from_title" class="form-control form-control-modern bg-light" value="{{ $item->from_title }}">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold" style="color: #475569;">Date <span class="text-danger">*</span></label>
                                                        <input type="date" name="date" class="form-control form-control-modern bg-light" value="{{ $item->date }}" required>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label fw-semibold" style="color: #475569;">Address</label>
                                                        <textarea name="address" class="form-control form-control-modern bg-light" rows="2">{{ $item->address }}</textarea>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label fw-semibold" style="color: #475569;">Note</label>
                                                        <textarea name="note" class="form-control form-control-modern bg-light" rows="2">{{ $item->note }}</textarea>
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
                            @empty
                            <tr><td colspan="10" class="text-center py-4">No records found</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 0 !important;">
            <div class="modal-header card-header-modern m-0 rounded-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Add Postal Dispatch</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.front_office.postal_dispatches.store') }}" method="POST">
                @csrf
                <div class="modal-body" style="padding: 2.5rem 2rem;">
                    <div class="row g-4 text-start">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">To Title <span class="text-danger">*</span></label>
                            <input type="text" name="to_title" class="form-control form-control-modern bg-light" value="" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Reference No</label>
                            <input type="text" name="reference_no" class="form-control form-control-modern bg-light" value="">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">From Title</label>
                            <input type="text" name="from_title" class="form-control form-control-modern bg-light" value="">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Date <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control form-control-modern bg-light" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold" style="color: #475569;">Address</label>
                            <textarea name="address" class="form-control form-control-modern bg-light" rows="2"></textarea>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold" style="color: #475569;">Note</label>
                            <textarea name="note" class="form-control form-control-modern bg-light" rows="2"></textarea>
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
