<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $certificate->certificate_no }} - {{ $certificate->template->name }}</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        @page {
            size: A4 portrait;
            margin: 0;
        }
        body {
            margin: 0;
            padding: 0;
            background-color: #fafafa;
            font-family: 'Montserrat', sans-serif;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .page-container {
            width: 210mm;
            height: 297mm;
            box-sizing: border-box;
            background-color: #ffffff;
            margin: 20px auto;
            position: relative;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        /* Border design */
        .border-outer {
            position: absolute;
            top: 15mm;
            left: 15mm;
            right: 15mm;
            bottom: 15mm;
            border: 2px solid #1f2937;
            box-sizing: border-box;
            pointer-events: none;
            z-index: 10;
        }
        .border-inner {
            position: absolute;
            top: calc(15mm + 4px);
            left: calc(15mm + 4px);
            right: calc(15mm + 4px);
            bottom: calc(15mm + 4px);
            border: 6px double #4e73df;
            box-sizing: border-box;
            pointer-events: none;
            z-index: 10;
        }

        /* Dynamic background border or watermark */
        .certificate-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            opacity: 0.15;
            background-repeat: no-repeat;
            background-position: center;
            background-size: cover;
            pointer-events: none;
        }

        /* Certificate content */
        .certificate-content {
            position: relative;
            z-index: 5;
            padding: 30mm 25mm;
            height: 100%;
            box-sizing: border-box;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            text-align: center;
        }

        .header-section {
            margin-top: 10mm;
        }
        .school-logo {
            max-height: 80px;
            margin-bottom: 5mm;
        }
        .header-title {
            font-family: 'Playfair Display', serif;
            font-size: 32px;
            font-weight: 700;
            color: #1a365d;
            margin: 0 0 4px 0;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        .subheader-title {
            font-size: 14px;
            font-weight: 600;
            color: #4a5568;
            margin: 0;
            letter-spacing: 3px;
            text-transform: uppercase;
            border-bottom: 2px solid #4e73df;
            display: inline-block;
            padding-bottom: 8px;
            min-width: 200px;
        }

        .body-section {
            font-size: 16px;
            color: #2d3748;
            line-height: 2.2;
            text-align: justify;
            text-justify: inter-word;
            margin: 20mm 0;
            font-weight: 400;
            padding: 0 10px;
        }
        .body-section strong {
            font-weight: 600;
            color: #1a202c;
            border-bottom: 1px dotted #718096;
            padding: 0 4px;
        }
        .body-section p {
            margin: 0 0 15px 0;
        }

        .footer-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-bottom: 10mm;
            padding: 0 5mm;
        }
        .meta-details {
            text-align: left;
            font-size: 12px;
            color: #4a5568;
            line-height: 1.8;
        }
        .meta-details strong {
            color: #1a202c;
        }
        
        .signature-area {
            text-align: center;
        }
        .signature-img {
            max-height: 60px;
            margin-bottom: 5px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }
        .signature-line {
            border-top: 1.5px solid #2d3748;
            width: 180px;
            padding-top: 5px;
            font-size: 13px;
            font-weight: 600;
            color: #1a202c;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Print overrides */
        @media print {
            body {
                background-color: #ffffff;
            }
            .page-container {
                margin: 0;
                box-shadow: none;
                width: 210mm;
                height: 297mm;
            }
            .no-print {
                display: none;
            }
        }

        /* Print utility button */
        .print-btn-bar {
            background-color: #f1f5f9;
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #cbd5e1;
        }
        .print-btn {
            background-color: #4e73df;
            color: #ffffff;
            border: none;
            padding: 8px 20px;
            font-size: 14px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .print-btn:hover {
            background-color: #2e59d9;
        }
    </style>
</head>
<body>

    <div class="print-btn-bar no-print">
        <button class="print-btn" onclick="window.print()"><i class="bi bi-printer"></i> Click here if print dialog does not open</button>
    </div>

    <div class="page-container">
        <!-- Borders -->
        <div class="border-outer"></div>
        <div class="border-inner"></div>

        <!-- Background Watermark -->
        @if($certificate->template->background_image)
            <div class="certificate-bg" style="background-image: url('{{ asset($certificate->template->background_image) }}');"></div>
        @endif

        <div class="certificate-content">
            <!-- Header -->
            <div class="header-section">
                <!-- If school has a logo, we can print it here -->
                <h1 class="header-title">{{ $certificate->template->header_text ?: 'Certificate' }}</h1>
                <h3 class="subheader-title">{{ $certificate->template->sub_header_text ?: 'TO WHOMSOEVER IT MAY CONCERN' }}</h3>
            </div>

            <!-- Body Content -->
            <div class="body-section">
                {!! $certificate->content !!}
            </div>

            <!-- Footer Details & Signatures -->
            <div class="footer-section">
                <div class="meta-details">
                    <div>Ref No: <strong>{{ $certificate->certificate_no }}</strong></div>
                    <div>Date of Issue: <strong>{{ $certificate->issue_date->format('d M Y') }}</strong></div>
                </div>

                <div class="signature-area">
                    @if($certificate->template->signature_image)
                        <img src="{{ asset($certificate->template->signature_image) }}" alt="Seal / Signature" class="signature-img">
                    @else
                        <!-- Spacer for manual signature -->
                        <div style="height: 50px;"></div>
                    @endif
                    <div class="signature-line">
                        {{ $certificate->template->footer_text ?: 'Principal' }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        };
    </script>
</body>
</html>
