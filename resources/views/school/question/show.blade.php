@extends('layouts.school')

@section('title', 'Doubt Discussion - School ERP')

@section('styles')
<style>
    .discussion-card {
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
    }
    .reply-bubble {
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 20px;
        border: 1px solid #e2e8f0;
        position: relative;
    }
    .reply-bubble.teacher-reply {
        background-color: #f0fdf4;
        border-color: #bbf7d0;
        border-left: 5px solid #22c55e;
    }
    .reply-bubble.student-reply {
        background-color: #f8fafc;
        border-color: #e2e8f0;
        border-left: 5px solid #3b82f6;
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
        background-color: var(--primary, #3b82f6);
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
    
    .attachment-preview {
        max-width: 150px;
        max-height: 150px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
    }

    .audio-player-custom {
        max-width: 100%;
        border-radius: 30px;
        background: #f1f5f9;
        padding: 4px;
    }
</style>
@endsection

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Breadcrumbs / Navigation Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4 d-flex justify-content-between align-items-center flex-wrap gap-3" style="border-radius: 12px; background: #fff;">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-1">
                        <li class="breadcrumb-item"><a href="{{ route('school.question.index') }}" class="text-decoration-none fw-semibold">Doubt Board</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Doubt Discussion</li>
                    </ol>
                </nav>
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-chat-left-text text-primary me-2"></i>Doubt Thread Details</h5>
            </div>
            <div>
                <a href="{{ route('school.question.index') }}" class="btn btn-outline-secondary fw-semibold py-2 px-3">
                    <i class="bi bi-arrow-left me-2"></i>Back to Board
                </a>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="col-lg-8">
        <!-- Original Doubt Card -->
        <div class="discussion-card shadow-sm p-4 mb-4">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 48px; height: 48px; font-size: 18px;">
                        {{ strtoupper(substr($question->student->name ?? 'S', 0, 1)) }}
                    </div>
                    <div>
                        <h6 class="fw-bold text-dark mb-0">{{ $question->student->name ?? 'N/A' }}</h6>
                        <small class="text-muted d-block">
                            Class: {{ $question->student->currentAcademic->class->class_name ?? 'N/A' }}
                            @if(isset($question->student->currentAcademic->section))
                                ({{ $question->student->currentAcademic->section->section_name }})
                            @endif
                            | Posted {{ $question->created_at->diffForHumans() }}
                        </small>
                    </div>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    <span class="badge bg-light text-dark border px-2.5 py-1.5 small" style="font-size: 11px;">
                        {{ $question->subject->name ?? 'N/A' }} | {{ $question->category->name ?? 'N/A' }}
                    </span>
                    @if($question->is_private)
                        <span class="badge bg-danger px-2.5 py-1.5"><i class="bi bi-lock-fill me-1"></i>Private</span>
                    @else
                        <span class="badge bg-secondary px-2.5 py-1.5"><i class="bi bi-globe me-1"></i>Public</span>
                    @endif
                </div>
            </div>

            <hr class="text-muted opacity-25">

            <h4 class="fw-bold text-dark mb-3">
                {{ $question->title }}
            </h4>
            
            <p class="text-dark mb-4 style-text" style="white-space: pre-line; line-height: 1.6; font-size: 15px;">
                {{ $question->description }}
            </p>

            <!-- Voice Player if exists -->
            @if($question->voice_path)
                <div class="bg-light rounded p-3 mb-4 d-flex flex-column gap-2 border">
                    <span class="fw-bold text-dark small"><i class="bi bi-mic-fill text-danger me-1"></i>Voice Doubt Recording:</span>
                    <audio controls src="{{ asset($question->voice_path) }}" class="w-100 audio-player-custom"></audio>
                </div>
            @endif

            <!-- Attachments -->
            @if($question->attachments->isNotEmpty())
                <div class="mb-4">
                    <h6 class="fw-bold text-dark mb-2"><i class="bi bi-paperclip text-muted me-1"></i>Attachments ({{ $question->attachments->count() }})</h6>
                    <div class="d-flex flex-wrap gap-3">
                        @foreach($question->attachments as $attach)
                            @if($attach->file_type === 'image')
                                <div class="text-center">
                                    <a href="{{ asset($attach->file_path) }}" target="_blank">
                                        <img src="{{ asset($attach->file_path) }}" class="attachment-preview mb-1 img-thumbnail" alt="{{ $attach->file_name }}">
                                    </a>
                                    <small class="text-muted d-block text-truncate" style="max-width: 150px;">{{ $attach->file_name }}</small>
                                </div>
                            @elseif($attach->file_type === 'pdf')
                                <div class="card p-2 border d-flex align-items-center justify-content-center text-center" style="width: 150px;">
                                    <i class="bi bi-file-earmark-pdf-fill text-danger display-6 mb-1"></i>
                                    <a href="{{ asset($attach->file_path) }}" target="_blank" class="text-decoration-none fw-semibold text-truncate w-100 small">{{ $attach->file_name }}</a>
                                </div>
                            @else
                                <div class="card p-2 border d-flex align-items-center justify-content-center text-center" style="width: 150px;">
                                    <i class="bi bi-file-earmark-fill text-secondary display-6 mb-1"></i>
                                    <a href="{{ asset($attach->file_path) }}" target="_blank" class="text-decoration-none fw-semibold text-truncate w-100 small">{{ $attach->file_name }}</a>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Discussion Replies Thread -->
        <h5 class="fw-bold text-dark mb-3"><i class="bi bi-chat-square-text text-primary me-2"></i>Discussion Thread ({{ $question->replies->count() }})</h5>
        
        <div class="discussion-replies mb-4">
            @forelse($question->replies as $reply)
                @php
                    $isTeacher = !empty($reply->user_id);
                    $bubbleClass = $isTeacher ? 'teacher-reply' : 'student-reply';
                    $roleLabel = $isTeacher ? 'Teacher' : 'Student';
                    $authorName = $isTeacher ? ($reply->user->name ?? 'Staff') : ($reply->student->name ?? 'Student');
                @endphp
                
                <div class="reply-bubble {{ $bubbleClass }} shadow-sm">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge {{ $isTeacher ? 'bg-success' : 'bg-primary' }} text-white px-2 py-1 small" style="font-size: 10px;">
                                {{ $roleLabel }}
                            </span>
                            <span class="fw-bold text-dark small">{{ $authorName }}</span>
                        </div>
                        <small class="text-muted small" style="font-size: 11px;">{{ $reply->created_at->diffForHumans() }}</small>
                    </div>

                    <p class="text-dark mb-3" style="white-space: pre-line; line-height: 1.5; font-size: 14px;">
                        {{ $reply->reply_text }}
                    </p>

                    <!-- Voice Player inside reply -->
                    @if($reply->voice_path)
                        <div class="bg-white rounded p-2 mb-3 border d-flex flex-column gap-1">
                            <span class="fw-bold text-dark small" style="font-size: 11px;"><i class="bi bi-mic text-danger me-1"></i>Voice Reply:</span>
                            <audio controls src="{{ asset($reply->voice_path) }}" class="w-100 audio-player-custom"></audio>
                        </div>
                    @endif

                    <!-- Reply Attachments -->
                    @if($reply->attachments->isNotEmpty())
                        <div class="mt-2 border-top pt-2">
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($reply->attachments as $attach)
                                    @if($attach->file_type === 'image')
                                        <div class="text-center">
                                            <a href="{{ asset($attach->file_path) }}" target="_blank">
                                                <img src="{{ asset($attach->file_path) }}" class="attachment-preview img-thumbnail" style="max-width: 100px; max-height: 100px;" alt="{{ $attach->file_name }}">
                                            </a>
                                            <small class="text-muted d-block text-truncate small" style="max-width: 100px; font-size: 10px;">{{ $attach->file_name }}</small>
                                        </div>
                                    @elseif($attach->file_type === 'pdf')
                                        <div class="card p-1 border d-flex align-items-center justify-content-center text-center bg-white" style="width: 110px;">
                                            <i class="bi bi-file-earmark-pdf-fill text-danger display-6 mb-1" style="font-size: 20px;"></i>
                                            <a href="{{ asset($attach->file_path) }}" target="_blank" class="text-decoration-none fw-semibold text-truncate w-100 small" style="font-size: 9px;">{{ $attach->file_name }}</a>
                                        </div>
                                    @else
                                        <div class="card p-1 border d-flex align-items-center justify-content-center text-center bg-white" style="width: 110px;">
                                            <i class="bi bi-file-earmark-fill text-secondary display-6 mb-1" style="font-size: 20px;"></i>
                                            <a href="{{ asset($attach->file_path) }}" target="_blank" class="text-decoration-none fw-semibold text-truncate w-100 small" style="font-size: 9px;">{{ $attach->file_name }}</a>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            @empty
                <div class="text-center py-4 bg-light rounded border mb-4">
                    <i class="bi bi-chat-right-quote text-muted display-6 mb-2 d-block"></i>
                    <h6 class="text-secondary fw-semibold">No replies posted yet.</h6>
                    <p class="text-muted small mb-0">Use the reply panel below to post answers or query details.</p>
                </div>
            @endforelse
        </div>

        <!-- Reply Form Box -->
        <div class="discussion-card shadow-sm p-4">
            <h5 class="fw-bold text-dark mb-4"><i class="bi bi-reply-fill text-primary me-1"></i>Post a Reply</h5>
            <form id="replyDoubtForm" action="{{ route('school.question.reply', $question->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label text-muted small fw-bold">REPLY MESSAGE</label>
                        <textarea name="reply_text" class="form-control form-control-modern" rows="4" placeholder="Type your reply or explanation here..."></textarea>
                    </div>

                    <!-- Voice Recorder Widget inside Show page -->
                    <div class="col-12">
                        <label class="form-label text-muted small fw-bold">RECORD VOICE REPLY (OPTIONAL)</label>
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
                                <span class="text-secondary fw-semibold small" id="recordStatus">Click mic to record a voice reply (Max: 3 mins)</span>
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

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary px-5 py-2.5 fw-bold" id="submitReplyBtn">
                            <i class="bi bi-send-fill me-2"></i>Submit Reply
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Right Sidebar Controls -->
    <div class="col-lg-4">
        <!-- Doubt Status Card -->
        <div class="card-modern shadow-sm border-0 p-4 mb-4" style="border-radius: 12px; background: #fff;">
            <h6 class="fw-bold text-secondary mb-3">DOUBT DETAILS</h6>
            
            <div class="mb-4">
                <label class="text-muted small fw-bold d-block mb-1">CURRENT STATUS</label>
                @if($question->status === 'solved')
                    <div class="alert alert-success border-success-subtle d-flex align-items-center gap-2 py-2.5 mb-0" role="alert">
                        <i class="bi bi-check-circle-fill text-success fs-5"></i>
                        <span class="fw-bold text-success">SOLVED / RESOLVED</span>
                    </div>
                @elseif($question->status === 'active')
                    <div class="alert alert-warning border-warning-subtle d-flex align-items-center gap-2 py-2.5 mb-0" role="alert">
                        <i class="bi bi-chat-text-fill text-warning fs-5"></i>
                        <span class="fw-bold text-warning-emphasis">IN DISCUSSION</span>
                    </div>
                @else
                    <div class="alert alert-danger border-danger-subtle d-flex align-items-center gap-2 py-2.5 mb-0" role="alert">
                        <i class="bi bi-hourglass-split text-danger fs-5"></i>
                        <span class="fw-bold text-danger">PENDING RESPONSE</span>
                    </div>
                @endif
            </div>

            <!-- Mark as Solved Action -->
            @if($question->status !== 'solved')
                @if($role !== 'Student' || (isset($student) && $question->student_id === $student->id))
                    <div class="mb-4">
                        <form action="{{ route('school.question.resolve', $question->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-success w-100 py-2.5 fw-bold">
                                <i class="bi bi-check-lg me-2"></i>Mark as Solved
                            </button>
                        </form>
                        <small class="text-muted d-block text-center mt-2">Marking as solved indicates this doubt has been fully answered.</small>
                    </div>
                @endif
            @endif

            <div class="border-top pt-3">
                <div class="mb-3">
                    <span class="text-muted small fw-bold d-block">STUDENT PORTAL AUTHOR</span>
                    <span class="text-dark fw-bold d-block">{{ $question->student->name ?? 'N/A' }}</span>
                    <span class="text-secondary small d-block">Roll No: {{ $question->student->roll_no ?? 'N/A' }}</span>
                </div>
                <div class="mb-3">
                    <span class="text-muted small fw-bold d-block">SUBJECT ASSIGNED</span>
                    <span class="text-dark fw-bold">{{ $question->subject->name ?? 'N/A' }}</span>
                </div>
                <div class="mb-0">
                    <span class="text-muted small fw-bold d-block">SUBMITTED CATEGORY</span>
                    <span class="text-dark fw-bold">{{ $question->category->name ?? 'N/A' }}</span>
                </div>
            </div>
        </div>

        <!-- Student Contact Info for Teachers/Staff -->
        @if($role !== 'Student')
            <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
                <h6 class="fw-bold text-secondary mb-3">STUDENT PROFILE</h6>
                <div class="d-flex flex-column gap-2">
                    <div>
                        <span class="text-muted small d-block">Email Address</span>
                        <span class="text-dark fw-semibold small">{{ $question->student->student_email ?: 'N/A' }}</span>
                    </div>
                    <div>
                        <span class="text-muted small d-block">Mobile Contact</span>
                        <span class="text-dark fw-semibold small">{{ $question->student->student_mobile ?: 'N/A' }}</span>
                    </div>
                    <div>
                        <span class="text-muted small d-block">Father Name</span>
                        <span class="text-dark fw-semibold small">{{ $question->student->father_name ?: 'N/A' }}</span>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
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
        
        const replyDoubtForm = document.getElementById('replyDoubtForm');
        const submitReplyBtn = document.getElementById('submitReplyBtn');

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
                    recordStatus.textContent = "Recording voice reply...";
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
            recordStatus.textContent = "Click mic to record a voice reply (Max: 3 mins)";
            playIcon.className = 'bi bi-play-fill';

            recordBtn.classList.remove('d-none');
            playRecordBtn.classList.add('d-none');
            resetRecordBtn.classList.add('d-none');
            stopRecordBtn.classList.add('d-none');
            recordingWave.style.display = 'none';
        });

        // 5. Submit Form via Fetch/AJAX (supports dynamic voice blob upload)
        replyDoubtForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const submitText = submitReplyBtn.innerHTML;
            submitReplyBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Posting...';
            submitReplyBtn.disabled = true;

            const formData = new FormData(replyDoubtForm);
            
            // Append the recorded voice file blob if present
            if (recordedBlob) {
                formData.append('voice_file', recordedBlob, 'doubt_reply_voice.wav');
            }

            fetch(replyDoubtForm.action, {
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
                window.location.reload();
            })
            .catch(err => {
                console.error("Reply Posting Error:", err);
                window.location.reload();
            });
        });
    });
</script>
@endsection
