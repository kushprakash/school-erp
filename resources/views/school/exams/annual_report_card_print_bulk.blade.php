<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulk Annual Report Cards — {{ count($studentsData) }} Students</title>
    <style>
        /* ===== BASE ===== */
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #e8eaf0;
            color: #1e293b;
            padding: 20px;
            font-size: 13px;
        }

        /* ===== NO-PRINT TOOLBAR ===== */
        .no-print {
            text-align: center;
            margin-bottom: 24px;
            padding: 16px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .no-print h2 { font-size: 18px; color: #1e3a8a; margin-bottom: 10px; }
        .no-print p  { color: #64748b; font-size: 13px; margin-bottom: 14px; }
        .no-print button {
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            color: #fff;
            border: none;
            padding: 11px 40px;
            font-size: 15px;
            font-weight: 700;
            border-radius: 8px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(37,99,235,0.35);
        }
        .no-print button:hover { opacity: 0.9; }
        .count-chip {
            display: inline-block;
            background: #dbeafe;
            color: #1e3a8a;
            font-weight: 700;
            font-size: 12px;
            padding: 2px 10px;
            border-radius: 20px;
            margin-left: 8px;
        }

        /* ===== REPORT CARD PAGE ===== */
        .rc-page {
            position: relative;
            background: #fff;
            max-width: 794px;
            margin: 0 auto 36px auto;
            border: 3px solid #1e3a8a;
            border-radius: 4px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(0,0,0,0.15);
        }

        /* Decorative corner marks */
        .rc-page::before, .rc-page::after {
            content: '';
            position: absolute;
            width: 36px;
            height: 36px;
            border-color: #f59e0b;
            border-style: solid;
            z-index: 10;
        }
        .rc-page::before { top: 6px; left: 6px; border-width: 3px 0 0 3px; border-radius: 4px 0 0 0; }
        .rc-page::after  { bottom: 6px; right: 6px; border-width: 0 3px 3px 0; border-radius: 0 0 4px 0; }

        /* Watermark */
        .watermark {
            position: absolute;
            inset: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
            z-index: 0;
        }
        .watermark-text {
            font-size: 80px;
            font-weight: 900;
            color: rgba(30,58,138,0.04);
            text-transform: uppercase;
            letter-spacing: 8px;
            transform: rotate(-35deg);
            white-space: nowrap;
        }

        /* ===== HEADER ===== */
        .rc-header {
            position: relative;
            z-index: 1;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 55%, #1d4ed8 100%);
            color: #fff;
            padding: 13px 18px 9px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .rc-logo {
            width: 60px;
            height: 60px;
            object-fit: contain;
            border-radius: 50%;
            border: 3px solid rgba(255,255,255,0.35);
            flex-shrink: 0;
        }
        .rc-school-info { flex: 1; }
        .rc-school-name {
            font-size: 16px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }
        .rc-school-meta {
            font-size: 10px;
            color: rgba(255,255,255,0.7);
            margin-top: 3px;
        }
        .rc-header-right {
            text-align: right;
            font-size: 9.5px;
            color: rgba(255,255,255,0.7);
            line-height: 1.7;
            flex-shrink: 0;
        }

        /* ===== TITLE STRIP ===== */
        .rc-title-strip {
            position: relative;
            z-index: 1;
            background: #f59e0b;
            color: #0f172a;
            text-align: center;
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 3px;
            padding: 4px 0;
        }

        /* ===== BODY ===== */
        .rc-body {
            position: relative;
            z-index: 1;
            padding: 11px 16px 9px;
        }

        /* ===== STUDENT INFO ===== */
        .student-info-bar {
            display: flex;
            gap: 10px;
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            padding: 9px 11px;
            margin-bottom: 9px;
        }
        .student-fields {
            flex: 1;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2px 14px;
            align-content: start;
        }
        .sf-row { display: flex; gap: 4px; font-size: 11px; line-height: 1.55; }
        .sf-label { font-weight: 700; color: #475569; white-space: nowrap; min-width: 98px; }
        .sf-val { color: #0f172a; font-weight: 500; }
        .result-badge {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 6px 12px;
            border-radius: 6px;
            flex-shrink: 0;
            font-size: 10px;
            font-weight: 700;
            text-align: center;
            min-width: 72px;
            gap: 3px;
        }
        .rb-pass { background: #dcfce7; color: #166534; border: 2px solid #166534; }
        .rb-fail { background: #fee2e2; color: #991b1b; border: 2px solid #991b1b; }
        .rb-comp { background: #fef9c3; color: #854d0e; border: 2px solid #ca8a04; }
        .rb-pct  { font-size: 17px; font-weight: 800; line-height: 1; }

        /* ===== SECTION HEADINGS ===== */
        .section-heading {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #fff;
            background: linear-gradient(90deg, #1e3a8a, #3b82f6);
            padding: 3px 9px;
            border-radius: 3px;
            margin-bottom: 5px;
        }

        /* ===== SUBJECT TABLE ===== */
        .subject-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 9px;
        }
        .subject-table th {
            background: #e2e8f0;
            border: 1px solid #94a3b8;
            padding: 4px 5px;
            text-align: center;
            font-weight: 700;
            font-size: 10px;
        }
        .subject-table th:first-child { text-align: left; }
        .subject-table td {
            border: 1px solid #cbd5e1;
            padding: 3.5px 5px;
            text-align: center;
            font-size: 10.5px;
        }
        .subject-table td:first-child { text-align: left; font-weight: 600; }
        .subject-table .total-row { background: #f8fafc; font-weight: 700; border-top: 2px solid #1e3a8a; }
        .subject-table .pct-row   { background: #eff6ff; font-weight: 700; }
        .grade-badge {
            display: inline-block;
            background: #1e3a8a;
            color: #fff;
            font-size: 9.5px;
            font-weight: 700;
            padding: 1px 6px;
            border-radius: 3px;
        }
        .marks-val { color: #1d4ed8; font-weight: 700; }

        /* ===== CO-SCHOLASTIC ===== */
        .coscholastic-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10.5px;
            margin-bottom: 9px;
        }
        .coscholastic-table th {
            background: #e2e8f0;
            border: 1px solid #94a3b8;
            padding: 3.5px 5px;
            font-weight: 700;
            font-size: 10px;
        }
        .coscholastic-table th:first-child { text-align: left; }
        .coscholastic-table td { border: 1px solid #cbd5e1; padding: 3.5px 5px; text-align: center; }
        .coscholastic-table td:first-child { text-align: left; }
        .csc-grade { font-weight: 800; font-size: 12px; color: #1e3a8a; }

        /* ===== BOTTOM ROW ===== */
        .bottom-row { display: flex; gap: 9px; margin-bottom: 8px; }
        .remarks-box {
            flex: 1;
            background: #fafafa;
            border: 1px solid #e2e8f0;
            border-radius: 5px;
            padding: 6px 9px;
            font-size: 10.5px;
        }
        .remarks-box .rb-label {
            font-weight: 700;
            color: #475569;
            font-size: 9px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .remarks-box .rb-val { color: #0f172a; font-style: italic; margin-top: 2px; font-size: 10.5px; }
        .attendance-box {
            background: linear-gradient(135deg, #1e3a8a, #2563eb);
            color: #fff;
            border-radius: 5px;
            padding: 6px 12px;
            text-align: center;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-width: 82px;
        }
        .att-label { font-size: 8.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; opacity: 0.8; }
        .att-val   { font-size: 20px; font-weight: 800; line-height: 1.1; }
        .att-sub   { font-size: 8.5px; opacity: 0.75; }

        /* ===== SIGNATURES ===== */
        .sig-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 6px;
            margin-bottom: 6px;
        }
        .sig-col { text-align: center; flex: 1; }
        .sig-line { width: 100px; border-top: 1px dashed #475569; margin: 0 auto 3px; }
        .sig-label { font-size: 9px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; }

        /* ===== GRADE SCALE FOOTER ===== */
        .grade-footer { border-top: 1px solid #e2e8f0; padding-top: 6px; margin-top: 4px; }
        .grade-footer-title { font-size: 8.5px; font-weight: 700; text-transform: uppercase; letter-spacing: 1.5px; color: #64748b; margin-bottom: 3px; }
        .grade-scale-table { width: 100%; border-collapse: collapse; }
        .grade-scale-table th, .grade-scale-table td { border: 1px solid #cbd5e1; padding: 2px 3px; font-size: 8.5px; text-align: center; }
        .grade-scale-table th { background: #f1f5f9; font-weight: 700; }
        .grade-footer-note { font-size: 8.5px; color: #64748b; margin-top: 3px; line-height: 1.4; }

        /* ===== FOOTER STRIP ===== */
        .rc-footer-strip {
            background: linear-gradient(135deg, #0f172a, #1e3a8a);
            color: rgba(255,255,255,0.6);
            text-align: center;
            font-size: 8.5px;
            padding: 3px 0;
            letter-spacing: 1px;
        }

        /* ===== PRINT ===== */
        @media print {
            @page {
                size: A4 portrait;
                margin: 5mm 6mm;
            }
            html, body {
                background: #fff !important;
                padding: 0 !important;
                margin: 0 !important;
                font-size: 11px;
            }
            .no-print { display: none !important; }
            .rc-page {
                box-shadow: none !important;
                max-width: 100% !important;
                width: 100% !important;
                margin: 0 !important;
                border: 2px solid #1e3a8a !important;
                border-radius: 0 !important;
                page-break-after: always;
                break-after: page;
                overflow: visible;
            }
            .rc-page::before, .rc-page::after { display: none; }
            .rc-page:last-child { page-break-after: avoid !important; break-after: avoid !important; }
            .rc-header { padding: 9px 14px 7px !important; }
            .rc-logo { width: 52px !important; height: 52px !important; }
            .rc-school-name { font-size: 14px !important; }
            .rc-body { padding: 7px 12px 7px !important; }
            .att-val { font-size: 17px !important; }
            .rb-pct { font-size: 14px !important; }
        }
    </style>
</head>
<body>

<div class="no-print">
    <h2>📋 Bulk Annual Report Cards</h2>
    <p>
        Ready to print <span class="count-chip">{{ count($studentsData) }} students</span>.
        Each student's report card will print on a separate A4 page.
    </p>
    <button onclick="window.print()">🖨 &nbsp; Print All Report Cards</button>
</div>

@foreach($studentsData as $data)
@php
    $student           = $data['student'];
    $result            = $data['result'];
    $reportCardDetails = $data['reportCardDetails'];
    $subjectGrades     = $data['subjectGrades'];
    $status = $result->result_status ?? 'Pass';
    $pct    = $result ? round($result->percentage, 1) : 0;
    $rbClass = $status === 'Pass' ? 'rb-pass' : ($status === 'Compartment' ? 'rb-comp' : 'rb-fail');
@endphp

<div class="rc-page">

    <!-- Watermark -->
    <div class="watermark">
        <span class="watermark-text">ANNUAL</span>
    </div>

    <!-- ══ HEADER ══ -->
    <div class="rc-header">
        <img src="{{ asset($current_school->logo ?? '') }}" class="rc-logo" alt="Logo"
             onerror="this.src='data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 width=%2260%22 height=%2260%22 viewBox=%220 0 60 60%22><rect fill=%22%231e3a8a%22 width=%2260%22 height=%2260%22 rx=%2230%22/><text x=%2250%25%22 y=%2255%25%22 font-size=%2222%22 fill=%22white%22 text-anchor=%22middle%22 dominant-baseline=%22middle%22>🏫</text></svg>'">
        <div class="rc-school-info">
            <div class="rc-school-name">{{ $current_school->school_name ?? 'School Name' }}</div>
            <div class="rc-school-meta">
                Branch: {{ $branch->name ?? 'Main Campus' }} &nbsp;•&nbsp; Affiliated to CBSE &nbsp;•&nbsp; Code: {{ $branch->code ?? '---' }}
            </div>
        </div>
        <div class="rc-header-right">
            <div>{{ $branch->address ?? '' }}</div>
            <div>{{ $branch->mobile ?? '' }}</div>
            <div>{{ $branch->email ?? '' }}</div>
        </div>
    </div>

    <!-- Title Strip -->
    <div class="rc-title-strip">◆ &nbsp; Annual Examination Report Card &nbsp; ◆</div>

    <!-- ══ BODY ══ -->
    <div class="rc-body">

        <!-- Student Info -->
        <div class="student-info-bar">
            <div style="flex-shrink:0;">
                @if($student->photo)
                    <img src="{{ asset($student->photo) }}" style="width:64px;height:78px;object-fit:cover;border-radius:4px;border:2px solid #1e3a8a;" alt="Photo">
                @else
                    <div style="width:64px;height:78px;display:flex;align-items:center;justify-content:center;background:#dbeafe;border-radius:4px;color:#3b82f6;font-size:26px;border:2px solid #1e3a8a;">👤</div>
                @endif
            </div>
            <div class="student-fields">
                <div class="sf-row">
                    <span class="sf-label">Student Name :</span>
                    <span class="sf-val" style="text-transform:uppercase;font-weight:700;">{{ $student->name }}</span>
                </div>
                <div class="sf-row">
                    <span class="sf-label">Admission No :</span>
                    <span class="sf-val" style="font-family:monospace;font-weight:700;">{{ $student->admission_no }}</span>
                </div>
                <div class="sf-row">
                    <span class="sf-label">Father's Name :</span>
                    <span class="sf-val">{{ $student->family->father_name ?? '-' }}</span>
                </div>
                <div class="sf-row">
                    <span class="sf-label">Mother's Name :</span>
                    <span class="sf-val">{{ $student->family->mother_name ?? '-' }}</span>
                </div>
                <div class="sf-row">
                    <span class="sf-label">Class &amp; Section :</span>
                    <span class="sf-val">{{ $student->academics->first()?->schoolClass->name ?? '-' }} – {{ $student->academics->first()?->section->name ?? '-' }}</span>
                </div>
                <div class="sf-row">
                    <span class="sf-label">Roll No :</span>
                    <span class="sf-val">{{ $student->academics->first()?->roll_no ?? '-' }}</span>
                </div>
                <div class="sf-row">
                    <span class="sf-label">Date of Birth :</span>
                    <span class="sf-val">{{ $student->dob ? date('d M, Y', strtotime($student->dob)) : '-' }}</span>
                </div>
                <div class="sf-row">
                    <span class="sf-label">Report Card No :</span>
                    <span class="sf-val" style="font-family:monospace;">{{ $reportCardDetails->report_card_no ?? '-' }}</span>
                </div>
            </div>
            <div class="result-badge {{ $rbClass }}">
                <div class="att-label">Result</div>
                <div class="rb-pct">{{ $pct }}%</div>
                <div style="font-size:10px;font-weight:800;letter-spacing:0.5px;">{{ strtoupper($status) }}</div>
                <div style="font-size:8.5px;font-weight:600;margin-top:2px;">Grade: <strong>{{ $result->grade ?? '-' }}</strong></div>
            </div>
        </div>

        <!-- Part 1: Scholastic -->
        <div class="section-heading">▸ &nbsp; Part 1 — Scholastic Performance (Consolidated Annual)</div>
        <table class="subject-table">
            <thead>
                <tr>
                    <th width="44%" style="text-align:left;">Subject / Course</th>
                    <th width="13%">Max Marks</th>
                    <th width="13%">Pass Marks</th>
                    <th width="16%">Marks Obtained</th>
                    <th width="14%">Grade</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subjectGrades as $sg)
                <tr>
                    <td>{{ $sg['name'] }}@if(!empty($sg['code'])) <span style="color:#64748b;font-size:9.5px;">({{ $sg['code'] }})</span>@endif</td>
                    <td>{{ $sg['max_marks'] }}</td>
                    <td>{{ $sg['passing_marks'] }}</td>
                    <td class="marks-val">{{ $sg['marks_obtained'] }}</td>
                    <td><span class="grade-badge">{{ $sg['grade'] }}</span></td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align:center;color:#94a3b8;font-style:italic;padding:8px;">No subject data available.</td></tr>
                @endforelse
                <tr class="total-row">
                    <td>Total Aggregate</td>
                    <td>{{ number_format($result->total_max_marks ?? 0, 2) }}</td>
                    <td>—</td>
                    <td class="marks-val">{{ number_format($result->total_obtained_marks ?? 0, 2) }}</td>
                    <td><span class="grade-badge" style="background:#0f172a;">{{ $result->grade ?? '—' }}</span></td>
                </tr>
                <tr class="pct-row">
                    <td colspan="3" style="font-weight:700;text-transform:uppercase;">Overall Percentage</td>
                    <td colspan="2" style="text-align:right;font-size:13px;font-weight:800;color:#1e3a8a;padding-right:8px;">{{ number_format($result ? $result->percentage : 0, 2) }}%</td>
                </tr>
            </tbody>
        </table>

        <!-- Part 2: Co-Scholastic -->
        <div class="section-heading">▸ &nbsp; Part 2 — Co-Scholastic Activities</div>
        <table class="coscholastic-table">
            <thead>
                <tr>
                    <th style="text-align:left;" width="75%">Activity Domain</th>
                    <th width="25%">Grade (A / B / C)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Work Education — Skill &amp; ICT Activities</td>
                    <td class="csc-grade">{{ $reportCardDetails->co_scholastic_grades['work_education'] ?? 'A' }}</td>
                </tr>
                <tr>
                    <td>Art Education — Visual &amp; Performing Arts</td>
                    <td class="csc-grade">{{ $reportCardDetails->co_scholastic_grades['art_education'] ?? 'A' }}</td>
                </tr>
                <tr>
                    <td>Health &amp; Physical Education — Sports / Fitness</td>
                    <td class="csc-grade">{{ $reportCardDetails->co_scholastic_grades['physical_education'] ?? 'A' }}</td>
                </tr>
            </tbody>
        </table>

        <!-- Remarks + Attendance -->
        <div class="bottom-row">
            <div class="remarks-box" style="flex:3;">
                <div class="rb-label">Class Teacher's Remarks</div>
                <div class="rb-val">{{ $reportCardDetails->teacher_remarks ?? 'Good performance. Promoted to next class.' }}</div>
            </div>
            <div class="attendance-box">
                <div class="att-label">Attendance</div>
                <div class="att-val">{{ number_format($reportCardDetails->attendance_percentage ?? 100, 1) }}%</div>
                <div class="att-sub">Overall</div>
            </div>
            <div class="remarks-box" style="max-width:110px;text-align:center;display:flex;flex-direction:column;align-items:center;justify-content:center;background:{{ $status === 'Pass' ? '#dcfce7' : '#fee2e2' }};border-color:{{ $status === 'Pass' ? '#86efac' : '#fca5a5' }};">
                <div class="rb-label" style="color:{{ $status === 'Pass' ? '#166534' : '#991b1b' }};">Promotion</div>
                <div style="font-size:18px;margin:3px 0;">{{ $status === 'Pass' ? '✅' : '❌' }}</div>
                <div style="font-weight:800;color:{{ $status === 'Pass' ? '#166534' : '#991b1b' }};font-size:11px;">{{ $status === 'Pass' ? 'Promoted' : ($status === 'Compartment' ? 'Compartment' : 'Detained') }}</div>
            </div>
        </div>

        <!-- Signatures -->
        <div class="sig-row">
            <div class="sig-col">
                <div class="sig-line"></div>
                <div class="sig-label">Class Teacher</div>
            </div>
            <div class="sig-col">
                <div class="sig-line"></div>
                <div class="sig-label">Parent / Guardian</div>
            </div>
            <div class="sig-col">
                <div class="sig-line" style="width:110px;"></div>
                <div class="sig-label">Principal</div>
            </div>
            <div class="sig-col">
                <div style="width:70px;height:40px;border:1px dashed #94a3b8;border-radius:3px;display:flex;align-items:center;justify-content:center;margin:0 auto;font-size:8px;color:#94a3b8;text-align:center;line-height:1.3;">School<br>Seal</div>
            </div>
        </div>

        <!-- Grade Scale -->
        <div class="grade-footer">
            <div class="grade-footer-title">CBSE Grading Scale — Scholastic Areas</div>
            <table class="grade-scale-table">
                <thead>
                    <tr>
                        <th>Range</th>
                        <th>91–100</th><th>81–90</th><th>71–80</th><th>61–70</th>
                        <th>51–60</th><th>41–50</th><th>33–40</th><th>≤ 32</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="font-weight:700;">Grade</td>
                        <td>A1</td><td>A2</td><td>B1</td><td>B2</td>
                        <td>C1</td><td>C2</td><td>D</td><td style="color:#dc2626;font-weight:700;">E</td>
                    </tr>
                    <tr>
                        <td style="font-weight:700;">Grade Pt</td>
                        <td>10.0</td><td>9.0</td><td>8.0</td><td>7.0</td>
                        <td>6.0</td><td>5.0</td><td>4.0</td><td>0.0</td>
                    </tr>
                </tbody>
            </table>
            <div class="grade-footer-note">
                ★ Min 33% required per subject for promotion. &nbsp;|&nbsp; Co-Scholastic: A = Outstanding, B = Very Good, C = Fair.
            </div>
        </div>

    </div><!-- /.rc-body -->

    <!-- Footer Strip -->
    <div class="rc-footer-strip">
        Generated on {{ date('d M Y') }} &nbsp;|&nbsp; {{ $current_school->school_name ?? '' }} &nbsp;|&nbsp; Confidential Document
    </div>

</div><!-- /.rc-page -->
@endforeach

</body>
</html>
