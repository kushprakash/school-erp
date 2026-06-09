@extends('layouts.school')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Configuration & Payment Collection Column -->
    <div class="col-lg-4">
        <!-- Define Fee Head Form -->
        <div class="card-modern mb-4">
            <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-folder-plus text-primary me-2"></i>Configure Fee head</h5>
            <form action="{{ route('school.fees.head.store') }}" method="POST">
                @csrf
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SELECT CAMPUS</label>
                    <select name="branch_id" class="form-select form-control-modern" required>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">FEE CATEGORY NAME</label>
                    <input type="text" name="name" class="form-control form-control-modern" placeholder="e.g. Admission Fee" required>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">AMOUNT</label>
                    <input type="number" step="0.01" name="amount" class="form-control form-control-modern" placeholder="e.g. 150.00" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2.5 mt-2"><i class="fa-solid fa-check me-2"></i>Add Structure</button>
            </form>
        </div>

        <!-- Collect Payment Form -->
        <div class="card-modern">
            <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-cash-register text-success me-2"></i>Collect Student Fee</h5>
            <form action="{{ route('school.fees.collect.store') }}" method="POST">
                @csrf
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SELECT STUDENT</label>
                    <select name="student_id" class="form-select form-control-modern" required>
                        @foreach($students as $s)
                            <option value="{{ $s->id }}">{{ $s->name }} (Roll: {{ $s->roll_no ?? '-' }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">PAYMENT AMOUNT</label>
                    <input type="number" step="0.01" name="amount" class="form-control form-control-modern" placeholder="e.g. 500.00" required>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">PAYMENT METHOD</label>
                    <select name="payment_mode" class="form-select form-control-modern" required>
                        <option value="cash">Cash</option>
                        <option value="online">Online Transfer</option>
                        <option value="card">Card / POS</option>
                        <option value="cheque">Bank Cheque</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-success w-100 py-2.5 mt-2 shadow-sm"><i class="fa-solid fa-file-invoice-dollar me-2"></i>Register Receipt</button>
            </form>
        </div>
    </div>

    <!-- Lists and Reports Column -->
    <div class="col-lg-8">
        <!-- Fee Structure Config List -->
        <div class="card-modern p-0 overflow-hidden mb-4">
            <div class="p-4 bg-white border-bottom border-light">
                <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-tags text-primary me-2"></i>Configured Fee Structures</h5>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Fee head Category</th>
                            <th>Campus</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($feeHeads as $fh)
                            <tr>
                                <td class="ps-4 fw-bold text-dark">{{ $fh->name }}</td>
                                <td>{{ $fh->branch->name ?? '-' }}</td>
                                <td><strong class="text-primary">${{ number_format($fh->amount, 2) }}</strong></td>
                                <td><span class="badge badge-modern bg-success-subtle text-success">Active</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">No structures defined yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Fee Payments Transactions List -->
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-4 bg-white border-bottom border-light">
                <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-list-check text-primary me-2"></i>Payments Log & Receipts</h5>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Receipt Details</th>
                            <th>Student details</th>
                            <th>Method</th>
                            <th>Amount Paid</th>
                            <th>Collected At</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($feeCollections as $col)
                            <tr>
                                <td class="ps-4"><code class="fw-bold text-primary">{{ $col->receipt_no }}</code></td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $col->student->name ?? '-' }}</div>
                                    <small class="text-muted">Branch: {{ $col->branch->name ?? '-' }}</small>
                                </td>
                                <td><span class="badge bg-light text-secondary border px-2.5 py-1 rounded-pill">{{ strtoupper($col->payment_mode) }}</span></td>
                                <td><strong class="text-success">${{ number_format($col->amount, 2) }}</strong></td>
                                <td class="small text-muted">{{ $col->created_at->format('d M, Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">No receipts recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
