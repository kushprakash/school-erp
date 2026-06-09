@extends('layouts.school')

@section('title', 'Payroll Management - Human Resource')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <h5 class="fw-bold text-dark mb-1"><i class="bi bi-wallet2 text-primary me-2"></i>Employee Payroll Management</h5>
            <p class="text-secondary small mb-0">Generate monthly payslips, manage allowances/deductions, and process staff salaries.</p>
        </div>
    </div>

    <!-- Alert Messages -->
    <div class="col-12">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-3 mb-0">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-0">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            </div>
        @endif
    </div>

    <!-- Payroll Generation & Month Selection -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4 bg-white" style="border-radius: 12px;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <form action="/school/hr/payroll" method="GET" class="d-flex gap-2 align-items-center">
                    <select name="month" class="form-select form-control-modern" style="width: 150px;">
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>
                        @endfor
                    </select>
                    <select name="year" class="form-select form-control-modern" style="width: 120px;">
                        @for($y = date('Y') - 3; $y <= date('Y') + 3; $y++)
                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                    <button type="submit" class="btn btn-primary px-4 fw-bold"><i class="bi bi-search me-1"></i>Load</button>
                </form>

                @if($payrolls->isEmpty())
                    <form action="/school/hr/payroll/generate" method="POST">
                        @csrf
                        <input type="hidden" name="month" value="{{ $month }}">
                        <input type="hidden" name="year" value="{{ $year }}">
                        <button type="submit" class="btn btn-success text-white px-4 py-2.5 fw-bold">
                            <i class="bi bi-calculator me-1"></i>Generate Payroll for {{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}
                        </button>
                    </form>
                @else
                    <span class="badge bg-success px-3 py-2 fs-6">Generated</span>
                @endif
            </div>
        </div>
    </div>

    <!-- Salary Sheet Table -->
    @if($payrolls->isNotEmpty())
        <div class="col-12">
            <div class="card-modern shadow-sm border-0 p-0 overflow-hidden bg-white" style="border-radius: 12px;">
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Employee</th>
                                <th>Basic Salary</th>
                                <th>Allowances</th>
                                <th>Deductions</th>
                                <th>Net Salary</th>
                                <th>Status</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payrolls as $pay)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark">{{ $pay->employee->name }}</div>
                                        <div class="text-secondary small">{{ $pay->employee->employee_code }} | {{ $pay->employee->designation->name ?? '' }}</div>
                                    </td>
                                    <td class="text-dark fw-semibold">${{ number_format($pay->basic_salary, 2) }}</td>
                                    <td class="text-success">+${{ number_format($pay->allowances, 2) }}</td>
                                    <td class="text-danger">-${{ number_format($pay->deductions, 2) }}</td>
                                    <td class="text-dark fw-bold">${{ number_format($pay->net_salary, 2) }}</td>
                                    <td>
                                        @if($pay->status === 'paid')
                                            <span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i>Paid</span>
                                        @else
                                            <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i>Unpaid</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        <a href="/school/hr/payroll/payslip/{{ $pay->id }}" target="_blank" class="btn btn-outline-secondary btn-sm border-0 me-1" title="Print Payslip">
                                            <i class="bi bi-printer-fill"></i>
                                        </a>
                                        @if($pay->status === 'unpaid')
                                            <button class="btn btn-outline-warning btn-sm border-0 me-1" onclick="openDetailsModal({{ $pay->id }}, {{ $pay->allowances }}, {{ $pay->deductions }}, '{{ addslashes($pay->remarks) }}')" title="Edit Details">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <button class="btn btn-success text-white btn-sm px-3 fw-bold" onclick="openPayModal({{ $pay->id }}, {{ $pay->net_salary }})">
                                                Pay
                                            </button>
                                        @else
                                            <span class="text-muted small">Paid on {{ $pay->payment_date ? $pay->payment_date->format('d M Y') : 'N/A' }}</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="col-12 text-center py-5 text-muted">
            <i class="bi bi-wallet2 display-3 opacity-30 mb-3 d-block"></i>
            <h5>No payroll generated for this period.</h5>
            <p class="small text-secondary">Click the "Generate Payroll" button to initialize salary logs for {{ date('F Y', mktime(0, 0, 0, $month, 1, $year)) }}.</p>
        </div>
    @endif
</div>

<!-- Details Modal -->
<div class="modal fade" id="detailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 10px;">
            <form id="detailsForm" onsubmit="submitDetailsForm(event)">
                @csrf
                <input type="hidden" id="details_pay_id">
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold text-dark mb-0">Salary Adjustments</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">ALLOWANCES ($)</label>
                        <input type="number" step="0.01" min="0" id="details_allowances" name="allowances" class="form-control form-control-modern" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">DEDUCTIONS ($)</label>
                        <input type="number" step="0.01" min="0" id="details_deductions" name="deductions" class="form-control form-control-modern" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label text-muted small fw-bold">REMARKS</label>
                        <textarea id="details_remarks" name="remarks" class="form-control form-control-modern" rows="2" placeholder="e.g. Overtime allowance + PF deduction"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold" id="detailsSubmitBtn">Save Details</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Pay Modal -->
<div class="modal fade" id="payModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 10px;">
            <form id="payForm" onsubmit="submitPayForm(event)">
                @csrf
                <input type="hidden" id="pay_id">
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold text-dark mb-0">Record Payout</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="mb-3 text-center">
                        <span class="text-muted small fw-bold d-block mb-1">TOTAL NET PAYOUT</span>
                        <h3 class="fw-bold text-success" id="pay_amount_title">$0.00</h3>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">PAYMENT DATE</label>
                        <input type="date" name="payment_date" class="form-control form-control-modern" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">PAYMENT METHOD</label>
                        <select name="payment_method" class="form-select form-control-modern" required>
                            <option value="Bank Transfer">Bank Transfer</option>
                            <option value="Cash">Cash</option>
                            <option value="Cheque">Cheque</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label text-muted small fw-bold">REMARKS</label>
                        <textarea name="remarks" class="form-control form-control-modern" rows="2" placeholder="e.g. Paid via electronic transfer"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success text-white px-4 fw-bold" id="paySubmitBtn">Confirm Payment</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    function openDetailsModal(id, allowances, deductions, remarks) {
        $('#details_pay_id').val(id);
        $('#details_allowances').val(allowances);
        $('#details_deductions').val(deductions);
        $('#details_remarks').val(remarks);
        $('#detailsModal').modal('show');
    }

    function submitDetailsForm(e) {
        e.preventDefault();
        const id = $('#details_pay_id').val();
        
        $('#detailsSubmitBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');
        
        $.ajax({
            url: `/school/hr/payroll/update-details/${id}`,
            type: 'POST',
            data: $('#detailsForm').serialize(),
            success: function(res) {
                if (res.success) {
                    location.reload();
                } else {
                    alert(res.message);
                    $('#detailsSubmitBtn').prop('disabled', false).text('Save Details');
                }
            }
        });
    }

    function openPayModal(id, amount) {
        $('#pay_id').val(id);
        $('#pay_amount_title').text('$' + amount.toFixed(2));
        $('#payModal').modal('show');
    }

    function submitPayForm(e) {
        e.preventDefault();
        const id = $('#pay_id').val();
        
        $('#paySubmitBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Processing...');
        
        $.ajax({
            url: `/school/hr/payroll/pay/${id}`,
            type: 'POST',
            data: $('#payForm').serialize(),
            success: function(res) {
                if (res.success) {
                    location.reload();
                } else {
                    alert(res.message);
                    $('#paySubmitBtn').prop('disabled', false).text('Confirm Payment');
                }
            }
        });
    }
</script>
@endsection
