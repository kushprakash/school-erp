@extends('layouts.school')

@section('title', 'Purchase Entry - Inventory Management')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-cart-check-fill text-primary me-2"></i>Purchase Entry</h5>
                    <p class="text-secondary small mb-0">Record incoming stock purchases from suppliers. This will automatically update available stock levels.</p>
                </div>
                <button type="button" class="btn btn-primary btn-sm px-4 py-2.5 fw-bold" onclick="openPurchaseModal()">
                    <i class="bi bi-plus me-1"></i>Record Purchase
                </button>
            </div>
        </div>
    </div>

    <!-- Alert message -->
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

    <!-- Purchases List -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-0 overflow-hidden bg-white" style="border-radius: 12px;">
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Date</th>
                            <th>Item Name</th>
                            <th>Supplier / Vendor</th>
                            <th>Qty</th>
                            <th>Unit Price</th>
                            <th>Total Amount</th>
                            <th>Bill / Ref No</th>
                            <th class="text-end pe-4" style="width: 15%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($purchases as $p)
                            <tr id="purchase_row_{{ $p->id }}">
                                <td class="ps-4 text-dark small fw-semibold">
                                    {{ $p->purchase_date->format('d M Y') }}
                                </td>
                                <td class="fw-semibold text-dark">{{ $p->item->name }}</td>
                                <td>{{ $p->vendor ? $p->vendor->name : 'N/A' }}</td>
                                <td><span class="badge bg-light text-dark border px-2.5 py-1.5 fw-bold">{{ $p->quantity }}</span></td>
                                <td>₹{{ number_format($p->unit_price, 2) }}</td>
                                <td class="fw-bold text-primary">₹{{ number_format($p->total_amount, 2) }}</td>
                                <td>
                                    <span class="badge bg-secondary-light text-secondary px-2 py-1 fw-semibold">{{ $p->reference_no ?: '-' }}</span>
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-outline-warning btn-sm border-0 me-1" onclick="openPurchaseModal({{ $p->id }}, '{{ $p->item_id }}', '{{ $p->vendor_id }}', '{{ $p->quantity }}', '{{ $p->unit_price }}', '{{ $p->purchase_date->format('Y-m-d') }}', '{{ addslashes($p->reference_no) }}', '{{ addslashes($p->note) }}')" title="Edit Purchase">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm border-0" onclick="deletePurchase({{ $p->id }})" title="Delete Purchase">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">
                                    <i class="bi bi-cartdisplay display-3 opacity-30 mb-3 d-block"></i>
                                    <h5>No purchases logged yet.</h5>
                                    <p class="small text-secondary">Click the "Record Purchase" button to add purchase transactions.</p>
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
<!-- Purchase Modal -->
<div class="modal" id="purchaseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 10px;">
            <form id="purchaseForm" method="POST" action="{{ route('school.inventory.purchases.store') }}">
                @csrf
                <input type="hidden" id="purchase_id" name="id">
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold text-dark mb-0" id="purchaseModalTitle">Record Purchase</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">SELECT ITEM <span class="text-danger">*</span></label>
                        <select id="purchase_item_id" name="item_id" class="form-select form-select-modern" required>
                            <option value="">Choose Item</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}">{{ $item->name }} (Available: {{ $item->quantity }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">SUPPLIER / VENDOR</label>
                        <select id="purchase_vendor_id" name="vendor_id" class="form-select form-select-modern">
                            <option value="">Select Vendor (Optional)</option>
                            @foreach($vendors as $vendor)
                                <option value="{{ $vendor->id }}">{{ $vendor->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">QUANTITY <span class="text-danger">*</span></label>
                            <input type="number" id="purchase_quantity" name="quantity" class="form-control form-control-modern" required min="1" placeholder="e.g. 50">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">UNIT PRICE (INR) <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" id="purchase_unit_price" name="unit_price" class="form-control form-control-modern" required min="0" placeholder="e.g. 150.00">
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">PURCHASE DATE <span class="text-danger">*</span></label>
                            <input type="date" id="purchase_date" name="purchase_date" class="form-control form-control-modern" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">BILL / REFERENCE NO</label>
                            <input type="text" id="purchase_reference_no" name="reference_no" class="form-control form-control-modern" placeholder="e.g. BILL-789">
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label text-muted small fw-bold">REMARKS / NOTE</label>
                        <textarea id="purchase_note" name="note" class="form-control form-control-modern" rows="2" placeholder="Describe the purchase details..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold" id="purchaseSubmitBtn">Save Purchase</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    function openPurchaseModal(id = null, item_id = '', vendor_id = '', quantity = '', unit_price = '', purchase_date = '{{ date("Y-m-d") }}', reference_no = '', note = '') {
        $('#purchase_id').val(id);
        $('#purchase_item_id').val(item_id);
        $('#purchase_vendor_id').val(vendor_id);
        $('#purchase_quantity').val(quantity);
        $('#purchase_unit_price').val(unit_price);
        $('#purchase_date').val(purchase_date);
        $('#purchase_reference_no').val(reference_no);
        $('#purchase_note').val(note);
        
        if (id) {
            $('#purchaseModalTitle').text('Edit Purchase Entry');
            $('#purchaseForm').attr('action', `/school/inventory/purchases/update/${id}`);
        } else {
            $('#purchaseModalTitle').text('Record Purchase');
            $('#purchaseForm').attr('action', '{{ route("school.inventory.purchases.store") }}');
        }
        $('#purchaseModal').modal('show');
    }

    function deletePurchase(id) {
        if (!confirm('Are you sure you want to delete this purchase entry? Available quantity will be decremented, and the stock-in log will be removed.')) return;
        
        $.ajax({
            url: `/school/inventory/purchases/delete/${id}`,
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
