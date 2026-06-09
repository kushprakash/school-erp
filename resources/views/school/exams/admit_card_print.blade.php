<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admit Cards Print</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css">
    <!-- Google Font: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            background-color: #f1f5f9;
            font-family: 'Outfit', sans-serif;
            color: #1e293b;
            padding: 20px;
            margin: 0;
        }
        
        .admit-cards-container {
            display: flex;
            flex-direction: column;
            gap: 30px;
        }

        .admit-card-page {
            width: 21cm;
            min-height: 29.7cm;
            margin: 0 auto;
            background: #fff;
            border: 2px solid #0f172a;
            padding: 1.2cm;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            position: relative;
            box-sizing: border-box;
            page-break-inside: avoid;
            page-break-after: always;
            border-radius: 12px;
            background-image: radial-gradient(rgba(30, 58, 138, 0.02) 1px, transparent 0);
            background-size: 24px 24px;
        }

        /* Watermark Background */
        .admit-card-page::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            width: 350px;
            height: 350px;
            background-image: url('{{ asset($current_school->logo ?? "https://cdn-icons-png.flaticon.com/512/3364/3364134.png") }}');
            background-size: contain;
            background-repeat: no-repeat;
            background-position: center;
            opacity: 0.03;
            pointer-events: none;
            z-index: 0;
        }

        .header-logo {
            width: 85px;
            height: 85px;
            object-fit: contain;
        }

        .school-title {
            font-size: 24px;
            font-weight: 800;
            text-transform: uppercase;
            color: #1e3a8a;
            letter-spacing: 0.5px;
        }

        .school-branch {
            font-size: 13.5px;
            font-weight: 700;
            color: #2563eb;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .school-sub {
            font-size: 13px;
            color: #475569;
        }

        .school-details-right {
            font-size: 11.5px;
            font-weight: 500;
            line-height: 1.5;
        }

        .school-details-right span, .school-details-right div {
            color: #475569;
        }

        .exam-badge {
            background: #eff6ff;
            color: #1d4ed8;
            font-size: 12px;
            font-weight: 700;
            padding: 5px 14px;
            border-radius: 50px;
            display: inline-block;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: 1px solid #dbeafe;
        }

        .card-title-banner {
            font-size: 15px;
            font-weight: 800;
            background: linear-gradient(135deg, #1e3a8a, #3b82f6);
            color: #fff;
            padding: 6px 24px;
            border-radius: 4px;
            display: inline-block;
            margin-top: 5px;
            margin-bottom: 20px;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            box-shadow: 0 4px 6px -1px rgba(30, 58, 138, 0.15);
        }

        .student-info-section {
            position: relative;
            z-index: 1;
        }

        .info-table td {
            padding: 6px 10px;
            font-size: 13.5px;
            line-height: 1.4;
            border-bottom: 1px solid #f1f5f9;
        }

        .info-table tr:last-child td {
            border-bottom: none;
        }

        .photo-box-new {
            width: 110px;
            height: 130px;
            border: 2px dashed #cbd5e1;
            border-radius: 6px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            color: #64748b;
            text-align: center;
            background: #f8fafc;
            overflow: hidden;
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.02);
        }
        
        .photo-box-new img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .section-header {
            font-size: 13px;
            font-weight: 700;
            color: #1e3a8a;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 5px;
            margin-top: 20px;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .timetable-table {
            border: 1px solid #e2e8f0;
            border-collapse: collapse;
            z-index: 1;
            position: relative;
        }

        .timetable-table th {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #334155;
            font-weight: 600;
            font-size: 11px;
            padding: 8px 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .timetable-table td {
            border: 1px solid #e2e8f0;
            padding: 8px 10px;
            font-size: 12.5px;
            color: #334155;
        }

        .instructions-container {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            padding: 12px;
            z-index: 1;
            position: relative;
        }

        .instructions-title {
            font-size: 11.5px;
            font-weight: 700;
            color: #1e3a8a;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .instructions-list {
            font-size: 10.5px;
            color: #475569;
            line-height: 1.5;
            padding-left: 15px;
            margin: 0;
        }

        .instructions-list li {
            margin-bottom: 3px;
        }

        .signature-section {
            margin-top: 30px;
            z-index: 1;
            position: relative;
        }

        .signature-line {
            border-top: 1.5px dashed #cbd5e1;
            width: 150px;
            margin: 30px auto 6px auto;
        }

        .signature-title {
            font-size: 10.5px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        @media print {
            body {
                background-color: #fff;
                padding: 0;
                margin: 0;
            }
            .admit-card-page {
                box-shadow: none;
                border: 2px solid #000;
                margin: 0;
                padding: 1cm;
                width: 21cm;
                height: 29.7cm;
                page-break-after: always;
                page-break-inside: avoid;
                border-radius: 0;
                background-image: none;
            }
            .admit-card-page::before {
                opacity: 0.04;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="container text-center my-3 no-print">
    <button onclick="window.print()" class="btn btn-primary btn-lg shadow-sm px-5"><i class="bi bi-printer me-2"></i>Print Admit Card(s)</button>
</div>

<div class="admit-cards-container">
    @foreach($students as $student)
    <div class="admit-card-page">
        <!-- Header -->
        <div class="row align-items-center border-bottom pb-3 mb-4 student-info-section">
            <!-- Left Side: Logo & School Name Details -->
            <div class="col-7 d-flex align-items-center">
                <img src="{{ asset($current_school->logo ?? 'https://cdn-icons-png.flaticon.com/512/3364/3364134.png') }}" class="header-logo me-3" alt="Logo">
                <div>
                    <h1 class="school-title mb-1 text-start">{{ $current_school->school_name ?? 'CBSE High School' }}</h1>
                    <div class="school-branch text-start fw-bold text-primary mb-1">Branch: {{ $school->name ?? 'Main Campus' }}</div>
                    <div class="school-sub fw-semibold text-muted text-start mb-2">Affiliated to CBSE • Code: {{ $school->code ?? 'GP001' }}</div>
                    <div class="text-start">
                        <span class="">Exam Name - {{ $exam->name }}</span>
                    </div>
                </div>
            </div>
            <!-- Right Side: Detailed School Info -->
            <div class="col-5 text-end school-details-right">
                <div class="mb-1"><i class="bi bi-geo-alt-fill text-primary me-1"></i>{{ $school->address ?? 'Main Campus, India' }}</div>
                <div class="mb-1"><i class="bi bi-telephone-fill text-primary me-1"></i>{{ $school->mobile ?? '+91 98765 43210' }}</div>
                <div class="mb-1"><i class="bi bi-envelope-fill text-primary me-1"></i>{{ $school->email ?? 'info@school.edu' }}</div>
                <div><i class="bi bi-globe text-primary me-1"></i>{{ $current_school->custom_domain ?? 'www.' . \Illuminate\Support\Str::slug($current_school->school_name ?? 'school') . '.edu.in' }}</div>
            </div>
        </div>

        <!-- Title Banner -->
        <div class="text-center">
            <div class="card-title-banner">Admit Card / Hall Ticket</div>
        </div>

        <!-- Candidate Particulars and Photo -->
        <div class="row g-4 student-info-section align-items-start mb-3">
            <div class="col-9">
                <table class="w-100 info-table">
                    <tr>
                        <td width="30%" class="fw-semibold text-muted small">Candidate Name</td>
                        <td width="70%" class="text-uppercase fw-bold text-dark fs-6">{{ $student->name }}</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted small">Roll Number</td>
                        <td class="fw-bold text-primary fs-5">{{ $student->academics->first()->roll_no ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted small">Class & Section</td>
                        <td class="fw-semibold text-dark">{{ $student->academics->first()->schoolClass->name ?? '-' }} - {{ $student->academics->first()->section->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted small">Admission No</td>
                        <td><code class="px-2 py-1 bg-light rounded text-dark fw-medium" style="font-size: 12px;">{{ $student->admission_no }}</code></td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted small">Father's Name</td>
                        <td class="text-dark">{{ $student->family->father_name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted small">Mother's Name</td>
                        <td class="text-dark">{{ $student->family->mother_name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td class="fw-semibold text-muted small">Exam Venue / Center</td>
                        <td class="fw-semibold text-dark">
                            {{ $admitCardSetting->center_name ?? $school->name ?? 'Campus Center' }} 
                            @if(!empty($admitCardSetting->center_code))
                                <span class="badge bg-secondary-subtle text-secondary ms-1">Code: {{ $admitCardSetting->center_code }}</span>
                            @endif
                        </td>
                    </tr>
                </table>
            </div>
            <div class="col-3 d-flex flex-column align-items-center justify-content-center">
                <div class="photo-box-new">
                    @if($student->photo)
                        <img src="{{ asset($student->photo) }}" alt="Student Photo">
                    @else
                        <div class="d-flex flex-column align-items-center justify-content-center p-2 text-center h-100">
                            <i class="bi bi-person-fill text-muted mb-1" style="font-size: 28px;"></i>
                            <span>Paste Candidate<br>Recent Photo</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Timetable -->
        <div class="section-header">
            <i class="bi bi-calendar3"></i>
            <span>Examination Timetable</span>
        </div>
        <table class="table timetable-table table-bordered text-center w-100 mb-3">
            <thead>
                <tr>
                    <th width="20%">Subject Code</th>
                    <th width="40%" style="text-align: left;">Subject Name</th>
                    <th width="20%">Date</th>
                    <th width="20%">Time</th>
                </tr>
            </thead>
            <tbody>
                @forelse($examSubjects as $es)
                <tr>
                    <td><code class="fw-semibold">{{ $es->subject->code ?? '-' }}</code></td>
                    <td style="text-align: left;" class="fw-semibold text-dark">{{ $es->subject->name }}</td>
                    <td>{{ $es->exam_date ? $es->exam_date->format('d M, Y') : '-' }}</td>
                    <td>
                        @if($es->start_time)
                            {{ date('g:i A', strtotime($es->start_time)) }} - {{ date('g:i A', strtotime($es->end_time)) }}
                        @else
                            -
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-muted">No timetable mapped for this class.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <!-- Instructions -->
        <div class="instructions-container mb-3">
            <div class="instructions-title">Important Instructions to Candidate</div>
            <ol class="instructions-list">
                @if(!empty($admitCardSetting->instructions))
                    @foreach(explode("\n", $admitCardSetting->instructions) as $inst)
                        @if(trim($inst))
                            <li>{{ trim($inst) }}</li>
                        @endif
                    @endforeach
                @else
                    <li>Candidates must bring this Admit Card to the exam hall. Admission will be denied without it.</li>
                    <li>Please carry your own allowed stationery ({{ $admitCardSetting->allowed_materials ?? 'black/blue ballpoint pen, pencils, eraser, ruler' }}).</li>
                    <li>Mobile phones, smartwatches, calculators, or any electronic gadgets are strictly banned inside the exam center.</li>
                    <li>Report to the examination room at least 15 minutes before the scheduled start time.</li>
                    <li>Adhere to the directions given by invigilators at all times. Cheating will lead to instant disqualification.</li>
                @endif
            </ol>
        </div>

        <!-- Signatures -->
        <div class="row text-center signature-section">
            <div class="col-4">
                <div class="signature-line"></div>
                <div class="signature-title">Candidate's Signature</div>
            </div>
            <div class="col-4">
                <div class="signature-line"></div>
                <div class="signature-title">Invigilator's Signature</div>
            </div>
            <div class="col-4">
                <div class="signature-line"></div>
                <div class="signature-title">Controller of Examinations</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

</body>
</html>
