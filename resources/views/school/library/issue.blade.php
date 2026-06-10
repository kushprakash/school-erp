@extends('layouts.school')

@section('title', 'Issue Book - Library Management')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-journal-plus text-primary me-2"></i>Issue Book</h5>
                    <p class="text-secondary small mb-0">Lend library books to students or staff members and set expected return dates.</p>
                </div>
                <button type="button" class="btn btn-primary btn-sm px-4 py-2.5 fw-bold" onclick="openIssueModal()">
                    <i class="bi bi-plus me-1"></i>Issue New Book
                </button>
            </div>
        </div>
    </div>

 
    <!-- Issues List -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-0 overflow-hidden bg-white" style="border-radius: 12px;">
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Book Title</th>
                            <th>ISBN / Author</th>
                            <th>Issued To</th>
                            <th>Issue Date</th>
                            <th>Due Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                            <th class="text-end pe-4" style="width: 15%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($issues as $issue)
                            <tr>
                                <td class="ps-4 fw-semibold text-dark">{{ $issue->book->title }}</td>
                                <td>
                                    <div class="text-dark small">{{ $issue->book->author }}</div>
                                    <div class="text-secondary small">ISBN: <code>{{ $issue->book->isbn ?: 'N/A' }}</code></div>
                                </td>
                                <td>
                                    @if($issue->student)
                                        <span class="badge bg-primary-light text-primary px-2.5 py-1.5 fw-bold"><i class="bi bi-person me-1"></i>Student: {{ $issue->student->name }}</span>
                                    @elseif($issue->employee)
                                        <span class="badge bg-info-light text-info px-2.5 py-1.5 fw-bold"><i class="bi bi-person-workspace me-1"></i>Staff: {{ $issue->employee->name }}</span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="small text-secondary">{{ $issue->issue_date->format('d M Y') }}</td>
                                <td class="small text-secondary">{{ $issue->due_date->format('d M Y') }}</td>
                                <td class="small">
                                    @if($issue->return_date)
                                        <span class="text-success fw-semibold">{{ $issue->return_date->format('d M Y') }}</span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($issue->status === 'returned')
                                        <span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i>Returned</span>
                                    @else
                                        @if($issue->due_date->isPast())
                                            <span class="badge bg-danger"><i class="bi bi-exclamation-circle-fill me-1"></i>Overdue</span>
                                        @else
                                            <span class="badge bg-warning text-dark"><i class="bi bi-clock-history me-1"></i>Issued</span>
                                        @endif
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    @if($issue->status === 'issued')
                                        <button class="btn btn-outline-success btn-sm fw-bold px-3 py-1.5" onclick="openReturnModal({{ $issue->id }}, '{{ addslashes($issue->book->title) }}', '{{ $issue->due_date->format('Y-m-d') }}')">
                                            <i class="bi bi-arrow-return-left me-1"></i>Return Book
                                        </button>
                                    @else
                                        <span class="text-muted small fw-semibold"><i class="bi bi-check2-all text-success me-1"></i>Completed</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-journal-plus display-3 opacity-30 mb-3 d-block"></i>
                                    <h5>No books are currently issued.</h5>
                                    <p class="small text-secondary">Click the "Issue New Book" button to lend books.</p>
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

@section('modals')
<!-- Issue Modal -->
<div class="modal" id="issueModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 10px;">
            <form id="issueForm" method="POST" action="{{ route('school.library.issues.store') }}">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold text-dark mb-0">Issue Book</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">SELECT BOOK <span class="text-danger">*</span></label>
                        <select name="book_id" class="form-select form-select-modern" required>
                            <option value="">Choose Book</option>
                            @foreach($books as $book)
                                <option value="{{ $book->id }}">{{ $book->title }} by {{ $book->author }} (Available: {{ $book->available_quantity }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">MEMBER TYPE <span class="text-danger">*</span></label>
                        <select name="member_type" id="member_type" class="form-select form-select-modern" required onchange="toggleMemberFields()">
                            <option value="student">Student</option>
                            <option value="employee">Staff / Teacher</option>
                        </select>
                    </div>
                    <div class="mb-3" id="student_field">
                        <label class="form-label text-muted small fw-bold">SELECT STUDENT <span class="text-danger">*</span></label>
                        <select name="student_id" id="student_id" class="form-select form-select-modern">
                            <option value="">Choose Student</option>
                            @foreach($students as $student)
                                @php
                                    $academic = $student->currentAcademic ?? $student->academics->sortByDesc('id')->first();
                                @endphp
                                <option value="{{ $student->id }}">{{ $student->name }} (Role: Student, Class: {{ $academic?->schoolClass?->name ?? 'N/A' }} - {{ $academic?->section?->name ?? 'N/A' }}, Roll: {{ $academic?->roll_no ?? 'N/A' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3 d-none" id="employee_field">
                        <label class="form-label text-muted small fw-bold">SELECT STAFF / TEACHER <span class="text-danger">*</span></label>
                        <select name="employee_id" id="employee_id" class="form-select form-select-modern">
                            <option value="">Choose Staff / Teacher</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->name }} ({{ $emp->designation->name ?? 'Staff' }} - {{ $emp->department->name ?? 'N/A' }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-3 mb-0">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">ISSUE DATE <span class="text-danger">*</span></label>
                            <input type="date" name="issue_date" class="form-control form-control-modern" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">DUE DATE <span class="text-danger">*</span></label>
                            <input type="date" name="due_date" class="form-control form-control-modern" required value="{{ date('Y-m-d', strtotime('+14 days')) }}">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold">Issue Book</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Return Modal -->
<div class="modal" id="returnModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 10px;">
            <form id="returnForm" method="POST" action="{{ route('school.library.returns.store') }}">
                @csrf
                <input type="hidden" id="return_book_issue_id" name="book_issue_id">
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold text-dark mb-0">Process Book Return</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">BOOK TITLE</label>
                        <input type="text" id="return_book_title" class="form-control form-control-modern bg-light" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">DUE DATE</label>
                        <input type="text" id="return_due_date" class="form-control form-control-modern bg-light" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">RETURN DATE <span class="text-danger">*</span></label>
                        <input type="date" id="return_date" name="return_date" class="form-control form-control-modern" required value="{{ date('Y-m-d') }}" onchange="calculateEstimatedFine()">
                    </div>
                    <div id="fine_warning_box" class="alert alert-warning border-0 d-none mb-3" role="alert" style="border-radius: 8px;">
                        <i class="bi bi-info-circle-fill me-2"></i>Estimated Overdue Fine: <strong id="estimated_fine_val">₹0.00</strong>
                    </div>
                    <div class="mb-0">
                        <label class="form-label text-muted small fw-bold">REMARKS / NOTES</label>
                        <textarea name="notes" class="form-control form-control-modern" rows="2" placeholder="e.g. Returned in good condition, slight wear and tear"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success text-white px-4 fw-bold">Return Book</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    function openIssueModal() {
        $('#issueForm')[0].reset();
        toggleMemberFields();
        $('#issueModal').modal('show');
    }

    function toggleMemberFields() {
        const type = $('#member_type').val();
        if (type === 'student') {
            $('#student_field').removeClass('d-none');
            $('#student_id').attr('required', true);
            $('#employee_field').addClass('d-none');
            $('#employee_id').removeAttr('required').val('');
        } else {
            $('#student_field').addClass('d-none');
            $('#student_id').removeAttr('required').val('');
            $('#employee_field').removeClass('d-none');
            $('#employee_id').attr('required', true);
        }
    }

    let currentDueDateStr = '';

    function openReturnModal(issueId, title, dueDate) {
        $('#return_book_issue_id').val(issueId);
        $('#return_book_title').val(title);
        $('#return_due_date').val(dueDate);
        currentDueDateStr = dueDate;
        calculateEstimatedFine();
        $('#returnModal').modal('show');
    }

    function calculateEstimatedFine() {
        if (!currentDueDateStr) return;
        const dueDate = new Date(currentDueDateStr);
        const returnDate = new Date($('#return_date').val());
        
        if (returnDate > dueDate) {
            const timeDiff = Math.abs(returnDate.getTime() - dueDate.getTime());
            const diffDays = Math.ceil(timeDiff / (1000 * 3600 * 24));
            const fine = diffDays * 5; // ₹5 per day
            $('#estimated_fine_val').text('₹' + fine.toFixed(2) + ' (' + diffDays + ' overdue days)');
            $('#fine_warning_box').removeClass('d-none');
        } else {
            $('#fine_warning_box').addClass('d-none');
        }
    }
</script>
@endsection
