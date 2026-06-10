@extends('layouts.school')

@section('title', 'Barcode Generator - ID Card Management')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div>
                <h5 class="fw-bold text-dark mb-1"><i class="bi bi-upc-scan text-primary me-2"></i>Barcode Generator</h5>
                <p class="text-secondary small mb-0">Generate scanner-ready barcodes for students (by Admission No) or staff (by Employee Code) for quick identity verification.</p>
            </div>
        </div>
    </div>

    <!-- Controls -->
    <div class="col-lg-5">
        <div class="card shadow-sm border-0 bg-white" style="border-radius: 12px;">
            <div class="card-body p-4">
                <h6 class="fw-bold text-dark mb-4"><i class="bi bi-sliders text-primary me-2"></i>Configuration</h6>

                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">HOLDER TYPE</label>
                    <select id="bc_holder_type" class="form-select form-control-modern" onchange="toggleBcField()">
                        <option value="student">Student</option>
                        <option value="employee">Staff / Employee</option>
                    </select>
                </div>

                <div class="mb-3" id="bc_student_field">
                    <label class="form-label text-muted small fw-bold">SELECT STUDENT</label>
                    <select id="bc_student_id" class="form-select form-control-modern" onchange="generateBarcode()">
                        <option value="">-- Choose Student --</option>
                        @foreach($students as $s)
                            @php $academic = $s->currentAcademic ?? $s->academics->sortByDesc('id')->first(); @endphp
                            <option value="{{ $s->id }}"
                                data-name="{{ $s->name }}"
                                data-code="{{ $s->admission_no }}"
                                data-class="{{ $academic?->schoolClass?->name ?? 'N/A' }}"
                                data-section="{{ $academic?->section?->name ?? 'N/A' }}"
                                data-roll="{{ $academic?->roll_no ?? 'N/A' }}">
                                {{ $s->name }} ({{ $s->admission_no }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4 d-none" id="bc_employee_field">
                    <label class="form-label text-muted small fw-bold">SELECT STAFF MEMBER</label>
                    <select id="bc_employee_id" class="form-select form-control-modern" onchange="generateBarcode()">
                        <option value="">-- Choose Staff --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}"
                                data-name="{{ $emp->name }}"
                                data-code="{{ $emp->employee_code }}"
                                data-designation="{{ $emp->designation?->name ?? 'N/A' }}">
                                {{ $emp->name }} ({{ $emp->employee_code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">BARCODE FORMAT</label>
                    <select id="bc_format" class="form-select form-control-modern" onchange="generateBarcode()">
                        <option value="CODE128">CODE 128 (Recommended)</option>
                        <option value="CODE39">CODE 39</option>
                        <option value="EAN13">EAN-13</option>
                        <option value="ITF14">ITF-14</option>
                    </select>
                </div>

                <button class="btn btn-outline-primary w-100 fw-bold" onclick="downloadBarcode()">
                    <i class="bi bi-download me-1"></i>Download Barcode PNG
                </button>
            </div>
        </div>
    </div>

    <!-- Barcode Preview -->
    <div class="col-lg-7">
        <div class="card shadow-sm border-0 bg-white h-100" style="border-radius: 12px;">
            <div class="card-body p-4 d-flex flex-column align-items-center justify-content-center" style="min-height: 350px;">
                <div id="bcPlaceholder" class="text-center text-muted">
                    <i class="bi bi-upc-scan display-2 opacity-25 mb-3 d-block"></i>
                    <p>Select a student or staff member to generate their barcode</p>
                </div>
                <div id="bcOutputSection" class="text-center d-none">
                    <div class="p-4 bg-white border shadow-sm rounded d-inline-block mb-3">
                        <svg id="bcOutput"></svg>
                    </div>
                    <div id="bcLabel" class="fw-bold text-dark mb-1">NAME</div>
                    <div id="bcSubLabel" class="text-muted small">Code</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
<script>
    function toggleBcField() {
        const type = document.getElementById('bc_holder_type').value;
        document.getElementById('bc_student_field').classList.toggle('d-none', type !== 'student');
        document.getElementById('bc_employee_field').classList.toggle('d-none', type !== 'employee');
        generateBarcode();
    }

    function generateBarcode() {
        const type = document.getElementById('bc_holder_type').value;
        const format = document.getElementById('bc_format').value;
        let code = '', name = '', subLabel = '';

        if (type === 'student') {
            const sel = document.getElementById('bc_student_id');
            if (!sel.value) { showBcPlaceholder(); return; }
            const opt = sel.options[sel.selectedIndex];
            name = opt.dataset.name;
            code = opt.dataset.code;
            subLabel = `Class: ${opt.dataset.class}-${opt.dataset.section} | Roll: ${opt.dataset.roll}`;
        } else {
            const sel = document.getElementById('bc_employee_id');
            if (!sel.value) { showBcPlaceholder(); return; }
            const opt = sel.options[sel.selectedIndex];
            name = opt.dataset.name;
            code = opt.dataset.code;
            subLabel = opt.dataset.designation;
        }

        // EAN-13 requires exactly 12 digits — pad if needed
        let barcodeValue = code;
        if (format === 'EAN13') {
            barcodeValue = code.replace(/\D/g, '').padStart(12, '0').substring(0, 12);
        }

        try {
            JsBarcode('#bcOutput', barcodeValue, {
                format: format,
                lineColor: '#000',
                width: 2,
                height: 60,
                displayValue: true,
                fontOptions: 'bold',
                fontSize: 14,
            });
            document.getElementById('bcLabel').textContent = name.toUpperCase();
            document.getElementById('bcSubLabel').textContent = subLabel;
            document.getElementById('bcPlaceholder').classList.add('d-none');
            document.getElementById('bcOutputSection').classList.remove('d-none');
        } catch(e) {
            showBcPlaceholder();
            alert('Could not generate barcode for this format. Try CODE128.');
        }
    }

    function showBcPlaceholder() {
        document.getElementById('bcPlaceholder').classList.remove('d-none');
        document.getElementById('bcOutputSection').classList.add('d-none');
    }

    function downloadBarcode() {
        const svg = document.getElementById('bcOutput');
        if (!svg || !svg.innerHTML) { alert('Generate a barcode first.'); return; }
        const svgData = new XMLSerializer().serializeToString(svg);
        const canvas = document.createElement('canvas');
        const img = new Image();
        img.onload = function() {
            canvas.width = img.width;
            canvas.height = img.height;
            canvas.getContext('2d').drawImage(img, 0, 0);
            const link = document.createElement('a');
            link.download = 'barcode.png';
            link.href = canvas.toDataURL('image/png');
            link.click();
        };
        img.src = 'data:image/svg+xml;base64,' + btoa(unescape(encodeURIComponent(svgData)));
    }
</script>
@endsection
