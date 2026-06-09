@extends('layouts.school')
@section('title', 'Setup Castes')
@section('content')
<div class="row">
    <!-- List -->
    <div class="col-md-8">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="mb-0">Caste List</h5>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Religion</th>
                            <th>Caste Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($castes as $index => $caste)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $caste->religion->name ?? '-' }}</td>
                            <td>{{ $caste->name }}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $caste->id }}"><i class="bi bi-pencil"></i></button>
                                <form action="{{ route('school.front_office.setup.castes.delete', $caste->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this Caste?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editModal{{ $caste->id }}">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('school.front_office.setup.castes.update', $caste->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Caste</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label>Religion <span class="text-danger">*</span></label>
                                                <select name="religion_id" class="form-select form-control-modern" required>
                                                    @foreach($religions as $rel)
                                                    <option value="{{ $rel->id }}" {{ $caste->religion_id == $rel->id ? 'selected' : '' }}>{{ $rel->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label>Caste Name <span class="text-danger">*</span></label>
                                                <input type="text" name="name" class="form-control form-control-modern" value="{{ $caste->name }}" required>
                                            </div>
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
                <h5 class="mb-0">Add Caste</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('school.front_office.setup.castes.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Religion <span class="text-danger">*</span></label>
                        <select name="religion_id" class="form-select form-control-modern" required>
                            <option value="">Select Religion</option>
                            @foreach($religions as $rel)
                            <option value="{{ $rel->id }}">{{ $rel->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Caste Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control form-control-modern" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Save</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
