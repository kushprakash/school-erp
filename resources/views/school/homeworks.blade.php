@extends('layouts.school')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Assign Homework Panel -->
    <div class="col-lg-4">
        <div class="card-modern">
            <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-file-pen text-primary me-2"></i>Assign Homework</h5>
            <form action="{{ route('school.homeworks.store') }}" method="POST">
                @csrf
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SELECT BRANCH</label>
                    <select name="branch_id" class="form-select form-control-modern" required>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">CLASS</label>
                    <select name="class_id" class="form-select form-control-modern" required>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SECTION</label>
                    <select name="section_id" class="form-select form-control-modern" required>
                        @foreach($sections as $s)
                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SUBJECT</label>
                    <select name="subject_id" class="form-select form-control-modern" required>
                        @foreach($subjects as $sub)
                            <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">HOMEWORK TITLE</label>
                    <input type="text" name="title" class="form-control form-control-modern" placeholder="e.g. Solve equations from page 45" required>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">DESCRIPTION / INSTRUCTIONS</label>
                    <textarea name="description" class="form-control form-control-modern" rows="4" placeholder="Enter list of questions, problems, or notes..."></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2.5 mt-2"><i class="fa-solid fa-paper-plane me-2"></i>Publish Assignment</button>
            </form>
        </div>
    </div>

    <!-- Homework Lists -->
    <div class="col-lg-8">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-4 bg-white border-bottom border-light">
                <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-list-check text-primary me-2"></i>Assigned Tasks List</h5>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Homework Details</th>
                            <th>Class & Section</th>
                            <th>Subject</th>
                            <th>Assigned Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($homeworks as $hw)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark mb-1">{{ $hw->title }}</div>
                                    <p class="text-muted small mb-0">{{ $hw->description ?? 'No extra description.' }}</p>
                                </td>
                                <td><span class="badge bg-light text-secondary border px-3 py-1.5 rounded-pill">{{ $hw->class->name ?? '-' }} - {{ $hw->section->name ?? '-' }}</span></td>
                                <td><span class="badge badge-modern bg-primary-subtle text-primary">{{ $hw->subject->name ?? '-' }}</span></td>
                                <td class="small text-muted">{{ $hw->created_at->format('d M, Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">No homework assignments created.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
