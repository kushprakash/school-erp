<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Card - {{ $student->name }}</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Times New Roman', Times, serif;
            color: #212529;
            padding: 20px;
        }
        .report-card-container {
            background: #fff;
            border: 4px double #333;
            padding: 25px;
            max-width: 900px;
            margin: 0 auto;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        }
        .header-logo {
            width: 80px;
            height: 80px;
            object-fit: contain;
        }
        .school-title {
            font-size: 22px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #1a365d;
        }
        .school-sub {
            font-size: 13px;
            color: #4a5568;
        }
        .school-branch {
            font-size: 14px;
        }
        .school-details-right {
            font-size: 12px;
        }
        .report-title {
            font-size: 16px;
            font-weight: bold;
            background: #1a365d;
            color: #fff;
            padding: 6px 12px;
            border-radius: 4px;
            display: inline-block;
            margin-top: 10px;
            margin-bottom: 15px;
            text-transform: uppercase;
        }
        .profile-table td {
            padding: 4px 8px;
            border: none;
            font-size: 14px;
        }
        .table-cbse {
            border: 1px solid #000;
        }
        .table-cbse th {
            background-color: #e2e8f0;
            border: 1px solid #000;
            color: #000;
            font-weight: bold;
            text-align: center;
            font-size: 13px;
            padding: 6px;
        }
        .table-cbse td {
            border: 1px solid #000;
            padding: 6px;
            font-size: 13px;
            text-align: center;
        }
        .table-legend th, .table-legend td {
            border: 1px solid #cbd5e1;
            padding: 4px;
            font-size: 10px;
            text-align: center;
        }
        .signature-section {
            margin-top: 35px;
        }
        .signature-line {
            border-top: 1px dashed #333;
            width: 150px;
            margin: 0 auto 8px auto;
        }
        
        /* Print Styles */
        @media print {
            @page {
                size: A4 portrait;
                margin: 8mm 10mm;
            }
            html, body {
                background-color: #fff;
                padding: 0 !important;
                margin: 0 !important;
                height: auto;
                font-size: 12px;
            }
            .report-card-container {
                box-shadow: none;
                border: 3px double #000;
                max-width: 100% !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 15px !important;
                box-sizing: border-box;
                page-break-inside: avoid;
                height: 100%;
            }
            .no-print {
                display: none !important;
            }
            .header-logo {
                width: 70px !important;
                height: 70px !important;
            }
            .school-title {
                font-size: 18px !important;
            }
            .school-sub {
                font-size: 11px !important;
            }
            .school-branch {
                font-size: 12px !important;
                margin-bottom: 2px !important;
            }
            .school-details-right {
                font-size: 10px !important;
            }
            .report-title {
                font-size: 14px !important;
                margin-top: 5px !important;
                margin-bottom: 10px !important;
                padding: 4px 10px !important;
            }
            .profile-table td {
                padding: 3px 6px !important;
                font-size: 12px !important;
            }
            .table-cbse th {
                padding: 4px !important;
                font-size: 11px !important;
            }
            .table-cbse td {
                padding: 4px !important;
                font-size: 11px !important;
            }
            .table-legend th, .table-legend td {
                padding: 3px !important;
                font-size: 9px !important;
            }
            .signature-section {
                margin-top: 20px !important;
            }
            .signature-line {
                width: 120px !important;
                margin-bottom: 4px !important;
            }
            h5 {
                font-size: 13px !important;
                margin-bottom: 4px !important;
                padding-bottom: 2px !important;
            }
            .mb-4 {
                margin-bottom: 8px !important;
            }
            .mb-3 {
                margin-bottom: 6px !important;
            }
            .mt-5 {
                margin-top: 10px !important;
            }
            .pt-3 {
                padding-top: 6px !important;
            }
            .pb-2 {
                padding-bottom: 4px !important;
            }
            .pb-3 {
                padding-bottom: 4px !important;
            }
            .p-3 {
                padding: 8px !important;
            }
        }
    </style>
</head>
<body>

<div class="container text-center my-3 no-print">
    <button onclick="window.print()" class="btn btn-primary btn-lg shadow-sm px-5"><i class="bi bi-printer me-2"></i>Print Report Card</button>
</div>

<div class="report-card-container">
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

    <div class="text-center">
        <div class="report-title">Academic Performance Report Card</div>
    </div>

    <!-- Student Details -->
    <div class="card p-3 border mb-4 bg-light">
        <table class="w-100 profile-table">
            <tr>
                <td width="20%" class="fw-bold">Student Name:</td>
                <td width="30%" class="text-uppercase fw-semibold">{{ $student->name }}</td>
                <td width="20%" class="fw-bold">Roll No:</td>
                <td width="30%">{{ $student->academics->first()->roll_no ?? '-' }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Father's Name:</td>
                <td>{{ $student->family->father_name ?? '-' }}</td>
                <td class="fw-bold">Admission No:</td>
                <td><code>{{ $student->admission_no }}</code></td>
            </tr>
            <tr>
                <td class="fw-bold">Mother's Name:</td>
                <td>{{ $student->family->mother_name ?? '-' }}</td>
                <td class="fw-bold">Class & Section:</td>
                <td>{{ $student->academics->first()->schoolClass->name ?? '-' }} - {{ $student->academics->first()->section->name ?? '-' }}</td>
            </tr>
            <tr>
                <td class="fw-bold">Date of Birth:</td>
                <td>{{ $student->dob ? date('d M, Y', strtotime($student->dob)) : '-' }}</td>
                <td class="fw-bold">Attendance:</td>
                <td><strong>{{ $reportCardDetails->attendance_percentage ?? '100.00' }}%</strong></td>
            </tr>
        </table>
    </div>

    <!-- Scholastic Area Table -->
    <h5 class="fw-bold text-dark border-bottom pb-2 mb-3">Part 1: Scholastic Performance</h5>
    <table class="table table-cbse w-100 mb-4">
        <thead>
            <tr>
                <th width="45%" style="text-align: left;">Subject / Course Code</th>
                <th width="15%">Max Marks</th>
                <th width="15%">Passing Marks</th>
                <th width="15%">Marks Obtained</th>
                <th width="10%">Grade</th>
            </tr>
        </thead>
        <tbody>
            @foreach($subjectGrades as $sg)
            <tr>
                <td style="text-align: left;" class="fw-semibold">{{ $sg['name'] }} ({{ $sg['code'] ?? '-' }})</td>
                <td>{{ $sg['max_marks'] }}</td>
                <td>{{ $sg['passing_marks'] }}</td>
                <td class="fw-bold text-primary">{{ $sg['marks_obtained'] }}</td>
                <td><strong class="text-uppercase">{{ $sg['grade'] }}</strong></td>
            </tr>
            @endforeach
            <tr class="table-light fw-bold" style="border-top: 2px solid #000;">
                <td style="text-align: left;" class="text-uppercase">Total Aggregate</td>
                <td>{{ $result->total_max_marks ?? '0.00' }}</td>
                <td>-</td>
                <td class="text-primary">{{ $result->total_obtained_marks ?? '0.00' }}</td>
                <td><span class="badge bg-dark px-3">{{ $result->grade ?? 'E' }}</span></td>
            </tr>
            <tr class="table-light fw-bold">
                <td style="text-align: left;" class="text-uppercase">Overall Percentage</td>
                <td colspan="4" class="text-end text-primary fs-5">{{ $result ? round($result->percentage, 2) : '0.00' }}%</td>
            </tr>
        </tbody>
    </table>

    <!-- Co-Scholastic Area Table -->
    <h5 class="fw-bold text-dark border-bottom pb-2 mb-3">Part 2: Co-Scholastic Activities</h5>
    <table class="table table-cbse w-100 mb-4">
        <thead>
            <tr>
                <th width="70%" style="text-align: left;">Activity / Domain Area</th>
                <th width="30%">Grade (A, B, C Scale)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td style="text-align: left;">Work Education (Skill/ICT Activities)</td>
                <td class="fw-bold">{{ $reportCardDetails->co_scholastic_grades['work_education'] ?? 'A' }}</td>
            </tr>
            <tr>
                <td style="text-align: left;">Art Education (Visual / Performing Arts)</td>
                <td class="fw-bold">{{ $reportCardDetails->co_scholastic_grades['art_education'] ?? 'A' }}</td>
            </tr>
            <tr>
                <td style="text-align: left;">Health & Physical Education (Sports / Fitness / Cleanliness)</td>
                <td class="fw-bold">{{ $reportCardDetails->co_scholastic_grades['physical_education'] ?? 'A' }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Remarks and Promotion -->
    <div class="row g-3 border rounded p-3 mb-4 mt-2 bg-light">
        <div class="col-12 text-start">
            <span class="fw-bold">Class Teacher's Remarks:</span> 
            <span class="fst-italic text-dark">{{ $reportCardDetails->teacher_remarks ?? 'Good performance. Promoted to next class.' }}</span>
        </div>
        <div class="col-12 text-start">
            <span class="fw-bold">Result Status:</span> 
            <span class="badge bg-{{ ($result->result_status ?? 'Pass') == 'Pass' ? 'success' : 'danger' }} px-3 py-1 text-uppercase">{{ $result->result_status ?? 'Pass' }}</span>
        </div>
    </div>

    <!-- Signatures -->
    <div class="row text-center signature-section">
        <div class="col-4">
            <div class="signature-line"></div>
            <div class="fw-bold text-muted small">Class Teacher</div>
        </div>
        <div class="col-4">
            <div class="signature-line"></div>
            <div class="fw-bold text-muted small">Parent / Guardian</div>
        </div>
        <div class="col-4">
            <div class="signature-line"></div>
            <div class="fw-bold text-muted small">Principal / Headmaster</div>
        </div>
    </div>

    <!-- Grading Scale Instructions -->
    <div class="mt-5 border-top pt-3">
        <h6 class="fw-bold text-muted text-start" style="font-size: 11px;">CBSE GRADINGS INSTRUCTION SCALE (SCHOLASTIC AREAS)</h6>
        <table class="table table-legend w-100">
            <thead>
                <tr>
                    <th>Marks Range</th>
                    <th>91 - 100</th>
                    <th>81 - 90</th>
                    <th>71 - 80</th>
                    <th>61 - 70</th>
                    <th>51 - 60</th>
                    <th>41 - 50</th>
                    <th>33 - 40</th>
                    <th>32 & Below</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="fw-bold">Grade</td>
                    <td>A1</td>
                    <td>A2</td>
                    <td>B1</td>
                    <td>B2</td>
                    <td>C1</td>
                    <td>C2</td>
                    <td>D</td>
                    <td class="text-danger fw-semibold">E (Essential Repeat)</td>
                </tr>
                <tr>
                    <td class="fw-bold">Grade Point</td>
                    <td>10.0</td>
                    <td>9.0</td>
                    <td>8.0</td>
                    <td>7.0</td>
                    <td>6.0</td>
                    <td>5.0</td>
                    <td>4.0</td>
                    <td>0.0</td>
                </tr>
            </tbody>
        </table>
        <div class="text-start text-muted" style="font-size: 10px; line-height: 1.4;">
            * Min passing marks required is 33% in each subject separately for promotion.<br>
            * Co-scholastic activities are graded on a 3-Point scale: A = Outstanding, B = Very Good, C = Fair.
        </div>
    </div>
</div>

</body>
</html>
