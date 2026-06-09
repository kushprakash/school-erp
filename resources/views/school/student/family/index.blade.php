@extends('layouts.school')
@section('title', 'Family Management')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-diagram-3 me-2"></i>Family Management</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Family ID</th>
                                <th>Parents Name</th>
                                <th>Contact Numbers</th>
                                <th>Address</th>
                                <th>Linked Students</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($families as $family)
                            <tr>
                                <td><span class="badge bg-primary">FAM-{{ str_pad($family->id, 4, '0', STR_PAD_LEFT) }}</span></td>
                                <td>
                                    <div class="fw-bold">{{ $family->father_name }} (Father)</div>
                                    <div class="text-muted">{{ $family->mother_name }} (Mother)</div>
                                </td>
                                <td>
                                    <div><i class="bi bi-telephone text-primary me-1"></i>{{ $family->father_mobile ?? 'N/A' }}</div>
                                    @if($family->mother_mobile)
                                    <div><i class="bi bi-telephone text-primary me-1"></i>{{ $family->mother_mobile }}</div>
                                    @endif
                                </td>
                                <td>{{ $family->address ?? 'N/A' }}</td>
                                <td>
                                    @foreach($family->students as $stu)
                                        <div class="mb-1">
                                            <a href="{{ route('school.student.show', $stu->id) }}" class="text-decoration-none">
                                                <span class="badge bg-secondary">{{ $stu->admission_no }}</span> {{ $stu->name }}
                                            </a>
                                        </div>
                                    @endforeach
                                    <div class="mt-2">
                                        <span class="badge bg-info">{{ count($family->students) }} Students</span>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No families found.</td>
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
