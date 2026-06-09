@extends('layouts.school')
@section('title', 'Manage Documents')
@section('content')
<div class="row">
    <!-- Student Quick Info -->
    <div class="col-md-4">
        <div class="card-modern text-center">
            <div class="card-body">
                @if($student->photo)
                <img src="{{ asset($student->photo) }}" class="rounded-circle mb-3 border border-3 border-primary" style="width: 120px; height: 120px; object-fit: cover;">
                @else
                <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center text-primary mb-3 border border-3 border-primary" style="width: 120px; height: 120px; font-size: 40px; font-weight: bold;">
                    {{ strtoupper(substr($student->name, 0, 1)) }}
                </div>
                @endif
                <h4 class="fw-bold mb-1">{{ $student->name }}</h4>
                <p class="text-muted mb-2">Adm. No: <span class="fw-semibold text-dark">{{ $student->admission_no }}</span></p>
                <hr>
                
                <form action="{{ route('school.student.documents.store', $student->id) }}" method="POST" enctype="multipart/form-data" class="text-start mt-4">
                    @csrf
                    <h6 class="fw-bold text-primary mb-3">Upload New Document</h6>
                    <div class="mb-3">
                        <label class="form-label">Document Name <span class="text-danger">*</span></label>
                        <input type="text" name="document_name" class="form-control" placeholder="e.g. Previous Marksheet, Aadhar Card" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">File <span class="text-danger">*</span></label>
                        <input type="file" name="document_file" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                        <small class="text-muted">Max 5MB. PDF, JPG, PNG allowed.</small>
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-cloud-upload me-2"></i> Upload Document</button>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Document List -->
    <div class="col-md-8">
        <div class="card-modern h-100">
            <div class="card-header-modern bg-light border-bottom">
                <h5 class="mb-0"><i class="bi bi-folder2-open me-2"></i>Uploaded Documents</h5>
            </div>
            <div class="card-body p-0">
                @if(session('success'))
                <div class="alert alert-success m-3 mb-0">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                <div class="alert alert-danger m-3 mb-0">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                <div class="alert alert-danger m-3 mb-0">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <div class="table-responsive mt-3">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Document Name</th>
                                <th>Type</th>
                                <th>Uploaded On</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($documents as $doc)
                            <tr>
                                <td class="fw-semibold text-dark">{{ $doc->document_name }}</td>
                                <td><span class="badge bg-secondary">{{ strtoupper($doc->document_type) }}</span></td>
                                <td>{{ $doc->created_at->format('d M, Y H:i') }}</td>
                                <td>
                                    <a href="{{ asset($doc->file_path) }}" target="_blank" class="btn btn-sm btn-info text-white me-1"><i class="bi bi-download"></i></a>
                                    <form action="{{ route('school.student.documents.destroy', $doc->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this document?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">
                                    <i class="bi bi-folder-x fs-1 d-block mb-2"></i>
                                    No documents uploaded yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
