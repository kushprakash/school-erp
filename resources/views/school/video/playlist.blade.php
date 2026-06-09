@extends('layouts.school')

@section('title', 'Video Playlists - School ERP')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Add Playlist Form -->
    <div class="col-md-4">
        <div class="card-modern">
            <h5 class="fw-bold text-dark mb-4"><i class="bi bi-music-note-list text-primary me-2"></i>Create Playlist</h5>
            <form action="{{ route('school.video.playlist.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-12">
                    <label class="form-label text-muted small fw-bold">PLAYLIST NAME</label>
                    <input type="text" name="name" class="form-control form-control-modern" placeholder="e.g. Kinematics Chapter Lectures" required>
                </div>
                <div class="col-md-12">
                    <label class="form-label text-muted small fw-bold">CLASS</label>
                    <select name="class_id" class="form-select form-control-modern" required>
                        <option value="" disabled selected>Choose Class...</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}">{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-12">
                    <label class="form-label text-muted small fw-bold">SUBJECT</label>
                    <select name="subject_id" class="form-select form-control-modern" required>
                        <option value="" disabled selected>Choose Subject...</option>
                        @foreach($subjects as $s)
                            <option value="{{ $s->id }}">{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label text-muted small fw-bold">DESCRIPTION</label>
                    <textarea name="description" class="form-control form-control-modern" rows="3" placeholder="Description of the playlist..."></textarea>
                </div>
                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary w-100 py-2.5 fw-bold"><i class="bi bi-check-lg me-2"></i>Save Playlist</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Playlist Table -->
    <div class="col-md-8">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-4 border-bottom bg-white d-flex align-items-center justify-content-between">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-collection-play text-primary me-2"></i>Playlists</h5>
                <span class="badge bg-light text-dark border px-3 py-2 fw-normal">{{ count($playlists) }} Playlists</span>
            </div>

            <div class="table-responsive-modern">
                <table class="table table-modern align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 60px;">#</th>
                            <th>Playlist Details</th>
                            <th>Class & Subject</th>
                            <th>Total Videos</th>
                            <th class="text-end pe-4" style="width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($playlists as $index => $p)
                            <tr>
                                <td class="ps-4 fw-bold text-dark">{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $p->name }}</div>
                                    <div class="text-secondary small text-truncate-2">{{ $p->description ?: 'No description' }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2.5 py-1">{{ $p->class->name ?? 'N/A' }}</span>
                                    <div class="text-muted small mt-1">{{ $p->subject->name ?? 'N/A' }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-info text-white px-2 py-1 fw-bold">{{ $p->videoClasses->count() }} Videos</span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex align-items-center justify-content-end gap-2">
                                        <button class="btn btn-outline-primary btn-sm bg-light border text-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $p->id }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="{{ route('school.video.playlist.delete', $p->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this playlist?')">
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
                                <td colspan="5" class="text-center py-5">
                                    <div class="text-muted fs-4 mb-2"><i class="bi bi-journal-x"></i></div>
                                    <div class="text-secondary">No playlists created yet.</div>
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

@section('modals')
<!-- Edit Modals -->
@foreach($playlists as $p)
    <div class="modal fade text-start" id="editModal{{ $p->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $p->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title fw-bold" id="editModalLabel{{ $p->id }}"><i class="bi bi-pencil-square me-2"></i>Edit Video Playlist</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('school.video.playlist.update', $p->id) }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">PLAYLIST NAME</label>
                            <input type="text" name="name" class="form-control form-control-modern" value="{{ $p->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">CLASS</label>
                            <select name="class_id" class="form-select form-control-modern" required>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}" {{ $p->class_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">SUBJECT</label>
                            <select name="subject_id" class="form-select form-control-modern" required>
                                @foreach($subjects as $s)
                                    <option value="{{ $s->id }}" {{ $p->subject_id == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">DESCRIPTION</label>
                            <textarea name="description" class="form-control form-control-modern" rows="3">{{ $p->description }}</textarea>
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
@endsection
