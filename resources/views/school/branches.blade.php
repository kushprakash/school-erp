@extends('layouts.school')

@section('title', 'Branch Management')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Branch Creation Panel -->
    <div class="col-lg-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-square-plus text-primary me-2"></i>Create New Branch</h5>
            </div>
            <form action="{{ route('school.branches.store') }}" method="POST">
                @csrf
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">BRANCH NAME</label>
                    <input type="text" name="name" class="form-control form-control-modern" placeholder="e.g. Gurukul Main Campus" required>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">BRANCH CODE</label>
                    <input type="text" name="code" class="form-control form-control-modern" placeholder="e.g. GUR-MAIN" required>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">ADDRESS</label>
                    <input type="text" name="address" class="form-control form-control-modern" placeholder="e.g. Sector-4, Dwarka">
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">MOBILE</label>
                    <input type="text" name="mobile" class="form-control form-control-modern" placeholder="e.g. 9876543211">
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">EMAIL</label>
                    <input type="email" name="email" class="form-control form-control-modern" placeholder="e.g. dwarka@gurukul.com">
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2.5 mt-2 shadow-sm"><i class="fa-solid fa-check me-2"></i>Deploy Branch</button>
            </form>
        </div>
    </div>

    <!-- Active Branches List -->
    <div class="col-lg-8">
        <div class="card-modern p-0 overflow-hidden">
          
           
            
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Code</th>
                            <th>Name</th>
                            <th>Contact details</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($branches as $b)
                            <tr>
                                <td class="ps-4"><span class="badge bg-light text-primary border rounded-pill px-2.5 py-1 fw-bold">{{ $b->code }}</span></td>
                                <td class="fw-bold text-dark">{{ $b->name }}</td>
                                <td>
                                    <div><i class="fa-solid fa-location-dot text-muted me-2"></i> {{ $b->address ?? '-' }}</div>
                                    <div class="small text-muted mt-1">
                                        <span class="me-2"><i class="fa-solid fa-phone me-1"></i>{{ $b->mobile ?? '-' }}</span>
                                        <span><i class="fa-solid fa-envelope me-1"></i>{{ $b->email ?? '-' }}</span>
                                    </div>
                                </td>
                                <td><span class="badge badge-modern bg-success-subtle text-success">Active</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">No branches registered.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
