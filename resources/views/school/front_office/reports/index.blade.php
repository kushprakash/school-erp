@extends('layouts.school')
@section('title', 'Front Office Reports')
@section('content')
<div class="row g-4">
    <div class="col-md-3">
        <div class="card-modern p-4 text-center border-top border-primary border-4 shadow-sm">
            <h3 class="fw-bold text-primary">{{ $totalEnquiries }}</h3>
            <p class="text-muted fw-semibold mb-0"><i class="bi bi-person-lines-fill me-2"></i>Enquiries</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-modern p-4 text-center border-top border-success border-4 shadow-sm">
            <h3 class="fw-bold text-success">{{ $totalVisitors }}</h3>
            <p class="text-muted fw-semibold mb-0"><i class="bi bi-person-badge me-2"></i>Visitors</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-modern p-4 text-center border-top border-warning border-4 shadow-sm">
            <h3 class="fw-bold text-warning">{{ $totalCallLogs }}</h3>
            <p class="text-muted fw-semibold mb-0"><i class="bi bi-telephone me-2"></i>Call Logs</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-modern p-4 text-center border-top border-danger border-4 shadow-sm">
            <h3 class="fw-bold text-danger">{{ $totalComplaints }}</h3>
            <p class="text-muted fw-semibold mb-0"><i class="bi bi-exclamation-triangle me-2"></i>Complaints</p>
        </div>
    </div>
    <div class="col-md-4 mt-4">
        <div class="card-modern p-4 text-center border-top border-info border-4 shadow-sm">
            <h3 class="fw-bold text-info">{{ $totalGatePasses }}</h3>
            <p class="text-muted fw-semibold mb-0"><i class="bi bi-door-open me-2"></i>Gate Passes</p>
        </div>
    </div>
    <div class="col-md-4 mt-4">
        <div class="card-modern p-4 text-center border-top border-secondary border-4 shadow-sm">
            <h3 class="fw-bold text-secondary">{{ $totalPostalReceives }}</h3>
            <p class="text-muted fw-semibold mb-0"><i class="bi bi-envelope-paper me-2"></i>Postal Receives</p>
        </div>
    </div>
    <div class="col-md-4 mt-4">
        <div class="card-modern p-4 text-center border-top border-dark border-4 shadow-sm">
            <h3 class="fw-bold text-dark">{{ $totalPostalDispatches }}</h3>
            <p class="text-muted fw-semibold mb-0"><i class="bi bi-send me-2"></i>Postal Dispatches</p>
        </div>
    </div>
</div>
@endsection
