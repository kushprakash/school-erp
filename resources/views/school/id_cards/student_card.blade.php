@extends('layouts.school')

@section('title', 'Student ID Card - ID Card Management')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-person-badge text-primary me-2"></i>Student ID Cards</h5>
                    <p class="text-secondary small mb-0">List of active students. Click the Print button to generate their ID card using the default template.</p>
                </div>
                <a href="{{ route('school.id_cards.bulk') }}" class="btn btn-outline-primary btn-sm px-3 py-2 fw-bold">
                    <i class="bi bi-collection me-1"></i>Bulk Print
                </a>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 bg-white p-4" style="border-radius: 12px;">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-funnel text-primary me-2"></i>Filter Records</h6>
            <form method="POST" action="{{ route('school.id_cards.student') }}" class="row g-3 align-items-end">
                @csrf
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">CLASS</label>
                    <select name="class_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="">All Classes</option>
                        @foreach($classes as $cls)
                            <option value="{{ $cls->id }}" {{ request('class_id') == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">SECTION</label>
                    <select name="section_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="">All Sections</option>
                        @foreach($sections as $sec)
                            <option value="{{ $sec->id }}" {{ request('section_id') == $sec->id ? 'selected' : '' }}>{{ $sec->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-muted small fw-bold">SEARCH KEYWORD</label>
                    <input type="text" name="search" class="form-control form-control-modern" value="{{ request('search') }}" placeholder="Name, Roll No, etc.">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-secondary w-100 fw-bold">
                        <i class="bi bi-search me-1"></i>Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    @if(session('success'))
    <div class="col-12">
        <div class="alert alert-success alert-dismissible border-0 shadow-sm" role="alert" style="border-radius: 8px;">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    @endif
    @if(session('error'))
    <div class="col-12">
        <div class="alert alert-danger alert-dismissible border-0 shadow-sm" role="alert" style="border-radius: 8px;">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    </div>
    @endif

    <!-- Student List -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-0 overflow-hidden bg-white" style="border-radius: 12px;">
            <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-people text-primary me-2"></i>All Students</h6>
                <span class="badge bg-primary px-2 py-1 fw-bold">{{ $students->total() }}</span>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0" id="studentTable">
                        <thead>
                            <tr>
                                <th class="ps-4">Photo</th>
                                <th>Name</th>
                                <th>Admission No</th>
                                <th>Class & Section</th>
                                <th>Roll No</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $student)
                                @php 
                                    $academic = $student->currentAcademic ?? $student->academics->sortByDesc('id')->first();
                                @endphp
                                <tr>
                                    <td class="ps-4">
                                        @if($student->photo)
                                            <img src="{{ asset($student->photo) }}" class="rounded-circle object-fit-cover" width="40" height="40" alt="Photo">
                                        @else
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center text-primary" style="width:40px; height:40px;">
                                                <i class="bi bi-person-fill"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="fw-semibold text-dark">{{ $student->name }}</td>
                                    <td>{{ $student->admission_no ?? 'N/A' }}</td>
                                    <td>{{ $academic?->schoolClass?->name ?? 'N/A' }} - {{ $academic?->section?->name ?? 'N/A' }}</td>
                                    <td>{{ $academic?->roll_no ?? 'N/A' }}</td>
                                    <td class="text-end pe-4">
                                        <a href="{{ route('school.id_cards.print_student', $student->id) }}" target="_blank" class="btn btn-outline-primary btn-sm px-3 fw-bold">
                                            <i class="bi bi-printer-fill me-1"></i>Print I Card
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4 text-muted">
                                        <i class="bi bi-people display-4 opacity-25 d-block mb-2"></i>
                                        No active students found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">
                    {{ $students->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        $('#studentTable').DataTable({
            "paging": false,
            "searching": false,
            "info": false
        });
    });
</script>
@endsection
