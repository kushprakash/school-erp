@extends('layouts.school')

@section('title', 'Message Templates - Message Center')

@section('styles')
<style>
    .template-card {
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .template-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.04);
    }
    .type-badge {
        font-size: 11px;
        padding: 4px 8px;
        border-radius: 6px;
        font-weight: 600;
        text-transform: uppercase;
    }
    .badge-sms { background-color: #e0f2fe; color: #0369a1; }
    .badge-whatsapp { background-color: #dcfce7; color: #15803d; }
    .badge-email { background-color: #f3e8ff; color: #6b21a8; }
    .badge-push { background-color: #fee2e2; color: #b91c1c; }
</style>
@endsection

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-chat-square-text-fill text-primary me-2"></i>Message Templates</h5>
                    <p class="text-secondary small mb-0">Create and manage message templates to quickly send unified SMS, WhatsApp messages, Emails, or Push Notifications.</p>
                </div>
                <button type="button" class="btn btn-primary fw-bold py-2.5 px-4" data-bs-toggle="modal" data-bs-target="#templateModal" onclick="openCreateModal()">
                    <i class="bi bi-plus-circle-fill me-2"></i>Add Template
                </button>
            </div>
        </div>
    </div>

    <!-- Templates Grid -->
    <div class="col-12">
        <div class="row g-3">
            @forelse($templates as $t)
                <div class="col-md-6 col-lg-4">
                    <div class="template-card p-4 shadow-sm h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="type-badge badge-{{ $t->type }}">{{ $t->type }}</span>
                                <div class="dropdown">
                                    <button class="btn btn-link text-muted p-0" data-bs-toggle="dropdown">
                                        <i class="bi bi-three-dots-vertical fs-5"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li>
                                            <button class="dropdown-item text-primary fw-semibold" onclick='openEditModal({!! json_encode($t) !!})'>
                                                <i class="bi bi-pencil me-2"></i>Edit
                                            </button>
                                        </li>
                                        <li>
                                            <button class="dropdown-item text-danger fw-semibold" onclick="deleteTemplate({{ $t->id }})">
                                                <i class="bi bi-trash me-2"></i>Delete
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            <h5 class="fw-bold text-dark mb-2">{{ $t->template_name }}</h5>
                            @if($t->subject)
                                <div class="text-primary small fw-semibold mb-2 text-truncate">Subject: {{ $t->subject }}</div>
                            @endif
                            <p class="text-secondary small mb-0" style="white-space: pre-wrap; line-height: 1.4;">{{ $t->content }}</p>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="card-modern py-5 bg-white shadow-sm border-0" style="border-radius: 12px;">
                        <i class="bi bi-chat-square-dots text-muted display-4 mb-3 d-block"></i>
                        <h5 class="fw-bold text-dark">No Templates Found</h5>
                        <p class="text-secondary small">Start by creating templates for your messaging campaigns.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@section('modals')
<div class="modal fade" id="templateModal" tabindex="-1" aria-labelledby="templateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header bg-dark text-white p-4">
                <h5 class="modal-title fw-bold" id="templateModalLabel"><i class="bi bi-plus-circle-fill me-2"></i>Add Template</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="templateForm" method="POST">
                @csrf
                <input type="hidden" id="edit_id" name="id">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">TEMPLATE NAME</label>
                            <input type="text" name="template_name" id="modal_template_name" class="form-control form-control-modern" placeholder="e.g. Due Fees Reminder" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">MESSAGE TYPE</label>
                            <select name="type" id="modal_type" class="form-select form-control-modern" required onchange="toggleSubjectField()">
                                <option value="sms">SMS</option>
                                <option value="whatsapp">WhatsApp</option>
                                <option value="email">Email</option>
                                <option value="push">Push Notification</option>
                            </select>
                        </div>
                        
                        <div class="col-12" id="subjectFieldBox" style="display: none;">
                            <label class="form-label text-muted small fw-bold">SUBJECT</label>
                            <input type="text" name="subject" id="modal_subject" class="form-control form-control-modern" placeholder="Enter email or notification title/subject...">
                        </div>

                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <label class="form-label text-muted small fw-bold">TEMPLATE CONTENT</label>
                                <span class="text-secondary small">Available Placeholders: <strong>{name}, {admission_no}, {class}, {section}, {father_name}</strong></span>
                            </div>
                            <textarea name="content" id="modal_content" class="form-control form-control-modern" rows="5" placeholder="Dear {name}, ..." required></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer border-top bg-light p-3" style="border-radius: 0 0 16px 16px;">
                    <button type="button" class="btn btn-outline-secondary px-4 py-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4 py-2 fw-bold" id="submitBtn">Save Template</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    function toggleSubjectField() {
        const type = $('#modal_type').val();
        if (type === 'email' || type === 'push') {
            $('#subjectFieldBox').show();
            $('#modal_subject').attr('required', true);
        } else {
            $('#subjectFieldBox').hide();
            $('#modal_subject').removeAttr('required').val('');
        }
    }

    function openCreateModal() {
        $('#templateModalLabel').html('<i class="bi bi-plus-circle-fill me-2"></i>Add Template');
        $('#templateForm')[0].reset();
        $('#edit_id').val('');
        toggleSubjectField();
    }

    function openEditModal(template) {
        $('#templateModalLabel').html('<i class="bi bi-pencil-fill me-2"></i>Edit Template');
        $('#templateForm')[0].reset();
        
        $('#edit_id').val(template.id);
        $('#modal_template_name').val(template.template_name);
        $('#modal_type').val(template.type);
        $('#modal_subject').val(template.subject);
        $('#modal_content').val(template.content);

        toggleSubjectField();
        $('#templateModal').modal('show');
    }

    $(document).ready(function() {
        $('#templateForm').on('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = $('#submitBtn');
            const origText = submitBtn.html();
            submitBtn.html('<span class="spinner-border spinner-border-sm me-2"></span>Saving...').prop('disabled', true);

            const editId = $('#edit_id').val();
            const url = editId ? `/school/message-center/templates/update/${editId}` : '/school/message-center/templates/store';

            $.ajax({
                url: url,
                type: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    if (res.success) {
                        $('#templateModal').modal('hide');
                        alert(res.message);
                        window.location.reload();
                    } else {
                        alert(res.message || 'Error saving template.');
                        submitBtn.html(origText).prop('disabled', false);
                    }
                },
                error: function(xhr) {
                    let msg = 'Internal server error.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        msg = xhr.responseJSON.message;
                    }
                    alert(msg);
                    submitBtn.html(origText).prop('disabled', false);
                }
            });
        });
    });

    function deleteTemplate(id) {
        if (confirm('Are you sure you want to delete this template?')) {
            $.ajax({
                url: `/school/message-center/templates/delete/${id}`,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(res) {
                    if (res.success) {
                        alert(res.message);
                        window.location.reload();
                    } else {
                        alert(res.message || 'Error deleting template.');
                    }
                },
                error: function() {
                    alert('Error deleting template.');
                }
            });
        }
    }
</script>
@endsection
