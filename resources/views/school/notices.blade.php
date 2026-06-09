@extends('layouts.school')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Notice Announcement Creation -->
    <div class="col-lg-4">
        <div class="card-modern">
            <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-bullhorn text-primary me-2"></i>Post New Announcement</h5>
            <form action="{{ route('school.notices.store') }}" method="POST">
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
                    <label class="form-label text-muted small fw-bold">ANNOUNCEMENT TITLE</label>
                    <input type="text" name="title" class="form-control form-control-modern" placeholder="e.g. Sports Day Event Scheduled" required>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">ANNOUNCEMENT BODY</label>
                    <textarea name="description" class="form-control form-control-modern" rows="5" placeholder="Enter notice details..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2.5 mt-2"><i class="fa-solid fa-bullhorn me-2"></i>Publish Notice</button>
            </form>
        </div>
    </div>

    <!-- Active Notice List -->
    <div class="col-lg-8">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-4 bg-white border-bottom border-light">
                <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-circle-info text-primary me-2"></i>Notice Board Announcements</h5>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Notice Title & Details</th>
                            <th>Target Campus</th>
                            <th>Posted date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($notices as $n)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark mb-1">{{ $n->title }}</div>
                                    <p class="text-muted small mb-0">{{ $n->description }}</p>
                                </td>
                                <td><span class="badge bg-light text-primary border rounded-pill px-3 py-1.5 fw-bold">{{ $n->branch->name ?? '-' }}</span></td>
                                <td class="small text-muted">{{ $n->created_at->format('d M, Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-4">Notice board is currently clear.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
