@extends('layouts.school')

@section('title', 'CBT Portal - ' . $test->title)

@section('styles')
<style>
    .cbt-container {
        min-height: calc(100vh - 150px);
        background-color: #f1f5f9;
        border-radius: 12px;
    }
    .question-nav-btn {
        width: 42px;
        height: 42px;
        border-radius: 8px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #cbd5e1;
        background-color: #fff;
        color: #475569;
        transition: all 0.15s ease;
        cursor: pointer;
    }
    /* Statuses colors */
    .status-unvisited {
        border-color: #cbd5e1;
        background-color: #fff;
        color: #475569;
    }
    .status-visited {
        border-color: #f97316;
        background-color: #ffedd5;
        color: #c2410c;
    }
    .status-answered {
        border-color: #22c55e;
        background-color: #dcfce7;
        color: #15803d;
    }
    .status-review {
        border-color: #3b82f6;
        background-color: #dbeafe;
        color: #1d4ed8;
    }
    .question-nav-btn.active {
        box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.4);
        transform: scale(1.05);
    }
    .cbt-card {
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
    }
    .option-lbl {
        display: flex;
        align-items: center;
        padding: 14px 20px;
        border: 2px solid #e2e8f0;
        border-radius: 8px;
        margin-bottom: 12px;
        cursor: pointer;
        transition: all 0.15s ease;
        font-weight: 500;
    }
    .option-lbl:hover {
        background-color: #f8fafc;
        border-color: #cbd5e1;
    }
    .option-input:checked + .option-lbl {
        background-color: #eff6ff;
        border-color: #3b82f6;
        color: #1d4ed8;
    }
    .timer-badge {
        font-size: 20px;
        font-weight: 800;
        background: #1e293b;
        color: #38bdf8;
        padding: 8px 18px;
        border-radius: 8px;
        border: 2px solid #334155;
    }
</style>
@endsection

@section('content')
<div class="cbt-container p-3 p-md-4">
    <!-- Top Control Bar -->
    <div class="row g-3 align-items-center mb-4 bg-white p-3 shadow-sm rounded-3">
        <div class="col-md-6">
            <h4 class="fw-bold text-dark mb-1">{{ $test->title }}</h4>
            <span class="badge bg-secondary">Duration: {{ $test->duration_minutes }} Mins</span>
            <span class="badge bg-primary">Questions: {{ $test->questions->count() }}</span>
        </div>
        <div class="col-md-6 text-md-end d-flex align-items-center justify-content-md-end gap-3 flex-wrap">
            <div class="text-secondary small fw-bold">TIME REMAINING:</div>
            <div class="timer-badge" id="cbtTimer">00:00:00</div>
        </div>
    </div>

    <!-- Main CBT Panel -->
    <div class="row g-4">
        <!-- Question Workspace -->
        <div class="col-lg-8">
            <div class="cbt-card p-4 shadow-sm h-100 d-flex flex-column justify-content-between">
                <div>
                    <!-- Question Header Info -->
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4 flex-wrap gap-2">
                        <span class="fw-bold text-dark fs-5">Question <span id="currentQuestionNum">1</span> of {{ $test->questions->count() }}</span>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-info px-2.5 py-1.5" id="currentSubject">Subject</span>
                            <span class="badge bg-warning text-dark px-2.5 py-1.5" id="currentDifficulty">Medium</span>
                            <span class="badge bg-success px-2.5 py-1.5" id="currentMarks">1.0 Mark</span>
                        </div>
                    </div>

                    <!-- Question Text -->
                    <div class="fs-5 text-dark fw-semibold mb-4" id="questionText" style="line-height: 1.6;">
                        Loading question...
                    </div>

                    <!-- Answer Input Container -->
                    <div id="answerInputContainer" class="mb-4">
                        <!-- Will be populated dynamically by JS -->
                    </div>
                </div>

                <!-- Footer Navigation Controls -->
                <div class="border-top pt-4 mt-4 d-flex justify-content-between align-items-center flex-wrap gap-3">
                    <button class="btn btn-outline-secondary px-4 py-2 fw-bold" id="prevBtn" onclick="navigatePrev()">
                        <i class="bi bi-chevron-left me-1"></i>Previous
                    </button>
                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-primary px-3 py-2 fw-bold" id="clearBtn" onclick="clearResponse()">
                            Clear Response
                        </button>
                        <button class="btn btn-outline-warning text-dark px-3 py-2 fw-bold" id="reviewBtn" onclick="markForReview()">
                            <i class="bi bi-bookmark-star me-1"></i>Mark for Review & Next
                        </button>
                    </div>
                    <button class="btn btn-primary px-4 py-2 fw-bold" id="nextBtn" onclick="navigateNext()">
                        Next <i class="bi bi-chevron-right ms-1"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Question Grid Side Navigation -->
        <div class="col-lg-4">
            <div class="cbt-card p-4 shadow-sm h-100 d-flex flex-column justify-content-between">
                <div>
                    <h5 class="fw-bold text-dark mb-3 border-bottom pb-2">Questions Navigator</h5>
                    
                    <!-- Color legends -->
                    <div class="row g-2 mb-4 text-secondary small">
                        <div class="col-6 d-flex align-items-center gap-2">
                            <span class="border rounded-2 bg-white" style="width:18px;height:18px;display:inline-block;border-color:#cbd5e1;"></span>
                            <span>Unvisited</span>
                        </div>
                        <div class="col-6 d-flex align-items-center gap-2">
                            <span class="border rounded-2 bg-orange bg-opacity-25" style="width:18px;height:18px;display:inline-block;border-color:#f97316;background-color:#ffedd5;"></span>
                            <span>Visited</span>
                        </div>
                        <div class="col-6 d-flex align-items-center gap-2">
                            <span class="border rounded-2 bg-success bg-opacity-25" style="width:18px;height:18px;display:inline-block;border-color:#22c55e;background-color:#dcfce7;"></span>
                            <span>Answered</span>
                        </div>
                        <div class="col-6 d-flex align-items-center gap-2">
                            <span class="border rounded-2 bg-primary bg-opacity-25" style="width:18px;height:18px;display:inline-block;border-color:#3b82f6;background-color:#dbeafe;"></span>
                            <span>Review</span>
                        </div>
                    </div>

                    <!-- Question Grid -->
                    <div class="d-flex flex-wrap gap-2 mb-4 overflow-auto" style="max-height: 250px;" id="questionsNavigatorGrid">
                        <!-- Populated by JS -->
                    </div>
                </div>

                <!-- Big Submit Button -->
                <div class="border-top pt-3 mt-3">
                    <button class="btn btn-danger w-100 py-3 fw-bold fs-5 shadow-sm" onclick="promptSubmitTest()">
                        <i class="bi bi-check2-circle me-2"></i>Submit Test
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    const questions = @json($test->questions);
    let currentIdx = 0;
    
    // CBT Attempt State
    let answers = {!! json_encode($attempt->answers ?? (object)[]) !!};
    if (Array.isArray(answers) && answers.length === 0) answers = {};
    
    let visited = [];
    let markedForReview = [];
    
    // Timer Countdown
    let timeRemaining = parseInt("{{ $timeRemainingSeconds }}");

    function formatTimer(seconds) {
        let h = Math.floor(seconds / 3600);
        let m = Math.floor((seconds % 3600) / 60);
        let s = seconds % 60;
        return (h < 10 ? '0' + h : h) + ':' + (m < 10 ? '0' + m : m) + ':' + (s < 10 ? '0' + s : s);
    }

    function startTimerCountdown() {
        const timerLabel = $('#cbtTimer');
        timerLabel.text(formatTimer(timeRemaining));

        const countdown = setInterval(function() {
            timeRemaining--;
            timerLabel.text(formatTimer(timeRemaining));

            // Visual warnings at 5 mins and 1 min
            if (timeRemaining <= 300 && timeRemaining > 60) {
                timerLabel.css('color', '#f97316');
            } else if (timeRemaining <= 60) {
                timerLabel.css('color', '#ef4444');
            }

            if (timeRemaining <= 0) {
                clearInterval(countdown);
                alert('Time expired! Your answers are being submitted automatically.');
                submitTestAnswers(true);
            }
        }, 1000);
    }

    function renderQuestion(idx) {
        currentIdx = idx;
        const q = questions[idx];
        const qId = q.id;

        // Visited tracking
        if (!visited.includes(qId)) {
            visited.push(qId);
        }

        // Highlight active question navigator button
        $('.question-nav-btn').removeClass('active');
        $(`#nav-btn-${idx}`).addClass('active');

        // Render header details
        $('#currentQuestionNum').text(idx + 1);
        $('#currentSubject').text(q.subject?.name || 'Subject');
        $('#currentDifficulty').text(q.difficulty.toUpperCase());
        $('#currentMarks').text((q.pivot?.marks || q.marks) + ' Marks');
        $('#questionText').text(q.question_text);

        // Render Answers Input fields based on type
        const inputContainer = $('#answerInputContainer');
        inputContainer.empty();

        const currentAnswer = answers[qId] || '';

        if (q.question_type === 'mcq') {
            const options = [
                { key: 'A', val: q.option_a },
                { key: 'B', val: q.option_b },
                { key: 'C', val: q.option_c },
                { key: 'D', val: q.option_d }
            ];

            options.forEach(function(opt) {
                const checked = currentAnswer === opt.key ? 'checked' : '';
                inputContainer.append(`
                    <div>
                        <input type="radio" name="student_answer" id="opt_${opt.key}" value="${opt.key}" class="d-none option-input" ${checked} onchange="saveAnswer('${opt.key}')">
                        <label for="opt_${opt.key}" class="option-lbl">
                            <span class="badge bg-secondary me-3">${opt.key}</span>
                            <span>${opt.val}</span>
                        </label>
                    </div>
                `);
            });
        } else {
            inputContainer.append(`
                <label class="form-label text-muted small fw-bold">WRITE YOUR RESPONSE</label>
                <textarea class="form-control form-control-modern" rows="6" placeholder="Enter your detailed response here..." oninput="saveAnswer(this.value)">${currentAnswer}</textarea>
            `);
        }

        // Toggle Prev/Next buttons
        $('#prevBtn').prop('disabled', idx === 0);
        if (idx === questions.length - 1) {
            $('#nextBtn').html('Review Answers & Submit <i class="bi bi-chevron-right ms-1"></i>').removeClass('btn-primary').addClass('btn-success text-white');
        } else {
            $('#nextBtn').html('Next <i class="bi bi-chevron-right ms-1"></i>').removeClass('btn-success text-white').addClass('btn-primary');
        }

        updateGridColors();
    }

    function saveAnswer(value) {
        const qId = questions[currentIdx].id;
        if (value.trim() !== '') {
            answers[qId] = value;
        } else {
            delete answers[qId];
        }
        updateGridColors();
    }

    function clearResponse() {
        const qId = questions[currentIdx].id;
        delete answers[qId];
        
        // Remove from marked for review
        const reviewIndex = markedForReview.indexOf(qId);
        if (reviewIndex > -1) {
            markedForReview.splice(reviewIndex, 1);
        }

        // Re-render
        renderQuestion(currentIdx);
    }

    function markForReview() {
        const qId = questions[currentIdx].id;
        if (!markedForReview.includes(qId)) {
            markedForReview.push(qId);
        }
        navigateNext();
    }

    function updateGridColors() {
        questions.forEach(function(q, idx) {
            const qId = q.id;
            const btn = $(`#nav-btn-${idx}`);
            btn.removeClass('status-unvisited status-visited status-answered status-review');

            if (markedForReview.includes(qId)) {
                btn.addClass('status-review');
            } else if (answers[qId] !== undefined && answers[qId] !== '') {
                btn.addClass('status-answered');
            } else if (visited.includes(qId)) {
                btn.addClass('status-visited');
            } else {
                btn.addClass('status-unvisited');
            }
        });
    }

    function navigatePrev() {
        if (currentIdx > 0) renderQuestion(currentIdx - 1);
    }

    function navigateNext() {
        if (currentIdx < questions.length - 1) {
            renderQuestion(currentIdx + 1);
        } else {
            promptSubmitTest();
        }
    }

    function initializeGrid() {
        const grid = $('#questionsNavigatorGrid');
        grid.empty();
        questions.forEach(function(q, idx) {
            grid.append(`
                <div id="nav-btn-${idx}" class="question-nav-btn" onclick="renderQuestion(${idx})">
                    ${idx + 1}
                </div>
            `);
        });
    }

    function promptSubmitTest() {
        const totalQs = questions.length;
        const answeredCount = Object.keys(answers).length;
        const reviewCount = markedForReview.length;
        const unansweredCount = totalQs - answeredCount;

        const confirmationMsg = `Assessment Summary:\n\n` +
            `- Total Questions: ${totalQs}\n` +
            `- Answered: ${answeredCount}\n` +
            `- Marked for Review: ${reviewCount}\n` +
            `- Unanswered: ${unansweredCount}\n\n` +
            `Are you sure you want to end and submit the test?`;

        if (confirm(confirmationMsg)) {
            submitTestAnswers(false);
        }
    }

    function submitTestAnswers(forceSubmit = false) {
        // Disable page actions
        $('button, input, textarea, a').prop('disabled', true);
        
        $.ajax({
            url: "{{ route('school.online_test.exam.submit', $test->id) }}",
            type: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                answers: answers
            },
            success: function(res) {
                if (res.success) {
                    alert(res.message);
                    window.location.href = "{{ route('school.online_test.' . $test->test_type) }}";
                } else {
                    alert('Submission error: ' + res.message);
                    if (!forceSubmit) {
                        $('button, input, textarea, a').prop('disabled', false);
                        renderQuestion(currentIdx);
                    }
                }
            },
            error: function(xhr) {
                alert('Submission failed: ' + (xhr.responseJSON?.message || 'Server error.'));
                if (!forceSubmit) {
                    $('button, input, textarea, a').prop('disabled', false);
                    renderQuestion(currentIdx);
                }
            }
        });
    }

    $(document).ready(function() {
        initializeGrid();
        renderQuestion(0);
        startTimerCountdown();
    });
</script>
@endsection
