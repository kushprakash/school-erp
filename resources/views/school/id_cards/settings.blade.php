@extends('layouts.school')

@section('title', 'ID Card Settings - ID Card Management')

@push('styles')
<style>

        

        



        .header-title {
            text-align: center;
            margin-bottom: 40px;
            color: #1e293b;
        }

        .header-title h1 {
            font-size: 32px;
            margin-bottom: 10px;
            font-weight: 800;
        }

        .showcase {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            max-width: 1400px;
        }

        /* Base Card Styling */
        .id-card {
            width: 320px;
            height: 520px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            background-color: var(--bg-tint);
            border: 2px solid var(--primary-dark);
        }

        /* Pattern Overlay */
        .pattern-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.15;
            z-index: 0;
        }

        .card-content {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        /* Header (Centered) */
        .card-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 16px 20px 8px 20px;
            text-align: center;
            gap: 6px;
        }

        .school-logo {
            width: 100px;
            height: 100px;
            border-radius: 8px;
            flex-shrink: 0;
            object-fit: contain;
            mix-blend-mode: multiply;
        }

        .school-info {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .school-name {
            font-size: 18px;
            font-weight: 800;
            color: var(--primary-dark);
            line-height: 1.1;
            text-transform: uppercase;
            margin-top: -20px;
        }

        .tagline {
            font-size: 9px;
            color: var(--text-color);
            margin-top: 2px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Profile Section */
        .profile-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 10px;
            position: relative;
        }

        .student-photo {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--primary-light);
            background-color: #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .banner {
            background-color: var(--primary-dark);
            color: white;
            font-weight: 800;
            padding: 6px 16px;
            border-radius: 20px;
            position: absolute;
            bottom: -10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            letter-spacing: 0.5px;
            text-transform: uppercase;
            font-size: 12px;
        }

        /* Student Info */
        .student-info {
            margin-top: 25px;
            padding: 0 25px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex-grow: 1;
            align-items: flex-start;
        }

        .info-row {
            display: flex;
            font-size: 12px;
            color: var(--text-color);
            line-height: 1.3;
            width: 100%;
            justify-content: flex-start;
        }

        .info-row.multi {
            justify-content: space-between;
        }

        .info-group {
            display: flex;
            align-items: flex-start;
        }

        .label {
            width: 75px;
            font-weight: 800;
            color: var(--text-color);
            flex-shrink: 0;
            text-align: left;
        }

        .label.short {
            width: 35px;
            margin-left: 2px;
        }

        .colon {
            width: 10px;
            font-weight: 800;
            flex-shrink: 0;
            text-align: center;
        }

        .value {
            flex-grow: 1;
            font-weight: 800;
            text-align: left;
        }

        /* Extras Section (Barcode) */
        .extras {
            padding: 0 20px;
            height: 35px;
            display: flex;
            justify-content: center;
            align-items: flex-end;
            margin-bottom: 15px;
            width: 100%;
        }

        .barcode {
            width: 140px;
            height: 20px;
            background: repeating-linear-gradient(to right,
                    var(--text-color) 0,
                    var(--text-color) 2px,
                    transparent 2px,
                    transparent 4px,
                    var(--text-color) 4px,
                    var(--text-color) 5px,
                    transparent 5px,
                    transparent 7px,
                    var(--text-color) 7px,
                    var(--text-color) 10px,
                    transparent 10px,
                    transparent 12px);
        }

        /* Footer */
        .card-footer {
            background-color: var(--primary-dark);
            color: white;
            text-align: center;
            padding: 20px 15px 15px 15px;
            font-size: 10px;
            position: relative;
            margin-top: auto;
        }

        /* Wavy / Curved Top Edge */
        .footer-curve {
            position: absolute;
            top: -19px;
            left: 0;
            width: 100%;
            height: 20px;
            overflow: hidden;
            line-height: 0;
        }

        .footer-curve svg {
            display: block;
            width: 100%;
            height: 100%;
        }

        .footer-curve svg path {
            fill: var(--primary-dark);
        }

        .address-line {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            margin-bottom: 4px;
            font-weight: 600;
        }

        .contact-line {
            font-weight: 500;
            opacity: 0.9;
        }

        .pin-icon {
            width: 10px;
            height: 10px;
            fill: white;
        }

        /* --- Style 1: Sky Blue --- */
        .style-1 {
            --primary-dark: #1976D2;
            --primary-light: #42A5F5;
            --bg-tint: #F5F9FF;
            --text-color: #263238;
        }

        .style-1 .pattern-overlay {
            background-image: radial-gradient(var(--primary-light) 15%, transparent 16%),
                radial-gradient(var(--primary-light) 15%, transparent 16%);
            background-size: 20px 20px;
            background-position: 0 0, 10px 10px;
        }

        /* --- Style 2: Green --- */
        .style-2 {
            --primary-dark: #2E7D32;
            --primary-light: #66BB6A;
            --bg-tint: #F1FFF4;
            --text-color: #263238;
        }

        .style-2 .pattern-overlay {
            background:
                linear-gradient(30deg, var(--primary-light) 12%, transparent 12.5%, transparent 87%, var(--primary-light) 87.5%, var(--primary-light)),
                linear-gradient(150deg, var(--primary-light) 12%, transparent 12.5%, transparent 87%, var(--primary-light) 87.5%, var(--primary-light)),
                linear-gradient(30deg, var(--primary-light) 12%, transparent 12.5%, transparent 87%, var(--primary-light) 87.5%, var(--primary-light)),
                linear-gradient(150deg, var(--primary-light) 12%, transparent 12.5%, transparent 87%, var(--primary-light) 87.5%, var(--primary-light)),
                linear-gradient(60deg, transparent 25%, var(--primary-light) 25.5%, var(--primary-light) 27%, transparent 27.5%, transparent 75%, var(--primary-light) 75.5%, var(--primary-light) 77%, transparent 77.5%),
                linear-gradient(60deg, transparent 25%, var(--primary-light) 25.5%, var(--primary-light) 27%, transparent 27.5%, transparent 75%, var(--primary-light) 75.5%, var(--primary-light) 77%, transparent 77.5%);
            background-size: 40px 70px;
            background-position: 0 0, 0 0, 20px 35px, 20px 35px, 0 0, 20px 35px;
            opacity: 0.1;
        }

        /* --- Style 3: Purple --- */
        .style-3 {
            --primary-dark: #6A1B9A;
            --primary-light: #AB47BC;
            --bg-tint: #FCF7FF;
            --text-color: #263238;
        }

        .style-3 .pattern-overlay {
            background: repeating-radial-gradient(circle at 50% 100%,
                    transparent 0,
                    transparent 10px,
                    var(--primary-light) 10px,
                    var(--primary-light) 11px);
            background-size: 40px 20px;
            opacity: 0.15;
        }

        /* --- Style 4: Orange --- */
        .style-4 {
            --primary-dark: #EF6C00;
            --primary-light: #FFA726;
            --bg-tint: #FFF8F0;
            --text-color: #263238;
        }

        .style-4 .pattern-overlay {
            background:
                repeating-linear-gradient(45deg, var(--primary-light) 0, var(--primary-light) 1px, transparent 1px, transparent 15px),
                repeating-linear-gradient(-45deg, var(--primary-light) 0, var(--primary-light) 1px, transparent 1px, transparent 15px);
            opacity: 0.2;
        }

        @media (max-width: 1400px) {
            .showcase {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .showcase {
                grid-template-columns: 1fr;
            }
        }
    
    #previewCardContainer {
        transform: scale(0.85);
        transform-origin: center top;
        transition: all 0.3s ease;
    }
    .preview-box {
        display: none;
    }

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
                            <option value="1" {{ $studentTemplate == '1' ? 'selected' : '' }}>Style 1 - Sky Blue</option>
                            <option value="2" {{ $studentTemplate == '2' ? 'selected' : '' }}>Style 2 - Green</option>
                            <option value="3" {{ $studentTemplate == '3' ? 'selected' : '' }}>Style 3 - Purple</option>
                            <option value="4" {{ $studentTemplate == '4' ? 'selected' : '' }}>Style 4 - Orange</option>
                        </select>
                        <div class="form-text">This design will be applied when you click "Print I Card" in the Student ID Cards list.</div>
                    </div>

                    <div class="mb-5">
                        <label class="form-label fw-bold text-dark">Default Staff ID Card Template</label>
                        <select name="staff_template" id="staff_template" class="form-select form-control-modern" required>
                            <option value="1" {{ $staffTemplate == '1' ? 'selected' : '' }}>Style 1 - Sky Blue</option>
                            <option value="2" {{ $staffTemplate == '2' ? 'selected' : '' }}>Style 2 - Green</option>
                            <option value="3" {{ $staffTemplate == '3' ? 'selected' : '' }}>Style 3 - Purple</option>
                            <option value="4" {{ $staffTemplate == '4' ? 'selected' : '' }}>Style 4 - Orange</option>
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
        <style>
        

        



        .header-title {
            text-align: center;
            margin-bottom: 40px;
            color: #1e293b;
        }

        .header-title h1 {
            font-size: 32px;
            margin-bottom: 10px;
            font-weight: 800;
        }

        .showcase {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 30px;
            max-width: 1400px;
        }

        /* Base Card Styling */
        .id-card {
            width: 320px;
            height: 520px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            background-color: var(--bg-tint);
            border: 2px solid var(--primary-dark);
        }

        /* Pattern Overlay */
        .pattern-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.15;
            z-index: 0;
        }

        .card-content {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        /* Header (Centered) */
        .card-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 16px 20px 8px 20px;
            text-align: center;
            gap: 6px;
        }

        .school-logo {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            flex-shrink: 0;
            object-fit: contain;
            mix-blend-mode: multiply;
        }

        .school-info {
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .school-name {
            font-size: 18px;
            font-weight: 800;
            color: var(--primary-dark);
            line-height: 1.1;
            text-transform: uppercase;
            margin-top: -10px;
        }

        .tagline {
            font-size: 9px;
            color: var(--text-color);
            margin-top: 2px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Profile Section */
        .profile-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 10px;
            position: relative;
        }

        .student-photo {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid var(--primary-light);
            background-color: #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .banner {
            background-color: var(--primary-dark);
            color: white;
            font-weight: 800;
            padding: 6px 16px;
            border-radius: 20px;
            position: absolute;
            bottom: -10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            letter-spacing: 0.5px;
            text-transform: uppercase;
            font-size: 12px;
        }

        /* Student Info */
        .student-info {
            margin-top: 25px;
            padding: 0 25px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex-grow: 1;
            align-items: flex-start;
        }

        .info-row {
            display: flex;
            font-size: 12px;
            color: var(--text-color);
            line-height: 1.3;
            width: 100%;
            justify-content: flex-start;
        }

        .info-row.multi {
            justify-content: space-between;
        }

        .info-group {
            display: flex;
            align-items: flex-start;
        }

        .label {
            width: 75px;
            font-weight: 800;
            color: var(--text-color);
            flex-shrink: 0;
            text-align: left;
        }

        .label.short {
            width: 35px;
            margin-left: 2px;
        }

        .colon {
            width: 10px;
            font-weight: 800;
            flex-shrink: 0;
            text-align: center;
        }

        .value {
            flex-grow: 1;
            font-weight: 800;
            text-align: left;
        }

        /* Extras Section (Barcode) */
        .extras {
            padding: 0 20px;
            height: 35px;
            display: flex;
            justify-content: center;
            align-items: flex-end;
            margin-bottom: 15px;
            width: 100%;
        }

        .barcode {
            width: 140px;
            height: 20px;
            background: repeating-linear-gradient(to right,
                    var(--text-color) 0,
                    var(--text-color) 2px,
                    transparent 2px,
                    transparent 4px,
                    var(--text-color) 4px,
                    var(--text-color) 5px,
                    transparent 5px,
                    transparent 7px,
                    var(--text-color) 7px,
                    var(--text-color) 10px,
                    transparent 10px,
                    transparent 12px);
        }

        /* Footer */
        .card-footer {
            background-color: var(--primary-dark);
            color: white;
            text-align: center;
            padding: 20px 15px 15px 15px;
            font-size: 10px;
            position: relative;
            margin-top: auto;
        }

        /* Wavy / Curved Top Edge */
        .footer-curve {
            position: absolute;
            top: -19px;
            left: 0;
            width: 100%;
            height: 20px;
            overflow: hidden;
            line-height: 0;
        }

        .footer-curve svg {
            display: block;
            width: 100%;
            height: 100%;
        }

        .footer-curve svg path {
            fill: var(--primary-dark);
        }

        .address-line {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            margin-bottom: 4px;
            font-weight: 600;
        }

        .contact-line {
            font-weight: 500;
            opacity: 0.9;
        }

        .pin-icon {
            width: 10px;
            height: 10px;
            fill: white;
        }

        /* --- Style 1: Sky Blue --- */
        .style-1 {
            --primary-dark: #1976D2;
            --primary-light: #42A5F5;
            --bg-tint: #F5F9FF;
            --text-color: #263238;
        }

        .style-1 .pattern-overlay {
            background-image: radial-gradient(var(--primary-light) 15%, transparent 16%),
                radial-gradient(var(--primary-light) 15%, transparent 16%);
            background-size: 20px 20px;
            background-position: 0 0, 10px 10px;
        }

        /* --- Style 2: Green --- */
        .style-2 {
            --primary-dark: #2E7D32;
            --primary-light: #66BB6A;
            --bg-tint: #F1FFF4;
            --text-color: #263238;
        }

        .style-2 .pattern-overlay {
            background:
                linear-gradient(30deg, var(--primary-light) 12%, transparent 12.5%, transparent 87%, var(--primary-light) 87.5%, var(--primary-light)),
                linear-gradient(150deg, var(--primary-light) 12%, transparent 12.5%, transparent 87%, var(--primary-light) 87.5%, var(--primary-light)),
                linear-gradient(30deg, var(--primary-light) 12%, transparent 12.5%, transparent 87%, var(--primary-light) 87.5%, var(--primary-light)),
                linear-gradient(150deg, var(--primary-light) 12%, transparent 12.5%, transparent 87%, var(--primary-light) 87.5%, var(--primary-light)),
                linear-gradient(60deg, transparent 25%, var(--primary-light) 25.5%, var(--primary-light) 27%, transparent 27.5%, transparent 75%, var(--primary-light) 75.5%, var(--primary-light) 77%, transparent 77.5%),
                linear-gradient(60deg, transparent 25%, var(--primary-light) 25.5%, var(--primary-light) 27%, transparent 27.5%, transparent 75%, var(--primary-light) 75.5%, var(--primary-light) 77%, transparent 77.5%);
            background-size: 40px 70px;
            background-position: 0 0, 0 0, 20px 35px, 20px 35px, 0 0, 20px 35px;
            opacity: 0.1;
        }

        /* --- Style 3: Purple --- */
        .style-3 {
            --primary-dark: #6A1B9A;
            --primary-light: #AB47BC;
            --bg-tint: #FCF7FF;
            --text-color: #263238;
        }

        .style-3 .pattern-overlay {
            background: repeating-radial-gradient(circle at 50% 100%,
                    transparent 0,
                    transparent 10px,
                    var(--primary-light) 10px,
                    var(--primary-light) 11px);
            background-size: 40px 20px;
            opacity: 0.15;
        }

        /* --- Style 4: Orange --- */
        .style-4 {
            --primary-dark: #EF6C00;
            --primary-light: #FFA726;
            --bg-tint: #FFF8F0;
            --text-color: #263238;
        }

        .style-4 .pattern-overlay {
            background:
                repeating-linear-gradient(45deg, var(--primary-light) 0, var(--primary-light) 1px, transparent 1px, transparent 15px),
                repeating-linear-gradient(-45deg, var(--primary-light) 0, var(--primary-light) 1px, transparent 1px, transparent 15px);
            opacity: 0.2;
        }

        @media (max-width: 1400px) {
            .showcase {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .showcase {
                grid-template-columns: 1fr;
            }
        }
    </style>


    <div class="showcase">

        <!-- Style 1: Sky Blue -->
        <div id="preview-1" class="preview-box id-card style-1" style="display: {{ $studentTemplate == '1' ? 'block' : 'none' }};">
            <div class="pattern-overlay"></div>
            <div class="card-content">
                <div class="card-header">
                    <img src="{{ isset($school) && $school->logo ? asset($school->logo) : 'https://via.placeholder.com/100' }}" alt="Oakwood Academy Logo" class="school-logo">
                    <div class="school-info">
                        <div class="school-name">{{ $school->school_name }}</div>
                        <div class="tagline">School Code - {{ $school->school_code }}</div>
                    </div>
                </div>

                <div class="profile-section">
                    <img src="{{ url('uploads/student2.png')}}" alt="Student Photo" class="student-photo"
                        onerror="this.src='{{ url('uploads/student2.png')}}'">
                    <div class="banner">Priya Kumari</div>
                </div>

                <div class="student-info">
                    <div class="info-row"><span class="label">Father</span><span class="colon">:</span><span
                            class="value">Mr. Raj Kumar</span></div>
                    <div class="info-row"><span class="label">Class</span><span class="colon">:</span><span
                            class="value">VIII-A</span></div>
                    <div class="info-row"><span class="label">Roll</span><span class="colon">:</span><span
                            class="value">23</span></div>
                    <div class="info-row"><span class="label">DOB</span><span class="colon">:</span><span
                            class="value">12/04/2012</span></div>
                    <div class="info-row"><span class="label">Blood</span><span class="colon">:</span><span
                            class="value">B+</span></div>
                    <div class="info-row"><span class="label">Contact</span><span class="colon">:</span><span
                            class="value">+91 9876543210</span></div>
                    <div class="info-row"><span class="label">Address</span><span class="colon">:</span><span
                            class="value" style="font-size: 9.5px;">123, Education St, Delhi - 110001</span></div>
                </div>

                <div class="extras">
                    <div class="barcode"></div>
                </div>

                <div class="card-footer">
                    <div class="footer-curve">
                        <svg viewBox="0 0 320 20" preserveAspectRatio="none">
                            <path d="M0,20 L320,20 L320,0 C250,20 70,20 0,0 Z"></path>
                        </svg>
                    </div>
                    <div class="address-line">
                        <svg class="pin-icon" viewBox="0 0 24 24">
                            <path
                                d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
                        </svg>
                        {{ $schoolData['school_address'] ?? 'School Address Here' }}
                    </div>
                    <div class="contact-line">Ph: {{  $school->mobile }} | {{  $school->email }}</div>
                </div>
            </div>
        </div>

        <!-- Style 2: Green -->
        <div id="preview-2" class="preview-box id-card style-2" style="display: {{ $studentTemplate == '2' ? 'block' : 'none' }};">
            <div class="pattern-overlay"></div>
            <div class="card-content">
                <div class="card-header">
                    <img src="{{ isset($school) && $school->logo ? asset($school->logo) : 'https://via.placeholder.com/100' }}" alt="Oakwood Academy Logo" class="school-logo">
                    <div class="school-info">
                        <div class="school-name">{{ $school->school_name }}</div>
                        <div class="tagline">School Code - {{ $school->school_code }}</div>
                    </div>
                </div>
                <div class="profile-section">
                    <img src="./student2.png" alt="Student Photo" class="student-photo"
                        onerror="this.src='{{ url('uploads/student2.png')}}'">
                    <div class="banner">Priya Kumari</div>
                </div>

                <div class="student-info">
                    <div class="info-row"><span class="label">Father</span><span class="colon">:</span><span
                            class="value">Mr. Raj Kumar</span></div>
                    <div class="info-row"><span class="label">Class</span><span class="colon">:</span><span
                            class="value">VIII-A</span></div>
                    <div class="info-row"><span class="label">Roll</span><span class="colon">:</span><span
                            class="value">23</span></div>
                    <div class="info-row"><span class="label">DOB</span><span class="colon">:</span><span
                            class="value">12/04/2012</span></div>
                    <div class="info-row"><span class="label">Blood</span><span class="colon">:</span><span
                            class="value">B+</span></div>
                    <div class="info-row"><span class="label">Contact</span><span class="colon">:</span><span
                            class="value">+91 9876543210</span></div>
                    <div class="info-row"><span class="label">Address</span><span class="colon">:</span><span
                            class="value" style="font-size: 9.5px;">123, Education St, Delhi - 110001</span></div>
                </div>


                <div class="extras">
                    <div class="barcode"></div>
                </div>

                 <div class="card-footer">
                    <div class="footer-curve">
                        <svg viewBox="0 0 320 20" preserveAspectRatio="none">
                            <path d="M0,20 L320,20 L320,0 C250,20 70,20 0,0 Z"></path>
                        </svg>
                    </div>
                    <div class="address-line">
                        <svg class="pin-icon" viewBox="0 0 24 24">
                            <path
                                d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
                        </svg>
                        {{ $schoolData['school_address'] ?? 'School Address Here' }}
                    </div>
                    <div class="contact-line">Ph: {{  $school->mobile }} | {{  $school->email }}</div>
                </div>
            </div>
        </div>

        <!-- Style 3: Purple -->
        <div id="preview-3" class="preview-box id-card style-3" style="display: {{ $studentTemplate == '3' ? 'block' : 'none' }};">
            <div class="pattern-overlay"></div>
            <div class="card-content">
                <div class="card-header">
                    <img src="{{ isset($school) && $school->logo ? asset($school->logo) : 'https://via.placeholder.com/100' }}" alt="Oakwood Academy Logo" class="school-logo">
                    <div class="school-info">
                        <div class="school-name">{{ $school->school_name }}</div>
                        <div class="tagline">School Code - {{ $school->school_code }}</div>
                    </div>
                </div>

                <div class="profile-section">
                    <img src="./student3.png" alt="Student Photo" class="student-photo"
                        onerror="this.src='{{ url('uploads/student2.png')}}'">
                    <div class="banner">Priya Kumari</div>
                </div>

                <div class="student-info">
                    <div class="info-row"><span class="label">Father</span><span class="colon">:</span><span
                            class="value">Mr. Raj Kumar</span></div>
                    <div class="info-row"><span class="label">Class</span><span class="colon">:</span><span
                            class="value">VIII-A</span></div>
                    <div class="info-row"><span class="label">Roll</span><span class="colon">:</span><span
                            class="value">23</span></div>
                    <div class="info-row"><span class="label">DOB</span><span class="colon">:</span><span
                            class="value">12/04/2012</span></div>
                    <div class="info-row"><span class="label">Blood</span><span class="colon">:</span><span
                            class="value">B+</span></div>
                    <div class="info-row"><span class="label">Contact</span><span class="colon">:</span><span
                            class="value">+91 9876543210</span></div>
                    <div class="info-row"><span class="label">Address</span><span class="colon">:</span><span
                            class="value" style="font-size: 9.5px;">123, Education St, Delhi - 110001</span></div>
                </div>

                <div class="extras">
                    <div class="barcode"></div>
                </div>

                 <div class="card-footer">
                    <div class="footer-curve">
                        <svg viewBox="0 0 320 20" preserveAspectRatio="none">
                            <path d="M0,20 L320,20 L320,0 C250,20 70,20 0,0 Z"></path>
                        </svg>
                    </div>
                    <div class="address-line">
                        <svg class="pin-icon" viewBox="0 0 24 24">
                            <path
                                d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
                        </svg>
                        {{ $schoolData['school_address'] ?? 'School Address Here' }}
                    </div>
                    <div class="contact-line">Ph: {{  $school->mobile }} | {{  $school->email }}</div>
                </div>
            </div>
        </div>

        <!-- Style 4: Orange -->
        <div id="preview-4" class="preview-box id-card style-4" style="display: {{ $studentTemplate == '4' ? 'block' : 'none' }};">
            <div class="pattern-overlay"></div>
            <div class="card-content">
                <div class="card-header">
                    <img src="{{ isset($school) && $school->logo ? asset($school->logo) : 'https://via.placeholder.com/100' }}" alt="Oakwood Academy Logo" class="school-logo">
                    <div class="school-info">
                        <div class="school-name">{{ $school->school_name }}</div>
                        <div class="tagline">School Code - {{ $school->school_code }}</div>
                    </div>
                </div>

                <div class="profile-section">
                    <img src="./student4.png" alt="Student Photo" class="student-photo"
                        onerror="this.src='{{ url('uploads/student2.png')}}'">
                    <div class="banner">Priya Kumari</div>
                </div>

                <div class="student-info">
                    <div class="info-row"><span class="label">Father</span><span class="colon">:</span><span
                            class="value">Mr. Raj Kumar</span></div>
                    <div class="info-row"><span class="label">Class</span><span class="colon">:</span><span
                            class="value">VIII-A</span></div>
                    <div class="info-row"><span class="label">Roll</span><span class="colon">:</span><span
                            class="value">23</span></div>
                    <div class="info-row"><span class="label">DOB</span><span class="colon">:</span><span
                            class="value">12/04/2012</span></div>
                    <div class="info-row"><span class="label">Blood</span><span class="colon">:</span><span
                            class="value">B+</span></div>
                    <div class="info-row"><span class="label">Contact</span><span class="colon">:</span><span
                            class="value">+91 9876543210</span></div>
                    <div class="info-row"><span class="label">Address</span><span class="colon">:</span><span
                            class="value" style="font-size: 9.5px;">123, Education St, Delhi - 110001</span></div>
                </div>

                <div class="extras">
                    <div class="barcode"></div>
                </div>

                 <div class="card-footer">
                    <div class="footer-curve">
                        <svg viewBox="0 0 320 20" preserveAspectRatio="none">
                            <path d="M0,20 L320,20 L320,0 C250,20 70,20 0,0 Z"></path>
                        </svg>
                    </div>
                    <div class="address-line">
                        <svg class="pin-icon" viewBox="0 0 24 24">
                            <path
                                d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z" />
                        </svg>
                        {{ $schoolData['school_address'] ?? 'School Address Here' }}
                    </div>
                    <div class="contact-line">Ph: {{  $school->mobile }} | {{  $school->email }}</div>
                </div>
            </div>
        </div>

    </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    const studentDummyData = `
        <div class="info-row"><span class="label">Father</span><span class="colon">:</span><span class="value">Mr Raj Kumar</span></div>
        <div class="info-row"><span class="label">Class</span><span class="colon">:</span><span class="value">I / A</span></div>
        <div class="info-row"><span class="label">Roll</span><span class="colon">:</span><span class="value">5</span></div>
        <div class="info-row"><span class="label">DOB</span><span class="colon">:</span><span class="value">22/02/2222</span></div>
        <div class="info-row"><span class="label">Blood</span><span class="colon">:</span><span class="value">B+</span></div>
        <div class="info-row"><span class="label">Contact</span><span class="colon">:</span><span class="value">7255818469</span></div>
        <div class="info-row"><span class="label">Address</span><span class="colon">:</span><span class="value" style="font-size: 9.5px;">Goraul Chowk Bus Stop Goraul, NH 77</span></div>
    `;

    const staffDummyData = `
        <div class="info-row"><span class="label" style="width:85px;">Department</span><span class="colon">:</span><span class="value">Academics</span></div>
        <div class="info-row"><span class="label" style="width:85px;">Designation</span><span class="colon">:</span><span class="value">Teacher</span></div>
        <div class="info-row"><span class="label" style="width:85px;">Employee ID</span><span class="colon">:</span><span class="value">EMP1001</span></div>
        <div class="info-row"><span class="label" style="width:85px;">DOJ</span><span class="colon">:</span><span class="value">09/06/2026</span></div>
        <div class="info-row"><span class="label" style="width:85px;">Blood Group</span><span class="colon">:</span><span class="value">O+</span></div>
        <div class="info-row"><span class="label" style="width:85px;">Contact</span><span class="colon">:</span><span class="value">9546042639</span></div>
        <div class="info-row"><span class="label" style="width:85px;">Address</span><span class="colon">:</span><span class="value" style="font-size: 9px;">Goraul Chowk Bus Stop Goraul, NH 77</span></div>
    `;

    function showPreview(id, type = 'student') {
        document.querySelectorAll('.preview-box').forEach(el => el.style.display = 'none');
        let previewBox = document.getElementById('preview-' + id);
        if (previewBox) {
            previewBox.style.display = 'block';
            let infoBox = previewBox.querySelector('.student-info');
            if (infoBox) {
                infoBox.innerHTML = type === 'staff' ? staffDummyData : studentDummyData;
            }
        }
    }

    document.getElementById('student_template').addEventListener('change', function() {
        showPreview(this.value, 'student');
    });
    
    document.getElementById('staff_template').addEventListener('change', function() {
        showPreview(this.value, 'staff');
    });

    // On page load
    showPreview(document.getElementById('student_template').value, 'student');
    
    // Switch on focus so user sees what they're editing
    document.getElementById('student_template').addEventListener('focus', function() {
        showPreview(this.value, 'student');
    });
    document.getElementById('staff_template').addEventListener('focus', function() {
        showPreview(this.value, 'staff');
    });
</script>
@endsection