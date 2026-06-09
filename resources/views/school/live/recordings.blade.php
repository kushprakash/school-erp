@extends('layouts.school')

@section('title', 'Class Recordings - School ERP')

@section('content')
<div class="row g-4 animate-slide-up">
    @if($role !== 'Student')
        <!-- Teacher/Admin Add Recording Panel -->
        <div class="col-md-4">
            <div class="card-modern">
                <h5 class="fw-bold text-dark mb-4"><i class="bi bi-file-earmark-play text-primary me-2"></i>Add Class Recording</h5>
                <form action="{{ route('school.live.recordings.store') }}" method="POST" class="row g-3">
                    @csrf
                    <div class="col-12">
                        <label class="form-label text-muted small fw-bold">SELECT LIVE LECTURE</label>
                        <select name="live_class_id" class="form-select form-control-modern" required>
                            <option value="" disabled selected>Choose Lecture...</option>
                            @foreach($liveClasses as $lc)
                                <option value="{{ $lc->id }}">{{ $lc->title }} ({{ $lc->start_time->format('d M') }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-muted small fw-bold">RECORDING TITLE</label>
                        <input type="text" name="title" class="form-control form-control-modern" placeholder="e.g. Physics Session 2 - Thermodynamics" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-muted small fw-bold">VIDEO SOURCE</label>
                        <select name="video_source" class="form-select form-control-modern" required>
                            <option value="bunny_stream">Bunny Stream Playback</option>
                            <option value="youtube">YouTube Video</option>
                            <option value="vimeo">Vimeo Video</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-muted small fw-bold">RECORDING URL</label>
                        <input type="url" name="video_url" class="form-control form-control-modern" placeholder="https://..." required>
                    </div>
                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary w-100 py-2.5 fw-bold"><i class="bi bi-cloud-upload me-2"></i>Save Recording</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- Recordings List -->
    <div class="{{ $role === 'Student' ? 'col-12' : 'col-md-8' }}">
        <div class="row g-4">
            @forelse($recordings as $rec)
                <div class="col-md-6 col-lg-6">
                    <div class="card-modern h-100 p-0 overflow-hidden shadow-sm border-0 flex-column justify-content-between" style="border-radius: 12px; display: flex;">
                        <!-- Video Thumbnail overlay mockup -->
                        <div class="position-relative bg-dark d-flex align-items-center justify-content-center" style="height: 180px; background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
                            <span class="position-absolute top-0 start-0 m-3 badge bg-primary">
                                {{ ucfirst(str_replace('_', ' ', $rec->video_source)) }}
                            </span>
                            
                            <!-- Big Play button overlay -->
                            <button class="btn btn-light rounded-circle d-flex align-items-center justify-content-center play-recording-btn" 
                                    data-url="{{ $rec->video_url }}"
                                    data-title="{{ $rec->title }}"
                                    data-source="{{ $rec->video_source }}"
                                    style="width: 56px; height: 56px; box-shadow: 0 4px 15px rgba(0,0,0,0.3); transition: transform 0.2s;">
                                <i class="bi bi-play-fill text-dark fs-4"></i>
                            </button>
                        </div>

                        <!-- Details Body -->
                        <div class="p-4 flex-grow-1 d-flex flex-column justify-content-between">
                            <div>
                                <span class="badge bg-light text-muted border px-2 py-1 small mb-2">
                                    Class: {{ $rec->liveClass->class->name ?? 'N/A' }} | Subject: {{ $rec->liveClass->subject->name ?? 'N/A' }}
                                </span>
                                <h6 class="fw-bold text-dark mb-1 text-truncate" title="{{ $rec->title }}">{{ $rec->title }}</h6>
                                <p class="text-secondary small mb-3">Live Session Date: {{ $rec->liveClass->start_time->format('d M, Y') }}</p>
                            </div>

                            <div class="border-top pt-3 d-flex justify-content-between align-items-center mt-auto">
                                <span class="text-muted small">By: {{ $rec->liveClass->teacher->name ?? 'Staff' }}</span>
                                @if($role !== 'Student')
                                    <form action="{{ route('school.live.recordings.delete', $rec->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this recording?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm border bg-light text-danger">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="card-modern py-5">
                        <i class="bi bi-film text-muted display-3 mb-3 d-block"></i>
                        <h5 class="fw-bold text-dark">No Recordings Found</h5>
                        <p class="text-secondary small">Class recordings will appear here once linked by your teacher.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>

<!-- Video Playback Modal -->
<div class="modal fade" id="playbackModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark border-0 shadow-lg text-white">
            <div class="modal-header border-0 pb-0 bg-dark text-white d-flex align-items-center justify-content-between p-3">
                <h5 class="modal-title fw-bold text-truncate" id="playbackModalTitle">Lecture Playback</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" id="closePlaybackBtn"></button>
            </div>
            <div class="modal-body p-0">
                <div class="ratio ratio-16x9">
                    <iframe id="playbackIframe" src="" title="Video Player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const playBtns = document.querySelectorAll('.play-recording-btn');
        const playbackModal = new bootstrap.Modal(document.getElementById('playbackModal'));
        const playbackIframe = document.getElementById('playbackIframe');
        const playbackModalTitle = document.getElementById('playbackModalTitle');

        playBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const url = this.getAttribute('data-url');
                const title = this.getAttribute('data-title');
                const source = this.getAttribute('data-source');
                
                playbackModalTitle.textContent = title;
                
                let embedUrl = url;
                if (source === 'youtube') {
                    let videoId = '';
                    const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/;
                    const match = url.match(regExp);
                    if (match && match[2].length === 11) {
                        videoId = match[2];
                    }
                    embedUrl = `https://www.youtube.com/embed/${videoId}?autoplay=1`;
                } else if (source === 'vimeo') {
                    let videoId = '';
                    const regExp = /vimeo\.com\/(?:video\/)?([0-9]+)/;
                    const match = url.match(regExp);
                    if (match && match[1]) {
                        videoId = match[1];
                    }
                    embedUrl = `https://player.vimeo.com/video/${videoId}?autoplay=1`;
                } else if (source === 'bunny_stream') {
                    embedUrl = `${url}?autoplay=true`;
                }

                playbackIframe.setAttribute('src', embedUrl);
                playbackModal.show();
            });
        });

        // Clear iframe src on close to stop playback
        document.getElementById('playbackModal').addEventListener('hidden.bs.modal', function () {
            playbackIframe.setAttribute('src', '');
        });
    });
</script>
@endsection
