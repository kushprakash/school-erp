@extends('layouts.school')
@section('title', 'Follow Ups')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-telephone-forward me-2"></i>Follow Up List</h5>
                <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addFollowUpModal"><i class="bi bi-plus"></i> Add Follow Up</button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Enquiry Details</th>
                                <th>Follow Up Date</th>
                                <th>Next Date</th>
                                <th>Response</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($followups as $followup)
                            <tr>
                                <td>{{ $followup->enquiry->name ?? 'Unknown' }}<br><small class="text-muted">{{ $followup->enquiry->phone ?? '' }}</small></td>
                                <td>{{ $followup->follow_up_date }}</td>
                                <td>{{ $followup->next_follow_up_date }}</td>
                                <td>{{ $followup->response }}</td>
                                <td>{{ $followup->status }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        @if(($followup->status ?? 'active') === 'active' && ($followup->enquiry->status ?? 'active') === 'active')
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editFollowUpModal{{ $followup->id }}"><i class="bi bi-pencil"></i></button>
                                            <form action="{{ route('school.front_office.followups.delete', $followup->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this follow up?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        @else
                                            <button class="btn btn-sm btn-outline-secondary disabled" title="Closed Follow Up cannot be edited or deleted"><i class="bi bi-lock me-1"></i> Locked</button>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            <!-- Edit Follow Up Modal -->
                            <div class="modal fade" id="editFollowUpModal{{ $followup->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg" style="border-radius: 0 !important;">
                                        <div class="modal-header card-header-modern m-0 rounded-0">
                                            <h5 class="modal-title fw-bold"><i class="bi bi-telephone-plus me-2"></i>Edit Follow Up</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('school.front_office.followups.update', $followup->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-body text-start" style="padding: 2.5rem 2rem;">
                                                <div class="row g-4">
                                                    <div class="col-md-12">
                                                        <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-person me-1 text-primary"></i> Select Enquiry <span class="text-danger">*</span></label>
                                                        <select name="enquiry_id" class="form-select form-control-modern bg-light" required>
                                                            <option value="">-- Choose Enquiry --</option>
                                                            @foreach($enquiries as $enquiry)
                                                                <option value="{{ $enquiry->id }}" {{ $followup->enquiry_id == $enquiry->id ? 'selected' : '' }}>{{ $enquiry->name }} ({{ $enquiry->phone }})</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-calendar-check me-1 text-primary"></i> Follow Up Date <span class="text-danger">*</span></label>
                                                        <input type="date" name="follow_up_date" class="form-control form-control-modern bg-light" value="{{ $followup->follow_up_date }}" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-calendar-plus me-1 text-primary"></i> Next Follow Up Date</label>
                                                        <input type="date" name="next_follow_up_date" class="form-control form-control-modern bg-light" value="{{ $followup->next_follow_up_date }}">
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-activity me-1 text-primary"></i> Update Status</label>
                                                        <select name="status" class="form-select form-control-modern bg-light">
                                                            <option value="active" {{ $followup->status == 'active' ? 'selected' : '' }}>🟢 Active</option>
                                                            <option value="converted" {{ $followup->status == 'converted' ? 'selected' : '' }}>✅ Converted</option>
                                                            <option value="dead" {{ $followup->status == 'dead' ? 'selected' : '' }}>❌ Dead</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-chat-left-text me-1 text-primary"></i> Response / Notes <span class="text-danger">*</span></label>
                                                        <textarea name="response" class="form-control form-control-modern bg-light" rows="3" required>{{ $followup->response }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer" style="padding: 1.5rem 2rem; background-color: #f8fafc; border-top: 1px solid #e2e8f0;">
                                                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal" style="border-radius: 0 !important; font-weight: 500;">Cancel</button>
                                                <button type="submit" class="btn btn-primary px-5" style="border-radius: 0 !important; font-weight: 500;"><i class="bi bi-check2-circle me-2"></i> Update Follow Up</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <tr><td colspan="6" class="text-center py-4">No follow ups found</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Follow Up Modal -->
<div class="modal fade" id="addFollowUpModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 0 !important;">
            <div class="modal-header card-header-modern m-0 rounded-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-telephone-plus me-2"></i>Register Follow Up</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.front_office.followups.store') }}" method="POST">
                @csrf
                <div class="modal-body" style="padding: 2.5rem 2rem;">
                    <div class="row g-4">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-person me-1 text-primary"></i> Select Enquiry <span class="text-danger">*</span></label>
                            <select name="enquiry_id" class="form-select form-control-modern bg-light" required>
                                <option value="">-- Choose Enquiry --</option>
                                @foreach($enquiries as $enquiry)
                                    <option value="{{ $enquiry->id }}">{{ $enquiry->name }} ({{ $enquiry->phone }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-calendar-check me-1 text-primary"></i> Follow Up Date <span class="text-danger">*</span></label>
                            <input type="date" name="follow_up_date" class="form-control form-control-modern bg-light" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-calendar-plus me-1 text-primary"></i> Next Follow Up Date</label>
                            <input type="date" name="next_follow_up_date" class="form-control form-control-modern bg-light">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-activity me-1 text-primary"></i> Update Status</label>
                            <select name="status" class="form-select form-control-modern bg-light">
                                <option value="active">🟢 Active</option>
                                <option value="converted">✅ Converted</option>
                                <option value="dead">❌ Dead</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-chat-left-text me-1 text-primary"></i> Response / Notes <span class="text-danger">*</span></label>
                            <textarea name="response" class="form-control form-control-modern bg-light" rows="3" placeholder="Enter follow up details..." required></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="padding: 1.5rem 2rem; background-color: #f8fafc; border-top: 1px solid #e2e8f0;">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal" style="border-radius: 0 !important; font-weight: 500;">Cancel</button>
                    <button type="submit" class="btn btn-primary px-5" style="border-radius: 0 !important; font-weight: 500;"><i class="bi bi-check2-circle me-2"></i> Save Follow Up</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
