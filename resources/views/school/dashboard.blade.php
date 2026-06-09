@extends('layouts.school')

@section('title', 'Dashboard')

@section('content')
    <!-- Top Stats Row (Matches 4 Top Cards from Image) -->
    <div class="row g-4 mb-4">
        <!-- Total Branches -->
        <div class="col-md-6 col-lg-3">
            <div class="card-modern h-100 p-4 m-0">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <div class="text-muted small fw-medium" style="font-size: 15px; color: #374151 !important;">Total Branches</div>
                        <h2 class="fw-bold text-dark mt-1 mb-0" style="font-size: 36px;">{{ $branchesCount ?? 0 }}</h2>
                    </div>
                    <div class="d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background-color: #eff6ff; color: #2563eb; border-radius: 10px;">
                        <i class="bi bi-building fs-5"></i>
                    </div>
                </div>
                <div class="text-success small fw-semibold" style="font-size: 13px; color: #10B981 !important;">
                    <i class="bi bi-arrow-up-short me-1" style="font-size: 14px;"></i> Active
                </div>
            </div>
        </div>

        <!-- Total Students -->
        <div class="col-md-6 col-lg-3">
            <div class="card-modern h-100 p-4 m-0">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <div class="text-muted small fw-medium" style="font-size: 15px; color: #374151 !important;">Total Students</div>
                        <h2 class="fw-bold text-dark mt-1 mb-0" style="font-size: 36px;">{{ $studentsCount ?? 0 }}</h2>
                    </div>
                    <div class="d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background-color: #f0fdf4; color: #10B981; border-radius: 10px;">
                        <i class="bi bi-people fs-5"></i>
                    </div>
                </div>
                <div class="text-success small fw-semibold" style="font-size: 13px; color: #10B981 !important;">
                    <i class="bi bi-arrow-up-short me-1" style="font-size: 14px;"></i> Enrolled
                </div>
            </div>
        </div>

        <!-- Total Teachers -->
        <div class="col-md-6 col-lg-3">
            <div class="card-modern h-100 p-4 m-0">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <div class="text-muted small fw-medium" style="font-size: 15px; color: #374151 !important;">Total Teachers</div>
                        <h2 class="fw-bold text-dark mt-1 mb-0" style="font-size: 36px;">{{ $teachersCount ?? 0 }}</h2>
                    </div>
                    <div class="d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background-color: #fffbeb; color: #F59E0B; border-radius: 10px;">
                        <i class="bi bi-person-badge fs-5"></i>
                    </div>
                </div>
                <div class="text-success small fw-semibold" style="font-size: 13px; color: #10B981 !important;">
                    <i class="bi bi-arrow-up-short me-1" style="font-size: 14px;"></i> Staff
                </div>
            </div>
        </div>

        <!-- Total Collection -->
        <div class="col-md-6 col-lg-3">
            <div class="card-modern h-100 p-4 m-0">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <div class="text-muted small fw-medium" style="font-size: 15px; color: #374151 !important;">Fees Collected</div>
                        <h2 class="fw-bold text-dark mt-1 mb-0" style="font-size: 36px;">₹{{ number_format($feesCollected ?? 0, 2) }}</h2>
                    </div>
                    <div class="d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background-color: #e0f7fa; color: #00acc1; border-radius: 10px;">
                        <i class="bi bi-cash-stack fs-5"></i>
                    </div>
                </div>
                <div class="text-success small fw-semibold" style="font-size: 13px; color: #10B981 !important;">
                    <i class="bi bi-arrow-up-short me-1" style="font-size: 14px;"></i> All time
                </div>
            </div>
        </div>
    </div>

    <!-- Middle Row Cards -->
    <div class="row g-4 mb-4">
        <!-- Active Exams -->
        <div class="col-md-6 col-lg-4">
            <div class="card-modern p-4 d-flex flex-column justify-content-between h-100 m-0">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <div class="text-muted small fw-semibold" style="font-size: 15px; color: #374151 !important; font-weight: 500 !important;">Active Exams</div>
                        <h2 class="fw-bold text-dark mt-1 mb-0" style="font-size: 36px;">{{ \App\Models\Exam::count() ?? 0 }}</h2>
                    </div>
                    <div class="d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background-color: #fee2e2; color: #ef4444; border-radius: 10px;">
                        <i class="bi bi-file-earmark-text fs-5"></i>
                    </div>
                </div>
                <div class="mt-2">
                    <button class="btn w-100 py-2 fw-medium bg-transparent" style="font-size: 14px; color: #ef4444; border: 1px solid #ef4444; border-radius: 6px;">Manage Exams</button>
                </div>
            </div>
        </div>

        <!-- Notice Board -->
        <div class="col-md-6 col-lg-4">
            <div class="card-modern p-4 d-flex flex-column justify-content-between h-100 m-0">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <div class="text-muted small fw-semibold" style="font-size: 15px; color: #374151 !important; font-weight: 500 !important;">Active Notices</div>
                        <h2 class="fw-bold text-dark mt-1 mb-0" style="font-size: 36px;">{{ collect($notices)->count() ?? 0 }}</h2>
                    </div>
                    <div class="d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; background-color: #f3e8ff; color: #a855f7; border-radius: 10px;">
                        <i class="bi bi-megaphone fs-5"></i>
                    </div>
                </div>
                <div class="mt-2">
                    <button class="btn w-100 py-2 fw-medium bg-transparent" style="font-size: 14px; color: #a855f7; border: 1px solid #a855f7; border-radius: 6px;">View Notice Board</button>
                </div>
            </div>
        </div>

        <!-- Financial Summary Card -->
        <div class="col-md-12 col-lg-4">
            <div class="card-modern text-white border-0 h-100 d-flex flex-column justify-content-between m-0" style="padding: 20px !important; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); background: linear-gradient(135deg, #1E4F8F 0%, #2980D9 100%);">
                <div>
                    <div class="text-white-50 small fw-medium" style="font-size: 15px; color: rgba(255,255,255,0.8) !important;">Financial Summary</div>
                    <h2 class="fw-bold mt-1 text-white" style="font-size: 36px;">₹{{ number_format($feesCollected ?? 0, 2) }}</h2>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-light fw-bold px-4 py-1.5 border-0" style="font-size: 14px; border-radius: 6px; color: #1F2937 !important; background-color: white !important;">Collect Fees</button>
                    <button class="btn btn-outline-light fw-semibold px-4 py-1.5" style="font-size: 14px; border-radius: 6px; border: 1px solid white;">Reports</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Layout: Passbook History & Quick Actions -->
    <div class="row g-4">
        <!-- Fee Collection History Log -->
        <div class="col-lg-8">
            <div class="card-modern p-0 overflow-hidden h-100 m-0" style="border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                <div class="p-4 bg-white d-flex align-items-center justify-content-between" style="border-bottom: 1px solid #E5E7EB;">
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 18px; color: #1F2937 !important;">Recent Fee Collections</h5>
                    <button class="btn btn-link text-muted p-0 border-0" style="box-shadow: none;"><i class="bi bi-three-dots"></i></button>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0" style="font-size: 14px;">
                        <thead>
                            <tr style="border-bottom: 2px solid #E5E7EB;">
                                <th class="ps-4 text-dark fw-bold border-0 py-3" style="font-size: 14px; color: #1F2937 !important;">Date</th>
                                <th class="text-dark fw-bold border-0 py-3" style="font-size: 14px; color: #1F2937 !important;">Student</th>
                                <th class="text-dark fw-bold border-0 py-3" style="font-size: 14px; color: #1F2937 !important;">Status</th>
                                <th class="text-dark fw-bold border-0 py-3" style="font-size: 14px; color: #1F2937 !important;">Amount</th>
                                <th class="pe-4 text-dark fw-bold border-0 py-3" style="font-size: 14px; color: #1F2937 !important;">Receipt</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentCollections ?? [] as $collection)
                            <tr style="border-bottom: 1px solid #E5E7EB;">
                                <td class="ps-4 text-secondary py-3">{{ $collection->created_at->format('d M, Y H:i') }}</td>
                                <td class="text-dark py-3" style="font-size: 13px;">{{ $collection->student->name ?? 'Unknown' }}</td>
                                <td class="py-3"><span class="badge rounded-pill" style="background-color: #DCFCE7; color: #10B981; font-weight: 500; padding: 6px 12px; font-size: 11px;">Paid</span></td>
                                <td class="text-success fw-medium py-3" style="font-size: 13px;">+₹{{ number_format($collection->amount, 2) }}</td>
                                <td class="pe-4 fw-bold text-dark py-3" style="font-size: 14px;">#{{ str_pad($collection->id, 5, '0', STR_PAD_LEFT) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted" style="border-bottom: 1px solid transparent;">No recent collections found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Quick Actions Panel -->
        <div class="col-lg-4">
            <div class="card-modern p-4 h-100 m-0" style="padding: 24px !important; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                <h5 class="fw-bold mb-4 text-dark" style="font-size: 16px; color: #1F2937 !important;">Quick Actions</h5>
                
                <div class="d-flex flex-column gap-3">
                    <a href="#" class="btn d-flex align-items-center bg-white border text-decoration-none" style="border-color: #E5E7EB !important; border-radius: 6px; height: 55px; padding: 0 20px;">
                        <i class="bi bi-person-plus text-primary me-3 fs-5" style="color: #60a5fa !important;"></i>
                        <span class="text-dark" style="font-size: 14px; font-weight: 500; color: #1F2937 !important;">Add Student</span>
                    </a>
                    <a href="#" class="btn d-flex align-items-center bg-white border text-decoration-none" style="border-color: #E5E7EB !important; border-radius: 6px; height: 55px; padding: 0 20px;">
                        <i class="bi bi-person-badge text-success me-3 fs-5" style="color: #4ade80 !important;"></i>
                        <span class="text-dark" style="font-size: 14px; font-weight: 500; color: #1F2937 !important;">Add Teacher</span>
                    </a>
                    <a href="#" class="btn d-flex align-items-center bg-white border text-decoration-none" style="border-color: #E5E7EB !important; border-radius: 6px; height: 55px; padding: 0 20px;">
                        <i class="bi bi-cash text-danger me-3 fs-5" style="color: #f87171 !important;"></i>
                        <span class="text-dark" style="font-size: 14px; font-weight: 500; color: #1F2937 !important;">Collect Fee</span>
                    </a>
                    <a href="#" class="btn d-flex align-items-center bg-white border text-decoration-none" style="border-color: #E5E7EB !important; border-radius: 6px; height: 55px; padding: 0 20px;">
                        <i class="bi bi-megaphone text-info me-3 fs-5" style="color: #38bdf8 !important;"></i>
                        <span class="text-dark" style="font-size: 14px; font-weight: 500; color: #1F2937 !important;">Publish Notice</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

@endsection
