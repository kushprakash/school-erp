<?php
$printFile = 'e:\xampp\htdocs\school-erp\resources\views\school\id_cards\print.blade.php';
$settingsFile = 'e:\xampp\htdocs\school-erp\resources\views\school\id_cards\settings.blade.php';

$content = file_get_contents($printFile);

// Extract CSS
preg_match('/<style>(.*?)<\/style>/s', $content, $cssMatch);
$css = $cssMatch[1];

// Make CSS smaller for settings page (scale down)
$css .= "
    #previewCardContainer {
        transform: scale(0.85);
        transform-origin: center top;
        transition: all 0.3s ease;
    }
    .preview-box {
        display: none;
    }
";

// Extract HTML blocks
preg_match('/<!-- Style 1: Sky Blue -->(.*?)<!-- Style 2/s', $content, $m1);
preg_match('/<!-- Style 2: Green -->(.*?)<!-- Style 3/s', $content, $m2);
preg_match('/<!-- Style 3: Purple -->(.*?)<!-- Style 4/s', $content, $m3);
preg_match('/<!-- Style 4: Orange -->(.*?)@endif/s', $content, $m4);

function cleanHtml($html) {
    // replace dynamic blade variables with dummy data for preview (except school)
    $html = preg_replace('/\{\{\s*\$holderName\s*\}\}/', 'STUDENT NAME', $html);
    $html = preg_replace('/\{\{\s*\$photo.*?\s*\}\}/', 'https://via.placeholder.com/130', $html);
    $html = preg_replace('/\{\{\s*\$lbl1\s*\}\}/', 'Father', $html);
    $html = preg_replace('/\{\{\s*\$val1\s*\}\}/', 'Mr. Raj Kumar', $html);
    $html = preg_replace('/\{\{\s*\$lbl2\s*\}\}/', 'Class', $html);
    $html = preg_replace('/\{\{\s*\$val2\s*\}\}/', 'VIII-A', $html);
    $html = preg_replace('/\{\{\s*\$lbl3\s*\}\}/', 'Roll', $html);
    $html = preg_replace('/\{\{\s*\$val3\s*\}\}/', '23', $html);
    $html = preg_replace('/\{\{\s*\$lbl4\s*\}\}/', 'DOB', $html);
    $html = preg_replace('/\{\{\s*\$val4\s*\}\}/', '12/04/2012', $html);
    $html = preg_replace('/\{\{\s*\$lbl5\s*\}\}/', 'Blood', $html);
    $html = preg_replace('/\{\{\s*\$val5\s*\}\}/', 'B+', $html);
    $html = preg_replace('/\{\{\s*\$lbl6\s*\}\}/', 'Contact', $html);
    $html = preg_replace('/\{\{\s*\$val6\s*\}\}/', '+91 9876543210', $html);
    $html = preg_replace('/\{\{\s*\$lbl7\s*\}\}/', 'Address', $html);
    $html = preg_replace('/\{\{\s*\$val7\s*\}\}/', '123, Education St, Delhi - 110001', $html);
    
    // Clean out Blade @ifs
    $html = str_replace('@if(!isset($templateId) || $templateId == \'1\')', '', $html);
    $html = str_replace('@elseif(isset($templateId) && $templateId == \'2\')', '', $html);
    $html = str_replace('@elseif(isset($templateId) && $templateId == \'3\')', '', $html);
    $html = str_replace('@elseif(isset($templateId) && $templateId == \'4\')', '', $html);
    
    // Inject dynamic school variables into the static placeholders
    // For logos
    $html = preg_replace('/src="\.\/logo.*?"/', 'src="{{ isset($school) && $school->logo ? asset($school->logo) : \'https://via.placeholder.com/100\' }}"', $html);
    
    // For school names
    $html = str_replace('<div class="school-name">OAKWOOD ACADEMY</div>', '<div class="school-name" style="font-size: 14px;">{{ strtoupper($school->name ?? \'SCHOOL NAME\') }}</div>', $html);
    $html = str_replace('<div class="school-name">GREENVIEW</div>', '<div class="school-name" style="font-size: 14px;">{{ strtoupper($school->name ?? \'SCHOOL NAME\') }}</div>', $html);
    $html = str_replace('<div class="school-name">ST. ANDREW\'S</div>', '<div class="school-name" style="font-size: 14px;">{{ strtoupper($school->name ?? \'SCHOOL NAME\') }}</div>', $html);
    $html = str_replace('<div class="school-name">BRIGHT FUTURE</div>', '<div class="school-name" style="font-size: 14px;">{{ strtoupper($school->name ?? \'SCHOOL NAME\') }}</div>', $html);

    // For school addresses
    $html = str_replace('123, Education Street, New Delhi - 110001', '{{ $school->address ?? \'School Address Here\' }}', $html);
    $html = str_replace('45, Green Valley Road, Lucknow - 226010', '{{ $school->address ?? \'School Address Here\' }}', $html);
    $html = str_replace('88, Modern Avenue, Mumbai - 400001', '{{ $school->address ?? \'School Address Here\' }}', $html);
    $html = str_replace('78, Bright Future Lane, Indore - 452010', '{{ $school->address ?? \'School Address Here\' }}', $html);

    // For phone and web
    $html = str_replace('Ph: 011-23456789 | www.abcps.edu.in', 'Ph: {{ $school->phone ?? \'N/A\' }} | {{ $school->website ?? \'\' }}', $html);
    $html = str_replace('Ph: 0522-4567890 | www.gvschool.in', 'Ph: {{ $school->phone ?? \'N/A\' }} | {{ $school->website ?? \'\' }}', $html);
    $html = str_replace('Ph: 022-98765432 | www.mps.edu.in', 'Ph: {{ $school->phone ?? \'N/A\' }} | {{ $school->website ?? \'\' }}', $html);
    $html = str_replace('Ph: 0731-1234567 | www.bfps.edu.in', 'Ph: {{ $school->phone ?? \'N/A\' }} | {{ $school->website ?? \'\' }}', $html);

    return trim($html);
}

$html1 = cleanHtml($m1[1]);
$html2 = cleanHtml($m2[1]);
$html3 = cleanHtml($m3[1]);
$html4 = cleanHtml($m4[1]);

$settingsCode = <<<EOT
@extends('layouts.school')

@section('title', 'ID Card Settings - ID Card Management')

@push('styles')
<style>
$css
</style>
@endpush

@section('content')
<div class="row animate-slide-up">
    <!-- Left Column: Settings Form -->
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 bg-white" style="border-radius: 12px;">
            <div class="card-body p-5">
                <h4 class="fw-bold text-dark mb-4"><i class="bi bi-gear-fill text-primary me-2"></i>ID Card Template Settings</h4>
                <p class="text-secondary mb-4">Select the default ID card template design to be used for students and staff when generating their cards directly from the list.</p>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible border-0 shadow-sm" role="alert" style="border-radius: 8px;">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible border-0 shadow-sm" role="alert" style="border-radius: 8px;">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <form method="POST" action="{{ route('school.id_cards.settings.save') }}">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Default Student ID Card Template</label>
                        <select name="student_template" id="student_template" class="form-select form-control-modern" required>
                            <option value="1" {{ \$studentTemplate == '1' ? 'selected' : '' }}>Style 1 - Sky Blue</option>
                            <option value="2" {{ \$studentTemplate == '2' ? 'selected' : '' }}>Style 2 - Green</option>
                            <option value="3" {{ \$studentTemplate == '3' ? 'selected' : '' }}>Style 3 - Purple</option>
                            <option value="4" {{ \$studentTemplate == '4' ? 'selected' : '' }}>Style 4 - Orange</option>
                        </select>
                        <div class="form-text">This design will be applied when you click "Print I Card" in the Student ID Cards list.</div>
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-bold text-dark">Default Staff ID Card Template</label>
                        <select name="staff_template" id="staff_template" class="form-select form-control-modern" required>
                            <option value="1" {{ \$staffTemplate == '1' ? 'selected' : '' }}>Style 1 - Sky Blue</option>
                            <option value="2" {{ \$staffTemplate == '2' ? 'selected' : '' }}>Style 2 - Green</option>
                            <option value="3" {{ \$staffTemplate == '3' ? 'selected' : '' }}>Style 3 - Purple</option>
                            <option value="4" {{ \$staffTemplate == '4' ? 'selected' : '' }}>Style 4 - Orange</option>
                        </select>
                        <div class="form-text">This design will be applied when you click "Print I Card" in the Staff ID Cards list.</div>
                    </div>

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary px-4 py-2 fw-bold">
                            <i class="bi bi-save me-2"></i>Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Column: Live Preview -->
    <div class="col-lg-6">
        <div class="card shadow-sm border-0 bg-white p-4" style="border-radius: 12px; min-height: 100%;">
            <h5 class="fw-bold text-dark mb-4 text-center">Live Preview</h5>
            <div id="previewCardContainer" class="d-flex justify-content-center">
                <div id="preview-1" class="preview-box">
                    $html1
                </div>
                <div id="preview-2" class="preview-box">
                    $html2
                </div>
                <div id="preview-3" class="preview-box">
                    $html3
                </div>
                <div id="preview-4" class="preview-box">
                    $html4
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function showPreview(id) {
        document.querySelectorAll('.preview-box').forEach(el => el.style.display = 'none');
        document.getElementById('preview-' + id).style.display = 'block';
    }

    document.getElementById('student_template').addEventListener('change', function() {
        showPreview(this.value);
    });
    
    document.getElementById('staff_template').addEventListener('change', function() {
        showPreview(this.value);
    });

    // On page load
    showPreview(document.getElementById('student_template').value);
    
    // Switch on focus so user sees what they're editing
    document.getElementById('student_template').addEventListener('focus', function() {
        showPreview(this.value);
    });
    document.getElementById('staff_template').addEventListener('focus', function() {
        showPreview(this.value);
    });
</script>
@endsection
EOT;

file_put_contents($settingsFile, $settingsCode);
echo "Settings rebuilt with dynamic school info.";
