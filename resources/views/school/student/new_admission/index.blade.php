@extends('layouts.school')
@section('title', 'Student Registration')
@section('content')

<style>
    .wizard-steps {
        display: flex;
        justify-content: space-between;
        margin-bottom: 2rem;
        position: relative;
    }
    .wizard-steps::before {
        content: "";
        position: absolute;
        top: 20px;
        left: 0;
        right: 0;
        height: 3px;
        background: #e2e8f0;
        z-index: 1;
    }
    .wizard-step {
        position: relative;
        z-index: 2;
        text-align: center;
        width: 33.33%;
    }
    .wizard-step-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #fff;
        border: 3px solid #e2e8f0;
        color: #94a3b8;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 10px;
        font-weight: bold;
        transition: all 0.3s ease;
    }
    .wizard-step.active .wizard-step-icon {
        border-color: #3b82f6;
        background: #3b82f6;
        color: #fff;
    }
    .wizard-step.completed .wizard-step-icon {
        border-color: #10b981;
        background: #10b981;
        color: #fff;
    }
    .wizard-step-text {
        font-weight: 600;
        color: #64748b;
        font-size: 0.9rem;
    }
    .wizard-step.active .wizard-step-text {
        color: #3b82f6;
    }
    .wizard-step.completed .wizard-step-text {
        color: #10b981;
    }
    .wizard-pane {
        display: none;
    }
    .wizard-pane.active {
        display: block;
        animation: fadeIn 0.4s;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="row">
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="mb-0"><i class="bi bi-person-plus me-2"></i>New Admission</h5>
            </div>
            <div class="card-body" style="padding: 2.5rem;">
                
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle me-2"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                
                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <div class="wizard-steps">
                    <div class="wizard-step active" id="step1-indicator">
                        <div class="wizard-step-icon">1</div>
                        <div class="wizard-step-text">Student Details</div>
                    </div>
                    <div class="wizard-step" id="step2-indicator">
                        <div class="wizard-step-icon">2</div>
                        <div class="wizard-step-text">Parent Details</div>
                    </div>
                    <div class="wizard-step" id="step3-indicator">
                        <div class="wizard-step-icon">3</div>
                        <div class="wizard-step-text">Academic Details</div>
                    </div>
                </div>

                <form action="{{ route('school.student.new_admission.store') }}" method="POST" enctype="multipart/form-data" id="registrationForm">
                    @csrf
                    
                    <!-- STEP 1: STUDENT DETAILS -->
                    <div class="wizard-pane active" id="step1">
                        <h6 class="mb-4 fw-bold text-primary border-bottom pb-2">Step 1: Student Information</h6>
                        <div class="row g-4">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Student Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control form-control-modern bg-light" value="{{ old('name') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Date of Birth <span class="text-danger">*</span></label>
                                <input type="date" name="dob" class="form-control form-control-modern bg-light" value="{{ old('dob') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Gender <span class="text-danger">*</span></label>
                                <select name="gender" class="form-select form-control-modern bg-light" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                    <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Blood Group</label>
                                <select name="blood_group" class="form-select form-control-modern bg-light">
                                    <option value="">Select Blood Group</option>
                                    <option value="A+" {{ old('blood_group') == 'A+' ? 'selected' : '' }}>A+</option><option value="A-" {{ old('blood_group') == 'A-' ? 'selected' : '' }}>A-</option>
                                    <option value="B+" {{ old('blood_group') == 'B+' ? 'selected' : '' }}>B+</option><option value="B-" {{ old('blood_group') == 'B-' ? 'selected' : '' }}>B-</option>
                                    <option value="O+" {{ old('blood_group') == 'O+' ? 'selected' : '' }}>O+</option><option value="O-" {{ old('blood_group') == 'O-' ? 'selected' : '' }}>O-</option>
                                    <option value="AB+" {{ old('blood_group') == 'AB+' ? 'selected' : '' }}>AB+</option><option value="AB-" {{ old('blood_group') == 'AB-' ? 'selected' : '' }}>AB-</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Category</label>
                                <select name="category" class="form-select form-control-modern bg-light">
                                    <option value="">Select Category</option>
                                    <option value="General" {{ old('category') == 'General' ? 'selected' : '' }}>General</option>
                                    <option value="OBC" {{ old('category') == 'OBC' ? 'selected' : '' }}>OBC</option>
                                    <option value="SC" {{ old('category') == 'SC' ? 'selected' : '' }}>SC</option>
                                    <option value="ST" {{ old('category') == 'ST' ? 'selected' : '' }}>ST</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Religion</label>
                                <div class="input-group">
                                    <select name="religion" id="religion_id" class="form-select form-control-modern bg-light">
                                        <option value="">Select Religion</option>
                                        @foreach($religions as $rel)
                                        <option value="{{ $rel->id }}" {{ old('religion') == $rel->id ? 'selected' : '' }}>{{ $rel->name }}</option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-outline-primary ajax-add-btn" type="button" data-type="religion" title="Add Religion"><i class="bi bi-plus"></i></button>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Caste</label>
                                <div class="input-group">
                                    <select name="caste" id="caste_id" class="form-select form-control-modern bg-light" data-old="{{ old('caste') }}">
                                        <option value="">Select Caste</option>
                                    </select>
                                    <button class="btn btn-outline-primary ajax-add-btn" type="button" data-type="caste" title="Add Caste"><i class="bi bi-plus"></i></button>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Aadhar No</label>
                                <input type="text" name="aadhar_no" class="form-control form-control-modern bg-light" value="{{ old('aadhar_no') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Student Mobile</label>
                                <input type="text" name="student_mobile" class="form-control form-control-modern bg-light" value="{{ old('student_mobile') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Student Email</label>
                                <input type="email" name="student_email" class="form-control form-control-modern bg-light" value="{{ old('student_email') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Student Photo</label>
                                <input type="file" name="photo" class="form-control form-control-modern bg-light" accept="image/*">
                            </div>
                        </div>
                        <div class="mt-5 text-end">
                            <button type="button" class="btn btn-primary px-5 btn-next">Next <i class="bi bi-arrow-right ms-2"></i></button>
                        </div>
                    </div>

                    <!-- STEP 2: PARENT DETAILS -->
                    <div class="wizard-pane" id="step2">
                        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
                            <h6 class="fw-bold text-primary mb-0">Step 2: Parent/Family Details</h6>
                            <div class="input-group" style="width: 350px;">
                                <input type="text" id="family_search_query" class="form-control form-control-sm bg-light" placeholder="Family ID or Sibling Adm. No">
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="fetchFamilyBtn">Fetch Family Data</button>
                            </div>
                        </div>
                        
                        <input type="hidden" name="family_id" id="family_id">
                        
                        <div class="row g-4">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Father's Name <span class="text-danger">*</span></label>
                                <input type="text" name="father_name" class="form-control form-control-modern bg-light" value="{{ old('father_name') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Father's Mobile <span class="text-danger">*</span></label>
                                <input type="text" name="father_mobile" class="form-control form-control-modern bg-light" value="{{ old('father_mobile') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Father's Occupation</label>
                                <div class="input-group">
                                    <select name="father_occupation" class="form-select form-control-modern bg-light occupation-select">
                                        <option value="">Select Occupation</option>
                                        @foreach($occupations as $occ)
                                        <option value="{{ $occ->name }}" {{ old('father_occupation') == $occ->name ? 'selected' : '' }}>{{ $occ->name }}</option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-outline-primary ajax-add-btn" type="button" data-type="occupation" title="Add Occupation"><i class="bi bi-plus"></i></button>
                                </div>
                            </div>
                            
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Mother's Name <span class="text-danger">*</span></label>
                                <input type="text" name="mother_name" class="form-control form-control-modern bg-light" value="{{ old('mother_name') }}" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Mother's Mobile</label>
                                <input type="text" name="mother_mobile" class="form-control form-control-modern bg-light" value="{{ old('mother_mobile') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Mother's Occupation</label>
                                <div class="input-group">
                                    <select name="mother_occupation" class="form-select form-control-modern bg-light occupation-select">
                                        <option value="">Select Occupation</option>
                                        @foreach($occupations as $occ)
                                        <option value="{{ $occ->name }}" {{ old('mother_occupation') == $occ->name ? 'selected' : '' }}>{{ $occ->name }}</option>
                                        @endforeach
                                    </select>
                                    <button class="btn btn-outline-primary ajax-add-btn" type="button" data-type="occupation" title="Add Occupation"><i class="bi bi-plus"></i></button>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Guardian Name</label>
                                <input type="text" name="guardian_name" class="form-control form-control-modern bg-light" value="{{ old('guardian_name') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Guardian Mobile</label>
                                <input type="text" name="guardian_mobile" class="form-control form-control-modern bg-light" value="{{ old('guardian_mobile') }}">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Guardian Relation</label>
                                <input type="text" name="guardian_relation" class="form-control form-control-modern bg-light" value="{{ old('guardian_relation') }}">
                            </div>

                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Primary Contact <span class="text-danger">*</span></label>
                                <select name="primary_contact" class="form-select form-control-modern bg-light" required>
                                    <option value="father" {{ old('primary_contact') == 'father' ? 'selected' : '' }}>Father</option>
                                    <option value="mother" {{ old('primary_contact') == 'mother' ? 'selected' : '' }}>Mother</option>
                                    <option value="guardian" {{ old('primary_contact') == 'guardian' ? 'selected' : '' }}>Guardian</option>
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-semibold">Address <span class="text-danger">*</span></label>
                                <textarea name="address" class="form-control form-control-modern bg-light" rows="1" required>{{ old('address') }}</textarea>
                            </div>
                        </div>
                        <div class="mt-5 d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary px-4 btn-prev"><i class="bi bi-arrow-left me-2"></i> Previous</button>
                            <button type="button" class="btn btn-primary px-5 btn-next">Next <i class="bi bi-arrow-right ms-2"></i></button>
                        </div>
                    </div>

                    <!-- STEP 3: ACADEMIC DETAILS -->
                    <div class="wizard-pane" id="step3">
                        <h6 class="mb-4 fw-bold text-primary border-bottom pb-2">Step 3: Academic Details</h6>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Admission Date <span class="text-danger">*</span></label>
                                <input type="date" name="admission_date" class="form-control form-control-modern bg-light" value="{{ old('admission_date', date('Y-m-d')) }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Admission Number</label>
                                <input type="text" name="admission_no" class="form-control form-control-modern bg-light" value="{{ old('admission_no', $nextAdmissionNo) }}" readonly>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Academic Session <span class="text-danger">*</span></label>
                                <select name="session_id" class="form-select form-control-modern bg-light" required>
                                    <option value="">Select Session</option>
                                    @foreach($sessions as $session)
                                    <option value="{{ $session->id }}" {{ old('session_id', session('school_academic_session_id')) == $session->id ? 'selected' : '' }}>{{ $session->session_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Class <span class="text-danger">*</span></label>
                                <select name="class_id" id="class_id" class="form-select form-control-modern bg-light" required>
                                    <option value="">Select Class</option>
                                    @foreach($classes as $cls)
                                    <option value="{{ $cls->id }}" {{ old('class_id') == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Section <span class="text-danger">*</span></label>
                                <select name="section_id" id="section_id" class="form-select form-control-modern bg-light" data-old="{{ old('section_id') }}" required>
                                    <option value="">Select Section</option>
                                    <!-- Populated via JS -->
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Roll Number</label>
                                <input type="text" name="roll_no" id="roll_no" class="form-control form-control-modern bg-light" value="{{ old('roll_no') }}" readonly>
                            </div>
                        </div>
                        <div class="mt-5 d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary px-4 btn-prev"><i class="bi bi-arrow-left me-2"></i> Previous</button>
                            <button type="submit" class="btn btn-success px-5"><i class="bi bi-check-circle me-2"></i> Submit Admission</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let currentStep = 1;
    const totalSteps = 3;

    function showStep(step) {
        document.querySelectorAll('.wizard-pane').forEach((pane, index) => {
            if (index + 1 === step) {
                pane.classList.add('active');
            } else {
                pane.classList.remove('active');
            }
        });

        document.querySelectorAll('.wizard-step').forEach((indicator, index) => {
            if (index + 1 < step) {
                indicator.classList.remove('active');
                indicator.classList.add('completed');
                indicator.querySelector('.wizard-step-icon').innerHTML = '<i class="bi bi-check"></i>';
            } else if (index + 1 === step) {
                indicator.classList.remove('completed');
                indicator.classList.add('active');
                indicator.querySelector('.wizard-step-icon').innerHTML = step;
            } else {
                indicator.classList.remove('completed', 'active');
                indicator.querySelector('.wizard-step-icon').innerHTML = index + 1;
            }
        });
    }

    function validateStep(step) {
        const pane = document.getElementById(`step${step}`);
        const inputs = pane.querySelectorAll('input[required], select[required], textarea[required]');
        let isValid = true;
        inputs.forEach(input => {
            if (!input.value) {
                input.classList.add('is-invalid');
                isValid = false;
            } else {
                input.classList.remove('is-invalid');
            }
        });
        return isValid;
    }

    document.querySelectorAll('.btn-next').forEach(btn => {
        btn.addEventListener('click', () => {
            if (validateStep(currentStep)) {
                if (currentStep < totalSteps) {
                    currentStep++;
                    showStep(currentStep);
                }
            } else {
                // To trigger HTML5 native validation balloon
                document.getElementById('registrationForm').reportValidity();
            }
        });
    });

    document.querySelectorAll('.btn-prev').forEach(btn => {
        btn.addEventListener('click', () => {
            if (currentStep > 1) {
                currentStep--;
                showStep(currentStep);
            }
        });
    });

    // Dynamic AJAX CRUD Logic
    const religionSelect = document.getElementById('religion_id');
    const casteSelect = document.getElementById('caste_id');
    
    // Cascade Class -> Section
    const classSelect = document.getElementById('class_id');
    const sectionSelect = document.getElementById('section_id');

    if (classSelect && sectionSelect) {
        function fetchSections(clsId, oldSection = null) {
            sectionSelect.innerHTML = '<option value="">Select Section</option>';
            if (clsId) {
                fetch(`{{ route('school.ajax.get_sections') }}?class_id=${clsId}`)
                    .then(res => res.json())
                    .then(data => {
                        data.forEach(sec => {
                            const isSelected = oldSection && oldSection == sec.id ? 'selected' : '';
                            sectionSelect.innerHTML += `<option value="${sec.id}" ${isSelected}>${sec.name}</option>`;
                        });
                        // After sections load, trigger change to potentially fetch roll number
                        sectionSelect.dispatchEvent(new Event('change'));
                    });
            }
        }

        classSelect.addEventListener('change', function() {
            fetchSections(this.value);
        });

        // Trigger on load for old data
        if (classSelect.value) {
            fetchSections(classSelect.value, sectionSelect.getAttribute('data-old'));
        }
    }

    // Cascade Religion -> Caste
    if (religionSelect && casteSelect) {
        function fetchCastes(relId, oldCaste = null) {
            casteSelect.innerHTML = '<option value="">Select Caste</option>';
            if (relId) {
                fetch(`{{ route('school.ajax.get_castes') }}?religion_id=${relId}`)
                    .then(res => res.json())
                    .then(data => {
                        data.forEach(caste => {
                            const isSelected = oldCaste && oldCaste == caste.id ? 'selected' : '';
                            casteSelect.innerHTML += `<option value="${caste.id}" ${isSelected}>${caste.name}</option>`;
                        });
                    });
            }
        }

        religionSelect.addEventListener('change', function() {
            fetchCastes(this.value);
        });

        // Trigger on load for old data
        if (religionSelect.value) {
            fetchCastes(religionSelect.value, casteSelect.getAttribute('data-old'));
        }
    }

    // Handle AJAX Add Buttons
    document.querySelectorAll('.ajax-add-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const type = this.getAttribute('data-type');
            let promptText = '';
            let url = '';
            let bodyData = {};
            let targetSelects = [];

            if (type === 'religion') {
                promptText = 'Enter new Religion name:';
                url = '{{ route("school.ajax.store_religion") }}';
                targetSelects = [religionSelect];
            } else if (type === 'caste') {
                const relId = religionSelect.value;
                if (!relId) {
                    alert('Please select a Religion first before adding a Caste.');
                    return;
                }
                promptText = 'Enter new Caste name:';
                url = '{{ route("school.ajax.store_caste") }}';
                bodyData.religion_id = relId;
                targetSelects = [casteSelect];
            } else if (type === 'occupation') {
                promptText = 'Enter new Occupation:';
                url = '{{ route("school.ajax.store_occupation") }}';
                targetSelects = document.querySelectorAll('.occupation-select');
            }

            const name = prompt(promptText);
            if (name && name.trim() !== '') {
                bodyData.name = name.trim();
                
                fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(bodyData)
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        const newId = (type === 'occupation') ? data.data.name : data.data.id;
                        targetSelects.forEach(select => {
                            const option = new Option(data.data.name, newId, true, true);
                            select.add(option);
                        });
                        // Trigger change event if religion is added so castes are reset
                        if (type === 'religion') {
                            religionSelect.dispatchEvent(new Event('change'));
                        }
                    } else {
                        alert('Error adding item.');
                    }
                })
                .catch(err => alert('Error: ' + err));
            }
        });
    });

    // Fetch Family Logic
    document.getElementById('fetchFamilyBtn').addEventListener('click', function() {
        const query = document.getElementById('family_search_query').value.trim();
        if (!query) {
            alert('Please enter a Family ID or Sibling Admission Number.');
            return;
        }
        
        const btn = this;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>';
        
        fetch(`{{ route('school.ajax.fetch_family') }}?query=${query}`)
            .then(res => res.json())
            .then(data => {
                btn.innerHTML = 'Fetch Family Data';
                if (data.success) {
                    const f = data.data;
                    document.getElementById('family_id').value = f.id;
                    document.querySelector('input[name="father_name"]').value = f.father_name || '';
                    document.querySelector('input[name="father_mobile"]').value = f.father_mobile || '';
                    
                    if (f.father_occupation) {
                        const fatherOcc = document.querySelector('select[name="father_occupation"]');
                        if (!Array.from(fatherOcc.options).some(opt => opt.value === f.father_occupation)) {
                            fatherOcc.add(new Option(f.father_occupation, f.father_occupation));
                        }
                        fatherOcc.value = f.father_occupation;
                    }
                    
                    document.querySelector('input[name="mother_name"]').value = f.mother_name || '';
                    document.querySelector('input[name="mother_mobile"]').value = f.mother_mobile || '';
                    
                    if (f.mother_occupation) {
                        const motherOcc = document.querySelector('select[name="mother_occupation"]');
                        if (!Array.from(motherOcc.options).some(opt => opt.value === f.mother_occupation)) {
                            motherOcc.add(new Option(f.mother_occupation, f.mother_occupation));
                        }
                        motherOcc.value = f.mother_occupation;
                    }

                    document.querySelector('input[name="guardian_name"]').value = f.guardian_name || '';
                    document.querySelector('input[name="guardian_mobile"]').value = f.guardian_mobile || '';
                    document.querySelector('input[name="guardian_relation"]').value = f.guardian_relation || '';
                    document.querySelector('select[name="primary_contact"]').value = f.primary_contact || 'father';
                    document.querySelector('textarea[name="address"]').value = f.address || '';
                    
                    alert('Family details fetched successfully!');
                } else {
                    alert(data.message || 'Family not found.');
                }
            })
            .catch(err => {
                btn.innerHTML = 'Fetch Family Data';
                alert('Error fetching family details.');
            });
    });
    // Auto Fill Roll Number
    const rollNoInput = document.getElementById('roll_no');

    function fetchNextRollNo() {
        const classId = classSelect.value;
        const sectionId = sectionSelect.value;

        if (classId && sectionId) {
            fetch(`{{ route('school.ajax.get_next_roll_no') }}?class_id=${classId}&section_id=${sectionId}`)
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        rollNoInput.value = data.data.roll_no;
                    }
                });
        } else {
            rollNoInput.value = '';
        }
    }

    if (classSelect && sectionSelect) {
        classSelect.addEventListener('change', fetchNextRollNo);
        sectionSelect.addEventListener('change', fetchNextRollNo);
    }
});
</script>
@endsection
