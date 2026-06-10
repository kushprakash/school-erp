@extends('layouts.school')

@section('title', 'Item Categories - Inventory Management')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-tags-fill text-primary me-2"></i>Item Categories</h5>
                    <p class="text-secondary small mb-0">Create and manage categories to classify your inventory items (e.g. Books, Furniture, Lab Equipment).</p>
                </div>
                <button type="button" class="btn btn-primary btn-sm px-4 py-2.5 fw-bold" onclick="openCategoryModal()">
                    <i class="bi bi-plus me-1"></i>Add Category
                </button>
            </div>
        </div>
    </div>

    <!-- Category List -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-0 overflow-hidden bg-white" style="border-radius: 12px;">
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 25%;">Category Name</th>
                            <th>Description</th>
                            <th class="text-end pe-4" style="width: 15%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $cat)
                            <tr id="category_row_{{ $cat->id }}">
                                <td class="ps-4 fw-semibold text-dark">{{ $cat->name }}</td>
                                <td class="text-secondary small">{{ $cat->description ?: '-' }}</td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-outline-warning btn-sm border-0 me-1" onclick="openCategoryModal({{ $cat->id }}, '{{ addslashes($cat->name) }}', '{{ addslashes($cat->description) }}')" title="Edit Category">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm border-0" onclick="deleteCategory({{ $cat->id }})" title="Delete Category">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-5 text-muted">
                                    <i class="bi bi-tags display-3 opacity-30 mb-3 d-block"></i>
                                    <h5>No item categories configured yet.</h5>
                                    <p class="small text-secondary">Click the "Add Category" button to define your first item category.</p>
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
<!-- Category Modal -->
<div class="modal" id="categoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 10px;">
            <form id="categoryForm" onsubmit="submitCategoryForm(event)">
                @csrf
                <input type="hidden" id="category_id" name="id">
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold text-dark mb-0" id="categoryModalTitle">Add Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">CATEGORY NAME <span class="text-danger">*</span></label>
                        <input type="text" id="category_name" name="name" class="form-control form-control-modern" required placeholder="e.g. Science Lab Equipment">
                    </div>
                    <div class="mb-0">
                        <label class="form-label text-muted small fw-bold">DESCRIPTION</label>
                        <textarea id="category_description" name="description" class="form-control form-control-modern" rows="3" placeholder="e.g. Test tubes, microscopes, chemicals, etc."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold" id="categorySubmitBtn">Save Category</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    function openCategoryModal(id = null, name = '', description = '') {
        $('#category_id').val(id);
        $('#category_name').val(name);
        $('#category_description').val(description);
        
        if (id) {
            $('#categoryModalTitle').text('Edit Category');
        } else {
            $('#categoryModalTitle').text('Add Category');
        }
        $('#categoryModal').modal('show');
    }

    function submitCategoryForm(e) {
        e.preventDefault();
        const id = $('#category_id').val();
        const url = id ? `/school/inventory/categories/update/${id}` : '/school/inventory/categories';
        
        $('#categorySubmitBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');
        
        $.ajax({
            url: url,
            type: 'POST',
            data: $('#categoryForm').serialize(),
            success: function(res) {
                if (res.success) {
                    location.reload();
                } else {
                    alert(res.message);
                    $('#categorySubmitBtn').prop('disabled', false).text('Save Category');
                }
            },
            error: function(err) {
                alert('Request failed. Please try again.');
                $('#categorySubmitBtn').prop('disabled', false).text('Save Category');
            }
        });
    }

    function deleteCategory(id) {
        if (!confirm('Are you sure you want to delete this category? Items under this category might prevent deletion.')) return;
        
        $.ajax({
            url: `/school/inventory/categories/delete/${id}`,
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
