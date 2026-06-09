@extends('layouts.school')
@section('title', 'Enquiries')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-person-lines-fill me-2"></i>Enquiry List</h5>
                <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addEnquiryModal"><i class="bi bi-plus"></i> Add Enquiry</button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Date</th>
                                <th>Next Follow Up</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($enquiries as $enquiry)
                            <tr>
                                <td>{{ $enquiry->name }}</td>
                                <td>{{ $enquiry->phone }}</td>
                                <td>{{ $enquiry->enquiry_date }}</td>
                                <td>{{ $enquiry->next_follow_up_date }}</td>
                                <td>{{ $enquiry->status }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        @if(($enquiry->status ?? 'active') === 'active')
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editEnquiryModal{{ $enquiry->id }}"><i class="bi bi-pencil"></i></button>
                                            <form action="{{ route('school.front_office.enquiries.delete', $enquiry->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this enquiry?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                            </form>
                                        @else
                                            <button class="btn btn-sm btn-outline-secondary disabled" title="Closed Enquiry cannot be edited or deleted"><i class="bi bi-lock me-1"></i> Locked</button>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            <!-- Edit Enquiry Modal -->
                            <div class="modal fade" id="editEnquiryModal{{ $enquiry->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg" style="border-radius: 0 !important;">
                                        <div class="modal-header card-header-modern m-0 rounded-0">
                                            <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Enquiry</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('school.front_office.enquiries.update', $enquiry->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-body" style="padding: 2.5rem 2rem;">
                                                <div class="row g-4 text-start">
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-person me-1 text-primary"></i> Full Name <span class="text-danger">*</span></label>
                                                        <input type="text" name="name" class="form-control form-control-modern bg-light" value="{{ $enquiry->name }}" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-telephone me-1 text-primary"></i> Phone Number <span class="text-danger">*</span></label>
                                                        <input type="text" name="phone" class="form-control form-control-modern bg-light" value="{{ $enquiry->phone }}" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-envelope me-1 text-primary"></i> Email Address</label>
                                                        <input type="email" name="email" class="form-control form-control-modern bg-light" value="{{ $enquiry->email }}">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-calendar3 me-1 text-primary"></i> Enquiry Date <span class="text-danger">*</span></label>
                                                        <input type="date" name="enquiry_date" class="form-control form-control-modern bg-light" value="{{ $enquiry->enquiry_date }}" required>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-calendar-event me-1 text-primary"></i> Next Follow Up Date</label>
                                                        <input type="date" name="next_follow_up_date" class="form-control form-control-modern bg-light" value="{{ $enquiry->next_follow_up_date }}">
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-megaphone me-1 text-primary"></i> Source</label>
                                                        <select name="source" class="form-select form-control-modern bg-light">
                                                            <option value="">-- Select Source --</option>
                                                            <option value="Advertisement" {{ $enquiry->source == 'Advertisement' ? 'selected' : '' }}>Advertisement</option>
                                                            <option value="Social Media" {{ $enquiry->source == 'Social Media' ? 'selected' : '' }}>Social Media</option>
                                                            <option value="Reference" {{ $enquiry->source == 'Reference' ? 'selected' : '' }}>Reference</option>
                                                            <option value="Walk-in" {{ $enquiry->source == 'Walk-in' ? 'selected' : '' }}>Walk-in</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-activity me-1 text-primary"></i> Status</label>
                                                        <select name="status" class="form-select form-control-modern bg-light">
                                                            <option value="active" {{ $enquiry->status == 'active' ? 'selected' : '' }}>🟢 Active</option>
                                                            <option value="converted" {{ $enquiry->status == 'converted' ? 'selected' : '' }}>✅ Converted</option>
                                                            <option value="dead" {{ $enquiry->status == 'dead' ? 'selected' : '' }}>❌ Dead</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-geo-alt me-1 text-primary"></i> Address</label>
                                                        <textarea name="address" class="form-control form-control-modern bg-light" rows="3">{{ $enquiry->address }}</textarea>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer" style="padding: 1.5rem 2rem; background-color: #f8fafc; border-top: 1px solid #e2e8f0;">
                                                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal" style="border-radius: 0 !important; font-weight: 500;">Cancel</button>
                                                <button type="submit" class="btn btn-primary px-5" style="border-radius: 0 !important; font-weight: 500;"><i class="bi bi-check2-circle me-2"></i> Update Enquiry</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <tr><td colspan="6" class="text-center py-4">No enquiries found</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Enquiry Modal -->
<div class="modal fade" id="addEnquiryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 0 !important;">
            <div class="modal-header card-header-modern m-0 rounded-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-person-plus-fill me-2"></i>Register New Enquiry</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.front_office.enquiries.store') }}" method="POST">
                @csrf
                <div class="modal-body" style="padding: 2.5rem 2rem;">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-person me-1 text-primary"></i> Full Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control form-control-modern bg-light" placeholder="e.g. John Doe" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-telephone me-1 text-primary"></i> Phone Number <span class="text-danger">*</span></label>
                            <input type="text" name="phone" class="form-control form-control-modern bg-light" placeholder="e.g. 9876543210" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-envelope me-1 text-primary"></i> Email Address</label>
                            <input type="email" name="email" class="form-control form-control-modern bg-light" placeholder="e.g. john@example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-calendar3 me-1 text-primary"></i> Enquiry Date <span class="text-danger">*</span></label>
                            <input type="date" name="enquiry_date" class="form-control form-control-modern bg-light" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-calendar-event me-1 text-primary"></i> Next Follow Up Date</label>
                            <input type="date" name="next_follow_up_date" class="form-control form-control-modern bg-light">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-megaphone me-1 text-primary"></i> Source</label>
                            <select name="source" class="form-select form-control-modern bg-light">
                                <option value="">-- Select Source --</option>
                                <option value="Advertisement">Advertisement</option>
                                <option value="Social Media">Social Media</option>
                                <option value="Reference">Reference</option>
                                <option value="Walk-in">Walk-in</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-activity me-1 text-primary"></i> Status</label>
                            <select name="status" class="form-select form-control-modern bg-light">
                                <option value="active">🟢 Active</option>
                                <option value="converted">✅ Converted</option>
                                <option value="dead">❌ Dead</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" style="color: #475569;"><i class="bi bi-geo-alt me-1 text-primary"></i> Address</label>
                            <textarea name="address" class="form-control form-control-modern bg-light" rows="3" placeholder="Enter complete address..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="padding: 1.5rem 2rem; background-color: #f8fafc; border-top: 1px solid #e2e8f0;">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal" style="border-radius: 0 !important; font-weight: 500;">Cancel</button>
                    <button type="submit" class="btn btn-primary px-5" style="border-radius: 0 !important; font-weight: 500;"><i class="bi bi-check2-circle me-2"></i> Save Enquiry</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
