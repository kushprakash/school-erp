@extends('layouts.school')

@section('title', 'Manual Stock In - Inventory Management')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-box-arrow-in-down text-success me-2"></i>Manual Stock In</h5>
                    <p class="text-secondary small mb-0">Manually add items to stock (e.g. donations, audit adjustments, returns). Supplier purchases should be logged in "Purchase Entry".</p>
                </div>
                <button type="button" class="btn btn-success text-white btn-sm px-4 py-2.5 fw-bold" onclick="openStockInModal()">
                    <i class="bi bi-plus me-1"></i>Add Stock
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

    <!-- Stock In Logs -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-0 overflow-hidden bg-white" style="border-radius: 12px;">
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Date</th>
                            <th>Item Name</th>
                            <th>Quantity Added</th>
                            <th>Reason / Reference</th>
                            <th>Description</th>
                            <th class="text-end pe-4" style="width: 15%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stocks as $stock)
                            <tr id="stock_row_{{ $stock->id }}">
                                <td class="ps-4 text-dark small fw-semibold">
                                    {{ $stock->date->format('d M Y') }}
                                </td>
                                <td class="fw-semibold text-dark">{{ $stock->item->name }}</td>
                                <td>
                                    <span class="badge bg-success-light text-success px-2.5 py-1.5 fw-bold"><i class="bi bi-arrow-up-short"></i>+{{ $stock->quantity }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1 fw-bold">{{ $stock->reference ?: 'Manual Entry' }}</span>
                                </td>
                                <td class="text-secondary small">{{ $stock->description ?: '-' }}</td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-outline-danger btn-sm border-0" onclick="deleteStockIn({{ $stock->id }})" title="Delete / Revert Log">
                                        <i class="bi bi-trash-fill"></i> Revert
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-box-arrow-in-down display-3 opacity-30 mb-3 d-block"></i>
                                    <h5>No manual stock-in records logged yet.</h5>
                                    <p class="small text-secondary">Click the "Add Stock" button to log manual stock additions.</p>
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
<!-- Stock In Modal -->
<div class="modal" id="stockInModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 10px;">
            <form id="stockInForm" method="POST" action="{{ route('school.inventory.stock_in.store') }}">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold text-dark mb-0">Manual Stock In</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">SELECT ITEM <span class="text-danger">*</span></label>
                        <select name="item_id" class="form-select form-select-modern" required>
                            <option value="">Choose Item</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}">{{ $item->name }} (Current Stock: {{ $item->quantity }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">QUANTITY TO ADD <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" class="form-control form-control-modern" required min="1" placeholder="e.g. 10">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">DATE <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control form-control-modern" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">REASON / REFERENCE</label>
                            <input type="text" name="reference" class="form-control form-control-modern" placeholder="e.g. Donation, Correcting audit discrepancy">
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label text-muted small fw-bold">DESCRIPTION / DETAILS</label>
                        <textarea name="description" class="form-control form-control-modern" rows="2" placeholder="Write any specific notes here..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success text-white px-4 fw-bold">Add Stock</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    function openStockInModal() {
        $('#stockInForm')[0].reset();
        $('#stockInModal').modal('show');
    }

    function deleteStockIn(id) {
        if (!confirm('Are you sure you want to revert this stock-in log? The item quantity will be decremented.')) return;
        
        $.ajax({
            url: `/school/inventory/stock-in/delete/${id}`,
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
