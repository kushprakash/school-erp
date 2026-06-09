@extends('layouts.school')
@section('title', 'My Results & Certificates')
@section('content')
<div class="row text-start">
    <div class="col-12 mb-4">
        <div class="card-modern">
            <div class="card-header-modern bg-primary text-white">
                <h5 class="mb-0"><i class="bi bi-award me-2"></i>My Session Results & Certificates</h5>
            </div>
            <div class="card-body p-4">
                <p class="text-muted">Here you can view and download your published consolidated Annual Examination Report Cards and Course Completion Certificates for the current academic session.</p>

                <div class="row g-4 mt-2">
                    @forelse($resultsData as $data)
                        @php
                            $s = $data['student'];
                            $r = $data['result'];
                            $rc = $data['report_card'];
                            $cert = $data['certificate'];
                        @endphp
                        <div class="col-md-6">
                            <div class="card border border-light-subtle rounded-3 shadow-sm overflow-hidden bg-white">
                                <div class="p-4 bg-light border-bottom d-flex align-items-center justify-content-between">
                                    <div>
                                        <h5 class="fw-bold text-dark mb-0">{{ $s->name }}</h5>
                                        <span class="small text-muted">Admission No: {{ $s->admission_no }}</span>
                                    </div>
                                    <span class="badge bg-success px-3 py-1.5 rounded-pill fs-6">{{ $r->result_status }}</span>
                                </div>
                                <div class="p-4">
                                    <table class="table table-sm table-borderless align-middle mb-4">
                                        <tr>
                                            <td class="text-muted" width="50%">Academic Class:</td>
                                            <td class="fw-semibold text-dark text-end">{{ $s->academics->first()->schoolClass->name ?? '-' }} ({{ $s->academics->first()->section->name ?? '-' }})</td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Aggregate Score:</td>
                                            <td class="fw-semibold text-primary text-end">{{ round($r->total_obtained_marks, 1) }} / {{ $r->total_max_marks }}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Overall Percentage:</td>
                                            <td class="fw-bold text-dark text-end">{{ round($r->percentage, 2) }}%</td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Final Grade Earned:</td>
                                            <td class="fw-semibold text-dark text-end"><span class="badge bg-secondary px-2.5 py-1 text-dark border">{{ $r->grade }}</span></td>
                                        </tr>
                                    </table>

                                    <div class="row g-2">
                                        <div class="col-6">
                                            <a href="{{ route('school.exams.annual.report_card.view', $s->id) }}" target="_blank" class="btn btn-outline-success w-100 py-2 fw-semibold text-uppercase small"><i class="bi bi-file-earmark-pdf me-1"></i> Report Card</a>
                                        </div>
                                        <div class="col-6">
                                            @if($cert)
                                                <a href="{{ route('school.exams.annual.certificate.view', $s->id) }}" target="_blank" class="btn btn-primary w-100 py-2 fw-semibold text-uppercase small text-white"><i class="bi bi-award me-1"></i> Certificate</a>
                                            @else
                                                <button class="btn btn-secondary w-100 py-2 fw-semibold text-uppercase small" disabled>No Certificate</button>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12 text-center py-5">
                            <i class="bi bi-eye-slash display-4 text-muted mb-3 d-block"></i>
                            <h5 class="fw-bold text-dark">No published results found.</h5>
                            <p class="text-muted mb-0">Results have not been published by the administration yet. Please contact your class teacher or check back later.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
