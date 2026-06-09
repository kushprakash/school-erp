@extends('layouts.school')

@section('title', 'Assign Homework - School ERP')

@section('content')
<div class="row justify-content-center animate-slide-up">
    <div class="col-lg-10">
        <div class="card-modern">
            <div class="card-header-modern mb-4">
                <h5 class="fw-bold mb-0 text-white"><i class="bi bi-file-earmark-plus me-2"></i>Assign Homework Task</h5>
            </div>
            
            <form action="{{ route('school.homework.assign.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row g-4">
                    <!-- Class Details Group -->
                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label text-muted small fw-bold">SELECT CLASS <span class="text-danger">*</span></label>
                            <select name="class_id" id="assign_class_id" class="form-select form-control-modern" required>
                                <option value="" disabled selected>Choose Class...</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}" {{ old('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label text-muted small fw-bold">SELECT SECTION <span class="text-danger">*</span></label>
                            <select name="section_id" id="assign_section_id" class="form-select form-control-modern" required>
                                <option value="" disabled selected>Choose Section...</option>
                                @foreach($sections as $s)
                                    <option value="{{ $s->id }}" {{ old('section_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label text-muted small fw-bold">SELECT SUBJECT <span class="text-danger">*</span></label>
                            <select name="subject_id" id="assign_subject_id" class="form-select form-control-modern" required>
                                <option value="" disabled selected>Choose Subject...</option>
                                @foreach($subjects as $sub)
                                    <option value="{{ $sub->id }}" {{ old('subject_id') == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Homework Title -->
                    <div class="col-12">
                        <div class="form-group-modern">
                            <label class="form-label text-muted small fw-bold">HOMEWORK TITLE <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control form-control-modern" placeholder="e.g. Algebra Exercise 4.2 & Word Problems" value="{{ old('title') }}" required>
                        </div>
                    </div>

                    <!-- Dates & Marks -->
                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label text-muted small fw-bold">HOMEWORK DATE <span class="text-danger">*</span></label>
                            <input type="date" name="homework_date" class="form-control form-control-modern" value="{{ old('homework_date', date('Y-m-d')) }}" required>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label text-muted small fw-bold">SUBMISSION DUE DATE <span class="text-danger">*</span></label>
                            <input type="date" name="submission_date" class="form-control form-control-modern" value="{{ old('submission_date', date('Y-m-d', strtotime('+2 days'))) }}" required>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group-modern">
                            <label class="form-label text-muted small fw-bold">MAXIMUM MARKS <span class="text-danger">*</span></label>
                            <input type="number" name="marks" step="0.1" min="0" class="form-control form-control-modern" placeholder="e.g. 10.0" value="{{ old('marks', '10.0') }}" required>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="col-12">
                        <div class="form-group-modern">
                            <label class="form-label text-muted small fw-bold">DESCRIPTION & INSTRUCTIONS</label>
                            <textarea name="description" class="form-control form-control-modern" rows="6" placeholder="Provide complete list of questions, problems, resources, page numbers, or general instructions...">{{ old('description') }}</textarea>
                        </div>
                    </div>

                    <!-- File Uploads -->
                    <div class="col-12">
                        <div class="form-group-modern border p-4 bg-light rounded-2">
                            <label class="form-label text-muted small fw-bold mb-2 d-block"><i class="bi bi-cloud-arrow-up me-2 text-primary fs-5"></i>UPLOAD ATTACHMENTS (SUPPORTED: PDF, IMAGES, VIDEO)</label>
                            <input type="file" name="files[]" class="form-control form-control-modern" multiple accept=".pdf,image/*,video/*">
                            <div class="form-text text-muted small mt-2">
                                You can upload multiple files at once. Max file size is 20MB per file.
                            </div>
                        </div>
                    </div>

                    <!-- Options -->
                    <div class="col-12">
                        <div class="form-check form-switch p-3 border rounded-2 bg-light d-flex align-items-center justify-content-between">
                            <div>
                                <label class="form-check-label fw-bold text-dark fs-6" for="send_reminder">
                                    <i class="bi bi-bell-fill text-warning me-2"></i>Send Homework Reminder Notification
                                </label>
                                <div class="text-muted small ms-4">Notify all students in this class/section immediately via SMS and email.</div>
                            </div>
                            <input class="form-check-input fs-4" type="checkbox" name="send_reminder" value="1" id="send_reminder" checked style="cursor: pointer;">
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="col-12 d-flex justify-content-end gap-3 mt-4">
                        <a href="{{ route('school.homework.master') }}" class="btn btn-secondary border bg-white text-dark py-2 px-4">Cancel</a>
                        <button type="submit" class="btn btn-primary py-2 px-5"><i class="bi bi-check-lg me-2"></i>Publish Assignment</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const classSelect = document.getElementById('assign_class_id');
    const sectionSelect = document.getElementById('assign_section_id');

    if(classSelect) {
        classSelect.addEventListener('change', function() {
            const classId = this.value;
            sectionSelect.innerHTML = '<option value="" disabled selected>Choose Section...</option>';
            
            if(classId) {
                fetch(`{{ route('school.ajax.get_sections') }}?class_id=${classId}`)
                    .then(response => response.json())
                    .then(data => {
                        data.forEach(sec => {
                            const option = document.createElement('option');
                            option.value = sec.id;
                            option.textContent = sec.name;
                            sectionSelect.appendChild(option);
                        });
                    })
                    .catch(err => console.error('Error fetching sections:', err));
            }
        });
    }
});
</script>
@endsection
