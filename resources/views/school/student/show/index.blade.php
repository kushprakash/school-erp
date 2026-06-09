@extends('layouts.school')
@section('title', 'Student Profile')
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
                
                @if($student->currentAcademic)
                <span class="badge bg-primary mb-3 px-3 py-2">
                    Class {{ $student->currentAcademic->schoolClass->name ?? '-' }} ({{ $student->currentAcademic->section->name ?? '-' }})
                </span>
                @endif
                
                <hr>
                
                <div class="text-start mt-4">
                    <p class="mb-2"><i class="bi bi-telephone text-primary me-2"></i> {{ $student->student_mobile ?? 'N/A' }}</p>
                    <p class="mb-2"><i class="bi bi-envelope text-primary me-2"></i> {{ $student->student_email ?? 'N/A' }}</p>
                    <p class="mb-2"><i class="bi bi-geo-alt text-primary me-2"></i> {{ $student->family->address ?? 'N/A' }}</p>
                    <p class="mb-2"><i class="bi bi-calendar3 text-primary me-2"></i> {{ \Carbon\Carbon::parse($student->dob)->format('d M, Y') }} (Age: {{ \Carbon\Carbon::parse($student->dob)->age }})</p>
                    <p class="mb-2"><i class="bi bi-droplet-half text-primary me-2"></i> Blood Group: {{ $student->blood_group ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Detailed Info Tabs -->
    <div class="col-md-8">
        <div class="card-modern h-100">
            <div class="card-body p-0">
                <ul class="nav nav-tabs nav-tabs-modern px-3 pt-3" id="studentTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab">Profile Details</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" data-bs-toggle="tab" data-bs-target="#parents" type="button" role="tab">Parents & Guardian</button>
                    </li>
                </ul>
                <div class="tab-content p-4" id="studentTabContent">
                    <!-- Profile Tab -->
                    <div class="tab-pane fade show active" id="profile" role="tabpanel">
                        <h6 class="fw-bold text-primary mb-3">General Information</h6>
                        <div class="row mb-4">
                            <div class="col-sm-4 mb-3">
                                <small class="text-muted d-block">Gender</small>
                                <span class="fw-semibold">{{ ucfirst($student->gender) }}</span>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <small class="text-muted d-block">Category</small>
                                <span class="fw-semibold">{{ ucfirst($student->category ?? 'N/A') }}</span>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <small class="text-muted d-block">Religion</small>
                                <span class="fw-semibold">{{ \App\Models\Religion::find($student->religion)->name ?? 'N/A' }}</span>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <small class="text-muted d-block">Caste</small>
                                <span class="fw-semibold">{{ \App\Models\Caste::find($student->caste)->name ?? 'N/A' }}</span>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <small class="text-muted d-block">Aadhar No</small>
                                <span class="fw-semibold">{{ $student->aadhar_no ?? 'N/A' }}</span>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <small class="text-muted d-block">Roll No</small>
                                <span class="fw-semibold">{{ $student->currentAcademic->roll_no ?? 'N/A' }}</span>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <small class="text-muted d-block">Admission Date</small>
                                <span class="fw-semibold">{{ \Carbon\Carbon::parse($student->admission_date)->format('d M, Y') }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Parents Tab -->
                    <div class="tab-pane fade" id="parents" role="tabpanel">
                        <h6 class="fw-bold text-primary mb-3">Father's Details</h6>
                        <div class="row mb-4">
                            <div class="col-sm-4 mb-3">
                                <small class="text-muted d-block">Name</small>
                                <span class="fw-semibold">{{ $student->family->father_name }}</span>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <small class="text-muted d-block">Mobile</small>
                                <span class="fw-semibold">{{ $student->family->father_mobile ?? 'N/A' }}</span>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <small class="text-muted d-block">Occupation</small>
                                <span class="fw-semibold">{{ $student->family->father_occupation ?? 'N/A' }}</span>
                            </div>
                        </div>
                        
                        <h6 class="fw-bold text-primary mb-3">Mother's Details</h6>
                        <div class="row mb-4">
                            <div class="col-sm-4 mb-3">
                                <small class="text-muted d-block">Name</small>
                                <span class="fw-semibold">{{ $student->family->mother_name }}</span>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <small class="text-muted d-block">Mobile</small>
                                <span class="fw-semibold">{{ $student->family->mother_mobile ?? 'N/A' }}</span>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <small class="text-muted d-block">Occupation</small>
                                <span class="fw-semibold">{{ $student->family->mother_occupation ?? 'N/A' }}</span>
                            </div>
                        </div>
                        
                        <h6 class="fw-bold text-primary mb-3">Guardian / Primary Contact</h6>
                        <div class="row mb-3">
                            <div class="col-sm-4 mb-3">
                                <small class="text-muted d-block">Primary Contact Is</small>
                                <span class="badge bg-secondary">{{ ucfirst($student->family->primary_contact) }}</span>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <small class="text-muted d-block">Guardian Name</small>
                                <span class="fw-semibold">{{ $student->family->guardian_name ?? 'N/A' }}</span>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <small class="text-muted d-block">Guardian Mobile</small>
                                <span class="fw-semibold">{{ $student->family->guardian_mobile ?? 'N/A' }}</span>
                            </div>
                            <div class="col-sm-4 mb-3">
                                <small class="text-muted d-block">Relation</small>
                                <span class="fw-semibold">{{ $student->family->guardian_relation ?? 'N/A' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Family Students & Siblings List -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header-modern bg-light border-bottom">
                <h5 class="mb-0 text-primary"><i class="bi bi-people me-2"></i>Family & Sibling Details (Family ID: {{ $student->family_id }})</h5>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Student</th>
                            <th>Class & Section</th>
                            <th>Admission No</th>
                            <th>DOB</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($student->family->students as $sibling)
                        <tr class="{{ $sibling->id == $student->id ? 'table-primary bg-opacity-10' : '' }}">
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($sibling->photo)
                                    <img src="{{ asset($sibling->photo) }}" class="rounded-circle me-2" style="width: 30px; height: 30px; object-fit: cover;">
                                    @else
                                    <div class="rounded-circle me-2 bg-secondary bg-opacity-25 d-flex align-items-center justify-content-center text-dark fw-bold" style="width: 30px; height: 30px;">
                                        {{ strtoupper(substr($sibling->name, 0, 1)) }}
                                    </div>
                                    @endif
                                    <div>
                                        <span class="fw-semibold text-dark">{{ $sibling->name }}</span>
                                        @if($sibling->id == $student->id)
                                        <span class="badge bg-primary ms-2" style="font-size: 10px;">Current</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($sibling->currentAcademic)
                                    {{ $sibling->currentAcademic->schoolClass->name ?? '-' }} / {{ $sibling->currentAcademic->section->name ?? '-' }}
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $sibling->admission_no }}</td>
                            <td>{{ \Carbon\Carbon::parse($sibling->dob)->format('d M, Y') }}</td>
                            <td>
                                @if($sibling->status == 'active')
                                    <span class="badge bg-success">Active</span>
                                @elseif($sibling->status == 'registration')
                                    <span class="badge bg-info">Registered</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($sibling->status) }}</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
.nav-tabs-modern {
    border-bottom: 2px solid #e2e8f0;
}
.nav-tabs-modern .nav-item .nav-link {
    color: #64748b;
    border: none;
    border-bottom: 2px solid transparent;
    font-weight: 500;
    padding: 10px 20px;
    margin-bottom: -2px;
}
.nav-tabs-modern .nav-item .nav-link.active {
    color: var(--accent-color);
    background: transparent;
    border-bottom: 2px solid var(--accent-color);
}
</style>
@endsection
