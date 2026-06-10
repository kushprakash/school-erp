@extends('layouts.school')

@section('title', 'Stock Out / Issue - Inventory Management')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-box-arrow-up text-danger me-2"></i>Stock Out / Issue</h5>
                    <p class="text-secondary small mb-0">Record items distributed or issued (e.g. issues to classes, departments, write-offs, or damaged goods).</p>
                </div>
                <button type="button" class="btn btn-danger text-white btn-sm px-4 py-2.5 fw-bold" onclick="openStockOutModal()">
                    <i class="bi bi-plus me-1"></i>Issue Stock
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

    <!-- Stock Out Logs -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-0 overflow-hidden bg-white" style="border-radius: 12px;">
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Date</th>
                            <th>Item Name</th>
                            <th>Quantity Issued</th>
                            <th>Purpose / Reference</th>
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
                                    <span class="badge bg-danger-light text-danger px-2.5 py-1.5 fw-bold"><i class="bi bi-arrow-down-short"></i>-{{ $stock->quantity }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1 fw-bold">{{ $stock->reference ?: 'Manual Issue' }}</span>
                                </td>
                                <td class="text-secondary small">{{ $stock->description ?: '-' }}</td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-outline-danger btn-sm border-0" onclick="deleteStockOut({{ $stock->id }})" title="Delete / Revert Log">
                                        <i class="bi bi-trash-fill"></i> Revert
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-box-arrow-up display-3 opacity-30 mb-3 d-block"></i>
                                    <h5>No stock issues logged yet.</h5>
                                    <p class="small text-secondary">Click the "Issue Stock" button to record distributions.</p>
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
<!-- Stock Out Modal -->
<div class="modal" id="stockOutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 10px;">
            <form id="stockOutForm" method="POST" action="{{ route('school.inventory.stock_out.store') }}">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold text-dark mb-0">Issue Stock / Stock Out</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">SELECT ITEM <span class="text-danger">*</span></label>
                        <select name="item_id" class="form-select form-select-modern" required>
                            <option value="">Choose Item</option>
                            @foreach($items as $item)
                                <option value="{{ $item->id }}">{{ $item->name }} (Available: {{ $item->quantity }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">QUANTITY TO ISSUE <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" class="form-control form-control-modern" required min="1" placeholder="e.g. 5">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">DATE <span class="text-danger">*</span></label>
                            <input type="date" name="date" class="form-control form-control-modern" required value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">PURPOSE / REFERENCE</label>
                            <input type="text" name="reference" class="form-control form-control-modern" placeholder="e.g. Class 10 Books, Damaged/Disposed">
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label text-muted small fw-bold">DESCRIPTION / DETAILS</label>
                        <textarea name="description" class="form-control form-control-modern" rows="2" placeholder="Write any specific notes here..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger text-white px-4 fw-bold">Issue Stock</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    function openStockOutModal() {
        $('#stockOutForm')[0].reset();
        $('#stockOutModal').modal('show');
    }

    function deleteStockOut(id) {
        if (!confirm('Are you sure you want to revert this stock issue? The item quantity will be incremented back.')) return;
        
        $.ajax({
            url: `/school/inventory/stock-out/delete/${id}`,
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
