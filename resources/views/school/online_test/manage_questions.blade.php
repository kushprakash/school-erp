@extends('layouts.school')

@section('title', 'Link Questions - CBT')

@section('styles')
<style>
    .question-select-row {
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .question-select-row:hover {
        background-color: #f8fafc;
    }
</style>
@endsection

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1">
                        <a href="{{ route('school.online_test.' . $test->test_type) }}" class="text-decoration-none text-secondary me-2">
                            <i class="bi bi-arrow-left"></i>
                        </a>
                        Link Questions to Test: <span class="text-primary">{{ $test->title }}</span>
                    </h5>
                    <p class="text-secondary small mb-0">Select questions from the Question Bank for Class: <strong>{{ $test->class->name }}</strong></p>
                </div>
                <div class="bg-light rounded p-2.5 small text-dark fw-semibold d-flex gap-4">
                    <span>Duration: <strong class="text-primary">{{ $test->duration_minutes }} Min</strong></span>
                    <span>Mapped Marks: <strong class="text-success" id="runningTotalMarks">{{ number_format($test->total_marks, 1) }}</strong></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Mappings form -->
    <div class="col-12">
        <form id="linkQuestionsForm" action="{{ route('school.online_test.tests.questions.save', $test->id) }}" method="POST">
            @csrf
            <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th style="width: 50px;" class="text-center">
                                    <input type="checkbox" id="selectAllQuestions" class="form-check-input">
                                </th>
                                <th style="width: 120px;">Subject</th>
                                <th style="width: 100px;">Type</th>
                                <th style="width: 100px;">Difficulty</th>
                                <th>Question Details</th>
                                <th style="width: 120px;">Question Bank Marks</th>
                                <th style="width: 140px;">Test Marks Override</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($questions as $q)
                                @php
                                    $isSelected = in_array($q->id, $selectedQuestionIds);
                                    $overrideMark = $isSelected ? ($selectedMarks[$q->id] ?? $q->marks) : $q->marks;
                                @endphp
                                <tr class="question-select-row">
                                    <td class="text-center">
                                        <input type="checkbox" name="question_ids[]" value="{{ $q->id }}" class="form-check-input question-checkbox" {{ $isSelected ? 'checked' : '' }} onchange="calculateRunningTotal()">
                                    </td>
                                    <td><span class="badge bg-secondary">{{ $q->subject->name ?? 'N/A' }}</span></td>
                                    <td><span class="badge bg-dark">{{ strtoupper($q->question_type) }}</span></td>
                                    <td>
                                        <span class="badge @if($q->difficulty === 'easy') bg-success @elseif($q->difficulty === 'hard') bg-danger @else bg-warning text-dark @endif">
                                            {{ ucfirst($q->difficulty) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold text-dark mb-1 text-truncate-2" style="font-size: 14px;">{{ $q->question_text }}</div>
                                        @if($q->question_type === 'mcq')
                                            <div class="text-muted small">
                                                A: {{ $q->option_a }} | B: {{ $q->option_b }} | C: {{ $q->option_c }} | D: {{ $q->option_d }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>{{ number_format($q->marks, 1) }}</td>
                                    <td>
                                        <input type="number" step="0.5" name="custom_marks[{{ $q->id }}]" value="{{ number_format($overrideMark, 1) }}" class="form-control form-control-modern py-1 px-2 custom-mark-input" min="0.5" oninput="calculateRunningTotal()">
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        <i class="bi bi-exclamation-triangle display-4 mb-2 d-block text-warning"></i>
                                        No questions exist in the bank for this class ({{ $test->class->name }}). Please create questions in the Question Bank first.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($questions->isNotEmpty())
                    <div class="d-flex justify-content-end gap-3 mt-4 border-top pt-3">
                        <a href="{{ route('school.online_test.' . $test->test_type) }}" class="btn btn-outline-secondary px-4">Cancel</a>
                        <button type="submit" class="btn btn-success text-white px-5 fw-bold" id="saveBtn">Save & Map Questions</button>
                    </div>
                @endif
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    function calculateRunningTotal() {
        let total = 0.00;
        $('.question-checkbox:checked').each(function() {
            const row = $(this).closest('tr');
            const val = parseFloat(row.find('.custom-mark-input').val()) || 0.00;
            total += val;
        });
        $('#runningTotalMarks').text(total.toFixed(1));
    }

    $(document).ready(function() {
        calculateRunningTotal();

        // Select/Deselect All
        $('#selectAllQuestions').on('change', function() {
            const state = $(this).is(':checked');
            $('.question-checkbox').prop('checked', state);
            calculateRunningTotal();
        });

        // Form Submit
        $('#linkQuestionsForm').on('submit', function(e) {
            e.preventDefault();

            const saveBtn = $('#saveBtn');
            const origText = saveBtn.html();
            saveBtn.html('<span class="spinner-border spinner-border-sm me-2"></span>Saving mappings...').prop('disabled', true);

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    if (res.success) {
                        alert(res.message);
                        window.location.href = "{{ route('school.online_test.' . $test->test_type) }}";
                    } else {
                        alert(res.message || 'Error saving questions.');
                        saveBtn.html(origText).prop('disabled', false);
                    }
                },
                error: function(xhr) {
                    alert('Error saving questions: ' + (xhr.responseJSON?.message || 'Server error.'));
                    saveBtn.html(origText).prop('disabled', false);
                }
            });
        });
    });
</script>
@endsection
