@extends('layouts.school')

@section('title', 'Live Classes - School ERP')

@section('content')
<div class="row g-4 animate-slide-up">
    @if($role === 'Student')
        <!-- Student Portal View -->
        <div class="col-12">
            <div class="card-modern p-4 mb-4" style="border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.02);">
                <h4 class="fw-bold text-dark mb-1">Join Live Classes</h4>
                <p class="text-muted mb-0">Select your active session and click join to connect with your teacher directly in your browser.</p>
            </div>
        </div>

        <div class="col-12">
            <div class="row g-4">
                @forelse($liveClasses as $lc)
                    @php
                        $isLive = false;
                        $startTime = strtotime($lc->start_time);
                        $endTime = $startTime + ($lc->duration * 60);
                        $now = time();
                        if ($now >= $startTime - 600 && $now <= $endTime) {
                            // Can join 10 mins early up to the end of the class
                            $isLive = true;
                        }
                    @endphp
                    <div class="col-md-6 col-lg-4">
                        <div class="card-modern h-100 p-0 overflow-hidden shadow-sm border-0 flex-column justify-content-between" style="border-radius: 12px; display: flex;">
                            <div class="p-4 flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="badge bg-light text-dark border px-2.5 py-1.5 small">
                                        {{ $lc->class->name ?? 'N/A' }} | {{ $lc->subject->name ?? 'N/A' }}
                                    </span>
                                    @if($isLive)
                                        <span class="badge bg-danger text-white px-2.5 py-1.5 animate-pulse"><i class="bi bi-broadcast me-1"></i>LIVE NOW</span>
                                    @else
                                        <span class="badge bg-secondary text-white px-2.5 py-1.5">Scheduled</span>
                                    @endif
                                </div>
                                <h5 class="fw-bold text-dark mb-2" style="font-size: 17px; line-height: 1.4;">{{ $lc->title }}</h5>
                                <p class="text-secondary small mb-3">{{ $lc->description ?: 'No description provided.' }}</p>
                                
                                <div class="bg-light rounded p-3 mb-3 text-secondary small">
                                    <div class="mb-2"><i class="bi bi-person me-2 text-primary"></i>Teacher: <strong>{{ $lc->teacher->name }}</strong></div>
                                    <div class="mb-2"><i class="bi bi-clock me-2 text-primary"></i>Starts: <strong>{{ $lc->start_time->format('d M, Y h:i A') }}</strong></div>
                                    <div><i class="bi bi-hourglass-split me-2 text-primary"></i>Duration: <strong>{{ $lc->duration }} Mins</strong></div>
                                </div>
                            </div>
                            
                            <div class="p-4 border-top bg-light mt-auto">
                                @if($isLive)
                                    <a href="{{ route('school.live.join', $lc->id) }}" class="btn btn-danger w-100 fw-bold py-2.5"><i class="bi bi-camera-video me-2"></i>Join Lecture Now</a>
                                @else
                                    <button class="btn btn-outline-secondary w-100 fw-medium py-2.5" disabled><i class="bi bi-clock me-2"></i>Waiting for Start Time</button>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="card-modern py-5">
                            <i class="bi bi-camera-video-off text-muted display-3 mb-3 d-block"></i>
                            <h5 class="fw-bold text-dark">No Live Classes Scheduled</h5>
                            <p class="text-secondary small">There are no upcoming live lectures assigned to your class at this time.</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

    @else
        <!-- Admin/Teacher View -->
        <!-- Schedule Class Form -->
        <div class="col-lg-4">
            <div class="card-modern">
                <h5 class="fw-bold text-dark mb-4"><i class="bi bi-calendar-plus text-primary me-2"></i>Schedule Live Class</h5>
                
                <form action="{{ route('school.live.store') }}" method="POST" class="row g-3">
                    @csrf
                    <div class="col-12">
                        <label class="form-label text-muted small fw-bold">CLASS</label>
                        <select name="class_id" id="live_class_id" class="form-select form-control-modern" required>
                            <option value="" disabled {{ old('class_id') ? '' : 'selected' }}>Choose Class...</option>
                            @foreach($classes as $c)
                                <option value="{{ $c->id }}" {{ old('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-muted small fw-bold">SECTION (OPTIONAL)</label>
                        <select name="section_id" id="live_section_id" class="form-select form-control-modern" disabled>
                            <option value="">Choose Class First...</option>
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-muted small fw-bold">SUBJECT</label>
                        <select name="subject_id" class="form-select form-control-modern" required>
                            <option value="" disabled {{ old('subject_id') ? '' : 'selected' }}>Choose Subject...</option>
                            @foreach($subjects as $s)
                                <option value="{{ $s->id }}" {{ old('subject_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-muted small fw-bold">TEACHER (HOST)</label>
                        <select name="teacher_id" class="form-select form-control-modern" required>
                            <option value="" disabled>Choose Host...</option>
                            @foreach($teachers as $t)
                                <option value="{{ $t->id }}" {{ (old('teacher_id') ?: session('school_user_id')) == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-muted small fw-bold">LECTURE TITLE</label>
                        <input type="text" name="title" class="form-control form-control-modern" placeholder="e.g. Algebra Introduction" value="{{ old('title') }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-muted small fw-bold">DESCRIPTION</label>
                        <textarea name="description" class="form-control form-control-modern" rows="2" placeholder="Lecture overview...">{{ old('description') }}</textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-muted small fw-bold">MEETING PLATFORM</label>
                        <select name="live_type" id="live_type_select" class="form-select form-control-modern" required>
                            <option value="zoom" {{ old('live_type') === 'zoom' ? 'selected' : '' }}>Zoom (Runs Inside ERP)</option>
                            <option value="youtube_live" {{ old('live_type') === 'youtube_live' ? 'selected' : '' }}>YouTube Live Stream URL</option>
                            <option value="google_meet" {{ old('live_type') === 'google_meet' ? 'selected' : '' }}>Google Meet Link</option>
                        </select>
                    </div>
                    
                    <div class="col-12" id="url_input_container" style="display: none;">
                        <label class="form-label text-muted small fw-bold">MEETING / STREAM URL</label>
                        <input type="url" name="meeting_url" id="live_meeting_url" class="form-control form-control-modern" placeholder="https://..." value="{{ old('meeting_url') }}">
                    </div>

                    <div class="col-md-7">
                        <label class="form-label text-muted small fw-bold">START TIME</label>
                        <input type="datetime-local" name="start_time" class="form-control form-control-modern" value="{{ old('start_time') }}" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label text-muted small fw-bold">DURATION (MIN)</label>
                        <input type="number" name="duration" class="form-control form-control-modern" value="{{ old('duration', 45) }}" min="5" required>
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary w-100 py-2.5 fw-bold"><i class="bi bi-broadcast me-2"></i>Schedule Lecture</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Scheduled List Table -->
        <div class="col-lg-8">
            <div class="card-modern p-0 overflow-hidden">
                <div class="p-4 border-bottom bg-white d-flex align-items-center justify-content-between">
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-camera-video text-primary me-2"></i>Scheduled Live Classes</h5>
                    <span class="badge bg-light text-dark border px-3 py-2 fw-normal">{{ count($liveClasses) }} Scheduled</span>
                </div>

                <div class="table-responsive-modern">
                    <table class="table table-modern align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4">Topic & Class</th>
                                <th>Platform</th>
                                <th>Host / Time</th>
                                <th>Join / Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($liveClasses as $lc)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark">{{ $lc->title }}</div>
                                        <div class="text-secondary small">{{ $lc->class->name ?? 'N/A' }} {{ $lc->section ? '| Sec: '.$lc->section->name : '' }}</div>
                                        <div class="text-muted small">Subject: {{ $lc->subject->name ?? 'N/A' }}</div>
                                    </td>
                                    <td>
                                        @if($lc->live_type === 'zoom')
                                            <span class="badge bg-primary text-white"><i class="bi bi-camera-video me-1"></i>Zoom (Embedded)</span>
                                        @elseif($lc->live_type === 'youtube_live')
                                            <span class="badge bg-danger text-white"><i class="bi bi-youtube me-1"></i>YouTube Live</span>
                                        @else
                                            <span class="badge bg-info text-white"><i class="bi bi-google me-1"></i>Google Meet</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="fw-bold text-dark" style="font-size: 13px;">{{ $lc->teacher->name }}</div>
                                        <div class="text-secondary small"><i class="bi bi-calendar-event me-1"></i>{{ $lc->start_time->format('d M h:i A') }}</div>
                                        <div class="text-muted small"><i class="bi bi-hourglass-split me-1"></i>{{ $lc->duration }} Mins</div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            @if($lc->live_type === 'zoom' || $lc->live_type === 'youtube_live')
                                                <a href="{{ route('school.live.join', $lc->id) }}" class="btn btn-success btn-sm px-3 fw-bold"><i class="bi bi-play-fill me-1"></i>Start</a>
                                            @else
                                                <a href="{{ $lc->join_url }}" target="_blank" class="btn btn-outline-info btn-sm px-3 fw-bold"><i class="bi bi-box-arrow-up-right me-1"></i>Open</a>
                                            @endif
                                            
                                            <form action="{{ route('school.live.delete', $lc->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this live class?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger btn-sm bg-light border text-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <div class="text-muted fs-4 mb-2"><i class="bi bi-camera-video-off"></i></div>
                                        <div class="text-secondary">No live classes scheduled.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const classSelect = document.getElementById('live_class_id');
        const sectionSelect = document.getElementById('live_section_id');
        const platformSelect = document.getElementById('live_type_select');
        const urlInputContainer = document.getElementById('url_input_container');
        const meetingUrlInput = document.getElementById('live_meeting_url');

        // Store all sections in a JS array for dynamic rebuilding
        const sectionsData = [
            @if(isset($sections))
                @foreach($sections as $s)
                    { id: "{{ $s->id }}", name: "{{ $s->name }}", class_id: "{{ $s->class_id }}" },
                @endforeach
            @endif
        ];

        // Toggle meeting URL visibility function
        function toggleUrlInput() {
            if (platformSelect) {
                if (platformSelect.value === 'zoom') {
                    urlInputContainer.style.display = 'none';
                    meetingUrlInput.required = false;
                } else {
                    urlInputContainer.style.display = 'block';
                    meetingUrlInput.required = true;
                    if (platformSelect.value === 'youtube_live') {
                        meetingUrlInput.placeholder = "Enter YouTube Stream / Video URL";
                    } else {
                        meetingUrlInput.placeholder = "Enter Google Meet URL";
                    }
                }
            }
        }

        if (platformSelect) {
            platformSelect.addEventListener('change', toggleUrlInput);
            toggleUrlInput(); // Run initially to support old() value on redirect
        }

        // Filter sections based on selected class
        function filterSections(selectedSectionId = null) {
            const classId = classSelect.value;
            sectionSelect.innerHTML = '';
            
            if (classId) {
                sectionSelect.disabled = false;
                
                const allOpt = document.createElement('option');
                allOpt.value = '';
                allOpt.textContent = 'All Sections';
                sectionSelect.appendChild(allOpt);
                
                const filtered = sectionsData.filter(s => s.class_id == classId);
                filtered.forEach(s => {
                    const opt = document.createElement('option');
                    opt.value = s.id;
                    opt.textContent = s.name;
                    if (selectedSectionId && s.id == selectedSectionId) {
                        opt.selected = true;
                    }
                    sectionSelect.appendChild(opt);
                });
            } else {
                sectionSelect.disabled = true;
                const placeholder = document.createElement('option');
                placeholder.value = '';
                placeholder.textContent = 'Choose Class First...';
                sectionSelect.appendChild(placeholder);
            }
        }

        if (classSelect) {
            classSelect.addEventListener('change', function() {
                filterSections();
            });

            // Run initially if there is an old class_id set
            if (classSelect.value) {
                filterSections("{{ old('section_id') }}");
            }
        }
    });
</script>
@endsection
