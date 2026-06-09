@extends('layouts.school')

@section('title', 'Doubt Board - School ERP')

@section('styles')
<style>
    .doubt-card {
        border-radius: 12px;
        background: #ffffff;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border: 1px solid #e2e8f0;
    }
    .doubt-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
    }
    .voice-recorder-box {
        background: #f8fafc;
        border: 2px dashed #cbd5e1;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
    }
    .recorder-btn {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        transition: all 0.3s;
        cursor: pointer;
    }
    .recording-wave {
        display: none;
        align-items: center;
        justify-content: center;
        gap: 4px;
        height: 30px;
    }
    .wave-bar {
        width: 3px;
        height: 15px;
        background-color: var(--primary);
        animation: pulse 1s ease-in-out infinite;
        border-radius: 2px;
    }
    .wave-bar:nth-child(2) { animation-delay: 0.2s; height: 25px; }
    .wave-bar:nth-child(3) { animation-delay: 0.4s; height: 10px; }
    .wave-bar:nth-child(4) { animation-delay: 0.6s; height: 20px; }
    .wave-bar:nth-child(5) { animation-delay: 0.8s; height: 15px; }

    @keyframes pulse {
        0%, 100% { transform: scaleY(1); }
        50% { transform: scaleY(2); }
    }
</style>
@endsection

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Doubt Board Filter -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-patch-question text-primary me-2"></i>Doubt Board / Question Desk</h5>
                @if($role === 'Student')
                    <button type="button" class="btn btn-primary fw-bold py-2.5 px-4" data-bs-toggle="modal" data-bs-target="#askDoubtModal">
                        <i class="bi bi-plus-circle-fill me-2"></i>Ask a Doubt
                    </button>
                @endif
            </div>

            <form action="{{ route('school.question.index') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">SUBJECT</label>
                    <select name="subject_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="">All Subjects</option>
                        @foreach($subjects as $sub)
                            <option value="{{ $sub->id }}" {{ request('subject_id') == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">CATEGORY</label>
                    <select name="category_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">STATUS</label>
                    <select name="status" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="">All Doubts</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>In Discussion</option>
                        <option value="solved" {{ request('status') === 'solved' ? 'selected' : '' }}>Solved</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-outline-primary w-100 py-2.5 fw-bold"><i class="bi bi-funnel me-2"></i>Filter Feed</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Doubts Grid -->
    <div class="col-12">
        <div class="row g-4">
            @forelse($questions as $q)
                <div class="col-md-6 col-lg-4">
                    <div class="doubt-card h-100 p-4 shadow-sm d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-light text-dark border px-2.5 py-1.5 small" style="font-size: 11px;">
                                    {{ $q->subject->name ?? 'N/A' }} | {{ $q->category->name ?? 'N/A' }}
                                </span>
                                @if($q->status === 'solved')
                                    <span class="badge bg-success px-2.5 py-1.5"><i class="bi bi-check-circle-fill me-1"></i>Solved</span>
                                @elseif($q->status === 'active')
                                    <span class="badge bg-warning text-dark px-2.5 py-1.5"><i class="bi bi-chat-text-fill me-1"></i>Active Discussion</span>
                                @else
                                    <span class="badge bg-danger text-white px-2.5 py-1.5"><i class="bi bi-hourglass-split me-1"></i>Pending</span>
                                @endif
                            </div>

                            <h5 class="fw-bold text-dark mb-2 text-truncate-2" style="font-size: 16px; line-height: 1.4;">
                                @if($q->is_private)
                                    <i class="bi bi-lock-fill text-danger me-1" title="Private Doubt"></i>
                                @endif
                                {{ $q->title }}
                            </h5>
                            <p class="text-secondary small mb-3 text-truncate-3" style="font-size: 13px;">
                                {{ $q->description ?: 'Voice description attached.' }}
                            </p>

                            @if($q->voice_path)
                                <div class="bg-light rounded p-2 mb-3 d-flex align-items-center gap-2">
                                    <i class="bi bi-mic text-primary fs-5"></i>
                                    <span class="text-muted small">Voice Doubt Included</span>
                                </div>
                            @endif
                        </div>

                        <div class="border-top pt-3 mt-auto d-flex justify-content-between align-items-center">
                            <div class="d-flex align-items-center gap-2">
                                <div class="bg-secondary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center text-secondary font-bold" style="width: 32px; height: 32px; font-size: 12px;">
                                    {{ strtoupper(substr($q->student->name ?? 'S', 0, 1)) }}
                                </div>
                                <div style="font-size: 12px;">
                                    <span class="fw-semibold text-dark">{{ $q->student->name ?? 'N/A' }}</span>
                                    <span class="text-muted d-block" style="font-size: 10px;">{{ $q->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            <a href="{{ route('school.question.show', $q->id) }}" class="btn btn-outline-primary btn-sm px-3 fw-bold">View Thread</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="card-modern py-5 bg-white shadow-sm border-0" style="border-radius: 12px;">
                        <i class="bi bi-patch-question-fill text-muted display-3 mb-3 d-block"></i>
                        <h5 class="fw-bold text-dark">Doubt Board is Empty</h5>
                        <p class="text-secondary small">There are no doubt questions posted in this category at this time.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@section('modals')
@if($role === 'Student')
    <!-- Ask Doubt Modal -->
    <div class="modal fade" id="askDoubtModal" tabindex="-1" aria-labelledby="askDoubtModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
                <div class="modal-header bg-dark text-white p-4">
                    <h5 class="modal-title fw-bold" id="askDoubtModalLabel"><i class="bi bi-patch-question-fill me-2"></i>Ask a Doubt Question</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" id="closeDoubtModalBtn"></button>
                </div>
                
                <form id="askDoubtForm" action="{{ route('school.question.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">SUBJECT</label>
                                <select name="subject_id" class="form-select form-control-modern" required>
                                    <option value="" disabled selected>Choose Subject...</option>
                                    @foreach($subjects as $sub)
                                        <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">CATEGORY</label>
                                <select name="category_id" class="form-select form-control-modern" required>
                                    <option value="" disabled selected>Choose Category...</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small fw-bold">QUESTION TITLE</label>
                                <input type="text" name="title" class="form-control form-control-modern" placeholder="e.g. Need help resolving linear equation values" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small fw-bold">DESCRIPTION (TEXT)</label>
                                <textarea name="description" class="form-control form-control-modern" rows="3" placeholder="Provide details of your doubt..."></textarea>
                            </div>
                            
                            <!-- Voice Recorder Widget -->
                            <div class="col-12">
                                <label class="form-label text-muted small fw-bold">RECORD VOICE QUESTION (OPTIONAL)</label>
                                <div class="voice-recorder-box">
                                    <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap">
                                        <div class="recorder-btn bg-primary text-white" id="recordBtn" title="Start Recording">
                                            <i class="bi bi-mic-fill" id="micIcon"></i>
                                        </div>
                                        <div class="recorder-btn bg-danger text-white d-none" id="stopRecordBtn" title="Stop Recording">
                                            <i class="bi bi-stop-fill"></i>
                                        </div>
                                        <div class="recorder-btn bg-warning text-dark d-none" id="playRecordBtn" title="Preview Recording">
                                            <i class="bi bi-play-fill" id="playIcon"></i>
                                        </div>
                                        <div class="recorder-btn bg-secondary text-white d-none" id="resetRecordBtn" title="Delete & Re-record">
                                            <i class="bi bi-trash-fill"></i>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <span class="text-secondary fw-semibold small" id="recordStatus">Click mic to record a voice doubt (Max: 3 mins)</span>
                                        <span class="text-danger fw-bold d-block mt-1" id="recordTimer">00:00</span>
                                    </div>

                                    <div class="recording-wave mt-2" id="recordingWave">
                                        <div class="wave-bar"></div>
                                        <div class="wave-bar"></div>
                                        <div class="wave-bar"></div>
                                        <div class="wave-bar"></div>
                                        <div class="wave-bar"></div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label text-muted small fw-bold">ATTACHMENTS (PDF, IMAGES)</label>
                                <input type="file" name="files[]" class="form-control form-control-modern" accept="image/*,application/pdf" multiple>
                            </div>
                            <div class="col-12 mt-2">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" role="switch" id="isPrivateSwitch" name="is_private" value="1">
                                    <label class="form-check-label fw-bold text-dark" for="isPrivateSwitch">Mark as Private (Visible only to teachers)</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="modal-footer border-top bg-light p-3" style="border-radius: 0 0 16px 16px;">
                        <button type="button" class="btn btn-outline-secondary px-4 py-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4 py-2 fw-bold" id="submitDoubtBtn">Post Doubt</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
@endsection

@section('scripts')
@if($role === 'Student')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        let mediaRecorder = null;
        let audioChunks = [];
        let recordedBlob = null;
        let recordInterval = null;
        let recordSeconds = 0;
        let previewAudio = null;

        const recordBtn = document.getElementById('recordBtn');
        const stopRecordBtn = document.getElementById('stopRecordBtn');
        const playRecordBtn = document.getElementById('playRecordBtn');
        const resetRecordBtn = document.getElementById('resetRecordBtn');
        const recordStatus = document.getElementById('recordStatus');
        const recordTimer = document.getElementById('recordTimer');
        const recordingWave = document.getElementById('recordingWave');
        const micIcon = document.getElementById('micIcon');
        const playIcon = document.getElementById('playIcon');
        
        const askDoubtForm = document.getElementById('askDoubtForm');
        const submitDoubtBtn = document.getElementById('submitDoubtBtn');

        // Check compatibility
        if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
            recordStatus.textContent = "Audio recording not supported on this browser.";
            recordBtn.classList.add('bg-secondary');
            recordBtn.style.cursor = 'not-allowed';
        }

        // Format Seconds to MM:SS
        function formatTime(sec) {
            let m = Math.floor(sec / 60);
            let s = sec % 60;
            return (m < 10 ? '0' + m : m) + ':' + (s < 10 ? '0' + s : s);
        }

        // 1. Record Action
        recordBtn.addEventListener('click', function() {
            if (mediaRecorder && mediaRecorder.state === 'recording') return;
            
            navigator.mediaDevices.getUserMedia({ audio: true })
                .then(stream => {
                    audioChunks = [];
                    mediaRecorder = new MediaRecorder(stream);
                    
                    mediaRecorder.addEventListener('dataavailable', event => {
                        audioChunks.push(event.data);
                    });

                    mediaRecorder.addEventListener('stop', () => {
                        recordedBlob = new Blob(audioChunks, { type: 'audio/wav' });
                        recordStatus.textContent = "Recording captured successfully!";
                        
                        // Show play & delete buttons
                        playRecordBtn.classList.remove('d-none');
                        resetRecordBtn.classList.remove('d-none');
                        recordBtn.classList.add('d-none');
                    });

                    mediaRecorder.start();
                    
                    // Update UI state
                    recordSeconds = 0;
                    recordTimer.textContent = "00:00";
                    recordStatus.textContent = "Recording voice doubt...";
                    recordingWave.style.display = 'flex';
                    stopRecordBtn.classList.remove('d-none');
                    recordBtn.classList.add('d-none');

                    recordInterval = setInterval(() => {
                        recordSeconds++;
                        recordTimer.textContent = formatTime(recordSeconds);
                        if (recordSeconds >= 180) { // Limit 3 mins
                            stopRecordBtn.click();
                        }
                    }, 1000);
                })
                .catch(err => {
                    console.error("Microphone access denied:", err);
                    alert("Unable to access microphone. Please check permission settings.");
                });
        });

        // 2. Stop Action
        stopRecordBtn.addEventListener('click', function() {
            if (mediaRecorder && mediaRecorder.state === 'recording') {
                mediaRecorder.stop();
                // Stop microphone track usage to release recording lock
                mediaRecorder.stream.getTracks().forEach(track => track.stop());
            }
            clearInterval(recordInterval);
            recordingWave.style.display = 'none';
            stopRecordBtn.classList.add('d-none');
        });

        // 3. Play Preview Action
        playRecordBtn.addEventListener('click', function() {
            if (!recordedBlob) return;

            if (previewAudio && !previewAudio.paused) {
                previewAudio.pause();
                playIcon.className = 'bi bi-play-fill';
                recordStatus.textContent = "Playback paused.";
            } else {
                const audioUrl = URL.createObjectURL(recordedBlob);
                previewAudio = new Audio(audioUrl);
                playIcon.className = 'bi bi-pause-fill';
                recordStatus.textContent = "Playing recording preview...";
                previewAudio.play();

                previewAudio.addEventListener('ended', () => {
                    playIcon.className = 'bi bi-play-fill';
                    recordStatus.textContent = "Preview completed.";
                });
            }
        });

        // 4. Delete & Reset Action
        resetRecordBtn.addEventListener('click', function() {
            if (previewAudio) {
                previewAudio.pause();
                previewAudio = null;
            }
            recordedBlob = null;
            audioChunks = [];
            recordSeconds = 0;
            recordTimer.textContent = "00:00";
            recordStatus.textContent = "Click mic to record a voice doubt (Max: 3 mins)";
            playIcon.className = 'bi bi-play-fill';

            recordBtn.classList.remove('d-none');
            playRecordBtn.classList.add('d-none');
            resetRecordBtn.classList.add('d-none');
            stopRecordBtn.classList.add('d-none');
            recordingWave.style.display = 'none';
        });

        // 5. Submit Form via Fetch/AJAX (supports dynamic voice blob upload)
        askDoubtForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const submitText = submitDoubtBtn.innerHTML;
            submitDoubtBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Posting...';
            submitDoubtBtn.disabled = true;

            const formData = new FormData(askDoubtForm);
            
            // Append the recorded voice file blob if present
            if (recordedBlob) {
                formData.append('voice_file', recordedBlob, 'doubt_voice.wav');
            }

            fetch(askDoubtForm.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(res => {
                if (res.redirected) {
                    window.location.href = res.url;
                    return;
                }
                return res.json().catch(() => ({}));
            })
            .then(data => {
                // If it redirect to URL, handled. If json response:
                window.location.reload();
            })
            .catch(err => {
                console.error("Doubt Posting Error:", err);
                window.location.reload();
            });
        });
    });
</script>
@endif
@endsection
