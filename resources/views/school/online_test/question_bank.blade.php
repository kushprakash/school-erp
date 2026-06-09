@extends('layouts.school')

@section('title', 'Question Bank - CBT')

@section('styles')
<style>
    .question-card {
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .question-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.04);
    }
    .difficulty-badge {
        font-size: 11px;
        padding: 4px 8px;
        border-radius: 6px;
        font-weight: 600;
    }
    .diff-easy { background-color: #e2f9df; color: #1e7e34; }
    .diff-medium { background-color: #fff3cd; color: #856404; }
    .diff-hard { background-color: #f8d7da; color: #721c24; }
</style>
@endsection

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header and Filters -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-database-fill text-primary me-2"></i>CBT Question Bank</h5>
                    <p class="text-secondary small mb-0">Create and manage reusable MCQ & Subjective questions categorized by class and subject.</p>
                </div>
                @if($role !== 'Student')
                    <button type="button" class="btn btn-primary fw-bold py-2.5 px-4" data-bs-toggle="modal" data-bs-target="#questionModal" onclick="openCreateModal()">
                        <i class="bi bi-plus-circle-fill me-2"></i>Add Question
                    </button>
                @endif
            </div>

            <!-- Filters -->
            <form action="{{ route('school.online_test.questions') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-3">
                    <label class="form-label  small fw-bold">CLASS</label>
                    <select name="class_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="">All Classes</option>
                        @foreach($classes as $cls)
                            <option value="{{ $cls->id }}" {{ request('class_id') == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">SUBJECT</label>
                    <select name="subject_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="">All Subjects</option>
                        @foreach($subjects as $sub)
                            <option value="{{ $sub->id }}" {{ request('subject_id') == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">QUESTION TYPE</label>
                    <select name="question_type" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="">All Types</option>
                        <option value="mcq" {{ request('question_type') === 'mcq' ? 'selected' : '' }}>Multiple Choice (MCQ)</option>
                        <option value="subjective" {{ request('question_type') === 'subjective' ? 'selected' : '' }}>Subjective / Long Ans</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">DIFFICULTY</label>
                    <select name="difficulty" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="">All Difficulties</option>
                        <option value="easy" {{ request('difficulty') === 'easy' ? 'selected' : '' }}>Easy</option>
                        <option value="medium" {{ request('difficulty') === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="hard" {{ request('difficulty') === 'hard' ? 'selected' : '' }}>Hard</option>
                    </select>
                </div>
            </form>
        </div>
    </div>

    <!-- Questions list -->
    <div class="col-12">
        <div class="row g-3">
            @forelse($questions as $q)
                <div class="col-12">
                    <div class="question-card p-4 shadow-sm position-relative">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="badge bg-primary px-2.5 py-1.5 small">{{ $q->class->name ?? 'N/A' }}</span>
                                <span class="badge bg-secondary px-2.5 py-1.5 small">{{ $q->subject->name ?? 'N/A' }}</span>
                                <span class="badge bg-dark px-2.5 py-1.5 small">{{ strtoupper($q->question_type) }}</span>
                                <span class="difficulty-badge diff-{{ $q->difficulty }}">{{ ucfirst($q->difficulty) }}</span>
                            </div>
                            <div class="d-flex align-items-center gap-3">
                                <span class="fw-bold text-dark">{{ number_format($q->marks, 1) }} Marks</span>
                                @if($role !== 'Student')
                                    <div class="dropdown">
                                        <button class="btn btn-link text-muted p-0" data-bs-toggle="dropdown">
                                            <i class="bi bi-three-dots-vertical fs-5"></i>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end">
                                            <li>
                                                <button class="dropdown-item text-primary fw-semibold" onclick='openEditModal({!! json_encode($q) !!})'>
                                                    <i class="bi bi-pencil me-2"></i>Edit
                                                </button>
                                            </li>
                                            <li>
                                                <button class="dropdown-item text-danger fw-semibold" onclick="deleteQuestion({{ $q->id }})">
                                                    <i class="bi bi-trash me-2"></i>Delete
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Question Text -->
                        <div class="text-dark fw-semibold mb-3 fs-6" style="line-height: 1.5;">
                            {!! nl2br(e($q->question_text)) !!}
                        </div>

                        <!-- Options for MCQ -->
                        @if($q->question_type === 'mcq')
                            <div class="row g-2 mb-3 ms-2">
                                <div class="col-md-6">
                                    <div class="p-2.5 border rounded d-flex align-items-center gap-2 bg-light {{ $q->correct_option === 'A' ? 'border-success bg-success bg-opacity-10' : '' }}">
                                        <span class="badge {{ $q->correct_option === 'A' ? 'bg-success' : 'bg-secondary' }}">A</span>
                                        <span class="text-dark small">{{ $q->option_a }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-2.5 border rounded d-flex align-items-center gap-2 bg-light {{ $q->correct_option === 'B' ? 'border-success bg-success bg-opacity-10' : '' }}">
                                        <span class="badge {{ $q->correct_option === 'B' ? 'bg-success' : 'bg-secondary' }}">B</span>
                                        <span class="text-dark small">{{ $q->option_b }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-2.5 border rounded d-flex align-items-center gap-2 bg-light {{ $q->correct_option === 'C' ? 'border-success bg-success bg-opacity-10' : '' }}">
                                        <span class="badge {{ $q->correct_option === 'C' ? 'bg-success' : 'bg-secondary' }}">C</span>
                                        <span class="text-dark small">{{ $q->option_c }}</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="p-2.5 border rounded d-flex align-items-center gap-2 bg-light {{ $q->correct_option === 'D' ? 'border-success bg-success bg-opacity-10' : '' }}">
                                        <span class="badge {{ $q->correct_option === 'D' ? 'bg-success' : 'bg-secondary' }}">D</span>
                                        <span class="text-dark small">{{ $q->option_d }}</span>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($q->explanation)
                            <div class="bg-light rounded p-3 mt-2 border-start border-primary border-3">
                                <span class="fw-bold text-primary small d-block mb-1"><i class="bi bi-info-circle me-1"></i>Explanation</span>
                                <p class="text-secondary small mb-0">{!! nl2br(e($q->explanation)) !!}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="card-modern py-5 bg-white shadow-sm border-0" style="border-radius: 12px;">
                        <i class="bi bi-database-fill-slash text-muted display-4 mb-3 d-block"></i>
                        <h5 class="fw-bold text-dark">No Questions Found</h5>
                        <p class="text-secondary small">Try adjusting your filters or add a new question to the bank.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@section('modals')
@if($role !== 'Student')
<div class="modal fade" id="questionModal" tabindex="-1" aria-labelledby="questionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header bg-dark text-white p-4">
                <h5 class="modal-title fw-bold" id="questionModalLabel"><i class="bi bi-plus-circle-fill me-2"></i>Add Question</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="questionForm" method="POST">
                @csrf
                <input type="hidden" id="edit_id" name="id">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">CLASS</label>
                            <select name="class_id" id="modal_class_id" class="form-select form-control-modern" required>
                                <option value="" disabled selected>Choose Class...</option>
                                @foreach($classes as $cls)
                                    <option value="{{ $cls->id }}">{{ $cls->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">SUBJECT</label>
                            <select name="subject_id" id="modal_subject_id" class="form-select form-control-modern" required>
                                <option value="" disabled selected>Choose Subject...</option>
                                @foreach($subjects as $sub)
                                    <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">QUESTION TYPE</label>
                            <select name="question_type" id="modal_question_type" class="form-select form-control-modern" required onchange="toggleTypeFields()">
                                <option value="mcq" selected>Multiple Choice (MCQ)</option>
                                <option value="subjective">Subjective / Long Text</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-bold">MARKS</label>
                            <input type="number" step="0.5" name="marks" id="modal_marks" class="form-control form-control-modern" value="1.0" min="0.5" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-bold">DIFFICULTY</label>
                            <select name="difficulty" id="modal_difficulty" class="form-select form-control-modern" required>
                                <option value="easy">Easy</option>
                                <option value="medium" selected>Medium</option>
                                <option value="hard">Hard</option>
                            </select>
                        </div>
                        
                        <div class="col-12">
                            <label class="form-label text-muted small fw-bold">QUESTION TEXT</label>
                            <textarea name="question_text" id="modal_question_text" class="form-control form-control-modern" rows="3" placeholder="Enter question description..." required></textarea>
                        </div>

                        <!-- MCQ Options Box -->
                        <div class="col-12" id="mcqOptionsBox">
                            <div class="card bg-light border p-3 rounded">
                                <h6 class="fw-bold text-dark mb-3">Define MCQ Options & Correct Option</h6>
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label small text-muted">OPTION A</label>
                                        <input type="text" name="option_a" id="modal_option_a" class="form-control form-control-modern" placeholder="Option A text">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small text-muted">OPTION B</label>
                                        <input type="text" name="option_b" id="modal_option_b" class="form-control form-control-modern" placeholder="Option B text">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small text-muted">OPTION C</label>
                                        <input type="text" name="option_c" id="modal_option_c" class="form-control form-control-modern" placeholder="Option C text">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small text-muted">OPTION D</label>
                                        <input type="text" name="option_d" id="modal_option_d" class="form-control form-control-modern" placeholder="Option D text">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small text-muted fw-bold text-primary">CORRECT OPTION</label>
                                        <select name="correct_option" id="modal_correct_option" class="form-select form-control-modern">
                                            <option value="">Choose Correct Option...</option>
                                            <option value="A">A</option>
                                            <option value="B">B</option>
                                            <option value="C">C</option>
                                            <option value="D">D</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label text-muted small fw-bold">EXPLANATION / ANSWER DETAILS (OPTIONAL)</label>
                            <textarea name="explanation" id="modal_explanation" class="form-control form-control-modern" rows="2" placeholder="Explain answer logic for students..."></textarea>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer border-top bg-light p-3" style="border-radius: 0 0 16px 16px;">
                    <button type="button" class="btn btn-outline-secondary px-4 py-2" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4 py-2 fw-bold" id="submitBtn">Save Question</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    function toggleTypeFields() {
        const type = $('#modal_question_type').val();
        if (type === 'mcq') {
            $('#mcqOptionsBox').show();
            $('#modal_option_a, #modal_option_b, #modal_option_c, #modal_option_d, #modal_correct_option').attr('required', true);
        } else {
            $('#mcqOptionsBox').hide();
            $('#modal_option_a, #modal_option_b, #modal_option_c, #modal_option_d, #modal_correct_option').removeAttr('required').val('');
        }
    }

    function openCreateModal() {
        $('#questionModalLabel').html('<i class="bi bi-plus-circle-fill me-2"></i>Add Question');
        $('#questionForm')[0].reset();
        $('#edit_id').val('');
        toggleTypeFields();
    }

    function openEditModal(question) {
        $('#questionModalLabel').html('<i class="bi bi-pencil-fill me-2"></i>Edit Question');
        $('#questionForm')[0].reset();
        
        $('#edit_id').val(question.id);
        $('#modal_class_id').val(question.class_id);
        $('#modal_subject_id').val(question.subject_id);
        $('#modal_question_type').val(question.question_type);
        $('#modal_marks').val(question.marks);
        $('#modal_difficulty').val(question.difficulty);
        $('#modal_question_text').val(question.question_text);
        $('#modal_explanation').val(question.explanation);

        if (question.question_type === 'mcq') {
            $('#modal_option_a').val(question.option_a);
            $('#modal_option_b').val(question.option_b);
            $('#modal_option_c').val(question.option_c);
            $('#modal_option_d').val(question.option_d);
            $('#modal_correct_option').val(question.correct_option);
        }

        toggleTypeFields();
        $('#questionModal').modal('show');
    }

    $(document).ready(function() {
        toggleTypeFields();

        $('#questionForm').on('submit', function(e) {
            e.preventDefault();
            
            const submitBtn = $('#submitBtn');
            const origText = submitBtn.html();
            submitBtn.html('<span class="spinner-border spinner-border-sm me-2"></span>Saving...').prop('disabled', true);

            const editId = $('#edit_id').val();
            const url = editId ? `/school/online-test/questions/update/${editId}` : '/school/online-test/questions/store';

            $.ajax({
                url: url,
                type: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    if (res.success) {
                        $('#questionModal').modal('hide');
                        alert(res.message);
                        window.location.reload();
                    } else {
                        alert(res.message || 'Error saving question.');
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

    function deleteQuestion(id) {
        if (confirm('Are you sure you want to delete this question from the bank?')) {
            $.ajax({
                url: `/school/online-test/questions/delete/${id}`,
                type: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(res) {
                    if (res.success) {
                        alert(res.message);
                        window.location.reload();
                    } else {
                        alert(res.message || 'Error deleting question.');
                    }
                },
                error: function() {
                    alert('Error deleting question.');
                }
            });
        }
    }
</script>
@endsection
