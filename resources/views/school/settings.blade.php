@extends('layouts.school')

@section('content')
<div class="row g-4 animate-slide-up">
    <div class="col-lg-8 mx-auto">
        <div class="card-modern">
            <h5 class="fw-bold text-dark mb-4 border-bottom pb-3"><i class="fa-solid fa-sliders text-primary me-2"></i>Branding & Configuration settings</h5>
            <form action="{{ route('school.settings.update') }}" method="POST">
                @csrf
                
                <h6 class="fw-bold text-primary mb-3">1. Custom Branding Elements</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6 form-group-modern">
                        <label class="form-label text-muted small fw-bold">SCHOOL ERP NAME</label>
                        <input type="text" name="school_name" class="form-control form-control-modern" value="{{ $school->school_name }}" required>
                    </div>
                    <div class="col-md-6 form-group-modern">
                        <label class="form-label text-muted small fw-bold">PORTAL THEME COLOR</label>
                        <div class="d-flex align-items-center">
                            <input type="color" name="theme_color" class="form-control form-control-color me-3" style="width: 60px; height: 44px; border-radius: var(--radius-lg);" value="{{ $school->theme_color ?? '#4e73df' }}" required>
                            <span class="text-muted small">Choose the primary styling accent color.</span>
                        </div>
                    </div>
                    <div class="col-md-12 form-group-modern">
                        <label class="form-label text-muted small fw-bold">CUSTOM DOMAIN / URL MAPPING</label>
                        <input type="text" name="custom_domain" class="form-control form-control-modern" value="{{ $school->custom_domain }}" placeholder="e.g. portal.my-school.com">
                        <div class="form-text text-muted small">Update this domain to map custom domains directly to this school tenant portal.</div>
                    </div>
                </div>

                <h6 class="fw-bold text-primary mb-3">2. Transaction Document Prefixes</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-6 form-group-modern">
                        <label class="form-label text-muted small fw-bold">INVOICE PREFIX</label>
                        <input type="text" name="invoice_prefix" class="form-control form-control-modern" value="{{ $settings['invoice_prefix'] ?? 'INV-' }}" required>
                    </div>
                    <div class="col-md-6 form-group-modern">
                        <label class="form-label text-muted small fw-bold">RECEIPT PREFIX</label>
                        <input type="text" name="receipt_prefix" class="form-control form-control-modern" value="{{ $settings['receipt_prefix'] ?? 'REC-' }}" required>
                    </div>
                </div>

                <h6 class="fw-bold text-primary mb-3">3. Communication Templates</h6>
                <div class="form-group-modern mb-3">
                    <label class="form-label text-muted small fw-bold">ADMISSION SMS TEMPLATE</label>
                    <textarea name="sms_template_admission" class="form-control form-control-modern" rows="3" required>{{ $settings['sms_template_admission'] ?? '' }}</textarea>
                </div>
                <div class="form-group-modern mb-4">
                    <label class="form-label text-muted small fw-bold">ADMISSION EMAIL TEMPLATE</label>
                    <textarea name="email_template_admission" class="form-control form-control-modern" rows="4" required>{{ $settings['email_template_admission'] ?? '' }}</textarea>
                </div>

                <h6 class="fw-bold text-primary mb-3">4. Database Backup & Export</h6>
                <div class="p-3 bg-light rounded-3 mb-4 d-flex justify-content-between align-items-center border">
                    <div>
                        <h6 class="fw-bold mb-1 text-dark"><i class="fa-solid fa-database text-muted me-2"></i>Download SQL Dump</h6>
                        <span class="text-muted small">Export a full backup of the school's MySQL database tables and data.</span>
                    </div>
                    <a href="{{ route('school.settings.backup') }}" class="btn btn-outline-primary fw-medium rounded-pill btn-sm">
                        <i class="fa-solid fa-download me-2"></i>Backup Now
                    </a>
                </div>

                <div class="alert alert-info border-0 shadow-sm d-flex align-items-center mb-4 rounded-3">
                    <i class="fa-solid fa-circle-info fs-4 me-3 text-info"></i>
                    <div>
                        <strong>Real-Time Replication:</strong> General school details like Theme Color and School Name will replicate back to the Master database so billing and domain systems stay in sync.
                    </div>
                </div>

                <button type="submit" class="btn btn-primary px-4 py-2.5"><i class="fa-solid fa-check me-2"></i>Save Configurations</button>
            </form>
        </div>
    </div>
</div>
@endsection
