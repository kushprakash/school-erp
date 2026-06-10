<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulk ID Cards Print</title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.6/dist/JsBarcode.all.min.js"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Montserrat', sans-serif;
            background: #f0f2f5;
            padding: 20px;
        }

        .no-print {
            background: #fff;
            padding: 14px 24px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.08);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 14px;
            color: #333;
        }
        .no-print button {
            background: #4e73df;
            color: #fff;
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
        }
        .no-print button:hover { background: #2e59d9; }

        /* Grid Layout for A4 printing */
        .cards-grid {
            display: flex;
            flex-direction: column;
            gap: 8mm;
            align-items: center;
        }

        /* Container wrapping front and back card pairs */
        .card-pair {
            display: flex;
            gap: 6mm;
            justify-content: center;
            page-break-inside: avoid;
            break-inside: avoid;
        }

        /* CR80 standard vertical: 54mm × 85.6mm */
        .id-card {
            width: 54mm;
            height: 85.6mm;
            background: #ffffff;
            border-radius: 4mm;
            position: relative;
            overflow: hidden;
            border: 1px solid rgba(0,0,0,0.1);
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
        }

        .bg-overlay {
            position: absolute;
            inset: 0;
            background-size: cover;
            background-position: center;
            opacity: 0.08;
            pointer-events: none;
            z-index: 0;
            @if($template->background_image)
            background-image: url('{{ asset($template->background_image) }}');
            @endif
        }

        /* SVG Top Waves Styling */
        .top-waves {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 32mm;
            z-index: 1;
            pointer-events: none;
        }
        .top-waves svg {
            width: 100%;
            height: 100%;
        }

        /* Card Header Content (Logo & Name) */
        .card-header-content {
            position: absolute;
            top: 3.5mm;
            left: 3.5mm;
            right: 3.5mm;
            display: flex;
            align-items: center;
            justify-content: space-between;
            z-index: 5;
        }
        .logo-text-area {
            display: flex;
            flex-direction: column;
            max-width: 70%;
        }
        .logo-title {
            color: {{ $template->header_text_color ?: '#ffffff' }};
            font-size: 8px;
            font-weight: 800;
            line-height: 1.1;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .logo-subtitle {
            color: {{ $template->header_text_color ?: '#ffffff' }};
            font-size: 6.5px;
            font-weight: 600;
            opacity: 0.95;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .logo-image-area {
            width: 8mm;
            height: 8mm;
            background: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border: 1.5px solid #ffffff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .logo-image-area img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .logo-svg {
            width: 5mm;
            height: 5mm;
            color: {{ $template->accent_color ?: '#FF6F20' }};
        }

        /* Body Section */
        .card-body {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding-top: 24mm;
            flex-grow: 1;
        }

        /* Circular Photo with Accent Border */
        .photo-box {
            width: 22mm;
            height: 22mm;
            border-radius: 50%;
            border: 3px solid {{ $template->accent_color ?: '#FF6F20' }};
            background: #f4f5f7;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.12);
            margin-bottom: 2mm;
        }
        .photo-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .photo-placeholder {
            font-size: 28px;
            color: #b0b5c0;
        }

        /* Name and Designation */
        .holder-name {
            color: {{ $template->body_text_color ?: '#141E30' }};
            font-size: 11px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-align: center;
            padding: 0 2mm;
            margin-bottom: 0.5mm;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            width: 100%;
        }
        .holder-type-tag {
            color: {{ $template->accent_color ?: '#FF6F20' }};
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 2.5mm;
        }

        /* Details Grid */
        .info-table {
            width: 86%;
            border-collapse: collapse;
            font-size: 7.5px;
            margin-bottom: 2mm;
        }
        .info-table td {
            padding: 3px 0;
            vertical-align: middle;
        }
        .info-table tr:not(:last-child) {
            border-bottom: 1px solid rgba(224, 224, 224, 0.5);
        }
        .info-lbl {
            font-weight: 700;
            color: #707584;
            text-align: left;
            width: 45%;
            padding-right: 5px;
            border-right: 1.5px solid {{ $template->accent_color ?: '#FF6F20' }};
            text-transform: uppercase;
            font-size: 6.5px;
        }
        .info-val {
            font-weight: 600;
            color: {{ $template->body_text_color ?: '#141E30' }};
            padding-left: 8px;
            text-align: left;
            width: 55%;
        }
        .blood-value {
            color: #e53e3e;
            font-weight: 800;
        }

        /* Bottom waves */
        .bottom-waves {
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 20mm;
            z-index: 1;
            pointer-events: none;
        }
        .bottom-waves svg {
            width: 100%;
            height: 100%;
        }

        /* QR Code & Barcode Positioning */
        .qr-box-absolute {
            position: absolute;
            bottom: 3.5mm;
            right: 3.5mm;
            z-index: 5;
            background: #ffffff;
            padding: 2px;
            border-radius: 4px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        /* Back side logo & details */
        .back-logo-section {
            margin-top: 15mm;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            margin-bottom: 4mm;
        }
        .back-logo-section .logo-text-area {
            max-width: 65%;
        }
        .back-logo-section .logo-title {
            color: {{ $template->accent_color ?: '#FF6F20' }};
            font-size: 9px;
        }
        .back-logo-section .logo-subtitle {
            color: {{ $template->card_bg_color ?: '#141E30' }};
            font-size: 7px;
        }
        .back-logo-section .logo-image-area {
            border-color: {{ $template->accent_color ?: '#FF6F20' }};
        }

        .terms-section {
            width: 86%;
            font-size: 6px;
            line-height: 1.3;
            color: #606573;
            text-align: center;
            margin: 2mm 0;
            padding: 0 2px;
        }
        .terms-title {
            font-weight: 700;
            color: {{ $template->body_text_color ?: '#141E30' }};
            display: block;
            margin-bottom: 2px;
            text-transform: uppercase;
        }

        .barcode-section {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 3mm;
            z-index: 2;
        }
        .barcode-box {
            background: #ffffff;
            padding: 3px 8px;
            border-radius: 4px;
            border: 1px solid rgba(0,0,0,0.05);
        }

        /* Signature and validity section */
        .sig-validity-row {
            width: 86%;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: auto;
            margin-bottom: 12mm;
            z-index: 2;
        }
        .validity-box {
            font-size: 6px;
            color: #606573;
            line-height: 1.2;
        }
        .validity-box strong {
            color: {{ $template->body_text_color ?: '#141E30' }};
        }
        .signature-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 18mm;
        }
        .signature-img-wrap {
            height: 6mm;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1px;
        }
        .signature-img-wrap img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
        }
        .signature-line {
            width: 100%;
            height: 1px;
            background: rgba(0,0,0,0.3);
            margin-bottom: 2px;
        }
        .signature-lbl {
            font-size: 5px;
            font-weight: 700;
            color: #606573;
            text-transform: uppercase;
        }

        @media print {
            body { background: #fff; padding: 0; }
            .no-print { display: none !important; }
            .id-card { box-shadow: none; border: 1px solid rgba(0,0,0,0.15); }
            .cards-grid { gap: 10mm; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <i class="bi bi-collection-fill text-primary"></i>
        <strong>{{ $holders->count() }}</strong> ID cards ready to print.
        <button onclick="window.print()"><i class="bi bi-printer-fill me-1"></i>Print All Cards</button>
    </div>

    @php
        $accentColor = $template->accent_color ?: '#FF6F20';
        $cardBgColor = $template->card_bg_color ?: '#141E30';
    @endphp

    <div class="cards-grid">
        @foreach($holders as $holder)
        @php
            $isStudent  = $holderType === 'student';
            $photo      = $holder->photo ? asset($holder->photo) : null;
            $holderName = $holder->name;
            $blood       = $holder->blood_group ?? 'N/A';
            $contact     = $isStudent ? ($holder->student_mobile ?? 'N/A') : ($holder->mobile ?? 'N/A');

            if ($isStudent) {
                $ac = $academics[$holder->id] ?? null;
                $className   = $ac?->schoolClass?->name ?? 'N/A';
                $sectionName = $ac?->section?->name ?? 'N/A';
                $rollNo      = $ac?->roll_no ?? 'N/A';
                $admNo       = $holder->admission_no ?? 'N/A';
                $dob         = $holder->dob ? \Carbon\Carbon::parse($holder->dob)->format('d M Y') : 'N/A';
                $fatherName  = $holder->family?->father_name ?? 'N/A';
                $motherName  = $holder->family?->mother_name ?? 'N/A';
                $guardianNo  = $holder->family?->guardian_mobile ?? ($holder->family?->father_mobile ?? 'N/A');
                $address     = $holder->family?->address ?? 'N/A';
                $qrContent   = "STU:{$admNo}|{$holderName}|{$className}-{$sectionName}";
                $barcodeVal  = $admNo;
            } else {
                $designation = $holder->designation?->name ?? 'N/A';
                $department  = $holder->department?->name  ?? 'N/A';
                $empCode     = $holder->employee_code ?? 'N/A';
                $joiningDate = $holder->joining_date ? \Carbon\Carbon::parse($holder->joining_date)->format('d M Y') : 'N/A';
                $address     = $holder->address ?? 'N/A';
                $qrContent   = "STF:{$empCode}|{$holderName}|{$designation}";
                $barcodeVal  = $empCode;
            }

            $cardIndex = $loop->index;
        @endphp

        <div class="card-pair">
            <!-- ==================== FRONT SIDE ==================== -->
            <div class="id-card">
                <div class="bg-overlay"></div>

                <!-- Top Curved Waves Layer -->
                <div class="top-waves">
                    <svg viewBox="0 0 200 110" preserveAspectRatio="none">
                        <path d="M0,0 L200,0 L200,85 C140,55 60,115 0,75 Z" fill="{{ $cardBgColor }}" />
                        <path d="M0,0 L200,0 L200,75 C140,45 60,105 0,65 Z" fill="#ffffff" />
                        <path d="M0,0 L200,0 L200,65 C140,35 60,95 0,55 Z" fill="{{ $accentColor }}" />
                    </svg>
                </div>

                <!-- Header Content -->
                <div class="card-header-content">
                    <div class="logo-text-area">
                        <div class="logo-title">{{ $template->footer_title ?: 'INSTITUTION' }}</div>
                        <div class="logo-subtitle">EDUCATION FIRST</div>
                    </div>
                    <div class="logo-image-area">
                        @if($template->logo_image)
                            <img src="{{ asset($template->logo_image) }}" alt="">
                        @else
                            <svg class="logo-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                            </svg>
                        @endif
                    </div>
                </div>

                <!-- Card Body -->
                <div class="card-body">
                    @if($template->show_photo)
                    <div class="photo-box">
                        @if($photo)
                            <img src="{{ $photo }}" alt="">
                        @else
                            <span class="photo-placeholder"><i class="bi bi-person-fill"></i></span>
                        @endif
                    </div>
                    @endif

                    @if($template->show_name)
                        <div class="holder-name">{{ $holderName }}</div>
                    @endif
                    
                    <div class="holder-type-tag">
                        {{ $isStudent ? 'STUDENT' : 'STAFF' }}
                    </div>

                    <!-- Details Grid -->
                    <table class="info-table">
                        @if($isStudent)
                            @if($template->show_admission_no)
                            <tr>
                                <td class="info-lbl">Student ID</td>
                                <td class="info-val">{{ $admNo }}</td>
                            </tr>
                            @endif
                            @if($template->show_class_section)
                            <tr>
                                <td class="info-lbl">Class</td>
                                <td class="info-val">{{ $className }} - {{ $sectionName }}</td>
                            </tr>
                            @endif
                            @if($template->show_roll_no)
                            <tr>
                                <td class="info-lbl">Roll No</td>
                                <td class="info-val">{{ $rollNo }}</td>
                            </tr>
                            @endif
                            @if($template->show_dob && $dob && $dob !== 'N/A')
                            <tr>
                                <td class="info-lbl">DOB</td>
                                <td class="info-val">{{ $dob }}</td>
                            </tr>
                            @endif
                            @if($template->show_blood_group)
                            <tr>
                                <td class="info-lbl">Blood Grp</td>
                                <td class="info-val"><span class="blood-value">{{ $blood }}</span></td>
                            </tr>
                            @endif
                        @else
                            <tr>
                                <td class="info-lbl">Emp ID</td>
                                <td class="info-val">{{ $empCode }}</td>
                            </tr>
                            <tr>
                                <td class="info-lbl">Designation</td>
                                <td class="info-val">{{ $designation }}</td>
                            </tr>
                            <tr>
                                <td class="info-lbl">Department</td>
                                <td class="info-val">{{ $department }}</td>
                            </tr>
                            @if($joiningDate && $joiningDate !== 'N/A')
                            <tr>
                                <td class="info-lbl">Joined</td>
                                <td class="info-val">{{ $joiningDate }}</td>
                            </tr>
                            @endif
                            @if($template->show_blood_group)
                            <tr>
                                <td class="info-lbl">Blood Grp</td>
                                <td class="info-val"><span class="blood-value">{{ $blood }}</span></td>
                            </tr>
                            @endif
                        @endif
                    </table>
                </div>

                <!-- Bottom Wave -->
                <div class="bottom-waves">
                    <svg viewBox="0 0 200 90" preserveAspectRatio="none">
                        <path d="M0,90 L200,90 L200,25 C140,55 60,-5 0,35 Z" fill="{{ $cardBgColor }}" />
                        <path d="M0,90 L200,90 L200,35 C140,65 60,5 0,45 Z" fill="#ffffff" />
                        <path d="M0,90 L200,90 L200,45 C140,75 60,15 0,55 Z" fill="{{ $accentColor }}" />
                    </svg>
                </div>

                <!-- QR Code -->
                @if($template->show_qr_code)
                <div class="qr-box-absolute">
                    <div id="front_qr_{{ $cardIndex }}"></div>
                </div>
                @endif
            </div>

            <!-- ==================== BACK SIDE ==================== -->
            <div class="id-card">
                <div class="bg-overlay"></div>

                <!-- Top Curved Waves Layer -->
                <div class="top-waves">
                    <svg viewBox="0 0 200 110" preserveAspectRatio="none">
                        <path d="M0,0 L200,0 L200,85 C140,55 60,115 0,75 Z" fill="{{ $cardBgColor }}" />
                        <path d="M0,0 L200,0 L200,75 C140,45 60,105 0,65 Z" fill="#ffffff" />
                        <path d="M0,0 L200,0 L200,65 C140,35 60,95 0,55 Z" fill="{{ $accentColor }}" />
                    </svg>
                </div>

                <!-- Logo Section -->
                <div class="back-logo-section">
                    <div class="logo-image-area">
                        @if($template->logo_image)
                            <img src="{{ asset($template->logo_image) }}" alt="">
                        @else
                            <svg class="logo-svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                            </svg>
                        @endif
                    </div>
                    <div class="logo-text-area">
                        <div class="logo-title">{{ $template->footer_title ?: 'INSTITUTION' }}</div>
                        <div class="logo-subtitle">EDUCATION FIRST</div>
                    </div>
                </div>

                <!-- Card Body Back -->
                <div class="card-body" style="padding-top: 0;">
                    <!-- Contact & Guardian Details Grid -->
                    <table class="info-table" style="margin-top: 1mm;">
                        @if($isStudent)
                            @if($fatherName && $fatherName !== 'N/A')
                            <tr>
                                <td class="info-lbl">Father</td>
                                <td class="info-val">{{ $fatherName }}</td>
                            </tr>
                            @endif
                            @if($motherName && $motherName !== 'N/A')
                            <tr>
                                <td class="info-lbl">Mother</td>
                                <td class="info-val">{{ $motherName }}</td>
                            </tr>
                            @endif
                            @if($guardianNo && $guardianNo !== 'N/A')
                            <tr>
                                <td class="info-lbl">Emergency</td>
                                <td class="info-val">{{ $guardianNo }}</td>
                            </tr>
                            @endif
                        @else
                            @if($contact && $contact !== 'N/A')
                            <tr>
                                <td class="info-lbl">Mobile</td>
                                <td class="info-val">{{ $contact }}</td>
                            </tr>
                            @endif
                            @if($holder->email)
                            <tr>
                                <td class="info-lbl">Email</td>
                                <td class="info-val" style="font-size: 6px; word-break: break-all;">{{ $holder->email }}</td>
                            </tr>
                            @endif
                        @endif
                        @if($address && $address !== 'N/A')
                        <tr>
                            <td class="info-lbl">Address</td>
                            <td class="info-val" style="font-size: 6.5px; line-height: 1.2;">{{ $address }}</td>
                        </tr>
                        @endif
                        @if($template->footer_phone)
                        <tr>
                            <td class="info-lbl">School Ph</td>
                            <td class="info-val">{{ $template->footer_phone }}</td>
                        </tr>
                        @endif
                    </table>

                    <!-- Terms Section -->
                    <div class="terms-section">
                        <span class="terms-title">Terms of Use</span>
                        If found, please return to the school administration office. This card is non-transferable and must be presented on demand.
                    </div>

                    <!-- Barcode Section -->
                    @if($template->show_barcode)
                    <div class="barcode-section">
                        <div class="barcode-box">
                            <svg id="back_bc_{{ $cardIndex }}"></svg>
                        </div>
                    </div>
                    @endif

                    <!-- Signature & Validity -->
                    <div class="sig-validity-row">
                        <div class="validity-box">
                            @if($template->show_validity && $template->validity_text)
                                Validity: <br><strong>{{ $template->validity_text }}</strong>
                            @endif
                        </div>
                        <div class="signature-box">
                            <div class="signature-img-wrap">
                                @if($template->signature_image)
                                    <img src="{{ asset($template->signature_image) }}" alt="Sig">
                                @endif
                            </div>
                            <div class="signature-line"></div>
                            <span class="signature-lbl">Principal</span>
                        </div>
                    </div>
                </div>

                <!-- Bottom Wave -->
                <div class="bottom-waves">
                    <svg viewBox="0 0 200 90" preserveAspectRatio="none">
                        <path d="M0,90 L200,90 L200,25 C140,55 60,-5 0,35 Z" fill="{{ $cardBgColor }}" />
                        <path d="M0,90 L200,90 L200,35 C140,65 60,5 0,45 Z" fill="#ffffff" />
                        <path d="M0,90 L200,90 L200,45 C140,75 60,15 0,55 Z" fill="{{ $accentColor }}" />
                    </svg>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @php
        $qrDataArray = [];
        foreach ($holders as $h) {
            if ($holderType === 'student') {
                $ac = $academics[$h->id] ?? null;
                $qrDataArray[] = [
                    'qr' => 'STU:' . ($h->admission_no ?? '') . '|' . $h->name . '|' . ($ac?->schoolClass?->name ?? 'N/A') . '-' . ($ac?->section?->name ?? 'N/A'),
                    'bc' => $h->admission_no ?? '',
                ];
            } else {
                $qrDataArray[] = [
                    'qr' => 'STF:' . ($h->employee_code ?? '') . '|' . $h->name . '|' . ($h->designation?->name ?? ''),
                    'bc' => $h->employee_code ?? '',
                ];
            }
        }
    @endphp
    <script>
        var qrData = @json($qrDataArray);

        window.onload = function() {
            qrData.forEach(function(item, idx) {
                // Generate QR Code
                @if($template->show_qr_code)
                var qrDiv = document.getElementById('front_qr_' + idx);
                if (qrDiv) {
                    try {
                        new QRCode(qrDiv, {
                            text: item.qr || 'N/A',
                            width: 42,
                            height: 42,
                            colorDark: '#000000',
                            colorLight: '#ffffff',
                            correctLevel: QRCode.CorrectLevel.M
                        });
                    } catch(e) {
                        console.error("QR Code error at index " + idx, e);
                    }
                }
                @endif

                // Generate Barcode
                @if($template->show_barcode)
                var bcEl = document.getElementById('back_bc_' + idx);
                if (bcEl && item.bc) {
                    try {
                        JsBarcode(bcEl, item.bc, {
                            format: 'CODE128',
                            width: 1.0,
                            height: 16,
                            displayValue: false,
                            margin: 0
                        });
                    } catch(e) {
                        console.error("Barcode error at index " + idx, e);
                    }
                }
                @endif
            });

            // Trigger Auto-Print
            setTimeout(function() {
                window.print();
            }, 800);
        };
    </script>
</body>
</html>
