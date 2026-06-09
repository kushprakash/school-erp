@extends('layouts.school')

@section('title', 'Student Dashboard')

@section('content')
    <!-- Welcome Header Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card-modern text-white border-0 p-4" style="background: linear-gradient(135deg, var(--primary) 0%, #3b82f6 100%); border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="fw-bold mb-1 text-white">Welcome back, {{ $student->name }}!</h4>
                        <p class="mb-0 text-white-50 opacity-90" style="font-size: 15px;">
                            Academic Session: <strong class="text-white">{{ session('school_academic_session_name') }}</strong> | 
                            Class: <strong class="text-white">{{ $academic->schoolClass->class_name ?? 'N/A' }}</strong> | 
                            Section: <strong class="text-white">{{ $academic->section->section_name ?? 'N/A' }}</strong> | 
                            Roll No: <strong class="text-white">{{ $academic->roll_no ?? 'N/A' }}</strong>
                        </p>
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        <span class="badge bg-white text-primary fw-bold px-3 py-2" style="font-size: 13px; color: var(--primary) !important; border-radius: 6px;">
                            Admission No: {{ $student->admission_no }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Student Stats Row -->
    <div class="row g-4 mb-4">
        <!-- Attendance Stats -->
        <div class="col-md-6 col-lg-3">
            <div class="card-modern h-100 p-4 m-0" style="border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.03);">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <div class="text-muted small fw-medium" style="font-size: 15px; color: #374151 !important;">Attendance Rate</div>
                        <h2 class="fw-bold text-dark mt-1 mb-0" style="font-size: 32px;">{{ $attendancePercentage }}%</h2>
                    </div>
                    <div class="d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; background-color: #ecfdf5; color: #10b981; border-radius: 10px;">
                        <i class="bi bi-calendar-check fs-5"></i>
                    </div>
                </div>
                <div class="text-secondary small" style="font-size: 13px;">
                    Present: <strong>{{ $presentDays }}</strong> of <strong>{{ $totalAttendanceDays }}</strong> days
                </div>
            </div>
        </div>

        <!-- Video Classes Assigned -->
        <div class="col-md-6 col-lg-3">
            <div class="card-modern h-100 p-4 m-0" style="border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.03);">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <div class="text-muted small fw-medium" style="font-size: 15px; color: #374151 !important;">Videos Completed</div>
                        <h2 class="fw-bold text-dark mt-1 mb-0" style="font-size: 32px;">{{ $completedVideosCount }}/{{ $totalVideosAssigned }}</h2>
                    </div>
                    <div class="d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; background-color: #eff6ff; color: #2563eb; border-radius: 10px;">
                        <i class="bi bi-play-circle fs-5"></i>
                    </div>
                </div>
                <div class="text-secondary small" style="font-size: 13px;">
                    Videos currently assigned to class
                </div>
            </div>
        </div>

        <!-- Total Watch Time -->
        <div class="col-md-6 col-lg-3">
            <div class="card-modern h-100 p-4 m-0" style="border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.03);">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <div class="text-muted small fw-medium" style="font-size: 15px; color: #374151 !important;">Watch Time</div>
                        <h2 class="fw-bold text-dark mt-1 mb-0" style="font-size: 32px;">{{ $totalMinutesWatched }}m</h2>
                    </div>
                    <div class="d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; background-color: #f5f3ff; color: #7c3aed; border-radius: 10px;">
                        <i class="bi bi-clock-history fs-5"></i>
                    </div>
                </div>
                <div class="text-secondary small" style="font-size: 13px;">
                    Total study time in video class
                </div>
            </div>
        </div>

        <!-- Pending Homework -->
        <div class="col-md-6 col-lg-3">
            <div class="card-modern h-100 p-4 m-0" style="border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.03);">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <div class="text-muted small fw-medium" style="font-size: 15px; color: #374151 !important;">Pending Homework</div>
                        <h2 class="fw-bold text-dark mt-1 mb-0" style="font-size: 32px;">{{ $pendingHomeworkCount }}</h2>
                    </div>
                    <div class="d-flex align-items-center justify-content-center" style="width: 46px; height: 46px; background-color: #fff7ed; color: #ea580c; border-radius: 10px;">
                        <i class="bi bi-journal-text fs-5"></i>
                    </div>
                </div>
                <div class="text-secondary small" style="font-size: 13px;">
                    Total assigned: <strong>{{ $totalHomework }}</strong> homeworks
                </div>
            </div>
        </div>
    </div>

    <!-- Bottom Section: Notice Board & Portals -->
    <div class="row g-4">
        <!-- Notice Board -->
        <div class="col-lg-8">
            <div class="card-modern p-0 overflow-hidden h-100 m-0" style="border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.03);">
                <div class="p-4 bg-white d-flex align-items-center justify-content-between" style="border-bottom: 1px solid #E5E7EB;">
                    <h5 class="fw-bold mb-0 text-dark" style="font-size: 18px; color: #1F2937 !important;">Recent Notices & Updates</h5>
                    <div class="d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background-color: #fff1f2; color: #f43f5e; border-radius: 8px;">
                        <i class="bi bi-megaphone fs-6"></i>
                    </div>
                </div>
                <div class="p-4">
                    <div class="d-flex flex-column gap-3">
                        @forelse($notices ?? [] as $notice)
                            <div class="p-3 border rounded-3 bg-light-subtle">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <h6 class="fw-bold text-dark mb-0">{{ $notice->title }}</h6>
                                    <span class="text-muted small">{{ $notice->created_at->format('d M, Y') }}</span>
                                </div>
                                <p class="text-secondary mb-0 small">{{ $notice->description }}</p>
                            </div>
                        @empty
                            <div class="text-center py-5 text-muted">
                                <i class="bi bi-megaphone fs-1 mb-3 d-block opacity-40"></i>
                                No active notices or announcements found.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Access Portal -->
        <div class="col-lg-4">
            <div class="card-modern p-4 h-100 m-0 d-flex flex-column justify-content-between" style="border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.03);">
                <div>
                    <h5 class="fw-bold mb-4 text-dark" style="font-size: 17px; color: #1F2937 !important;">Quick Access Portals</h5>
                    
                    <div class="d-flex flex-column gap-3">
                        <a href="{{ route('school.video.my_videos') }}" class="btn d-flex align-items-center bg-white border text-decoration-none shadow-sm hover-actions" style="border-color: #E5E7EB !important; border-radius: 8px; height: 62px; padding: 0 20px; transition: transform 0.2s, box-shadow 0.2s;">
                            <div class="d-flex align-items-center justify-content-center me-3" style="width: 38px; height: 38px; background-color: #eff6ff; color: #2563eb; border-radius: 8px;">
                                <i class="bi bi-play-btn fs-5"></i>
                            </div>
                            <div class="text-start">
                                <span class="text-dark d-block fw-bold" style="font-size: 14px; color: #1F2937 !important;">My Video Classes</span>
                                <span class="text-muted" style="font-size: 11px;">Watch recorded & subject lectures</span>
                            </div>
                        </a>
                        
                        <div class="btn d-flex align-items-center bg-white border text-decoration-none shadow-sm opacity-75" style="border-color: #E5E7EB !important; border-radius: 8px; height: 62px; padding: 0 20px; cursor: default;">
                            <div class="d-flex align-items-center justify-content-center me-3" style="width: 38px; height: 38px; background-color: #fdf2f8; color: #db2777; border-radius: 8px;">
                                <i class="bi bi-journal-text fs-5"></i>
                            </div>
                            <div class="text-start">
                                <span class="text-dark d-block fw-bold" style="font-size: 14px; color: #1F2937 !important;">My Homeworks</span>
                                <span class="text-muted" style="font-size: 11px;">Check tasks and assignments</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-4 p-3 rounded bg-light border border-light-subtle text-center text-secondary small">
                    Need support? Contact your class teacher or branch administration.
                </div>
            </div>
        </div>
    </div>

    <style>
        .hover-actions:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.05) !important;
            border-color: var(--primary) !important;
        }
    </style>
@endsection
