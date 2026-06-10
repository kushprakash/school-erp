@extends('layouts.school')

@section('title', 'Item Master - Inventory Management')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-box-seam-fill text-primary me-2"></i>Item Master</h5>
                    <p class="text-secondary small mb-0">Define inventory items, catalog codes, categories, and track available stock quantities.</p>
                </div>
                <button type="button" class="btn btn-primary btn-sm px-4 py-2.5 fw-bold" onclick="openItemModal()">
                    <i class="bi bi-plus me-1"></i>Add Item
                </button>
            </div>
        </div>
    </div>

    <!-- Items List -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-0 overflow-hidden bg-white" style="border-radius: 12px;">
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Item Name</th>
                            <th>Item Code</th>
                            <th>Category</th>
                            <th>Available Stock</th>
                            <th>Description</th>
                            <th class="text-end pe-4" style="width: 15%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                            <tr id="item_row_{{ $item->id }}">
                                <td class="ps-4">
                                    <div class="fw-semibold text-dark">{{ $item->name }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2.5 py-1.5 fw-bold">{{ $item->code ?: 'N/A' }}</span>
                                </td>
                                <td>
                                    <span class="badge bg-primary-light text-primary px-2.5 py-1.5 fw-bold">{{ $item->category->name }}</span>
                                </td>
                                <td>
                                    @if($item->quantity <= 0)
                                        <span class="badge bg-danger text-white px-2.5 py-1.5 fw-bold">Out of stock (0)</span>
                                    @elseif($item->quantity <= 5)
                                        <span class="badge bg-warning text-dark px-2.5 py-1.5 fw-bold">Low stock ({{ $item->quantity }})</span>
                                    @else
                                        <span class="badge bg-success text-white px-2.5 py-1.5 fw-bold">{{ $item->quantity }}</span>
                                    @endif
                                </td>
                                <td class="text-secondary small">{{ Str::limit($item->description ?: '-', 50) }}</td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-outline-warning btn-sm border-0 me-1" onclick="openItemModal({{ $item->id }}, '{{ addslashes($item->name) }}', '{{ $item->item_category_id }}', '{{ addslashes($item->code) }}', '{{ addslashes($item->description) }}')" title="Edit Item">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm border-0" onclick="deleteItem({{ $item->id }})" title="Delete Item">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi bi-box display-3 opacity-30 mb-3 d-block"></i>
                                    <h5>No inventory items registered yet.</h5>
                                    <p class="small text-secondary">Click the "Add Item" button to populate the catalog.</p>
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
<!-- Item Modal -->
<div class="modal" id="itemModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 10px;">
            <form id="itemForm" onsubmit="submitItemForm(event)">
                @csrf
                <input type="hidden" id="item_id" name="id">
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold text-dark mb-0" id="itemModalTitle">Add Item</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">ITEM NAME <span class="text-danger">*</span></label>
                        <input type="text" id="item_name" name="name" class="form-control form-control-modern" required placeholder="e.g. Science Textbook Grade 9">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">ITEM CATEGORY <span class="text-danger">*</span></label>
                        <select id="item_category_id" name="item_category_id" class="form-select form-select-modern" required>
                            <option value="">Select Category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">ITEM CODE / BARCODE</label>
                        <input type="text" id="item_code" name="code" class="form-control form-control-modern" placeholder="e.g. BOOK-SCI-09">
                    </div>
                    <div class="mb-0">
                        <label class="form-label text-muted small fw-bold">DESCRIPTION</label>
                        <textarea id="item_description" name="description" class="form-control form-control-modern" rows="3" placeholder="Additional specifications or catalog remarks"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold" id="itemSubmitBtn">Save Item</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    function openItemModal(id = null, name = '', category_id = '', code = '', description = '') {
        $('#item_id').val(id);
        $('#item_name').val(name);
        $('#item_category_id').val(category_id);
        $('#item_code').val(code);
        $('#item_description').val(description);
        
        if (id) {
            $('#itemModalTitle').text('Edit Item');
        } else {
            $('#itemModalTitle').text('Add Item');
        }
        $('#itemModal').modal('show');
    }

    function submitItemForm(e) {
        e.preventDefault();
        const id = $('#item_id').val();
        const url = id ? `/school/inventory/items/update/${id}` : '/school/inventory/items';
        
        $('#itemSubmitBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');
        
        $.ajax({
            url: url,
            type: 'POST',
            data: $('#itemForm').serialize(),
            success: function(res) {
                if (res.success) {
                    location.reload();
                } else {
                    alert(res.message);
                    $('#itemSubmitBtn').prop('disabled', false).text('Save Item');
                }
            },
            error: function(err) {
                alert('Request failed. Please try again.');
                $('#itemSubmitBtn').prop('disabled', false).text('Save Item');
            }
        });
    }

    function deleteItem(id) {
        if (!confirm('Are you sure you want to delete this item? Items with transactional logs/purchase logs cannot be deleted.')) return;
        
        $.ajax({
            url: `/school/inventory/items/delete/${id}`,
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
