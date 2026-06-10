@extends('layouts.school')

@section('title', ucfirst($type) . ' Certificate - Certificate Management')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1">
                        <i class="bi bi-award text-primary me-2"></i>Issue {{ ucfirst($type) }} Certificate
                    </h5>
                    <p class="text-secondary small mb-0">Select a student and a layout template to generate, customize, and issue a certificate.</p>
                </div>
                <a href="{{ route('school.certificates.templates') }}" class="btn btn-outline-primary btn-sm px-3 py-2 fw-bold">
                    <i class="bi bi-gear me-1"></i>Manage Templates
                </a>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    <div class="col-12">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm" role="alert" style="border-radius: 8px; background-color: #d1e7dd; color: #0f5132;">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" role="alert" style="border-radius: 8px; background-color: #f8d7da; color: #842029;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>

    <!-- Main Workspace -->
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 bg-white" style="border-radius: 12px;">
            <div class="card-body p-4">
                <h6 class="fw-bold text-dark mb-4"><i class="bi bi-pencil-square text-primary me-2"></i>Certificate Details</h6>
                
                <form id="issueCertificateForm" method="POST" action="{{ route('school.certificates.issue') }}">
                    @csrf
                    <input type="hidden" name="template_type" value="{{ $type }}">
                    
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">SELECT STUDENT <span class="text-danger">*</span></label>
                        <select name="student_id" id="student_id" class="form-select form-control-modern" required onchange="compileCertificateText()">
                            <option value="">-- Choose Student --</option>
                            @foreach($students as $student)
                                @php
                                    $academic = $student->currentAcademic ?? $student->academics->sortByDesc('id')->first();
                                @endphp
                                <option value="{{ $student->id }}">
                                    {{ $student->name }} (Class: {{ $academic?->schoolClass?->name ?? 'N/A' }} - {{ $academic?->section?->name ?? 'N/A' }}, Roll No: {{ $academic?->roll_no ?? 'N/A' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">SELECT TEMPLATE <span class="text-danger">*</span></label>
                        <select name="template_id" id="template_id" class="form-select form-control-modern" required onchange="compileCertificateText()">
                            <option value="">-- Choose Template --</option>
                            @foreach($templates as $template)
                                <option value="{{ $template->id }}">{{ $template->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">ISSUE DATE <span class="text-danger">*</span></label>
                        <input type="date" name="issue_date" id="issue_date" class="form-control form-control-modern" required value="{{ date('Y-m-d') }}">
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label class="form-label text-muted small fw-bold mb-0">COMPILED TEXT CONTENT <span class="text-danger">*</span></label>
                            <span class="badge bg-light text-secondary border px-2 py-1 small">Editable</span>
                        </div>
                        <textarea name="custom_content" id="custom_content" rows="8" class="form-control form-control-modern" required placeholder="Select a student and template to compile base content..." onkeyup="updateLivePreviewBody()"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-bold py-2.5" id="issueSubmitBtn" disabled>
                        <i class="bi bi-printer-fill me-2"></i>Issue & Print Certificate
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Live Preview Panel -->
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 bg-white h-100" style="border-radius: 12px;">
            <div class="card-body p-4 d-flex flex-column">
                <h6 class="fw-bold text-dark mb-4"><i class="bi bi-eye text-primary me-2"></i>Live Dynamic Preview</h6>
                
                <div class="flex-grow-1 d-flex align-items-center justify-content-center bg-light p-3" style="border-radius: 8px; min-height: 350px;">
                    <div id="previewBorder" class="w-100 p-4 text-center bg-white position-relative" style="border: 4px double #4e73df; border-radius: 6px; box-shadow: 0px 4px 10px rgba(0,0,0,0.05); min-height: 300px;">
                        
                        <!-- Watermark/Background style placeholder -->
                        <div id="previewHeader" class="fw-bold text-primary mb-1 text-uppercase" style="font-size: 18px; letter-spacing: 1.5px;">
                            [HEADER TEXT]
                        </div>
                        <div id="previewSubHeader" class="text-muted fw-semibold small mb-4 text-uppercase" style="font-size: 11px; letter-spacing: 1px; border-bottom: 1px solid #ddd; padding-bottom: 8px; display: inline-block; min-width: 50%;">
                            [SUB HEADER TEXT]
                        </div>
                        
                        <div id="previewBody" class="text-dark small my-4 px-2" style="line-height: 1.8; text-align: justify; text-justify: inter-word;">
                            <span class="text-muted small">Choose a student and template to load a dynamic preview. You can manually edit the compiled text in the form.</span>
                        </div>

                        <div class="mt-5 d-flex justify-content-between align-items-end px-3">
                            <div class="text-start small text-muted">
                                <span class="d-block" style="font-size: 10px;">Date: <strong id="previewIssueDate">{{ date('d M Y') }}</strong></span>
                                <span class="d-block" style="font-size: 10px;">Certificate No: <strong>CERT-[TYPE]-2026-XXXX</strong></span>
                            </div>
                            <div class="text-center small">
                                <div id="previewSigImageContainer" class="mb-1" style="height: 40px;">
                                    <!-- Dynamic sig image preview -->
                                </div>
                                <div style="border-top: 1px solid #777; width: 140px; padding-top: 2px; font-size: 10px;" class="fw-bold text-dark" id="previewFooter">
                                    [SIGNATORY TITLE]
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- History / Issued Logs -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-0 overflow-hidden bg-white" style="border-radius: 12px;">
            <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-clock-history text-primary me-2"></i>Issued {{ ucfirst($type) }} Certificates Log</h6>
                <span class="badge bg-primary px-2.5 py-1.5 fw-bold">{{ $issuedCertificates->count() }} Issued</span>
            </div>
            
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Certificate No</th>
                            <th>Student</th>
                            <th>Class - Section</th>
                            <th>Issue Date</th>
                            <th>Compiled Content Summary</th>
                            <th class="text-end pe-4" style="width: 15%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($issuedCertificates as $cert)
                            @php
                                $academic = $cert->student->currentAcademic ?? $cert->student->academics->sortByDesc('id')->first();
                            @endphp
                            <tr>
                                <td class="ps-4 fw-semibold text-primary">
                                    <span class="badge bg-light text-primary border px-2 py-1 fw-bold">{{ $cert->certificate_no }}</span>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $cert->student->name }}</div>
                                    <div class="text-muted small">Admission No: <code>{{ $cert->student->admission_no }}</code></div>
                                </td>
                                <td>
                                    {{ $academic?->schoolClass?->name ?? 'N/A' }} - {{ $academic?->section?->name ?? 'N/A' }}
                                </td>
                                <td>{{ $cert->issue_date->format('d M Y') }}</td>
                                <td class="text-secondary small text-truncate" style="max-width: 300px;">
                                    {{ strip_tags($cert->content) }}
                                </td>
                                <td class="text-end pe-4">
                                    <a href="{{ route('school.certificates.print', $cert->id) }}" target="_blank" class="btn btn-outline-primary btn-sm px-3 fw-bold">
                                        <i class="bi bi-printer-fill me-1"></i>Print
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-award-fill display-3 opacity-30 mb-3 d-block"></i>
                                    <h5>No certificates of this category have been issued.</h5>
                                    <p class="small text-secondary">Complete the details above to issue your first certificate.</p>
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

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#issue_date').on('change', function() {
            const dateVal = $(this).val();
            if (dateVal) {
                const formattedDate = new Date(dateVal).toLocaleDateString('en-GB', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                });
                $('#previewIssueDate').text(formattedDate);
            }
        });
    });

    function compileCertificateText() {
        const studentId = $('#student_id').val();
        const templateId = $('#template_id').val();
        
        if (!studentId || !templateId) {
            $('#custom_content').val('');
            $('#previewHeader').text('[HEADER TEXT]');
            $('#previewSubHeader').text('[SUB HEADER TEXT]');
            $('#previewBody').html('<span class="text-muted small">Choose a student and template to load a dynamic preview. You can manually edit the compiled text in the form.</span>');
            $('#previewFooter').text('[SIGNATORY TITLE]');
            $('#issueSubmitBtn').prop('disabled', true);
            return;
        }

        $('#custom_content').val('Compiling template placeholders... Please wait...');

        $.ajax({
            url: '/school/certificates/preview',
            type: 'POST',
            data: {
                student_id: studentId,
                template_id: templateId,
                _token: '{{ csrf_token() }}'
            },
            success: function(res) {
                if (res.success) {
                    $('#custom_content').val(res.content);
                    
                    // Render to live preview box
                    $('#previewHeader').text(res.header_text || '{{ strtoupper($type) }} CERTIFICATE');
                    $('#previewSubHeader').text(res.sub_header_text || '');
                    $('#previewBody').html(res.content);
                    $('#previewFooter').text(res.footer_text || 'Principal');
                    
                    $('#issueSubmitBtn').prop('disabled', false);
                } else {
                    alert('Preview failed: ' + res.message);
                    $('#custom_content').val('');
                }
            },
            error: function(err) {
                alert('Connection error while compiling preview template.');
                $('#custom_content').val('');
            }
        });
    }

    function updateLivePreviewBody() {
        const text = $('#custom_content').val();
        $('#previewBody').html(text.replace(/\n/g, '<br>'));
    }
</script>

@if(session('print_id'))
<script>
    $(document).ready(function() {
        var printUrl = "{{ route('school.certificates.print', session('print_id')) }}";
        window.open(printUrl, '_blank');
    });
</script>
@endif
@endsection
