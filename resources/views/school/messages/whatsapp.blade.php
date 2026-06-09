@extends('layouts.school')

@section('title', 'Send WhatsApp - Message Center')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div>
                <h5 class="fw-bold text-dark mb-1"><i class="bi bi-whatsapp text-success me-2"></i>Send WhatsApp Campaign</h5>
                <p class="text-secondary small mb-0">Send instant interactive WhatsApp alerts to students, parents, or staff members using dynamic template parameters.</p>
            </div>
        </div>
    </div>

    <!-- Composer Form -->
    <div class="col-lg-8 mx-auto">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <form action="{{ route('school.messages.whatsapp') }}" method="POST" id="whatsappForm">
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
                                <option value="{{ $tpl->id }}" data-content="{{ $tpl->content }}">{{ $tpl->template_name }}</option>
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

                    <!-- Message Body -->
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label class="form-label text-muted small fw-bold">MESSAGE CONTENT</label>
                            <span class="text-secondary small">Placeholders: <strong>{name}, {admission_no}, {class}, {section}, {father_name}</strong></span>
                        </div>
                        <textarea name="message" id="message" class="form-control form-control-modern" rows="6" placeholder="Type your WhatsApp message body..." required oninput="calculateCharacterCounts()"></textarea>
                        
                        <div class="d-flex justify-content-between align-items-center mt-2 small text-secondary">
                            <div>
                                Characters: <strong id="charCount" class="text-dark">0</strong>
                            </div>
                        </div>
                    </div>

                    <div class="col-12 mt-4 text-end">
                        <button type="submit" class="btn btn-success text-white px-5 py-2.5 fw-bold" id="sendBtn">
                            <i class="bi bi-whatsapp me-2"></i>Send WhatsApp Campaign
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
        const content = selected.data('content') || '';
        $('#message').val(content);
        calculateCharacterCounts();
    }

    function calculateCharacterCounts() {
        const content = $('#message').val();
        const chars = content.length;
        $('#charCount').text(chars);
    }

    $(document).ready(function() {
        toggleFilterFields();
        calculateCharacterCounts();

        $('#whatsappForm').on('submit', function() {
            const btn = $('#sendBtn');
            btn.html('<span class="spinner-border spinner-border-sm me-2"></span>Sending WhatsApp...').prop('disabled', true);
        });
    });
</script>
@endsection
