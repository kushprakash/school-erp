@extends('layouts.school')

@section('title', 'Book Master - Library Management')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-book-half text-primary me-2"></i>Book Master</h5>
                    <p class="text-secondary small mb-0">Create and manage your school library catalog, ISBN records, subjects, and copy levels.</p>
                </div>
                <button type="button" class="btn btn-primary btn-sm px-4 py-2.5 fw-bold" onclick="openBookModal()">
                    <i class="bi bi-plus me-1"></i>Add Book
                </button>
            </div>
        </div>
    </div>

    <!-- Book List -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-0 overflow-hidden bg-white" style="border-radius: 12px;">
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Title</th>
                            <th>Author</th>
                            <th>Publisher</th>
                            <th>ISBN</th>
                            <th>Subject</th>
                            <th>Rack No</th>
                            <th>Total / Available Copies</th>
                            <th>Price</th>
                            <th class="text-end pe-4" style="width: 15%;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($books as $book)
                            <tr id="book_row_{{ $book->id }}">
                                <td class="ps-4 fw-semibold text-dark">{{ $book->title }}</td>
                                <td>{{ $book->author }}</td>
                                <td class="text-secondary small">{{ $book->publisher ?: '-' }}</td>
                                <td><span class="badge bg-light text-dark border px-2.5 py-1.5 fw-bold">{{ $book->isbn ?: 'N/A' }}</span></td>
                                <td><span class="badge bg-primary-light text-primary px-2.5 py-1.5 fw-bold">{{ $book->subject ?: '-' }}</span></td>
                                <td><span class="badge bg-secondary-light text-secondary px-2.5 py-1.5 fw-bold">{{ $book->rack_no ?: '-' }}</span></td>
                                <td class="fw-semibold">
                                    {{ $book->quantity }} / 
                                    @if($book->available_quantity <= 0)
                                        <span class="text-danger fw-bold">0 (Out)</span>
                                    @elseif($book->available_quantity <= 2)
                                        <span class="text-warning fw-bold">{{ $book->available_quantity }} (Low)</span>
                                    @else
                                        <span class="text-success fw-bold">{{ $book->available_quantity }}</span>
                                    @endif
                                </td>
                                <td>{{ $book->price ? '₹' . number_format($book->price, 2) : '-' }}</td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-outline-warning btn-sm border-0 me-1" onclick="openBookModal({{ $book->id }}, '{{ addslashes($book->title) }}', '{{ addslashes($book->author) }}', '{{ addslashes($book->publisher) }}', '{{ addslashes($book->isbn) }}', '{{ addslashes($book->subject) }}', '{{ addslashes($book->rack_no) }}', '{{ $book->quantity }}', '{{ $book->price }}')" title="Edit Book">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm border-0" onclick="deleteBook({{ $book->id }})" title="Delete Book">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-muted">
                                    <i class="bi bi-book display-3 opacity-30 mb-3 d-block"></i>
                                    <h5>No books registered in the catalog yet.</h5>
                                    <p class="small text-secondary">Click the "Add Book" button to configure your library books.</p>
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
<!-- Book Modal -->
<div class="modal" id="bookModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 10px;">
            <form id="bookForm" onsubmit="submitBookForm(event)">
                @csrf
                <input type="hidden" id="book_id" name="id">
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold text-dark mb-0" id="bookModalTitle">Add Book</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">BOOK TITLE <span class="text-danger">*</span></label>
                        <input type="text" id="book_title" name="title" class="form-control form-control-modern" required placeholder="e.g. Brief History of Time">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">AUTHOR <span class="text-danger">*</span></label>
                            <input type="text" id="book_author" name="author" class="form-control form-control-modern" required placeholder="e.g. Stephen Hawking">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">PUBLISHER</label>
                            <input type="text" id="book_publisher" name="publisher" class="form-control form-control-modern" placeholder="e.g. Bantam Books">
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">ISBN</label>
                            <input type="text" id="book_isbn" name="isbn" class="form-control form-control-modern" placeholder="e.g. 978-0553380163">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">SUBJECT / CATEGORY</label>
                            <input type="text" id="book_subject" name="subject" class="form-control form-control-modern" placeholder="e.g. Science / Physics">
                        </div>
                    </div>
                    <div class="row g-3 mb-0">
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold">RACK NO</label>
                            <input type="text" id="book_rack_no" name="rack_no" class="form-control form-control-modern" placeholder="e.g. A-4">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold">TOTAL COPIES <span class="text-danger">*</span></label>
                            <input type="number" id="book_quantity" name="quantity" class="form-control form-control-modern" required min="1" placeholder="e.g. 5">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold">PRICE (₹)</label>
                            <input type="number" step="0.01" id="book_price" name="price" class="form-control form-control-modern" min="0" placeholder="e.g. 299.00">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold" id="bookSubmitBtn">Save Book</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    function openBookModal(id = null, title = '', author = '', publisher = '', isbn = '', subject = '', rack_no = '', quantity = '', price = '') {
        $('#book_id').val(id);
        $('#book_title').val(title);
        $('#book_author').val(author);
        $('#book_publisher').val(publisher);
        $('#book_isbn').val(isbn);
        $('#book_subject').val(subject);
        $('#book_rack_no').val(rack_no);
        $('#book_quantity').val(quantity);
        $('#book_price').val(price);
        
        if (id) {
            $('#bookModalTitle').text('Edit Book Details');
        } else {
            $('#bookModalTitle').text('Add Book to Catalog');
        }
        $('#bookModal').modal('show');
    }

    function submitBookForm(e) {
        e.preventDefault();
        const id = $('#book_id').val();
        const url = id ? `/school/library/books/update/${id}` : '/school/library/books';
        
        $('#bookSubmitBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');
        
        $.ajax({
            url: url,
            type: 'POST',
            data: $('#bookForm').serialize(),
            success: function(res) {
                if (res.success) {
                    location.reload();
                } else {
                    alert(res.message);
                    $('#bookSubmitBtn').prop('disabled', false).text('Save Book');
                }
            },
            error: function(err) {
                alert('Request failed. Please try again.');
                $('#bookSubmitBtn').prop('disabled', false).text('Save Book');
            }
        });
    }

    function deleteBook(id) {
        if (!confirm('Are you sure you want to delete this book? Books currently issued cannot be deleted.')) return;
        
        $.ajax({
            url: `/school/library/books/delete/${id}`,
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
