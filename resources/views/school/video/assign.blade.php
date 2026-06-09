@extends('layouts.school')

@section('title', 'Assign Videos - School ERP')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Assign Form -->
    <div class="col-md-4">
        <div class="card-modern">
            <h5 class="fw-bold text-dark mb-4"><i class="bi bi-person-video text-primary me-2"></i>Assign Recorded Class</h5>
            
            <form action="{{ route('school.video.assign.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-12">
                    <label class="form-label text-muted small fw-bold">CLASS</label>
                    <select name="class_id" id="assign_class_id" class="form-select form-control-modern" required>
                        <option value="" disabled selected>Choose Class...</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label text-muted small fw-bold">SECTION (OPTIONAL)</label>
                    <select name="section_id" id="assign_section_id" class="form-select form-control-modern" disabled>
                        <option value="">Choose Class First...</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label text-muted small fw-bold">ASSIGNMENT TYPE</label>
                    <select name="assign_type" id="assign_type" class="form-select form-control-modern" required>
                        <option value="video">Single Recorded Video</option>
                        <option value="playlist">Video Playlist</option>
                    </select>
                </div>

                <!-- Video Select -->
                <div class="col-12" id="video_select_container">
                    <label class="form-label text-muted small fw-bold">SELECT VIDEO</label>
                    <select name="video_class_id" id="video_class_id" class="form-select form-control-modern">
                        <option value="" disabled selected>Choose Video...</option>
                        @foreach($videos as $v)
                            <option value="{{ $v->id }}" data-class-id="{{ $v->class_id }}">{{ $v->title }} ({{ $v->class->name ?? '' }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Playlist Select -->
                <div class="col-12" id="playlist_select_container" style="display: none;">
                    <label class="form-label text-muted small fw-bold">SELECT PLAYLIST</label>
                    <select name="video_playlist_id" id="video_playlist_id" class="form-select form-control-modern">
                        <option value="" disabled selected>Choose Playlist...</option>
                        @foreach($playlists as $p)
                            <option value="{{ $p->id }}" data-class-id="{{ $p->class_id }}">{{ $p->name }} ({{ $p->class->name ?? '' }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label text-muted small fw-bold">AVAILABLE FROM</label>
                    <input type="datetime-local" name="available_from" class="form-control form-control-modern">
                </div>
                <div class="col-md-6">
                    <label class="form-label text-muted small fw-bold">DUE DATE</label>
                    <input type="datetime-local" name="due_date" class="form-control form-control-modern">
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary w-100 py-2.5 fw-bold"><i class="bi bi-check-lg me-2"></i>Assign Now</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Assignments Table -->
    <div class="col-md-8">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-4 border-bottom bg-white d-flex align-items-center justify-content-between">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-list-stars text-primary me-2"></i>Assignments</h5>
                <span class="badge bg-light text-dark border px-3 py-2 fw-normal">{{ count($assignments) }} Assigned Items</span>
            </div>

            <div class="table-responsive-modern">
                <table class="table table-modern align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Class & Section</th>
                            <th>Type</th>
                            <th>Assigned Content</th>
                            <th>Timeline</th>
                            <th class="text-end pe-4" style="width: 100px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignments as $a)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $a->class->name ?? 'N/A' }}</div>
                                    <div class="text-secondary small">{{ $a->section ? 'Section: '.$a->section->name : 'All Sections' }}</div>
                                </td>
                                <td>
                                    @if($a->video_class_id)
                                        <span class="badge bg-primary text-white">Video</span>
                                    @else
                                        <span class="badge bg-info text-white">Playlist</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">
                                        @if($a->video_class_id)
                                            <i class="bi bi-play-circle me-1 text-primary"></i>{{ $a->videoClass->title ?? 'N/A' }}
                                        @else
                                            <i class="bi bi-music-note-list me-1 text-info"></i>{{ $a->playlist->name ?? 'N/A' }}
                                        @endif
                                    </div>
                                </td>
                                <td class="small text-secondary">
                                    <div><i class="bi bi-calendar-event me-1"></i>From: {{ $a->available_from ? $a->available_from->format('d M, Y h:i A') : 'Immediately' }}</div>
                                    <div class="mt-1"><i class="bi bi-calendar-x me-1"></i>Due: {{ $a->due_date ? $a->due_date->format('d M, Y h:i A') : 'No Limit' }}</div>
                                </td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('school.video.assign.delete', $a->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this assignment?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm bg-light border text-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="text-muted fs-4 mb-2"><i class="bi bi-journals"></i></div>
                                    <div class="text-secondary">No recorded classes assigned yet.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const classSelect = document.getElementById('assign_class_id');
        const assignType = document.getElementById('assign_type');
        const videoContainer = document.getElementById('video_select_container');
        const playlistContainer = document.getElementById('playlist_select_container');
        const videoSelect = document.getElementById('video_class_id');
        const playlistSelect = document.getElementById('video_playlist_id');
        const sectionSelect = document.getElementById('assign_section_id');

        // Store all sections in a JS array for dynamic rebuilding
        const sectionsData = [
            @foreach($sections as $s)
                { id: "{{ $s->id }}", name: "{{ $s->name }}", class_id: "{{ $s->class_id }}" },
            @endforeach
        ];

        // Toggle dropdowns based on type
        assignType.addEventListener('change', function() {
            if (this.value === 'video') {
                videoContainer.style.display = 'block';
                playlistContainer.style.display = 'none';
                playlistSelect.required = false;
                videoSelect.required = true;
            } else {
                videoContainer.style.display = 'none';
                playlistContainer.style.display = 'block';
                playlistSelect.required = true;
                videoSelect.required = false;
            }
        });

        // Filter options based on selected class
        classSelect.addEventListener('change', function() {
            const classId = this.value;
            
            // Rebuild section dropdown options
            sectionSelect.innerHTML = '';
            
            if (classId) {
                sectionSelect.disabled = false;
                
                // Add "All Sections" option
                const allOpt = document.createElement('option');
                allOpt.value = '';
                allOpt.textContent = 'All Sections';
                sectionSelect.appendChild(allOpt);
                
                // Add filtered sections
                const filtered = sectionsData.filter(s => s.class_id == classId);
                filtered.forEach(s => {
                    const opt = document.createElement('option');
                    opt.value = s.id;
                    opt.textContent = s.name;
                    sectionSelect.appendChild(opt);
                });
            } else {
                sectionSelect.disabled = true;
                const placeholder = document.createElement('option');
                placeholder.value = '';
                placeholder.textContent = 'Choose Class First...';
                sectionSelect.appendChild(placeholder);
            }

            // Filter videos
            Array.from(videoSelect.options).forEach(opt => {
                if (opt.value === "") return;
                if (opt.getAttribute('data-class-id') === classId) {
                    opt.style.display = 'block';
                } else {
                    opt.style.display = 'none';
                }
            });
            videoSelect.value = "";

            // Filter playlists
            Array.from(playlistSelect.options).forEach(opt => {
                if (opt.value === "") return;
                if (opt.getAttribute('data-class-id') === classId) {
                    opt.style.display = 'block';
                } else {
                    opt.style.display = 'none';
                }
            });
            playlistSelect.value = "";
        });
    });
</script>
@endsection
