@extends('layouts.school')

@section('title', 'Template Manager - ID Card Management')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-layout-text-sidebar-reverse text-primary me-2"></i>ID Card Template Manager</h5>
                    <p class="text-secondary small mb-0">Create and customize ID card layouts for Students and Staff with color themes, field toggles, and image uploads.</p>
                </div>
                <button type="button" class="btn btn-primary btn-sm px-4 fw-bold" onclick="openTemplateModal()">
                    <i class="bi bi-plus me-1"></i>Create Template
                </button>
            </div>
        </div>
    </div>

    <!-- Template List -->
    <div class="col-12">
        <div class="row g-4">
            @forelse($templates as $tpl)
            <div class="col-md-6 col-lg-4" id="tpl_card_{{ $tpl->id }}">
                <div class="card shadow-sm border-0 h-100 bg-white" style="border-radius: 12px;">
                    <!-- Mini preview strip -->
                    <div style="height: 8px; border-radius: 12px 12px 0 0; background: {{ $tpl->card_bg_color }};"></div>
                    <div class="card-body p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div>
                                <span class="badge fw-bold text-uppercase px-2 py-1 mb-2" style="background: {{ $tpl->accent_color }}; color: #000; font-size: 10px;">
                                    {{ $tpl->holder_type }} • {{ $tpl->orientation }}
                                </span>
                                <h6 class="fw-bold text-dark mb-0">{{ $tpl->name }}</h6>
                            </div>
                            <div class="dropdown">
                                <button class="btn btn-link text-secondary p-0" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm">
                                    <li><button class="dropdown-item text-warning" onclick='editTemplate(@json($tpl))'><i class="bi bi-pencil-fill me-2"></i>Edit</button></li>
                                    <li><button class="dropdown-item text-danger" onclick="deleteTemplate({{ $tpl->id }})"><i class="bi bi-trash-fill me-2"></i>Delete</button></li>
                                </ul>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mb-3">
                            <div class="rounded-circle border" style="width:18px; height:18px; background:{{ $tpl->card_bg_color }};" title="Card Background"></div>
                            <div class="rounded-circle border" style="width:18px; height:18px; background:{{ $tpl->accent_color }};" title="Accent Color"></div>
                            <div class="rounded-circle border" style="width:18px; height:18px; background:{{ $tpl->header_text_color }};" title="Header Text"></div>
                        </div>

                        <div class="row g-1 text-center" style="font-size: 10px;">
                            @foreach([['show_photo','Photo'],['show_name','Name'],['show_class_section','Class'],['show_roll_no','Roll'],['show_dob','DOB'],['show_blood_group','Blood'],['show_qr_code','QR'],['show_barcode','Barcode']] as $field)
                            <div class="col-3">
                                <span class="badge w-100 px-1 py-1 {{ $tpl->{$field[0]} ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                    {{ $field[1] }}
                                </span>
                            </div>
                            @endforeach
                        </div>

                        @if($tpl->footer_title)
                        <div class="mt-3 pt-2 border-top text-muted small text-truncate">
                            <i class="bi bi-building me-1"></i>{{ $tpl->footer_title }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="card shadow-sm border-0 p-5 text-center text-muted bg-white" style="border-radius: 12px;">
                    <i class="bi bi-layout-text-sidebar-reverse display-3 opacity-30 mb-3 d-block"></i>
                    <h5>No templates found. Default templates will auto-seed on migration.</h5>
                    <p class="small text-secondary">Create a custom template using the button above.</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@section('modals')
<div class="modal" id="templateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
            <form id="templateForm" onsubmit="submitTemplate(event)" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="tpl_id" name="id">
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold text-dark mb-0" id="templateModalTitle">Create ID Card Template</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">TEMPLATE NAME <span class="text-danger">*</span></label>
                            <input type="text" id="tpl_name" name="name" class="form-control form-control-modern" required placeholder="e.g. Standard Student Card (Blue)">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-bold">HOLDER TYPE <span class="text-danger">*</span></label>
                            <select id="tpl_holder_type" name="holder_type" class="form-select form-control-modern" required>
                                <option value="student">Student</option>
                                <option value="staff">Staff</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-bold">ORIENTATION <span class="text-danger">*</span></label>
                            <select id="tpl_orientation" name="orientation" class="form-select form-control-modern" required>
                                <option value="portrait">Portrait</option>
                                <option value="landscape">Landscape</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-bold">CARD BG COLOR</label>
                            <input type="color" id="tpl_card_bg_color" name="card_bg_color" class="form-control form-control-color w-100" value="#1e3a5f">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-bold">HEADER TEXT COLOR</label>
                            <input type="color" id="tpl_header_text_color" name="header_text_color" class="form-control form-control-color w-100" value="#ffffff">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-bold">BODY TEXT COLOR</label>
                            <input type="color" id="tpl_body_text_color" name="body_text_color" class="form-control form-control-color w-100" value="#1a1a2e">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-bold">ACCENT COLOR</label>
                            <input type="color" id="tpl_accent_color" name="accent_color" class="form-control form-control-color w-100" value="#f0c040">
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold">BACKGROUND / BORDER IMAGE</label>
                            <input type="file" name="background_image" class="form-control form-control-modern" accept="image/*">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold">LOGO IMAGE</label>
                            <input type="file" name="logo_image" class="form-control form-control-modern" accept="image/*">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold">SIGNATURE / SEAL IMAGE</label>
                            <input type="file" name="signature_image" class="form-control form-control-modern" accept="image/*">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">VISIBLE FIELDS</label>
                        <div class="p-3 bg-light rounded" style="border-radius: 8px;">
                            <div class="row g-2">
                                @foreach([
                                    ['show_photo','Photo'],['show_name','Student/Staff Name'],
                                    ['show_class_section','Class & Section'],['show_roll_no','Roll Number'],
                                    ['show_dob','Date of Birth'],['show_blood_group','Blood Group'],
                                    ['show_contact','Contact Number'],['show_admission_no','Admission No'],
                                    ['show_qr_code','QR Code'],['show_barcode','Barcode'],
                                    ['show_validity','Validity Date']
                                ] as $field)
                                <div class="col-md-4">
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="tpl_{{ $field[0] }}" name="{{ $field[0] }}" value="1" checked>
                                        <label class="form-check-label small" for="tpl_{{ $field[0] }}">{{ $field[1] }}</label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-0">
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold">FOOTER TITLE / SCHOOL NAME</label>
                            <input type="text" id="tpl_footer_title" name="footer_title" class="form-control form-control-modern" placeholder="e.g. ABC Public School">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold">FOOTER ADDRESS</label>
                            <input type="text" id="tpl_footer_address" name="footer_address" class="form-control form-control-modern" placeholder="123 Main St, City">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold">VALIDITY TEXT</label>
                            <input type="text" id="tpl_validity_text" name="validity_text" class="form-control form-control-modern" placeholder="Valid: 2025-2026">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold" id="tplSubmitBtn">Save Template</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    const toggleFields = ['show_photo','show_name','show_class_section','show_roll_no','show_dob',
        'show_blood_group','show_contact','show_admission_no','show_qr_code','show_barcode','show_validity'];

    function openTemplateModal() {
        $('#tpl_id').val('');
        $('#templateForm')[0].reset();
        toggleFields.forEach(f => $(`#tpl_${f}`).prop('checked', true));
        $('#templateModalTitle').text('Create ID Card Template');
        $('#templateModal').modal('show');
    }

    function editTemplate(tpl) {
        $('#tpl_id').val(tpl.id);
        $('#tpl_name').val(tpl.name);
        $('#tpl_holder_type').val(tpl.holder_type);
        $('#tpl_orientation').val(tpl.orientation);
        $('#tpl_card_bg_color').val(tpl.card_bg_color || '#1e3a5f');
        $('#tpl_header_text_color').val(tpl.header_text_color || '#ffffff');
        $('#tpl_body_text_color').val(tpl.body_text_color || '#1a1a2e');
        $('#tpl_accent_color').val(tpl.accent_color || '#f0c040');
        $('#tpl_footer_title').val(tpl.footer_title || '');
        $('#tpl_footer_address').val(tpl.footer_address || '');
        $('#tpl_validity_text').val(tpl.validity_text || '');
        toggleFields.forEach(f => $(`#tpl_${f}`).prop('checked', tpl[f] == 1 || tpl[f] === true));
        $('#templateModalTitle').text('Edit ID Card Template');
        $('#templateModal').modal('show');
    }

    function submitTemplate(e) {
        e.preventDefault();
        const id = $('#tpl_id').val();
        const url = id ? `/school/id-cards/templates/update/${id}` : '/school/id-cards/templates';
        $('#tplSubmitBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');
        $.ajax({
            url: url, type: 'POST',
            data: new FormData(e.target),
            processData: false, contentType: false,
            success: function(res) {
                if (res.success) { location.reload(); }
                else { alert(res.message); $('#tplSubmitBtn').prop('disabled', false).text('Save Template'); }
            },
            error: function() { alert('Request failed.'); $('#tplSubmitBtn').prop('disabled', false).text('Save Template'); }
        });
    }

    function deleteTemplate(id) {
        if (!confirm('Delete this template? It cannot be deleted if ID cards have already been generated with it.')) return;
        $.ajax({
            url: `/school/id-cards/templates/delete/${id}`,
            type: 'DELETE', data: { _token: '{{ csrf_token() }}' },
            success: function(res) { if (res.success) { location.reload(); } else { alert(res.message); } },
            error: function() { alert('Delete failed.'); }
        });
    }
</script>
@endsection
