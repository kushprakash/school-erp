@extends('layouts.school')

@section('title', 'Fine Management - Library Management')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <h5 class="fw-bold text-dark mb-1"><i class="bi bi-currency-rupee text-danger me-2"></i>Library Fine Management</h5>
            <p class="text-secondary small mb-0">Track outstanding library late fees, collect fine payments, and manage transactional receipts.</p>
        </div>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="col-12">
            <div class="alert alert-success border-0 shadow-sm" role="alert" style="border-radius: 8px;">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            </div>
        </div>
    @endif
    @if(session('error'))
        <div class="col-12">
            <div class="alert alert-danger border-0 shadow-sm" role="alert" style="border-radius: 8px;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            </div>
        </div>
    @endif

    <!-- Fines Directory -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-0 overflow-hidden bg-white" style="border-radius: 12px;">
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Borrower Details</th>
                            <th>Book Title</th>
                            <th>Fine Amount</th>
                            <th>Paid Amount</th>
                            <th>Outstanding</th>
                            <th>Payment Status</th>
                            <th>Last Pay Date</th>
                            <th class="text-end pe-4" style="width: 15%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($fines as $fine)
                            @php
                                $outstanding = $fine->fine_amount - $fine->paid_amount;
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    @if($fine->issue->student)
                                        <div class="fw-semibold text-dark">{{ $fine->issue->student->name }}</div>
                                        <small class="text-primary fw-bold">Student</small>
                                    @elseif($fine->issue->employee)
                                        <div class="fw-semibold text-dark">{{ $fine->issue->employee->name }}</div>
                                        <small class="text-info fw-bold">Staff / Teacher</small>
                                    @else
                                        <span class="text-muted small">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $fine->issue->book->title }}</div>
                                    <small class="text-muted">Due: {{ $fine->issue->due_date->format('d M Y') }}</small>
                                </td>
                                <td class="fw-bold text-dark">₹{{ number_format($fine->fine_amount, 2) }}</td>
                                <td class="text-success fw-semibold">₹{{ number_format($fine->paid_amount, 2) }}</td>
                                <td class="text-danger fw-bold">₹{{ number_format($outstanding, 2) }}</td>
                                <td>
                                    @if($fine->status === 'paid')
                                        <span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i>Paid</span>
                                    @elseif($fine->status === 'partially_paid')
                                        <span class="badge bg-warning text-dark"><i class="bi bi-clock-history me-1"></i>Partially Paid</span>
                                    @else
                                        <span class="badge bg-danger"><i class="bi bi-exclamation-triangle-fill me-1"></i>Unpaid</span>
                                    @endif
                                </td>
                                <td class="small text-secondary">
                                    {{ $fine->payment_date ? $fine->payment_date->format('d M Y') : '-' }}
                                    @if($fine->payment_method)
                                        <br><small class="text-muted">via {{ $fine->payment_method }}</small>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    @if($outstanding > 0)
                                        <button class="btn btn-outline-success btn-sm fw-bold px-3 py-1.5" onclick="openPayFineModal({{ $fine->id }}, '{{ addslashes($fine->issue->student ? $fine->issue->student->name : $fine->issue->employee->name) }}', {{ $outstanding }})">
                                            <i class="bi bi-wallet2 me-1"></i>Collect Payment
                                        </button>
                                    @else
                                        <span class="text-muted small fw-semibold"><i class="bi bi-check2-all text-success me-1"></i>Settled</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-currency-rupee display-3 opacity-30 mb-3 d-block"></i>
                                    <h5>No library fines recorded yet.</h5>
                                    <p class="small text-secondary">Overdue book returns will automatically list outstanding late fees here.</p>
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
<!-- Pay Fine Modal -->
<div class="modal" id="payFineModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 10px;">
            <form id="payFineForm" method="POST" action="">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold text-dark mb-0">Collect Fine Payment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">MEMBER NAME</label>
                        <input type="text" id="pay_member_name" class="form-control form-control-modern bg-light" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">OUTSTANDING AMOUNT (INR)</label>
                        <input type="text" id="pay_outstanding_amount" class="form-control form-control-modern bg-light" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">COLLECTED AMOUNT <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" name="amount" id="pay_amount" class="form-control form-control-modern" required min="0.01">
                    </div>
                    <div class="row g-3 mb-0">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">PAYMENT DATE <span class="text-danger">*</span></label>
                            <input type="date" name="payment_date" class="form-control form-control-modern" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">PAYMENT METHOD <span class="text-danger">*</span></label>
                            <select name="payment_method" class="form-select form-select-modern" required>
                                <option value="Cash">Cash</option>
                                <option value="Online / UPI">Online / UPI</option>
                                <option value="Card Payment">Card Payment</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success text-white px-4 fw-bold">Collect Payout</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    function openPayFineModal(id, memberName, outstanding) {
        $('#payFineForm').attr('action', `/school/library/fines/pay/${id}`);
        $('#pay_member_name').val(memberName);
        $('#pay_outstanding_amount').val('₹' + outstanding.toFixed(2));
        $('#pay_amount').val(outstanding).attr('max', outstanding);
        $('#payFineModal').modal('show');
    }
</script>
@endsection
