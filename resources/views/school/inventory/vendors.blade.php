@extends('layouts.school')

@section('title', 'Vendor Master - Inventory Management')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-shop-window text-success me-2"></i>Vendor Master</h5>
                    <p class="text-secondary small mb-0">Manage details of external suppliers, contractors, and service providers (shared with Office Expenses).</p>
                </div>
                <button type="button" class="btn btn-success text-white btn-sm px-4 py-2.5 fw-bold" onclick="openVendorModal()">
                    <i class="bi bi-plus me-1"></i>Add Vendor
                </button>
            </div>
        </div>
    </div>

    <!-- Vendor List -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-0 overflow-hidden bg-white" style="border-radius: 12px;">
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Supplier / Vendor Name</th>
                            <th>Contact Info</th>
                            <th>Address</th>
                            <th class="text-end pe-4" style="width: 15%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vendors as $vendor)
                            <tr id="vendor_row_{{ $vendor->id }}">
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $vendor->name }}</div>
                                </td>
                                <td>
                                    @if($vendor->phone)
                                        <div class="text-dark small"><i class="bi bi-telephone text-muted me-1"></i>{{ $vendor->phone }}</div>
                                    @endif
                                    @if($vendor->email)
                                        <div class="text-secondary small"><i class="bi bi-envelope text-muted me-1"></i>{{ $vendor->email }}</div>
                                    @endif
                                    @if(!$vendor->phone && !$vendor->email)
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="text-secondary small">{{ $vendor->address ?: '-' }}</td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-outline-warning btn-sm border-0 me-1" onclick="openVendorModal({{ $vendor->id }}, '{{ addslashes($vendor->name) }}', '{{ addslashes($vendor->phone) }}', '{{ addslashes($vendor->email) }}', '{{ addslashes($vendor->address) }}')" title="Edit Vendor">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm border-0" onclick="deleteVendor({{ $vendor->id }})" title="Delete Vendor">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="bi bi-shop display-3 opacity-30 mb-3 d-block"></i>
                                    <h5>No vendors registered yet.</h5>
                                    <p class="small text-secondary">Click the "Add Vendor" button to register your first supplier.</p>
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

@section('modals')
<!-- Vendor Modal -->
<div class="modal" id="vendorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 10px;">
            <form id="vendorForm" onsubmit="submitVendorForm(event)">
                @csrf
                <input type="hidden" id="vendor_id" name="id">
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold text-dark mb-0" id="vendorModalTitle">Add Vendor</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">VENDOR NAME <span class="text-danger">*</span></label>
                        <input type="text" id="vendor_name" name="name" class="form-control form-control-modern" required placeholder="e.g. Staples Inc.">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">PHONE NUMBER</label>
                            <input type="text" id="vendor_phone" name="phone" class="form-control form-control-modern" placeholder="e.g. +91 98765 43210">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">EMAIL ADDRESS</label>
                            <input type="email" id="vendor_email" name="email" class="form-control form-control-modern" placeholder="e.g. info@staples.com">
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label text-muted small fw-bold">OFFICE ADDRESS</label>
                        <textarea id="vendor_address" name="address" class="form-control form-control-modern" rows="3" placeholder="e.g. Street, State, Pin Code"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success text-white px-4 fw-bold" id="vendorSubmitBtn">Save Vendor</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    function openVendorModal(id = null, name = '', phone = '', email = '', address = '') {
        $('#vendor_id').val(id);
        $('#vendor_name').val(name);
        $('#vendor_phone').val(phone);
        $('#vendor_email').val(email);
        $('#vendor_address').val(address);
        
        if (id) {
            $('#vendorModalTitle').text('Edit Vendor');
        } else {
            $('#vendorModalTitle').text('Add Vendor');
        }
        $('#vendorModal').modal('show');
    }

    function submitVendorForm(e) {
        e.preventDefault();
        const id = $('#vendor_id').val();
        const url = id ? `/school/inventory/vendors/update/${id}` : '/school/inventory/vendors';
        
        $('#vendorSubmitBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');
        
        $.ajax({
            url: url,
            type: 'POST',
            data: $('#vendorForm').serialize(),
            success: function(res) {
                if (res.success) {
                    location.reload();
                } else {
                    alert(res.message);
                    $('#vendorSubmitBtn').prop('disabled', false).text('Save Vendor');
                }
            },
            error: function(err) {
                alert('Request failed. Please try again.');
                $('#vendorSubmitBtn').prop('disabled', false).text('Save Vendor');
            }
        });
    }

    function deleteVendor(id) {
        if (!confirm('Are you sure you want to delete this vendor? This might fail if the vendor is associated with purchases or expenses.')) return;
        
        $.ajax({
            url: `/school/inventory/vendors/delete/${id}`,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function(res) {
                if (res.success) {
                    location.reload();
                } else {
                    alert(res.message);
                }
            },
            error: function(err) {
                alert('Delete request failed.');
            }
        });
    }
</script>
@endsection
