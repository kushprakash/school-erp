@extends('layouts.school')

@section('title', 'Video Library - School ERP')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Filters and Action Header -->
    <div class="col-12">
        <div class="card-modern">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-play-btn text-primary me-2"></i>Recorded Video Classes</h5>
                <button class="btn btn-primary px-4 py-2.5 fw-bold" data-bs-toggle="modal" data-bs-target="#addVideoModal">
                    <i class="bi bi-plus-lg me-2"></i>Add Recorded Video
                </button>
            </div>

            <form action="{{ route('school.video.library') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">CLASS</label>
                    <select name="class_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="">All Classes</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}" {{ $classId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">SUBJECT</label>
                    <select name="subject_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="">All Subjects</option>
                        @foreach($subjects as $s)
                            <option value="{{ $s->id }}" {{ $subjectId == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">CATEGORY</label>
                    <select name="category_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-outline-secondary w-100 py-2.5"><i class="bi bi-funnel me-2"></i>Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Video Grid -->
    <div class="col-12">
        <div class="row g-4">
            @forelse($videos as $video)
                <div class="col-md-4 col-sm-6">
                    <div class="card-modern h-100 p-0 overflow-hidden shadow-sm hover-shadow border-0">
                        <!-- Video Thumbnail Mockup -->
                        <div class="position-relative bg-dark d-flex align-items-center justify-content-center" style="height: 180px;">
                            @if($video->video_source === 'youtube' && $video->video_id)
                                <img src="https://img.youtube.com/vi/{{ $video->video_id }}/0.jpg" class="w-100 h-100 object-fit-cover opacity-75" alt="Thumbnail">
                            @else
                                <div class="w-100 h-100 bg-gradient-dark d-flex align-items-center justify-content-center text-white-50" style="background: linear-gradient(135deg, #1e293b, #0f172a);">
                                    <i class="bi bi-play-circle" style="font-size: 3rem;"></i>
                                </div>
                            @endif
                            <div class="position-absolute top-0 start-0 m-3">
                                <span class="badge bg-primary text-white px-2 py-1.5 small">{{ ucfirst(str_replace('_', ' ', $video->video_source)) }}</span>
                            </div>
                            <!-- Play Overlay Button -->
                            <button class="btn btn-light rounded-circle shadow-lg position-absolute play-btn" 
                                    style="width: 55px; height: 55px; display: flex; align-items: center; justify-content: center; left: 50%; top: 50%; transform: translate(-50%, -50%);"
                                    data-url="{{ $video->video_url }}" 
                                    data-title="{{ $video->title }}"
                                    data-source="{{ $video->video_source }}">
                                <i class="bi bi-play-fill text-dark fs-4"></i>
                            </button>
                        </div>

                        <!-- Card Content -->
                        <div class="p-4">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="badge bg-light text-dark border px-2 py-1 small">{{ $video->class->name ?? 'N/A' }} | {{ $video->subject->name ?? 'N/A' }}</span>
                                @if($video->category)
                                    <span class="text-primary small fw-semibold"><i class="bi bi-tag-fill me-1"></i>{{ $video->category->name }}</span>
                                @endif
                            </div>
                            <h6 class="fw-bold text-dark mb-1 text-truncate" title="{{ $video->title }}">{{ $video->title }}</h6>
                            @if($video->chapter_name)
                                <p class="text-muted small mb-2"><i class="bi bi-journal-text me-1"></i>Chapter: {{ $video->chapter_name }}</p>
                            @endif
                            <p class="text-secondary small mb-3 text-truncate-2">{{ $video->description ?: 'No description provided.' }}</p>

                            @if($video->playlist)
                                <div class="bg-light rounded p-2 mb-3 d-flex align-items-center gap-2">
                                    <i class="bi bi-music-note-list text-primary"></i>
                                    <span class="small text-dark text-truncate">Playlist: {{ $video->playlist->name }}</span>
                                </div>
                            @endif

                            <div class="border-top pt-3 d-flex justify-content-between align-items-center">
                                <span class="text-muted small">Order: {{ $video->sort_order }}</span>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-outline-primary btn-sm bg-light text-primary" data-bs-toggle="modal" data-bs-target="#editVideoModal{{ $video->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="{{ route('school.video.library.delete', $video->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this recorded class?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm bg-light text-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="card-modern py-5">
                        <i class="bi bi-camera-video text-muted display-4 mb-3 d-block"></i>
                        <h5 class="fw-bold text-dark">No Recorded Classes Found</h5>
                        <p class="text-secondary small">Add a new recorded lecture or adjust filter criteria to view results.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection

@section('modals')
<!-- Add Video Modal -->
<div class="modal fade text-start" id="addVideoModal" tabindex="-1" aria-labelledby="addVideoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white">
                <h5 class="modal-title fw-bold" id="addVideoModalLabel"><i class="bi bi-camera-video me-2"></i>Add Recorded Video Class</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.video.library.store') }}" method="POST" enctype="multipart/form-data" class="upload-loading-form">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">CLASS</label>
                            <select name="class_id" class="form-select form-control-modern" required>
                                <option value="" disabled selected>Choose Class...</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">SUBJECT</label>
                            <select name="subject_id" class="form-select form-control-modern" required>
                                <option value="" disabled selected>Choose Subject...</option>
                                @foreach($subjects as $s)
                                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">CATEGORY (OPTIONAL)</label>
                            <select name="category_id" class="form-select form-control-modern">
                                <option value="">Select Category...</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">PLAYLIST (OPTIONAL)</label>
                            <select name="playlist_id" class="form-select form-control-modern">
                                <option value="">Select Playlist...</option>
                                @foreach($playlists as $p)
                                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label text-muted small fw-bold">VIDEO TITLE</label>
                            <input type="text" name="title" class="form-control form-control-modern" placeholder="e.g. Introduction to Thermodynamics" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-muted small fw-bold">CHAPTER NAME / NO.</label>
                            <input type="text" name="chapter_name" class="form-control form-control-modern" placeholder="e.g. Chapter 4">
                        </div>
                        <div class="col-12">
                            <label class="form-label text-muted small fw-bold">DESCRIPTION</label>
                            <textarea name="description" class="form-control form-control-modern" rows="3" placeholder="Brief description of the recorded class..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">VIDEO SOURCE</label>
                            <select name="video_source" id="add_video_source" class="form-select form-control-modern" required>
                                <option value="bunny_stream">Bunny Stream Upload</option>
                                <option value="youtube">YouTube URL</option>
                                <option value="vimeo">Vimeo URL</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">SORT ORDER</label>
                            <input type="number" name="sort_order" class="form-control form-control-modern" value="0">
                        </div>
                        <div class="col-12" id="url_container" style="display: none;">
                            <label class="form-label text-muted small fw-bold">VIDEO URL (YOUTUBE / VIMEO)</label>
                            <input type="url" name="video_url" id="add_video_url" class="form-control form-control-modern" placeholder="https://www.youtube.com/watch?v=...">
                        </div>
                        <div class="col-12" id="file_container">
                            <label class="form-label text-muted small fw-bold">UPLOAD VIDEO FILE (BUNNY STREAM API)</label>
                            <input type="file" name="video_file" id="add_video_file" class="form-control form-control-modern" accept="video/*">
                            <div class="form-text text-muted">Supports MP4, MOV, AVI (max 100MB). Video will automatically transcode and host on Bunny Stream pull zones.</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top bg-light p-3">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold"><i class="bi bi-cloud-upload me-2"></i>Save Recorded Video</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Video Modals -->
@foreach($videos as $video)
    <div class="modal fade text-start" id="editVideoModal{{ $video->id }}" tabindex="-1" aria-labelledby="editVideoModalLabel{{ $video->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title fw-bold" id="editVideoModalLabel{{ $video->id }}"><i class="bi bi-pencil-square me-2"></i>Edit Recorded Video Class</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('school.video.library.update', $video->id) }}" method="POST" enctype="multipart/form-data" class="upload-loading-form">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">CLASS</label>
                                <select name="class_id" class="form-select form-control-modern" required>
                                    @foreach($classes as $c)
                                        <option value="{{ $c->id }}" {{ $video->class_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">SUBJECT</label>
                                <select name="subject_id" class="form-select form-control-modern" required>
                                    @foreach($subjects as $s)
                                        <option value="{{ $s->id }}" {{ $video->subject_id == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">CATEGORY (OPTIONAL)</label>
                                <select name="category_id" class="form-select form-control-modern">
                                    <option value="">Select Category...</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ $video->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">PLAYLIST (OPTIONAL)</label>
                                <select name="playlist_id" class="form-select form-control-modern">
                                    <option value="">Select Playlist...</option>
                                    @foreach($playlists as $p)
                                        <option value="{{ $p->id }}" {{ $video->playlist_id == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label text-muted small fw-bold">VIDEO TITLE</label>
                                <input type="text" name="title" class="form-control form-control-modern" value="{{ $video->title }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label text-muted small fw-bold">CHAPTER NAME / NO.</label>
                                <input type="text" name="chapter_name" class="form-control form-control-modern" value="{{ $video->chapter_name }}">
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small fw-bold">DESCRIPTION</label>
                                <textarea name="description" class="form-control form-control-modern" rows="3">{{ $video->description }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">VIDEO SOURCE</label>
                                <select name="video_source" id="edit_video_source_{{ $video->id }}" class="form-select form-control-modern" required onchange="toggleEditFields({{ $video->id }})">
                                    <option value="bunny_stream" {{ $video->video_source === 'bunny_stream' ? 'selected' : '' }}>Bunny Stream Upload</option>
                                    <option value="youtube" {{ $video->video_source === 'youtube' ? 'selected' : '' }}>YouTube URL</option>
                                    <option value="vimeo" {{ $video->video_source === 'vimeo' ? 'selected' : '' }}>Vimeo URL</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">SORT ORDER</label>
                                <input type="number" name="sort_order" class="form-control form-control-modern" value="{{ $video->sort_order }}">
                            </div>
                            <div class="col-12" id="edit_url_container_{{ $video->id }}" style="{{ in_array($video->video_source, ['youtube', 'vimeo']) ? '' : 'display: none;' }}">
                                <label class="form-label text-muted small fw-bold">VIDEO URL</label>
                                <input type="url" name="video_url" class="form-control form-control-modern" value="{{ $video->video_url }}" placeholder="https://www.youtube.com/watch?v=...">
                            </div>
                            <div class="col-12" id="edit_file_container_{{ $video->id }}" style="{{ $video->video_source === 'bunny_stream' ? '' : 'display: none;' }}">
                                <label class="form-label text-muted small fw-bold">REPLACE VIDEO FILE (OPTIONAL)</label>
                                <input type="file" name="video_file" class="form-control form-control-modern" accept="video/*">
                                <div class="form-text text-muted">Leave blank if you don't want to change the currently hosted video file on Bunny Stream.</div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top bg-light p-3">
                        <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4 fw-bold">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach

<!-- Video Player Modal -->
<div class="modal fade" id="playerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-dark border-0 shadow-lg text-white">
            <div class="modal-header border-0 pb-0 bg-dark text-white d-flex align-items-center justify-content-between p-3">
                <h5 class="modal-title fw-bold text-truncate" id="playerModalTitle">Recorded Video Player</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" id="closePlayerBtn"></button>
            </div>
            <div class="modal-body p-0">
                <div class="ratio ratio-16x9">
                    <iframe id="playerIframe" src="" title="Video Player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Fullscreen Upload Loader Overlay -->
<div id="uploadLoaderOverlay" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.75); backdrop-filter: blur(8px); z-index: 99999; align-items: center; justify-content: center; flex-direction: column; color: white;">
    <div class="text-center p-5 rounded-4 shadow-lg border border-secondary border-opacity-25 animate-zoom-in" style="background: rgba(30, 41, 59, 0.9); max-width: 450px; width: 90%;">
        <div class="spinner-border text-primary mb-4" role="status" style="width: 4.5rem; height: 4.5rem; border-width: 0.35em;">
            <span class="visually-hidden">Loading...</span>
        </div>
        <h4 class="fw-bold mb-2">Uploading Video Lecture</h4>
        <p class="text-white-50 mb-0 px-2 small">We are transferring your file securely to Bunny Stream. This might take a few moments depending on the file size. Please do not close or refresh this page.</p>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Source select element toggle behavior
        const sourceSelect = document.getElementById('add_video_source');
        const urlContainer = document.getElementById('url_container');
        const fileContainer = document.getElementById('file_container');
        const videoUrlInput = document.getElementById('add_video_url');
        const videoFileInput = document.getElementById('add_video_file');

        sourceSelect.addEventListener('change', function() {
            if (this.value === 'bunny_stream') {
                urlContainer.style.display = 'none';
                fileContainer.style.display = 'block';
                videoUrlInput.required = false;
            } else {
                urlContainer.style.display = 'block';
                fileContainer.style.display = 'none';
                videoUrlInput.required = true;
            }
        });

        // Show loader on form submission
        const forms = document.querySelectorAll('.upload-loading-form');
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                const sourceSelect = form.querySelector('select[name="video_source"]');
                const fileInput = form.querySelector('input[type="file"]');
                
                if (sourceSelect && sourceSelect.value === 'bunny_stream' && fileInput && fileInput.files.length > 0) {
                    const overlay = document.getElementById('uploadLoaderOverlay');
                    if (overlay) {
                        overlay.style.display = 'flex';
                    }
                }
            });
        });

        // Player triggers logic
        const playButtons = document.querySelectorAll('.play-btn');
        const playerModal = new bootstrap.Modal(document.getElementById('playerModal'));
        const playerIframe = document.getElementById('playerIframe');
        const playerModalTitle = document.getElementById('playerModalTitle');
        const closePlayerBtn = document.getElementById('closePlayerBtn');

        playButtons.forEach(btn => {
            btn.addEventListener('click', function() {
                const url = this.getAttribute('data-url');
                const title = this.getAttribute('data-title');
                const source = this.getAttribute('data-source');
                
                playerModalTitle.textContent = title;
                
                let embedUrl = url;
                if (source === 'youtube') {
                    // Extract ID and convert to embed format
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

                playerIframe.setAttribute('src', embedUrl);
                playerModal.show();
            });
        });

        // Clear player src on close so audio stops playing
        document.getElementById('playerModal').addEventListener('hidden.bs.modal', function () {
            playerIframe.setAttribute('src', '');
        });
    });

    function toggleEditFields(id) {
        const select = document.getElementById(`edit_video_source_${id}`);
        const urlDiv = document.getElementById(`edit_url_container_${id}`);
        const fileDiv = document.getElementById(`edit_file_container_${id}`);

        if (select.value === 'bunny_stream') {
            urlDiv.style.display = 'none';
            fileDiv.style.display = 'block';
        } else {
            urlDiv.style.display = 'block';
            fileDiv.style.display = 'none';
        }
    }
</script>
@endsection
