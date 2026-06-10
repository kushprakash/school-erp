@extends('layouts.school')

@section('title', 'Return Book - Library Management')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <h5 class="fw-bold text-dark mb-1"><i class="bi bi-arrow-return-left text-danger me-2"></i>Return Book Desk</h5>
            <p class="text-secondary small mb-0">Search and check-in currently borrowed books. Late returns will prompt fine generation automatically.</p>
        </div>
    </div>

    <!-- Active Issues List -->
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
                            <th>Overdue Days</th>
                            <th class="text-end pe-4" style="width: 15%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($issues as $issue)
                            @php
                                $overdueDays = 0;
                                if ($issue->due_date->isPast()) {
                                    $overdueDays = $issue->due_date->diffInDays(Carbon\Carbon::today());
                                }
                            @endphp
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
                                <td>
                                    @if($overdueDays > 0)
                                        <span class="badge bg-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $overdueDays }} Days Late</span>
                                    @else
                                        <span class="badge bg-success-light text-success fw-bold">On Time</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-outline-danger btn-sm fw-bold px-3 py-1.5" onclick="openReturnModal({{ $issue->id }}, '{{ addslashes($issue->book->title) }}', '{{ $issue->due_date->format('Y-m-d') }}')">
                                        <i class="bi bi-arrow-return-left me-1"></i>Check-in Return
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">
                                    <i class="bi bi-check2-circle display-3 opacity-30 mb-3 d-block"></i>
                                    <h5>All issued books are returned! No books currently outstanding.</h5>
                                    <p class="small text-secondary">Outstanding lendings will appear here for return check-in.</p>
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
<!-- Return Modal -->
<div class="modal" id="returnModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 10px;">
            <form id="returnForm" method="POST" action="{{ route('school.library.returns.store') }}">
                @csrf
                <input type="hidden" id="return_book_issue_id" name="book_issue_id">
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold text-dark mb-0">Check-in Book Return</h5>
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
                        <textarea name="notes" class="form-control form-control-modern" rows="2" placeholder="Write return remarks..."></textarea>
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
