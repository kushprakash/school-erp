@extends('layouts.school')

@section('title', 'Expense Entry - Office Expense')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-journal-plus text-primary me-2"></i>Expense Log & Entries</h5>
                    <p class="text-secondary small mb-0">Record school expenditures, upload bills, and track approval processes.</p>
                </div>
                <button type="button" class="btn btn-primary btn-sm px-4 py-2.5 fw-bold" onclick="openExpenseModal()">
                    <i class="bi bi-plus me-1"></i>Log Expense
                </button>
            </div>
        </div>
    </div>

    <!-- Expense Entries List -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-0 overflow-hidden bg-white" style="border-radius: 12px;">
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Expense Details</th>
                            <th>Category</th>
                            <th>Vendor</th>
                            <th>Amount</th>
                            <th>Date</th>
                            <th>Payment</th>
                            <th>Status</th>
                            <th class="text-end pe-4" style="width: 15%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($expenses as $exp)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $exp->title }}</div>
                                    @if($exp->reference_no)
                                        <small class="text-muted d-block">Ref: <code>{{ $exp->reference_no }}</code></small>
                                    @endif
                                    @if($exp->attachment)
                                        <a href="{{ asset($exp->attachment) }}" target="_blank" class="small text-primary text-decoration-none mt-1 d-inline-block">
                                            <i class="bi bi-paperclip me-1"></i>View Bill
                                        </a>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2.5 py-1 rounded-pill">{{ $exp->category->name ?? 'N/A' }}</span>
                                </td>
                                <td>{{ $exp->vendor->name ?? '-' }}</td>
                                <td class="fw-bold text-dark">₹{{ number_format($exp->amount, 2) }}</td>
                                <td class="small text-secondary">{{ $exp->expense_date->format('d M, Y') }}</td>
                                <td class="small text-secondary">{{ $exp->payment_method }}</td>
                                <td>
                                    @if($exp->status === 'approved')
                                        <span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i>Approved</span>
                                    @elseif($exp->status === 'rejected')
                                        <span class="badge bg-danger"><i class="bi bi-x-circle-fill me-1"></i>Rejected</span>
                                    @else
                                        <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i>Pending</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    @if($exp->status === 'pending')
                                        <button class="btn btn-outline-warning btn-sm border-0 me-1" onclick="openExpenseModal({{ $exp->id }}, {{ $exp->expense_category_id }}, '{{ $exp->vendor_id }}', '{{ addslashes($exp->title) }}', {{ $exp->amount }}, '{{ $exp->expense_date->format('Y-m-d') }}', '{{ $exp->payment_method }}', '{{ addslashes($exp->reference_no) }}', '{{ addslashes($exp->description) }}')" title="Edit Entry">
                                            <i class="bi bi-pencil-fill"></i>
                                        </button>
                                        <button class="btn btn-outline-danger btn-sm border-0" onclick="deleteExpense({{ $exp->id }})" title="Delete Entry">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    @else
                                        <span class="text-muted small">Processed</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-journal-x display-3 opacity-30 mb-3 d-block"></i>
                                    <h5>No expense entries logged yet.</h5>
                                    <p class="small text-secondary">Click the "Log Expense" button to submit your first record.</p>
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
<!-- Expense Modal -->
<div class="modal" id="expenseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 10px;">
            <form id="expenseForm" action="/school/expense/entries" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" id="expense_id" name="id">
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold text-dark mb-0" id="expenseModalTitle">Log Expense</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label class="form-label text-muted small fw-bold">EXPENSE TITLE <span class="text-danger">*</span></label>
                            <input type="text" id="expense_title" name="title" class="form-control form-control-modern" required placeholder="e.g. Printer Cartridges and Copy Paper">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold">AMOUNT (₹) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="0.01" id="expense_amount" name="amount" class="form-control form-control-modern" required placeholder="e.g. 1500.00">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">EXPENSE CATEGORY <span class="text-danger">*</span></label>
                            <select id="expense_category_id" name="expense_category_id" class="form-select form-control-modern" required>
                                <option value="" disabled selected>Select Category...</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">VENDOR / SUPPLIER (OPTIONAL)</label>
                            <select id="expense_vendor_id" name="vendor_id" class="form-select form-control-modern">
                                <option value="">None / External</option>
                                @foreach($vendors as $vendor)
                                    <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">EXPENSE DATE <span class="text-danger">*</span></label>
                            <input type="date" id="expense_date" name="expense_date" class="form-control form-control-modern" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">PAYMENT METHOD <span class="text-danger">*</span></label>
                            <select id="expense_payment_method" name="payment_method" class="form-select form-control-modern" required>
                                <option value="Cash" selected>Cash</option>
                                <option value="Bank Transfer">Bank Transfer</option>
                                <option value="Cheque">Cheque</option>
                                <option value="POS / Card">POS / Card</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">REFERENCE NO. (Transaction/Cheque ID)</label>
                            <input type="text" id="expense_reference_no" name="reference_no" class="form-control form-control-modern" placeholder="e.g. TXN98765432">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">UPLOAD BILL / RECEIPT (MAX 5MB)</label>
                            <input type="file" id="expense_attachment" name="attachment" class="form-control form-control-modern" accept="image/*,application/pdf,.doc,.docx">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label text-muted small fw-bold">DESCRIPTION / REMARKS</label>
                            <textarea id="expense_description" name="description" class="form-control form-control-modern" rows="3" placeholder="Additional details about this transaction..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold" id="expenseSubmitBtn">Submit Log</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    function openExpenseModal(id = null, categoryId = '', vendorId = '', title = '', amount = '', date = '{{ date("Y-m-d") }}', paymentMethod = 'Cash', referenceNo = '', description = '') {
        $('#expense_id').val(id);
        $('#expense_title').val(title);
        $('#expense_amount').val(amount);
        $('#expense_category_id').val(categoryId);
        $('#expense_vendor_id').val(vendorId);
        $('#expense_date').val(date);
        $('#expense_payment_method').val(paymentMethod);
        $('#expense_reference_no').val(referenceNo);
        $('#expense_description').val(description);
        
        if (id) {
            $('#expenseModalTitle').text('Edit Expense Log');
            $('#expenseForm').attr('action', `/school/expense/entries/update/${id}`);
            $('#expenseSubmitBtn').text('Save Changes');
        } else {
            $('#expenseModalTitle').text('Log Expense');
            $('#expenseForm').attr('action', '/school/expense/entries');
            $('#expenseSubmitBtn').text('Submit Log');
        }
        $('#expenseModal').modal('show');
    }

    function deleteExpense(id) {
        if (!confirm('Are you sure you want to delete this expense record?')) return;
        
        $.ajax({
            url: `/school/expense/entries/delete/${id}`,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function(res) {
                if (res.success) {
                    location.reload();
                } else {
                    alert(res.message);
                }
            },
            error: function(err) {
                alert('Delete request failed.');
            }
        });
    }
</script>
@endsection
