@extends('layouts.school')

@section('title', 'Template Manager - Certificate Management')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-award text-primary me-2"></i>Template Manager</h5>
                    <p class="text-secondary small mb-0">Create and customize certificate layouts. Set standard headers, sub-headers, body paragraphs with placeholders, signature lines, and background themes.</p>
                </div>
                <button type="button" class="btn btn-primary btn-sm px-4 py-2.5 fw-bold" onclick="openTemplateModal()">
                    <i class="bi bi-plus me-1"></i>Create Template
                </button>
            </div>
        </div>
    </div>

    <!-- Template List -->
    <div class="col-12">
        <div class="row g-4">
            @forelse($templates as $template)
                <div class="col-md-6 col-lg-4" id="template_card_{{ $template->id }}">
                    <div class="card shadow-sm border-0 h-100 bg-white" style="border-radius: 12px; transition: transform 0.2s;">
                        <div class="card-body p-4 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <span class="badge bg-primary-light text-primary px-2.5 py-1.5 fw-bold text-uppercase">
                                        {{ $template->type }}
                                    </span>
                                    <div class="dropdown">
                                        <button class="btn btn-link text-secondary p-0" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                            <i class="bi bi-three-dots-vertical"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm">
                                            <li>
                                                <button class="dropdown-item text-warning" onclick="editTemplate({{ json_encode($template) }})">
                                                    <i class="bi bi-pencil-fill me-2"></i>Edit
                                                </button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item text-danger" onclick="deleteTemplate({{ $template->id }})">
                                                    <i class="bi bi-trash-fill me-2"></i>Delete
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <h6 class="fw-bold text-dark mb-2">{{ $template->name }}</h6>
                                <p class="text-secondary small mb-3 text-truncate-2" style="display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; height: 4.5em; line-height: 1.5;">
                                    {!! strip_tags($template->body_text) !!}
                                </p>
                            </div>

                            <div class="border-top pt-3 mt-3">
                                <div class="row g-2 text-center text-muted small">
                                    <div class="col-6 border-end">
                                        <span class="d-block fw-bold text-dark">Background</span>
                                        @if($template->background_image)
                                            <span class="text-success"><i class="bi bi-check-circle-fill me-1"></i>Uploaded</span>
                                        @else
                                            <span class="text-secondary">Default Theme</span>
                                        @endif
                                    </div>
                                    <div class="col-6">
                                        <span class="d-block fw-bold text-dark">Signature</span>
                                        @if($template->signature_image)
                                            <span class="text-success"><i class="bi bi-check-circle-fill me-1"></i>Uploaded</span>
                                        @else
                                            <span class="text-secondary">Signature Line Only</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card shadow-sm border-0 p-5 text-center text-muted bg-white" style="border-radius: 12px;">
                        <i class="bi bi-award display-3 opacity-30 mb-3 d-block"></i>
                        <h5>No custom templates found.</h5>
                        <p class="small text-secondary">Default templates will be seeded automatically, or you can create one using the button above.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@section('modals')
<!-- Template Modal -->
<div class="modal" id="templateModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
            <form id="templateForm" onsubmit="submitTemplateForm(event)" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="template_id" name="id">
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold text-dark mb-0" id="templateModalTitle">Create Certificate Template</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">TEMPLATE NAME <span class="text-danger">*</span></label>
                            <input type="text" id="tpl_name" name="name" class="form-control form-control-modern" required placeholder="e.g. Standard Bonafide Template">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">CERTIFICATE TYPE <span class="text-danger">*</span></label>
                            <select id="tpl_type" name="type" class="form-select form-control-modern" required>
                                <option value="bonafide">Bonafide Certificate</option>
                                <option value="character">Character Certificate</option>
                                <option value="transfer">Transfer Certificate</option>
                                <option value="migration">Migration Certificate</option>
                                <option value="custom">Custom Certificate</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">HEADER TEXT (MAIN TITLE)</label>
                            <input type="text" id="tpl_header_text" name="header_text" class="form-control form-control-modern" placeholder="e.g. BONAFIDE CERTIFICATE">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">SUB-HEADER TEXT (SUB TITLE)</label>
                            <input type="text" id="tpl_sub_header_text" name="sub_header_text" class="form-control form-control-modern" placeholder="e.g. TO WHOMSOEVER IT MAY CONCERN">
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label text-muted small fw-bold mb-0">BODY CONTENT <span class="text-danger">*</span></label>
                            <button type="button" class="btn btn-link text-primary p-0 btn-sm text-decoration-none" data-bs-toggle="collapse" data-bs-target="#placeholderGuide">
                                <i class="bi bi-info-circle me-1"></i>View Variable Guide
                            </button>
                        </div>
                        <div class="collapse show mb-2" id="placeholderGuide">
                            <div class="p-3 bg-light border text-secondary small rounded" style="font-size: 12px; line-height: 1.6;">
                                <strong class="text-dark">Available Placeholders:</strong> Copy and paste these tags in the body to pull dynamic student data:
                                <div class="row mt-2">
                                    <div class="col-md-6">
                                        <code>[STUDENT_NAME]</code> : Student's Full Name<br>
                                        <code>[FATHER_NAME]</code> : Father's Name<br>
                                        <code>[ROLL_NO]</code> : Student Roll Number<br>
                                        <code>[CLASS]</code> : Allocated Class Name
                                    </div>
                                    <div class="col-md-6">
                                        <code>[SECTION]</code> : Section Name<br>
                                        <code>[DOB]</code> : Date of Birth (Formatted)<br>
                                        <code>[ADMISSION_NO]</code> : Admission Number<br>
                                        <code>[ACADEMIC_YEAR]</code> : Current Academic Year
                                    </div>
                                </div>
                            </div>
                        </div>
                        <textarea id="tpl_body_text" name="body_text" rows="6" class="form-control form-control-modern" required placeholder="This is to certify that [STUDENT_NAME] studies in class [CLASS]..."></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">FOOTER / SIGNATORY TITLE</label>
                        <input type="text" id="tpl_footer_text" name="footer_text" class="form-control form-control-modern" placeholder="e.g. Principal Signature or Authorized Signatory">
                    </div>

                    <div class="row g-3 mb-0">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">BACKGROUND BORDER / LOGO IMAGE</label>
                            <input type="file" id="tpl_background_image" name="background_image" class="form-control form-control-modern" accept="image/*">
                            <div class="form-text text-muted small mt-1">Recommended dimension: A4 Aspect Ratio. Max size 2MB.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">SIGNATURE / SEAL IMAGE</label>
                            <input type="file" id="tpl_signature_image" name="signature_image" class="form-control form-control-modern" accept="image/*">
                            <div class="form-text text-muted small mt-1">Clear PNG signature/seal. Max size 1MB.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold" id="templateSubmitBtn">Save Template</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    function openTemplateModal() {
        $('#template_id').val('');
        $('#tpl_name').val('');
        $('#tpl_type').val('bonafide');
        $('#tpl_header_text').val('');
        $('#tpl_sub_header_text').val('');
        $('#tpl_body_text').val('');
        $('#tpl_footer_text').val('');
        $('#tpl_background_image').val('');
        $('#tpl_signature_image').val('');
        
        $('#templateModalTitle').text('Create Certificate Template');
        $('#templateModal').modal('show');
    }

    function editTemplate(tpl) {
        $('#template_id').val(tpl.id);
        $('#tpl_name').val(tpl.name);
        $('#tpl_type').val(tpl.type);
        $('#tpl_header_text').val(tpl.header_text);
        $('#tpl_sub_header_text').val(tpl.sub_header_text);
        $('#tpl_body_text').val(tpl.body_text);
        $('#tpl_footer_text').val(tpl.footer_text);
        $('#tpl_background_image').val('');
        $('#tpl_signature_image').val('');

        $('#templateModalTitle').text('Edit Certificate Template');
        $('#templateModal').modal('show');
    }

    function submitTemplateForm(e) {
        e.preventDefault();
        const id = $('#template_id').val();
        const url = id ? `/school/certificates/templates/update/${id}` : '/school/certificates/templates';
        
        $('#templateSubmitBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');
        
        var formData = new FormData(e.target);
        
        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                if (res.success) {
                    location.reload();
                } else {
                    alert(res.message);
                    $('#templateSubmitBtn').prop('disabled', false).text('Save Template');
                }
            },
            error: function(err) {
                alert('Request failed. Please check validation rules and file sizes.');
                $('#templateSubmitBtn').prop('disabled', false).text('Save Template');
            }
        });
    }

    function deleteTemplate(id) {
        if (!confirm('Are you sure you want to delete this template? Active templates used by issued certificates cannot be deleted.')) return;
        
        $.ajax({
            url: `/school/certificates/templates/delete/${id}`,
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
