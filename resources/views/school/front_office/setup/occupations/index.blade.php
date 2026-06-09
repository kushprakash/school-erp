@extends('layouts.school')
@section('title', 'Setup Occupations')
@section('content')
<div class="row">
    <!-- List -->
    <div class="col-md-8">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="mb-0">Occupation List</h5>
            </div>
            <div class="card-body">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Occupation Name</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($occupations as $index => $occ)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $occ->name }}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $occ->id }}"><i class="bi bi-pencil"></i></button>
                                <form action="{{ route('school.front_office.setup.occupations.delete', $occ->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this Occupation?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editModal{{ $occ->id }}">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="{{ route('school.front_office.setup.occupations.update', $occ->id) }}" method="POST">
                                        @csrf
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Occupation</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <label>Occupation Name <span class="text-danger">*</span></label>
                                            <input type="text" name="name" class="form-control form-control-modern" value="{{ $occ->name }}" required>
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
                <h5 class="mb-0">Add Occupation</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('school.front_office.setup.occupations.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Occupation Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control form-control-modern" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Save</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
