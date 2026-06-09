@extends('layouts.school')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Operations Panel Forms -->
    <div class="col-lg-4">
        <!-- Exam scheduling Form -->
        <div class="card-modern mb-4">
            <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-calendar-plus text-primary me-2"></i>Schedule Academic Exam</h5>
            <form action="{{ route('school.exams.store') }}" method="POST">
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
                    <label class="form-label text-muted small fw-bold">EXAM NAME</label>
                    <input type="text" name="name" class="form-control form-control-modern" placeholder="e.g. Mid Term Exam" required>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">EXAM DATE</label>
                    <input type="date" name="exam_date" class="form-control form-control-modern" value="{{ date('Y-m-d') }}" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2.5 mt-2"><i class="fa-solid fa-check me-2"></i>Schedule Exam</button>
            </form>
        </div>

        <!-- Add Subject Form -->
        <div class="card-modern mb-4">
            <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-book-medical text-primary me-2"></i>Add Course Subject</h5>
            <form action="{{ route('school.exams.subject.store') }}" method="POST">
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
                    <label class="form-label text-muted small fw-bold">SUBJECT NAME</label>
                    <input type="text" name="name" class="form-control form-control-modern" placeholder="e.g. Physics" required>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SUBJECT CODE</label>
                    <input type="text" name="code" class="form-control form-control-modern" placeholder="e.g. PHY-102">
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2.5 mt-2"><i class="fa-solid fa-plus me-2"></i>Add Course</button>
            </form>
        </div>

        <!-- Enter Student Marks Form -->
        <div class="card-modern">
            <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-star text-success me-2"></i>Enter Student Grades</h5>
            <form action="{{ route('school.exams.mark.store') }}" method="POST">
                @csrf
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SELECT STUDENT</label>
                    <select name="student_id" class="form-select form-control-modern" required>
                        @foreach($students as $s)
                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SELECT SUBJECT</label>
                    <select name="subject_id" class="form-select form-control-modern" required>
                        @foreach($subjects as $sub)
                            <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SELECT EXAM</label>
                    <select name="exam_id" class="form-select form-control-modern" required>
                        @foreach($exams as $ex)
                            <option value="{{ $ex->id }}">{{ $ex->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">OBTAINED MARKS (Max 100)</label>
                    <input type="number" step="0.1" name="marks" class="form-control form-control-modern" placeholder="e.g. 91.5" required>
                </div>
                <button type="submit" class="btn btn-success w-100 py-2.5 mt-2"><i class="fa-solid fa-check-double me-2"></i>Save Grade</button>
            </form>
        </div>
    </div>

    <!-- Data Registers and lists Column -->
    <div class="col-lg-8">
        <!-- Scheduled Exams -->
        <div class="card-modern p-0 overflow-hidden mb-4">
            <div class="p-4 bg-white border-bottom border-light">
                <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-calendar-days text-primary me-2"></i>Scheduled Exams Calendar</h5>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Exam Name</th>
                            <th>Branch</th>
                            <th>Scheduled Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($exams as $ex)
                            <tr>
                                <td class="ps-4 fw-bold text-dark">{{ $ex->name }}</td>
                                <td>{{ $ex->branch->name ?? '-' }}</td>
                                <td>{{ $ex->exam_date->format('d M, Y') }}</td>
                                <td><span class="badge badge-modern bg-primary-subtle text-primary">{{ ucfirst($ex->status) }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">No exams scheduled yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Subjects List -->
        <div class="card-modern p-0 overflow-hidden mb-4">
            <div class="p-4 bg-white border-bottom border-light">
                <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-graduation-cap text-primary me-2"></i>Registered Course Subjects</h5>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Subject Name</th>
                            <th>Code</th>
                            <th>Campus Branch</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subjects as $sub)
                            <tr>
                                <td class="ps-4 fw-bold text-dark">{{ $sub->name }}</td>
                                <td><code>{{ $sub->code ?? '-' }}</code></td>
                                <td>{{ $sub->branch->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4">No subjects mapped yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Student Grade Sheets -->
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-4 bg-white border-bottom border-light">
                <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-trophy text-primary me-2"></i>Student Academic Report Card</h5>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Student</th>
                            <th>Exam details</th>
                            <th>Subject</th>
                            <th>Obtained Grades</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($marks as $m)
                            <tr>
                                <td class="ps-4 fw-bold text-dark">{{ $m->student->name ?? '-' }}</td>
                                <td>{{ $m->exam->name ?? '-' }}</td>
                                <td>{{ $m->subject->name ?? '-' }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <strong class="text-primary me-2">{{ $m->marks }} / 100</strong>
                                        @if($m->marks >= 80)
                                            <span class="badge bg-success-subtle text-success small py-0.5 rounded-pill">A Grade</span>
                                        @elseif($m->marks >= 50)
                                            <span class="badge bg-warning-subtle text-warning small py-0.5 rounded-pill">Pass</span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger small py-0.5 rounded-pill">Fail</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">No grading sheets found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
