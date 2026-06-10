@extends('layouts.school')

@section('title', 'Expense Approval - Office Expense')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <h5 class="fw-bold text-dark mb-1"><i class="bi bi-shield-check-fill text-warning me-2"></i>Expense Approvals</h5>
            <p class="text-secondary small mb-0">Review pending expense logs, examine attachments, and authorize or reject payouts.</p>
        </div>
    </div>

    <!-- Tab Selection -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-0 overflow-hidden bg-white" style="border-radius: 12px;">
            <ul class="nav nav-tabs nav-tabs-modern px-3 pt-3 border-bottom-0" id="approvalTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active px-4 py-2.5 fw-bold text-dark rounded-0 border-0" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending-pane" type="button" role="tab" aria-selected="true" style="border-bottom: 3px solid var(--primary) !important;">
                        Pending Review ({{ $pendingExpenses->count() }})
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link px-4 py-2.5 fw-bold text-secondary rounded-0 border-0" id="processed-tab" data-bs-toggle="tab" data-bs-target="#processed-pane" type="button" role="tab" aria-selected="false">
                        Processed History
                    </button>
                </li>
            </ul>

            <div class="tab-content p-4" id="approvalTabsContent">
                <!-- PENDING REVIEW PANE -->
                <div class="tab-pane fade show active" id="pending-pane" role="tabpanel" aria-labelledby="pending-tab">
                    <div class="table-responsive">
                        <table class="table table-modern align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-0">Expense Details</th>
                                    <th>Category</th>
                                    <th>Vendor</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th class="text-end pe-0" style="width: 15%;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingExpenses as $exp)
                                    <tr>
                                        <td class="ps-0">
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
                                        <td class="text-end pe-0">
                                            <button class="btn btn-warning btn-sm text-dark px-3 fw-bold shadow-sm" onclick="openApprovalModal({{ $exp->id }}, '{{ addslashes($exp->title) }}', {{ $exp->amount }})" title="Review Entry">
                                                <i class="bi bi-eye-fill me-1"></i>Review
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="bi bi-check2-all display-3 text-success opacity-50 mb-3 d-block"></i>
                                            <h5>All caught up!</h5>
                                            <p class="small text-secondary">No pending expenses are awaiting approval.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- PROCESSED HISTORY PANE -->
                <div class="tab-pane fade" id="processed-pane" role="tabpanel" aria-labelledby="processed-tab">
                    <div class="table-responsive">
                        <table class="table table-modern align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-0">Expense Details</th>
                                    <th>Category</th>
                                    <th>Amount</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Audit details</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($processedExpenses as $exp)
                                    <tr>
                                        <td class="ps-0">
                                            <div class="fw-bold text-dark">{{ $exp->title }}</div>
                                            @if($exp->attachment)
                                                <a href="{{ asset($exp->attachment) }}" target="_blank" class="small text-primary text-decoration-none mt-1 d-inline-block">
                                                    <i class="bi bi-paperclip me-1"></i>View Bill
                                                </a>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-dark border px-2.5 py-1 rounded-pill">{{ $exp->category->name ?? 'N/A' }}</span>
                                        </td>
                                        <td class="fw-bold text-dark">₹{{ number_format($exp->amount, 2) }}</td>
                                        <td class="small text-secondary">{{ $exp->expense_date->format('d M, Y') }}</td>
                                        <td>
                                            @if($exp->status === 'approved')
                                                <span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i>Approved</span>
                                            @else
                                                <span class="badge bg-danger"><i class="bi bi-x-circle-fill me-1"></i>Rejected</span>
                                            @endif
                                        </td>
                                        <td class="small">
                                            @php
                                                $latestApproval = $exp->approvals->last();
                                            @endphp
                                            @if($latestApproval)
                                                <div class="text-dark">Processed by: <strong>{{ $latestApproval->approver->name ?? 'System' }}</strong></div>
                                                <div class="text-secondary" style="font-size: 11px;">Date: {{ $latestApproval->action_date ? $latestApproval->action_date->format('d M Y H:i') : '-' }}</div>
                                                @if($latestApproval->remarks)
                                                    <div class="text-muted mt-1 italic">"{{ $latestApproval->remarks }}"</div>
                                                @endif
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="bi bi-journal-text display-3 opacity-30 mb-3 d-block"></i>
                                            <h5>No history records.</h5>
                                            <p class="small text-secondary">Historical logs of approved and rejected expenses will show up here.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modals')
<!-- Review Approval Modal -->
<div class="modal" id="approvalModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 10px;">
            <form id="approvalForm" action="" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold text-dark mb-0">Evaluate Expense Entry</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4 text-center">
                    <span class="text-muted small fw-bold d-block mb-1">EXPENSE TITLE</span>
                    <h6 class="fw-bold text-dark mb-3" id="modal_expense_title">N/A</h6>
                    
                    <span class="text-muted small fw-bold d-block mb-1">PAYOUT AMOUNT</span>
                    <h3 class="fw-bold text-success mb-4" id="modal_expense_amount">₹0.00</h3>

                    <div class="mb-3 text-start">
                        <label class="form-label text-muted small fw-bold">DECISION <span class="text-danger">*</span></label>
                        <select name="status" class="form-select form-control-modern" required>
                            <option value="approved">Approve and Authorize Payment</option>
                            <option value="rejected">Reject Log Entry</option>
                        </select>
                    </div>
                    <div class="mb-0 text-start">
                        <label class="form-label text-muted small fw-bold">REMARKS / AUDIT COMMENTS</label>
                        <textarea name="remarks" class="form-control form-control-modern" rows="3" placeholder="e.g. Validated bill. Payout authorized."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold" id="approvalSubmitBtn">Submit Decision</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    function openApprovalModal(id, title, amount) {
        $('#modal_expense_title').text(title);
        $('#modal_expense_amount').text('₹' + amount.toFixed(2));
        $('#approvalForm').attr('action', `/school/expense/approvals/process/${id}`);
        $('#approvalModal').modal('show');
    }

    // Toggle border highlight on active tab switch
    document.querySelectorAll('#approvalTabs button').forEach(function(btn) {
        btn.addEventListener('click', function() {
            document.querySelectorAll('#approvalTabs button').forEach(b => {
                b.style.borderBottom = '';
                b.classList.remove('text-dark');
                b.classList.add('text-secondary');
            });
            this.style.borderBottom = '3px solid var(--primary)';
            this.classList.remove('text-secondary');
            this.classList.add('text-dark');
        });
    });
</script>
@endsection
