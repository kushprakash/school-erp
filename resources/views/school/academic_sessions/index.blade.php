@extends('layouts.school')

@section('title', 'Academic Session Master')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Academic Session Creation Panel -->
    <div class="col-lg-4">
        <div class="card-modern">
              <div class="card-header-modern">
                <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-calendar-plus text-primary me-2"></i>Create New Session</h5>
            </div>
            
            <form action="{{ route('school.academic_sessions.store') }}" method="POST">
                @csrf
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SESSION NAME</label>
                    <input type="text" name="session_name" class="form-control form-control-modern" placeholder="e.g. 2026-2027" required>
                </div>
                
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">START DATE</label>
                    <input type="date" name="start_date" class="form-control form-control-modern" required>
                </div>
                
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">END DATE</label>
                    <input type="date" name="end_date" class="form-control form-control-modern" required>
                </div>

                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">BRANCH (Optional)</label>
                    <select name="branch_id" class="form-select form-control-modern">
                        <option value="">All Branches (Global)</option>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-check form-switch mb-4">
                    <input class="form-check-input" type="checkbox" role="switch" id="isCurrentSwitch" name="is_current" value="1" checked>
                    <label class="form-check-label fw-medium text-dark" for="isCurrentSwitch">Mark as Current Active Session</label>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2.5 mt-2 shadow-sm"><i class="fa-solid fa-check me-2"></i>Save Session</button>
            </form>
        </div>
    </div>

    <!-- Active Sessions List -->
    <div class="col-lg-8">
        <div class="card-modern p-0 overflow-hidden">
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Session Name</th>
                            <th>Duration</th>
                            <th>Branch Scope</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($sessions as $session)
                            <tr>
                                <td class="ps-4">
                                    <span class="fw-bold text-dark">{{ $session->session_name }}</span>
                                    @if($session->is_current)
                                        <span class="badge bg-primary text-white border rounded-pill px-2 py-0.5 ms-2" style="font-size: 10px;">Current</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="text-muted" style="font-size: 13px;">
                                        <i class="bi bi-calendar-range me-1"></i>
                                        {{ \Carbon\Carbon::parse($session->start_date)->format('M d, Y') }} - 
                                        {{ \Carbon\Carbon::parse($session->end_date)->format('M d, Y') }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $session->branch ? $session->branch->name : 'Global' }}</span>
                                </td>
                                <td>
                                    @if($session->status === 'active')
                                        <span class="badge badge-modern bg-success-subtle text-success">Active</span>
                                    @else
                                        <span class="badge badge-modern bg-danger-subtle text-danger">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-light border text-primary me-1" data-bs-toggle="modal" data-bs-target="#editModal{{ $session->id }}"><i class="bi bi-pencil"></i></button>
                                    
                                    @if(!$session->is_current)
                                    <form action="{{ route('school.academic_sessions.delete', $session->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-light border text-danger" onclick="return confirm('Are you sure you want to delete this session?');"><i class="bi bi-trash"></i></button>
                                    </form>
                                    @else
                                    <button class="btn btn-sm btn-light border text-muted" disabled title="Cannot delete current session"><i class="bi bi-trash"></i></button>
                                    @endif
                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal{{ $session->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg">
                                        <div class="modal-header border-bottom">
                                            <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square text-primary me-2"></i>Edit Session</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('school.academic_sessions.update', $session->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-body p-4">
                                                <div class="mb-3">
                                                    <label class="form-label text-muted small fw-bold">SESSION NAME</label>
                                                    <input type="text" name="session_name" class="form-control form-control-modern" value="{{ $session->session_name }}" required>
                                                </div>
                                                
                                                <div class="row">
                                                    <div class="col-6 mb-3">
                                                        <label class="form-label text-muted small fw-bold">START DATE</label>
                                                        <input type="date" name="start_date" class="form-control form-control-modern" value="{{ $session->start_date }}" required>
                                                    </div>
                                                    <div class="col-6 mb-3">
                                                        <label class="form-label text-muted small fw-bold">END DATE</label>
                                                        <input type="date" name="end_date" class="form-control form-control-modern" value="{{ $session->end_date }}" required>
                                                    </div>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label text-muted small fw-bold">BRANCH SCOPE</label>
                                                    <select name="branch_id" class="form-select form-control-modern">
                                                        <option value="">All Branches (Global)</option>
                                                        @foreach($branches as $b)
                                                            <option value="{{ $b->id }}" {{ $session->branch_id == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label text-muted small fw-bold">STATUS</label>
                                                    <select name="status" class="form-select form-control-modern">
                                                        <option value="active" {{ $session->status == 'active' ? 'selected' : '' }}>Active</option>
                                                        <option value="inactive" {{ $session->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                    </select>
                                                </div>

                                                <div class="form-check form-switch mb-2 mt-3">
                                                    <input class="form-check-input" type="checkbox" role="switch" id="isCurrentSwitchEdit{{ $session->id }}" name="is_current" value="1" {{ $session->is_current ? 'checked' : '' }}>
                                                    <label class="form-check-label fw-medium text-dark" for="isCurrentSwitchEdit{{ $session->id }}">Mark as Current Active Session</label>
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light border-top-0">
                                                <button type="button" class="btn btn-light border px-4" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="text-muted"><i class="bi bi-calendar-x fs-1 d-block mb-3"></i>No academic sessions found.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
