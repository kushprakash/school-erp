@extends('layouts.school')

@section('title', 'QR Code Generator - ID Card Management')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div>
                <h5 class="fw-bold text-dark mb-1"><i class="bi bi-qr-code text-primary me-2"></i>QR Code Generator</h5>
                <p class="text-secondary small mb-0">Generate profile lookup QR codes for students or staff members. The QR encodes essential identity data.</p>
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
                    <select id="qr_holder_type" class="form-select form-control-modern" onchange="toggleQrHolderField()">
                        <option value="student">Student</option>
                        <option value="employee">Staff / Employee</option>
                    </select>
                </div>

                <div class="mb-3" id="qr_student_field">
                    <label class="form-label text-muted small fw-bold">SELECT STUDENT</label>
                    <select id="qr_student_id" class="form-select form-control-modern" onchange="generateQrCode()">
                        <option value="">-- Choose Student --</option>
                        @foreach($students as $s)
                            <option value="{{ $s->id }}"
                                data-name="{{ $s->name }}"
                                data-admission="{{ $s->admission_no }}"
                                data-mobile="{{ $s->student_mobile ?? '' }}"
                                data-blood="{{ $s->blood_group ?? '' }}">
                                {{ $s->name }} ({{ $s->admission_no }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4 d-none" id="qr_employee_field">
                    <label class="form-label text-muted small fw-bold">SELECT STAFF MEMBER</label>
                    <select id="qr_employee_id" class="form-select form-control-modern" onchange="generateQrCode()">
                        <option value="">-- Choose Staff --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}"
                                data-name="{{ $emp->name }}"
                                data-code="{{ $emp->employee_code }}"
                                data-mobile="{{ $emp->mobile ?? '' }}"
                                data-designation="{{ $emp->designation?->name ?? '' }}">
                                {{ $emp->name }} ({{ $emp->employee_code }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">QR SIZE</label>
                    <select id="qr_size" class="form-select form-control-modern" onchange="generateQrCode()">
                        <option value="128">Small (128px)</option>
                        <option value="200" selected>Medium (200px)</option>
                        <option value="300">Large (300px)</option>
                    </select>
                </div>

                <button class="btn btn-outline-primary w-100 fw-bold" onclick="downloadQr()">
                    <i class="bi bi-download me-1"></i>Download QR Code PNG
                </button>
            </div>
        </div>
    </div>

    <!-- QR Preview -->
    <div class="col-lg-7">
        <div class="card shadow-sm border-0 bg-white h-100" style="border-radius: 12px;">
            <div class="card-body p-4 d-flex flex-column align-items-center justify-content-center" style="min-height: 350px;">
                <div id="qrPlaceholder" class="text-center text-muted">
                    <i class="bi bi-qr-code display-2 opacity-25 mb-3 d-block"></i>
                    <p>Select a student or staff member to generate their QR code</p>
                </div>
                <div id="qrOutputSection" class="text-center d-none">
                    <div id="qrOutput" class="d-inline-block p-3 bg-white border shadow-sm rounded mb-3"></div>
                    <div id="qrLabel" class="fw-bold text-dark mb-1">NAME</div>
                    <div id="qrSubLabel" class="text-muted small mb-3">Identifier</div>
                    <div class="alert alert-info border-0 small py-2 px-3 mb-0" style="border-radius: 8px; background: #eff6ff;">
                        <i class="bi bi-info-circle me-1"></i>Scan this QR to retrieve identity details.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
    var qrInstance = null;
    var currentQrText = '';

    function toggleQrHolderField() {
        const type = document.getElementById('qr_holder_type').value;
        document.getElementById('qr_student_field').classList.toggle('d-none', type !== 'student');
        document.getElementById('qr_employee_field').classList.toggle('d-none', type !== 'employee');
        generateQrCode();
    }

    function generateQrCode() {
        const type = document.getElementById('qr_holder_type').value;
        const size = parseInt(document.getElementById('qr_size').value);
        let qrText = '', name = '', subLabel = '';

        if (type === 'student') {
            const sel = document.getElementById('qr_student_id');
            if (!sel.value) { showPlaceholder(); return; }
            const opt = sel.options[sel.selectedIndex];
            name = opt.dataset.name;
            subLabel = 'Admission No: ' + opt.dataset.admission;
            qrText = `TYPE:STUDENT\nNAME:${opt.dataset.name}\nADMISSION:${opt.dataset.admission}\nBLOOD:${opt.dataset.blood}\nMOBILE:${opt.dataset.mobile}`;
        } else {
            const sel = document.getElementById('qr_employee_id');
            if (!sel.value) { showPlaceholder(); return; }
            const opt = sel.options[sel.selectedIndex];
            name = opt.dataset.name;
            subLabel = 'Code: ' + opt.dataset.code + ' | ' + opt.dataset.designation;
            qrText = `TYPE:STAFF\nNAME:${opt.dataset.name}\nCODE:${opt.dataset.code}\nDESIGNATION:${opt.dataset.designation}\nMOBILE:${opt.dataset.mobile}`;
        }

        currentQrText = qrText;
        const outputDiv = document.getElementById('qrOutput');
        outputDiv.innerHTML = '';

        if (qrInstance) { try { qrInstance.clear(); } catch(e) {} qrInstance = null; }

        qrInstance = new QRCode(outputDiv, {
            text: qrText, width: size, height: size,
            colorDark: '#000000', colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.H
        });

        document.getElementById('qrLabel').textContent = name.toUpperCase();
        document.getElementById('qrSubLabel').textContent = subLabel;
        document.getElementById('qrPlaceholder').classList.add('d-none');
        document.getElementById('qrOutputSection').classList.remove('d-none');
    }

    function showPlaceholder() {
        document.getElementById('qrPlaceholder').classList.remove('d-none');
        document.getElementById('qrOutputSection').classList.add('d-none');
    }

    function downloadQr() {
        const canvas = document.querySelector('#qrOutput canvas');
        if (!canvas) { alert('Generate a QR code first.'); return; }
        const link = document.createElement('a');
        link.download = 'qr_code.png';
        link.href = canvas.toDataURL();
        link.click();
    }
</script>
@endsection
