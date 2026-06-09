@extends('layouts.school')

@section('title', 'Send Push Notification - Message Center')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div>
                <h5 class="fw-bold text-dark mb-1"><i class="bi bi-bell-fill text-danger me-2"></i>Send Push Notification</h5>
                <p class="text-secondary small mb-0">Broadcast instant push notifications directly to students, parents, or staff portal dashboards and mobile app devices.</p>
            </div>
        </div>
    </div>

    <!-- Composer Form -->
    <div class="col-lg-8 mx-auto">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-3 mb-3">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-3">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            </div>
        @endif

        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <form action="{{ route('school.messages.push') }}" method="POST" id="pushForm">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label text-muted small fw-bold">SEND TO</label>
                        <select name="send_to" id="send_to" class="form-select form-control-modern" required onchange="toggleFilterFields()">
                            <option value="all_students">All Students</option>
                            <option value="class_wise">Class Wise</option>
                            <option value="section_wise">Section Wise</option>
                            <option value="fee_defaulters">Fee Defaulters</option>
                            <option value="transport_students">Transport Students</option>
                            <option value="hostel_students">Hostel Students</option>
                            <option value="parents">Parents</option>
                            <option value="staff">Staff</option>
                        </select>
                    </div>

                    <div class="col-md-6" id="templateBox">
                        <label class="form-label text-muted small fw-bold">CHOOSE TEMPLATE</label>
                        <select name="template_id" id="template_id" class="form-select form-control-modern" onchange="applyTemplate()">
                            <option value="">No Template (Write Custom)</option>
                            @foreach($templates as $tpl)
                                <option value="{{ $tpl->id }}" data-subject="{{ $tpl->subject }}" data-content="{{ $tpl->content }}">{{ $tpl->template_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Class selector (hidden by default) -->
                    <div class="col-md-6" id="classSelectorBox" style="display: none;">
                        <label class="form-label text-muted small fw-bold">CHOOSE CLASS</label>
                        <select name="class_id" id="class_id" class="form-select form-control-modern" onchange="loadSections()">
                            <option value="" disabled selected>Choose Class...</option>
                            @foreach($classes as $cls)
                                <option value="{{ $cls->id }}">{{ $cls->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Section selector (hidden by default) -->
                    <div class="col-md-6" id="sectionSelectorBox" style="display: none;">
                        <label class="form-label text-muted small fw-bold">CHOOSE SECTION</label>
                        <select name="section_id" id="section_id" class="form-select form-control-modern">
                            <option value="" disabled selected>Choose Section...</option>
                        </select>
                    </div>

                    <!-- Notification Title -->
                    <div class="col-12">
                        <label class="form-label text-muted small fw-bold">NOTIFICATION TITLE / SUBJECT</label>
                        <input type="text" name="subject" id="subject" class="form-control form-control-modern" placeholder="Enter notification title..." required>
                    </div>

                    <!-- Message Body -->
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label text-muted small fw-bold">NOTIFICATION BODY</label>
                            <span class="text-secondary small">Placeholders: <strong>{name}, {admission_no}, {class}, {section}, {father_name}</strong></span>
                        </div>
                        <textarea name="message" id="message" class="form-control form-control-modern" rows="6" placeholder="Type notification details..." required></textarea>
                    </div>

                    <div class="col-12 mt-4 text-end">
                        <button type="submit" class="btn btn-danger text-white px-5 py-2.5 fw-bold" id="sendBtn">
                            <i class="bi bi-bell-fill me-2"></i>Send Push Notification
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    function toggleFilterFields() {
        const val = $('#send_to').val();
        if (val === 'class_wise') {
            $('#classSelectorBox').show();
            $('#modal_class_id').attr('required', true);
            $('#sectionSelectorBox').hide();
            $('#section_id').removeAttr('required').val('');
        } else if (val === 'section_wise') {
            $('#classSelectorBox').show();
            $('#modal_class_id').attr('required', true);
            $('#sectionSelectorBox').show();
            $('#section_id').attr('required', true);
        } else {
            $('#classSelectorBox').hide();
            $('#class_id').removeAttr('required').val('');
            $('#sectionSelectorBox').hide();
            $('#section_id').removeAttr('required').val('');
        }
    }

    function loadSections() {
        const classId = $('#class_id').val();
        if (!classId) return;

        $.ajax({
            url: '/school/ajax/get-sections',
            type: 'GET',
            data: { class_id: classId },
            success: function(sections) {
                let html = '<option value="" disabled selected>Choose Section...</option>';
                sections.forEach(function(sec) {
                    html += `<option value="${sec.id}">${sec.name}</option>`;
                });
                $('#section_id').html(html);
            }
        });
    }

    function applyTemplate() {
        const selected = $('#template_id option:selected');
        const subject = selected.data('subject') || '';
        const content = selected.data('content') || '';
        
        $('#subject').val(subject);
        $('#message').val(content);
    }

    $(document).ready(function() {
        toggleFilterFields();

        $('#pushForm').on('submit', function() {
            const btn = $('#sendBtn');
            btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Sending Notifications...').prop('disabled', true);
        });
    });
</script>
@endsection
