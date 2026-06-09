<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulk Session Completion Certificates</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Georgia', serif;
            color: #2c3e50;
            padding: 40px;
        }
        .certificate-page {
            background: #fff;
            border: 15px solid #1a365d;
            padding: 45px;
            max-width: 960px;
            margin: 0 auto 50px auto;
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
            position: relative;
            background-image: radial-gradient(circle at 50% 50%, #fff 60%, #fbf9f4 100%);
        }
        .certificate-inner {
            border: 4px solid #c5a059;
            padding: 30px;
            height: 100%;
            text-align: center;
        }
        .header-logo {
            width: 75px;
            height: 75px;
            object-fit: contain;
            margin-bottom: 15px;
        }
        .school-title {
            font-size: 26px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            color: #1a365d;
            margin-bottom: 5px;
        }
        .school-sub {
            font-size: 13px;
            color: #7f8c8d;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 20px;
        }
        .cert-main-title {
            font-size: 32px;
            font-weight: 700;
            color: #c5a059;
            text-transform: uppercase;
            letter-spacing: 3px;
            margin-bottom: 25px;
            font-family: 'Times New Roman', serif;
        }
        .cert-text {
            font-size: 16px;
            line-height: 1.8;
            margin: 25px 0;
            color: #34495e;
            padding: 0 40px;
        }
        .highlight-name {
            font-size: 22px;
            font-weight: bold;
            color: #1a365d;
            border-bottom: 2px solid #c5a059;
            display: inline-block;
            padding-bottom: 2px;
            margin: 0 5px;
        }
        .highlight-meta {
            font-weight: bold;
            color: #2c3e50;
        }
        .cert-footer-info {
            font-size: 14px;
            color: #7f8c8d;
            margin-top: 25px;
        }
        .signature-section {
            margin-top: 50px;
        }
        .signature-line {
            border-top: 2px solid #bdc3c7;
            width: 160px;
            margin: 0 auto 10px auto;
        }
        .signature-title {
            font-size: 13px;
            font-weight: bold;
            color: #7f8c8d;
            text-transform: uppercase;
        }
        .gold-star-seal {
            width: 70px;
            height: 70px;
            background: #c5a059;
            clip-path: polygon(50% 0%, 61% 35%, 98% 35%, 68% 57%, 79% 91%, 50% 70%, 21% 91%, 32% 57%, 2% 35%, 39% 35%);
            margin: 0 auto;
            position: relative;
        }
        
        /* Print Styles for Landscape A4 */
        @media print {
            @page {
                size: A4 landscape;
                margin: 0;
            }
            html, body {
                background-color: #fff;
                padding: 0 !important;
                margin: 0 !important;
            }
            .certificate-page {
                box-shadow: none;
                border: 15px solid #1a365d !important;
                width: 100% !important;
                max-width: 100% !important;
                height: 100% !important;
                padding: 30px !important;
                box-sizing: border-box;
                page-break-after: always;
            }
            .no-print {
                display: none !important;
            }
            .signature-section {
                margin-top: 40px !important;
            }
        }
    </style>
</head>
<body>

<div class="container text-center my-3 no-print">
    <button onclick="window.print()" class="btn btn-primary btn-lg shadow-sm px-5"><i class="bi bi-printer me-2"></i>Print Bulk Certificates</button>
</div>

@foreach($studentsData as $data)
    @php
        $student = $data['student'];
        $certificate = $data['certificate'];
        $academic = $data['academic'];
    @endphp

    <div class="certificate-page">
        <div class="certificate-inner">
            <!-- Logo & School Details -->
            <img src="{{ asset($current_school->logo ?? 'https://cdn-icons-png.flaticon.com/512/3364/3364134.png') }}" class="header-logo" alt="Logo">
            <h1 class="school-title">{{ $current_school->school_name ?? 'CBSE High School' }}</h1>
            <p class="school-sub">Branch: {{ $school->name ?? 'Main Campus' }} • {{ $school->address ?? 'Main Campus, India' }}</p>

            <!-- Certificate Title -->
            <h2 class="cert-main-title">Certificate of Session Completion</h2>
            
            <!-- Certificate Main Text -->
            <div class="cert-text">
                This is to certify that <span class="highlight-name">{{ $student->name }}</span> 
                bearing Admission No: <span class="highlight-meta"><code>{{ $student->admission_no }}</code></span> 
                and Roll No: <span class="highlight-meta">{{ $academic->roll_no ?? '-' }}</span>, 
                has successfully completed the course of study for <span class="highlight-meta">Class {{ $academic->schoolClass->name ?? '-' }}</span> 
                during the academic session <span class="highlight-meta">{{ $sessionName }}</span>.
                <br>
                Based on the consolidated annual academic performance, the student is declared 
                <span class="highlight-name text-uppercase" style="border-color: #1a365d;">{{ $certificate->status }}</span>.
            </div>

            <!-- Meta info (Certificate No & Date) -->
            <div class="row cert-footer-info px-4">
                <div class="col-6 text-start">
                    <strong>Certificate No:</strong> <code>{{ $certificate->certificate_no }}</code>
                </div>
                <div class="col-6 text-end">
                    <strong>Date of Issue:</strong> {{ $certificate->issue_date ? $certificate->issue_date->format('d M, Y') : date('d M, Y') }}
                </div>
            </div>

            <!-- Signatures & Seal -->
            <div class="row text-center signature-section align-items-center">
                <div class="col-4">
                    <div class="signature-line"></div>
                    <span class="signature-title">Class Teacher</span>
                </div>
                <div class="col-4 text-center">
                    <div class="gold-star-seal mb-1"></div>
                    <span class="signature-title small" style="color: #c5a059;">OFFICIAL SEAL</span>
                </div>
                <div class="col-4">
                    <div class="signature-line"></div>
                    <span class="signature-title">Principal / Headmaster</span>
                </div>
            </div>
        </div>
    </div>
@endforeach

</body>
</html>
