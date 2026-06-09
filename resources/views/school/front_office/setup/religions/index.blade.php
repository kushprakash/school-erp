@extends('layouts.school')
@section('title', 'Setup Religions')
@section('content')
<div class="row">
    <!-- List -->
    <div class="col-md-8">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="mb-0">Religion List</h5>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Religion Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($religions as $index => $rel)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $rel->name }}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $rel->id }}"><i class="bi bi-pencil"></i></button>
                                <form action="{{ route('school.front_office.setup.religions.delete', $rel->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this Religion?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editModal{{ $rel->id }}">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('school.front_office.setup.religions.update', $rel->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Religion</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <label>Religion Name <span class="text-danger">*</span></label>
                                            <input type="text" name="name" class="form-control form-control-modern" value="{{ $rel->name }}" required>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" class="btn btn-primary">Save Changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Add New -->
    <div class="col-md-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="mb-0">Add Religion</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('school.front_office.setup.religions.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Religion Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control form-control-modern" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Save</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
