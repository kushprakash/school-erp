@extends('layouts.school')

@section('title', 'My Video Classes')

@section('content')
    <!-- Header Title and Description -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h3 class="fw-bold text-dark mb-1">My Video Classes</h3>
            <p class="text-muted mb-0">Watch subject lectures, chapters, and track your study progress.</p>
        </div>
        <div class="col-md-4 text-md-end mt-3 mt-md-0">
            <span class="badge bg-light text-secondary border px-3 py-2 fw-medium" style="font-size: 13px; border-radius: 6px;">
                Student: {{ $student->name }}
            </span>
        </div>
    </div>

    <!-- Filters Section -->
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card-modern p-3 m-0" style="border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.02);">
                <form method="GET" action="{{ route('school.video.my_videos') }}" class="row g-2 align-items-center">
                    <!-- Subject Filter -->
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted mb-1">Filter by Subject</label>
                        <select name="subject_id" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">All Subjects</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}" {{ $subjectId == $subject->id ? 'selected' : '' }}>
                                    {{ $subject->subject_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Chapter Filter -->
                    <div class="col-md-4">
                        <label class="form-label small fw-bold text-muted mb-1">Filter by Chapter</label>
                        <select name="chapter" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="">All Chapters</option>
                            @foreach($chapters as $chapter)
                                <option value="{{ $chapter }}" {{ $chapterName == $chapter ? 'selected' : '' }}>
                                    {{ $chapter }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Reset Filters -->
                    <div class="col-md-4 d-flex align-items-end mt-4">
                        @if($subjectId || $chapterName)
                            <a href="{{ route('school.video.my_videos') }}" class="btn btn-outline-secondary btn-sm w-100 fw-medium">
                                <i class="bi bi-x-circle me-1"></i> Reset Filters
                            </a>
                        @else
                            <button type="submit" class="btn btn-primary btn-sm w-100 fw-medium">
                                <i class="bi bi-funnel me-1"></i> Apply Filters
                            </button>
                        @endif
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Video Lectures Grid -->
    <div class="row g-4">
        @forelse($videos as $video)
            @php
                $statusColor = 'bg-secondary';
                $statusText = 'Not Started';
                $percent = 0;
                
                // Estimate watch percentage (assume average video is 10 mins = 600s if duration unknown)
                // For a more exact percentage, if we completed it or watched some, we show it
                if ($video->completed) {
                    $statusColor = 'bg-success';
                    $statusText = 'Completed';
                    $percent = 100;
                } elseif ($video->watch_duration > 0) {
                    $statusColor = 'bg-primary';
                    $statusText = 'In Progress';
                    // Guess 10 mins video length for progress bar if actual not set, cap at 95% until completed
                    $percent = min(95, round(($video->watch_duration / 600) * 100));
                }
            @endphp
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm flex-column justify-content-between" style="border-radius: 12px; overflow: hidden; background-color: #fff; transition: transform 0.2s, box-shadow 0.2s;">
                    <!-- Thumbnail/Placeholder Container with Play Icon -->
                    <div class="position-relative bg-dark text-white d-flex align-items-center justify-content-center" style="height: 180px; background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);">
                        @if($video->video_source === 'bunny_stream')
                            <div class="position-absolute top-2 left-2 m-2 badge bg-info text-white">Bunny Stream</div>
                        @elseif($video->video_source === 'youtube')
                            <div class="position-absolute top-2 left-2 m-2 badge bg-danger text-white">YouTube</div>
                        @elseif($video->video_source === 'vimeo')
                            <div class="position-absolute top-2 left-2 m-2 badge bg-primary text-white">Vimeo</div>
                        @else
                            <div class="position-absolute top-2 left-2 m-2 badge bg-warning text-dark">Direct Upload</div>
                        @endif
                        
                        <!-- Watch percentage badge -->
                        <span class="position-absolute top-0 end-0 m-2 badge {{ $statusColor }}">
                            {{ $statusText }}
                        </span>

                        <!-- Subject badge -->
                        <span class="position-absolute bottom-0 start-0 m-2 badge bg-dark bg-opacity-75">
                            {{ $video->subject->subject_name ?? 'General' }}
                        </span>

                        <!-- Big Play button overlay -->
                        <button class="btn btn-light rounded-circle d-flex align-items-center justify-content-center play-trigger" 
                                data-id="{{ $video->id }}"
                                data-title="{{ $video->title }}"
                                data-source="{{ $video->video_source }}"
                                data-url="{{ $video->video_url }}"
                                data-last-position="{{ $video->last_position }}"
                                style="width: 56px; height: 56px; box-shadow: 0 4px 15px rgba(0,0,0,0.3); transition: transform 0.2s;">
                            <i class="bi bi-play-fill text-primary fs-4"></i>
                        </button>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body p-4 d-flex flex-column justify-content-between">
                        <div>
                            @if($video->chapter_name)
                                <div class="text-primary fw-bold text-uppercase mb-1" style="font-size: 11px; tracking-wider: 0.05em;">
                                    Chapter: {{ $video->chapter_name }}
                                </div>
                            @endif
                            <h5 class="fw-bold text-dark mb-2" style="font-size: 16px; line-height: 1.4;">{{ $video->title }}</h5>
                            <p class="text-secondary mb-3 small" style="display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; text-overflow: ellipsis;">
                                {{ $video->description ?: 'No description provided for this video lecture.' }}
                            </p>
                        </div>

                        <!-- Progress Bar and Details -->
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="text-muted small">Watch Time: <strong>{{ round($video->watch_duration / 60, 1) }} mins</strong></span>
                                <span class="text-muted small fw-semibold">{{ $percent }}%</span>
                            </div>
                            <div class="progress mb-3" style="height: 6px; border-radius: 3px; background-color: #f1f5f9;">
                                <div class="progress-bar {{ $video->completed ? 'bg-success' : 'bg-primary' }}" role="progressbar" style="width: {{ $percent }}%;" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>

                            <button class="btn btn-outline-primary btn-sm w-100 fw-bold play-trigger"
                                    data-id="{{ $video->id }}"
                                    data-title="{{ $video->title }}"
                                    data-source="{{ $video->video_source }}"
                                    data-url="{{ $video->video_url }}"
                                    data-last-position="{{ $video->last_position }}">
                                <i class="bi bi-play-circle me-1"></i> Watch Lecture
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5 text-muted">
                <i class="bi bi-play-btn fs-1 mb-3 d-block opacity-40"></i>
                No video classes are currently assigned to you.
            </div>
        @endforelse
    </div>

    <!-- Video Player Modal -->
    <div class="modal fade" id="studentPlayerModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="studentPlayerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 12px; overflow: hidden;">
                <!-- Modal Header -->
                <div class="modal-header bg-dark text-white border-0 py-3">
                    <h5 class="modal-title fw-bold" id="studentPlayerModalTitle">Video Lecture</h5>
                    <button type="button" class="btn-close btn-close-white" id="closePlayerBtn" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <!-- Modal Body (Iframe/Player) -->
                <div class="modal-body p-0 bg-black position-relative" style="aspect-ratio: 16/9;">
                    <iframe id="modalPlayerIframe" src="" class="w-100 h-100 border-0" allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share" allowfullscreen></iframe>
                </div>

                <!-- Modal Footer -->
                <div class="modal-footer bg-light py-2 px-3 d-flex justify-content-between align-items-center">
                    <div class="text-secondary small">
                        <i class="bi bi-info-circle me-1"></i> Your progress is being tracked automatically.
                    </div>
                    <button type="button" class="btn btn-success btn-sm fw-bold px-3" id="markCompletedBtn">
                        <i class="bi bi-check-circle me-1"></i> Mark as Completed
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const playerModal = new bootstrap.Modal(document.getElementById('studentPlayerModal'));
            const playerIframe = document.getElementById('modalPlayerIframe');
            const playerModalTitle = document.getElementById('studentPlayerModalTitle');
            const markCompletedBtn = document.getElementById('markCompletedBtn');
            const playTriggers = document.querySelectorAll('.play-trigger');

            // Tracking parameters
            let currentVideoId = null;
            let heartbeatInterval = null;
            let elapsedSeconds = 0;
            const HEARTBEAT_SECONDS = 5;

            playTriggers.forEach(btn => {
                btn.addEventListener('click', function() {
                    currentVideoId = this.getAttribute('data-id');
                    const title = this.getAttribute('data-title');
                    const source = this.getAttribute('data-source');
                    const url = this.getAttribute('data-url');
                    const lastPosition = this.getAttribute('data-last-position') || 0;

                    playerModalTitle.textContent = title;
                    
                    let embedUrl = url;
                    if (source === 'youtube') {
                        let videoId = '';
                        const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/;
                        const match = url.match(regExp);
                        if (match && match[2].length === 11) {
                            videoId = match[2];
                        }
                        embedUrl = `https://www.youtube.com/embed/${videoId}?autoplay=1&enablejsapi=1&start=${lastPosition}`;
                    } else if (source === 'vimeo') {
                        let videoId = '';
                        const regExp = /vimeo\.com\/(?:video\/)?([0-9]+)/;
                        const match = url.match(regExp);
                        if (match && match[1]) {
                            videoId = match[1];
                        }
                        embedUrl = `https://player.vimeo.com/video/${videoId}?autoplay=1#t=${lastPosition}s`;
                    } else if (source === 'bunny_stream') {
                        embedUrl = `${url}?autoplay=true`;
                    }

                    playerIframe.setAttribute('src', embedUrl);
                    playerModal.show();

                    // Start Tracking heartbeat
                    elapsedSeconds = 0;
                    if (heartbeatInterval) clearInterval(heartbeatInterval);
                    
                    heartbeatInterval = setInterval(function() {
                        elapsedSeconds += HEARTBEAT_SECONDS;
                        sendProgress(HEARTBEAT_SECONDS, false);
                    }, HEARTBEAT_SECONDS * 1000);
                });
            });

            // Send tracking progress AJAX call
            function sendProgress(duration, completed) {
                if (!currentVideoId) return;

                fetch("{{ route('school.video.track_progress') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        video_class_id: currentVideoId,
                        duration: duration,
                        completed: completed ? 1 : 0
                    })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        console.log(`Tracked ${duration}s. Completed status: ${data.completed}`);
                    }
                })
                .catch(err => console.error("Error logging watch progress:", err));
            }

            // Mark completed button trigger
            markCompletedBtn.addEventListener('click', function() {
                sendProgress(0, true);
                alert("Nice work! You have marked this lecture as completed.");
                playerModal.hide();
                location.reload();
            });

            // Clear player and stop tracking on modal close
            document.getElementById('studentPlayerModal').addEventListener('hidden.bs.modal', function () {
                playerIframe.setAttribute('src', '');
                if (heartbeatInterval) {
                    clearInterval(heartbeatInterval);
                    heartbeatInterval = null;
                }
                
                // Send remaining watched seconds if any
                if (elapsedSeconds % HEARTBEAT_SECONDS !== 0) {
                    const remaining = elapsedSeconds % HEARTBEAT_SECONDS;
                    sendProgress(remaining, false);
                }
                
                currentVideoId = null;
            });

            // PostMessage Listener for Bunny Stream
            window.addEventListener('message', function(event) {
                if (event.origin.includes('mediadelivery.net')) {
                    try {
                        const data = typeof event.data === 'string' ? JSON.parse(event.data) : event.data;
                        if (data && data.event === 'ended') {
                            sendProgress(0, true);
                            location.reload();
                        }
                    } catch (e) {
                        // ignore malformed messages
                    }
                }
            });
        });
    </script>
@endsection
