@extends('layouts.school')

@php
    $typeName = 'Test';
    if ($type === 'series') $typeName = 'Test Series';
    elseif ($type === 'mock') $typeName = 'Mock Test';
    elseif ($type === 'exam') $typeName = 'Online Exam';
@endphp

@section('title', 'Manage ' . $typeName . ' - CBT')

@section('styles')
<style>
    .test-card {
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        transition: all 0.2s ease;
    }
    .test-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.05);
    }
    .badge-status {
        font-size: 11px;
        padding: 4px 8px;
        border-radius: 6px;
        font-weight: 600;
    }
    .published { background-color: #d4edda; color: #155724; }
    .draft { background-color: #e2e8f0; color: #4a5568; }
</style>
@endsection

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-file-earmark-ruled-fill text-primary me-2"></i>Manage {{ $typeName }}</h5>
                    <p class="text-secondary small mb-0">Create new tests, configure duration, scoring rules, and attach questions from the bank.</p>
                </div>
                <button type="button" class="btn btn-primary fw-bold py-2.5 px-4" data-bs-toggle="modal" data-bs-target="#testModal" onclick="openCreateModal()">
                    <i class="bi bi-plus-circle-fill me-2"></i>Create {{ $typeName }}
                </button>
            </div>

            <!-- Filters -->
            <form action="" method="POST" class="row g-3">
                @csrf
                <div class="col-md-4">
                    <label class="form-label text-muted small fw-bold">FILTER BY CLASS</label>
                    <select name="class_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="">All Classes</option>
                        @foreach($classes as $cls)
                            <option value="{{ $cls->id }}" {{ request('class_id') == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>
    </div>

    <!-- Tests list -->
    <div class="col-12">
        <div class="row g-4">
            @forelse($tests as $t)
                <div class="col-md-6 col-lg-4">
                    <div class="test-card p-4 shadow-sm h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-primary px-2.5 py-1.5 small">{{ $t->class->name ?? 'N/A' }} {{ $t->section ? '('.$t->section->name.')' : '(All Sections)' }}</span>
                                <span class="badge-status {{ $t->is_published ? 'published' : 'draft' }}">
                                    {{ $t->is_published ? 'Published' : 'Draft' }}
                                </span>
                            </div>

                            <h5 class="fw-bold text-dark mb-2">{{ $t->title }}</h5>
                            <p class="text-secondary small mb-3 text-truncate-3" style="line-height: 1.4;">{{ $t->description ?: 'No description provided.' }}</p>

                            <div class="bg-light rounded p-3 mb-3 text-secondary small">
                                <div class="d-flex justify-content-between mb-1">
                                    <span><i class="bi bi-clock me-1"></i>Duration:</span>
                                    <span class="fw-bold text-dark">{{ $t->duration_minutes }} Mins</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span><i class="bi bi-patch-question me-1"></i>Questions:</span>
                                    <span class="fw-bold text-dark">{{ $t->questions()->count() }} Qs</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span><i class="bi bi-award me-1"></i>Total Marks:</span>
                                    <span class="fw-bold text-dark">{{ number_format($t->total_marks, 1) }} Marks</span>
                                </div>
                                <div class="d-flex justify-content-between mb-1">
                                    <span><i class="bi bi-check-circle me-1"></i>Passing Marks:</span>
                                    <span class="fw-bold text-dark">{{ number_format($t->passing_marks, 1) }} Marks</span>
                                </div>
                                @if($t->has_negative_marking)
                                    <div class="d-flex justify-content-between text-danger fw-semibold">
                                        <span><i class="bi bi-dash-circle me-1"></i>Neg. Marking:</span>
                                        <span>-{{ number_format($t->negative_mark, 2) }}</span>
                                    </div>
                                @endif
                            </div>

                            @if($type === 'exam' && ($t->start_datetime || $t->end_datetime))
                                <div class="border-top pt-3 mb-3 small text-muted">
                                    <div class="mb-1"><i class="bi bi-calendar-event me-1"></i>Start: {{ $t->start_datetime ? \Carbon\Carbon::parse($t->start_datetime)->format('Y-m-d h:i A') : 'Always' }}</div>
                                    <div><i class="bi bi-calendar-x me-1"></i>End: {{ $t->end_datetime ? \Carbon\Carbon::parse($t->end_datetime)->format('Y-m-d h:i A') : 'Always' }}</div>
                                </div>
                            @endif
                        </div>

                        <div class="border-top pt-3 mt-auto d-flex justify-content-between align-items-center">
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary btn-sm dropdown-toggle fw-bold" type="button" data-bs-toggle="dropdown">
                                    Options
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <button class="dropdown-item text-primary fw-semibold" onclick='openEditModal({!! json_encode($t) !!})'>
                                            <i class="bi bi-pencil me-2"></i>Edit
                                        </button>
                                    </li>
                                    <li>
                                        <button class="dropdown-item text-danger fw-semibold" onclick="deleteTest({{ $t->id }})">
                                            <i class="bi bi-trash me-2"></i>Delete
                                        </button>
                                    </li>
                                </ul>
                            </div>
                            <div class="d-flex gap-2">
                                <a href="{{ route('school.online_test.tests.questions', $t->id) }}" class="btn btn-primary btn-sm fw-bold">
                                    <i class="bi bi-link-45deg me-1"></i>Questions
                                </a>
                                <a href="{{ route('school.online_test.results', ['test_id' => $t->id]) }}" class="btn btn-success text-white btn-sm fw-bold">
                                    <i class="bi bi-bar-chart me-1"></i>Results
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="card-modern py-5 bg-white shadow-sm border-0" style="border-radius: 12px;">
                        <i class="bi bi-journal-x text-muted display-4 mb-3 d-block"></i>
                        <h5 class="fw-bold text-dark">No {{ $typeName }}s Created</h5>
                        <p class="text-secondary small">Get started by creating a new test setup for your class.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@section('modals')
<div class="modal fade" id="testModal" tabindex="-1" aria-labelledby="testModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header bg-dark text-white p-4">
                <h5 class="modal-title fw-bold" id="testModalLabel"><i class="bi bi-plus-circle-fill me-2"></i>Create {{ $typeName }}</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="testForm" method="POST">
                @csrf
                <input type="hidden" id="edit_id" name="id">
                <input type="hidden" name="test_type" value="{{ $type }}">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">CLASS</label>
                            <select name="class_id" id="modal_class_id" class="form-select form-control-modern" required onchange="loadSections()">
                                <option value="" disabled selected>Choose Class...</option>
                                @foreach($classes as $cls)
                                    <option value="{{ $cls->id }}">{{ $cls->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">SECTION (OPTIONAL)</label>
                            <select name="section_id" id="modal_section_id" class="form-select form-control-modern">
                                <option value="">All Sections</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label text-muted small fw-bold">TEST TITLE</label>
                            <input type="text" name="title" id="modal_title" class="form-control form-control-modern" placeholder="e.g. Science Mock Test 1" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted small fw-bold">DESCRIPTION</label>
                            <textarea name="description" id="modal_description" class="form-control form-control-modern" rows="2" placeholder="Brief details about the test syllabus or guidelines..."></textarea>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold">DURATION (MINUTES)</label>
                            <input type="number" name="duration_minutes" id="modal_duration_minutes" class="form-control form-control-modern" value="30" min="1" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold">PASSING MARKS</label>
                            <input type="number" step="0.5" name="passing_marks" id="modal_passing_marks" class="form-control form-control-modern" value="10.0" min="0" required>
                        </div>
                        <div class="col-md-4 d-flex align-items-center mt-4 pt-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="modal_has_negative_marking" name="has_negative_marking" value="1" onchange="toggleNegativeMarkField()">
                                <label class="form-check-label fw-bold text-dark" for="modal_has_negative_marking">Negative Marking</label>
                            </div>
                        </div>

                        <div class="col-md-4 offset-md-8" id="negativeMarkBox" style="display:none;">
                            <label class="form-label text-muted small fw-bold text-danger">MARKS TO DEDUCT PER WRONG ANSWER</label>
                            <input type="number" step="0.01" name="negative_mark" id="modal_negative_mark" class="form-control form-control-modern" value="0.25" min="0">
                        </div>

                        @if($type === 'exam')
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">START DATE/TIME</label>
                                <input type="datetime-local" name="start_datetime" id="modal_start_datetime" class="form-control form-control-modern">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">END DATE/TIME</label>
                                <input type="datetime-local" name="end_datetime" id="modal_end_datetime" class="form-control form-control-modern">
                            </div>
                        @endif

                        <div class="col-12 mt-2">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" role="switch" id="modal_is_published" name="is_published" value="1">
                                <label class="form-check-label fw-bold text-dark" for="modal_is_published">Publish Test Immediately (Students can view it)</label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer border-top bg-light p-3" style="border-radius: 0 0 16px 16px;">
                    <button type="button" class="btn btn-outline-secondary px-4 py-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4 py-2 fw-bold" id="submitBtn">Save {{ $typeName }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    function toggleNegativeMarkField() {
        if ($('#modal_has_negative_marking').is(':checked')) {
            $('#negativeMarkBox').show();
            $('#modal_negative_mark').attr('required', true);
        } else {
            $('#negativeMarkBox').hide();
            $('#modal_negative_mark').removeAttr('required').val('0.00');
        }
    }

    function loadSections(selectedSectionId = null) {
        const classId = $('#modal_class_id').val();
        if (!classId) return;

        $.ajax({
            url: '/school/ajax/get-sections',
            type: 'GET',
            data: { class_id: classId },
            success: function(sections) {
                let html = '<option value="">All Sections</option>';
                sections.forEach(function(sec) {
                    html += `<option value="${sec.id}" ${selectedSectionId == sec.id ? 'selected' : ''}>${sec.name}</option>`;
                });
                $('#modal_section_id').html(html);
            }
        });
    }

    function openCreateModal() {
        $('#testModalLabel').html('<i class="bi bi-plus-circle-fill me-2"></i>Create {{ $typeName }}');
        $('#testForm')[0].reset();
        $('#edit_id').val('');
        $('#modal_section_id').html('<option value="">All Sections</option>');
        toggleNegativeMarkField();
    }

    function openEditModal(test) {
        $('#testModalLabel').html('<i class="bi bi-pencil-fill me-2"></i>Edit {{ $typeName }}');
        $('#testForm')[0].reset();
        
        $('#edit_id').val(test.id);
        $('#modal_class_id').val(test.class_id);
        $('#modal_title').val(test.title);
        $('#modal_description').val(test.description);
        $('#modal_duration_minutes').val(test.duration_minutes);
        $('#modal_passing_marks').val(test.passing_marks);

        if (test.has_negative_marking) {
            $('#modal_has_negative_marking').prop('checked', true);
            $('#modal_negative_mark').val(test.negative_mark);
        } else {
            $('#modal_has_negative_marking').prop('checked', false);
        }

        if (test.is_published) {
            $('#modal_is_published').prop('checked', true);
        } else {
            $('#modal_is_published').prop('checked', false);
        }

        if (test.start_datetime) {
            let start = new Date(test.start_datetime).toISOString().slice(0, 16);
            $('#modal_start_datetime').val(start);
        }
        if (test.end_datetime) {
            let end = new Date(test.end_datetime).toISOString().slice(0, 16);
            $('#modal_end_datetime').val(end);
        }

        loadSections(test.section_id);
        toggleNegativeMarkField();
        $('#testModal').modal('show');
    }

    $(document).ready(function() {
        $('#testForm').on('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = $('#submitBtn');
            const origText = submitBtn.html();
            submitBtn.html('<span class="spinner-border spinner-border-sm me-2"></span>Saving...').prop('disabled', true);

            const editId = $('#edit_id').val();
            const url = editId ? `/school/online-test/tests/update/${editId}` : '/school/online-test/tests/store';

            $.ajax({
                url: url,
                type: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    if (res.success) {
                        $('#testModal').modal('hide');
                        alert(res.message);
                        window.location.reload();
                    } else {
                        alert(res.message || 'Error saving test.');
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

    function deleteTest(id) {
        if (confirm('Are you sure you want to delete this test? All student attempts will also be permanently deleted.')) {
            $.ajax({
                url: `/school/online-test/tests/delete/${id}`,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(res) {
                    if (res.success) {
                        alert(res.message);
                        window.location.reload();
                    } else {
                        alert(res.message || 'Error deleting test.');
                    }
                },
                error: function() {
                    alert('Error deleting test.');
                }
            });
        }
    }
</script>
@endsection
