@extends('layouts.school')

@section('title', $liveClass->title . ' - Live Class')

@section('styles')
<style>
    /* Fullscreen layout for video meeting */
    .sidebar, .navbar-modern, footer {
        display: none !important;
    }
    .main-wrapper {
        margin-left: 0 !important;
        width: 100% !important;
        padding-top: 0 !important;
    }
    .app-wrapper {
        padding: 0 !important;
    }
    .page-container {
        padding: 0 !important;
        margin: 0 !important;
        height: 100vh;
        background-color: #0f172a;
    }

    #live-container {
        width: 100%;
        height: 100vh;
        display: flex;
        flex-direction: row;
        overflow: hidden;
    }

    #video-area {
        flex-grow: 1;
        height: 100%;
        background-color: #000;
        position: relative;
    }

    #chat-area {
        width: 380px;
        height: 100%;
        background-color: #1e293b;
        border-left: 1px solid #334155;
        display: flex;
        flex-direction: column;
        z-index: 10;
    }

    #meetingSDKElement {
        width: 100%;
        height: 100%;
    }

    @media (max-width: 991px) {
        #live-container {
            flex-direction: column;
        }
        #chat-area {
            width: 100%;
            height: 350px;
            border-left: 0;
            border-top: 1px solid #334155;
        }
    }
</style>
@endsection

@section('content')
<!-- Floating Exit Button -->
<div class="position-fixed top-0 end-0 m-3" style="z-index: 999999;">
    <a href="{{ route('school.live.index') }}" class="btn btn-dark btn-sm rounded-pill px-3 py-2 shadow-lg border border-secondary border-opacity-25" id="exitMeetingBtn" onclick="stopAttendanceTracking()">
        <i class="bi bi-box-arrow-left me-1"></i> Exit Lecture
    </a>
</div>

<div id="live-container">
    <div id="video-area">
        @if($liveClass->live_type === 'zoom')
            <!-- Zoom Web Meeting SDK Component Container -->
            <div id="meetingSDKElement"></div>
        @elseif($liveClass->live_type === 'youtube_live')
            <!-- YouTube Live Embedded Player -->
            <div class="w-100 h-100 position-relative">
                <iframe src="https://www.youtube.com/embed/{{ $liveClass->meeting_id }}?autoplay=1&rel=0&modestbranding=1" class="w-100 h-100 border-0" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>
            </div>
        @else
            <!-- Google Meet Fallback -->
            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-white flex-column text-center p-4">
                <i class="bi bi-google-play display-1 text-info mb-4"></i>
                <h3 class="fw-bold">Google Meet Session</h3>
                <p class="text-secondary mb-4">This meeting runs on Google Meet external servers. Access the meeting link below.</p>
                <a href="{{ $liveClass->join_url }}" target="_blank" class="btn btn-info btn-lg px-5 fw-bold text-white"><i class="bi bi-box-arrow-up-right me-2"></i>Open Google Meet Link</a>
            </div>
        @endif
    </div>

    @if($liveClass->live_type === 'youtube_live')
        <!-- YouTube Live Chat Side Panel -->
        <div id="chat-area">
            <div class="p-3 border-bottom border-secondary border-opacity-20 d-flex justify-content-between align-items-center bg-dark text-white">
                <h6 class="fw-bold mb-0 text-truncate"><i class="bi bi-chat-dots text-danger me-2"></i>Live Chat</h6>
                <span class="badge bg-danger">Youtube Stream</span>
            </div>
            <div class="flex-grow-1">
                <iframe src="https://www.youtube.com/live_chat?v={{ $liveClass->meeting_id }}&embed_domain={{ request()->getHost() }}" class="w-100 h-100 border-0"></iframe>
            </div>
        </div>
    @elseif($liveClass->live_type === 'zoom')
        <!-- Zoom Info Panel -->
        <div id="chat-area">
            <div class="p-3 border-bottom border-secondary border-opacity-20 bg-dark text-white">
                <h6 class="fw-bold mb-1 text-truncate"><i class="bi bi-camera-video text-primary me-2"></i>Meeting Details</h6>
                <p class="text-secondary small mb-0">{{ $liveClass->class->name ?? '' }} | {{ $liveClass->subject->name ?? '' }}</p>
            </div>
            <div class="p-4 text-white flex-grow-1 overflow-auto">
                <h5 class="fw-bold mb-3">{{ $liveClass->title }}</h5>
                <p class="text-secondary small mb-4">{{ $liveClass->description ?: 'No lecture details provided.' }}</p>
                
                <div class="bg-dark rounded p-3 text-secondary small mb-4">
                    <div class="mb-2"><i class="bi bi-person text-primary me-2"></i>Host: <strong>{{ $liveClass->teacher->name }}</strong></div>
                    <div class="mb-2"><i class="bi bi-clock text-primary me-2"></i>Scheduled: <strong>{{ $liveClass->start_time->format('h:i A') }}</strong></div>
                    <div><i class="bi bi-hourglass-split text-primary me-2"></i>Duration: <strong>{{ $liveClass->duration }} mins</strong></div>
                </div>

                <div class="alert alert-secondary border-0 bg-secondary bg-opacity-10 text-secondary small">
                    <i class="bi bi-shield-check me-2"></i> Live class runs inside our secure portal. Dynamic attendance logging is active.
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
@if($liveClass->live_type === 'zoom')
    <!-- Zoom Web SDK Script -->
    <script src="https://source.zoom.us/zoom-meeting-embedded-3.8.0.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const client = ZoomMtgEmbedded.createClient();
            let meetingSDKElement = document.getElementById('meetingSDKElement');

            client.init({
                zoomAppRoot: meetingSDKElement,
                language: 'en-US',
                customize: {
                    video: {
                        isDynamicLayout: true,
                    }
                }
            }).then(() => {
                client.join({
                    sdkKey: "{{ $apiKey }}",
                    signature: "{{ $signature }}",
                    meetingNumber: "{{ $liveClass->meeting_id }}",
                    password: "{{ $liveClass->meeting_password }}",
                    userName: "{{ $userName }}",
                    userEmail: "{{ $userEmail }}"
                }).then(() => {
                    console.log('Successfully joined Zoom meeting Component View');
                }).catch((error) => {
                    console.error('Error joining meeting:', error);
                    alert('Zoom Joint Error: ' + JSON.stringify(error));
                });
            }).catch((error) => {
                console.error('Error initializing Zoom SDK Component View:', error);
            });
        });
    </script>
@endif

<!-- Attendance Heartbeat Script -->
<script>
    let attendanceTimer = null;
    const PING_INTERVAL_SECONDS = 30;

    function startAttendanceTracking() {
        @if($role === 'Student')
            // Heartbeat ping every 30 seconds
            attendanceTimer = setInterval(function() {
                fetch("{{ route('school.live.track_attendance') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        live_class_id: "{{ $liveClass->id }}",
                        ping_duration: PING_INTERVAL_SECONDS
                    })
                })
                .then(res => res.json())
                .then(data => {
                    console.log(`Tracked attendance heartbeat: ${PING_INTERVAL_SECONDS}s`);
                })
                .catch(err => console.error("Error logging attendance heartbeat:", err));
            }, PING_INTERVAL_SECONDS * 1000);
            
            // Immediate ping on joining
            fetch("{{ route('school.live.track_attendance') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    live_class_id: "{{ $liveClass->id }}",
                    ping_duration: 5 // log first 5 seconds
                })
            });
        @endif
    }

    function stopAttendanceTracking() {
        if (attendanceTimer) {
            clearInterval(attendanceTimer);
            attendanceTimer = null;
        }
    }

    // Start tracking on load
    startAttendanceTracking();
</script>
@endsection
