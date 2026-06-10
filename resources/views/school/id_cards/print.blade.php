@php
    $isStudent = $card->holder_type === 'student';
    $holder = $isStudent ? $card->student : $card->employee;
    $photo = $holder && $holder->photo ? asset($holder->photo) : null;
    $holderName = $holder ? $holder->name : 'N/A';
    
    if ($isStudent) {
        $className = $academic->schoolClass->name ?? 'N/A';
        $sectionName = $academic->section->name ?? 'N/A';
        $classSection = $className . ' - ' . $sectionName;
        $rollNo = $academic->roll_no ?? 'N/A';
        $fatherName = $holder->family->father_name ?? 'N/A';
        $dob = $holder->dob ? \Carbon\Carbon::parse($holder->dob)->format('d/m/Y') : 'N/A';
        $bloodGroup = $holder->blood_group ?? 'N/A';
        $contact = $holder->student_mobile ?? 'N/A';
        $address = $holder->family->address ?? 'N/A';
        
        $lbl1 = 'Father'; $val1 = $fatherName;
        $lbl2 = 'Class';  $val2 = $classSection;
        $lbl3 = 'Roll';   $val3 = $rollNo;
        $lbl4 = 'DOB';    $val4 = $dob;
        $lbl5 = 'Blood';  $val5 = $bloodGroup;
        $lbl6 = 'Contact';$val6 = $contact;
        $lbl7 = 'Address';$val7 = $address;
    } else {
        $classSection = $holder->designation->name ?? 'N/A';
        $rollNo = $holder->employee_code ?? 'N/A';
        $fatherName = $holder->department->name ?? 'N/A';
        $dob = $holder->joining_date ? \Carbon\Carbon::parse($holder->joining_date)->format('d/m/Y') : 'N/A';
        $bloodGroup = $holder->blood_group ?? 'N/A';
        $contact = $holder->mobile ?? 'N/A';
        $address = $holder->address ?? 'N/A';
        
        $lbl1 = 'Dept';   $val1 = $fatherName;
        $lbl2 = 'Desig';  $val2 = $classSection;
        $lbl3 = 'Emp ID'; $val3 = $rollNo;
        $lbl4 = 'Joined'; $val4 = $dob;
        $lbl5 = 'Blood';  $val5 = $bloodGroup;
        $lbl6 = 'Mobile'; $val6 = $contact;
        $lbl7 = 'Address';$val7 = $address;
    }
@endphp
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School ID Card Designs</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&family=Great+Vibes&display=swap"
        rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f1f5f9;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }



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
    </style>
</head>

<body>

    <div class="header-title">
        <h1>School ID Card Designs</h1>
        <p>Master Prompt Implementations</p>
    </div>

    <div class="showcase">

        @if(!isset($templateId) || $templateId == '1')
        <!-- Style 1: Sky Blue -->
        <div class="id-card style-1">
            <div class="pattern-overlay"></div>
            <div class="card-content">
                <div class="card-header">
                    <img src="./logo-blue.png" alt="Oakwood Academy Logo" class="school-logo">
                    <div class="school-info">
                        <div class="school-name">OAKWOOD ACADEMY</div>
                        <div class="tagline">Founded 1928</div>
                    </div>
                </div>

                <div class="profile-section">
                    <img src="{{ $photo ?? 'https://via.placeholder.com/130' }}" alt="Student Photo" class="student-photo"
                        onerror="this.src='https://via.placeholder.com/130'">
                    <div class="banner">{{ $holderName }}</div>
                </div>

                <div class="student-info">
                    <div class="info-row"><span class="label">{{ $lbl1 }}</span><span class="colon">:</span><span class="value">{{ $val1 }}</span></div>
                    <div class="info-row"><span class="label">{{ $lbl2 }}</span><span class="colon">:</span><span class="value">{{ $val2 }}</span></div>
                    <div class="info-row"><span class="label">{{ $lbl3 }}</span><span class="colon">:</span><span class="value">{{ $val3 }}</span></div>
                    <div class="info-row"><span class="label">{{ $lbl4 }}</span><span class="colon">:</span><span class="value">{{ $val4 }}</span></div>
                    <div class="info-row"><span class="label">{{ $lbl5 }}</span><span class="colon">:</span><span class="value">{{ $val5 }}</span></div>
                    <div class="info-row"><span class="label">{{ $lbl6 }}</span><span class="colon">:</span><span class="value">{{ $val6 }}</span></div>
                    <div class="info-row"><span class="label">{{ $lbl7 }}</span><span class="colon">:</span><span class="value" style="font-size: 9.5px;">{{ $val7 }}</span></div>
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
                        123, Education Street, New Delhi - 110001
                    </div>
                    <div class="contact-line">Ph: 011-23456789 | www.abcps.edu.in</div>
                </div>
            </div>
        </div>

        @elseif(isset($templateId) && $templateId == '2')
        <!-- Style 2: Green -->
        <div class="id-card style-2">
            <div class="pattern-overlay"></div>
            <div class="card-content">
                <div class="card-header">
                    <img src="./logo-green.jpg" alt="Greenview Elementary Logo" class="school-logo">
                    <div class="school-info">
                        <div class="school-name">GREENVIEW</div>
                        <div class="tagline">Elementary &bull; Est. 2023</div>
                    </div>
                </div>

                <div class="profile-section">
                    <img src="{{ $photo ?? 'https://via.placeholder.com/130' }}" alt="Student Photo" class="student-photo"
                        onerror="this.src='https://via.placeholder.com/130'">
                    <div class="banner">{{ $holderName }}</div>
                </div>

                <div class="student-info">
                    <div class="info-row"><span class="label">{{ $lbl1 }}</span><span class="colon">:</span><span class="value">{{ $val1 }}</span></div>
                    <div class="info-row"><span class="label">{{ $lbl2 }}</span><span class="colon">:</span><span class="value">{{ $val2 }}</span></div>
                    <div class="info-row"><span class="label">{{ $lbl3 }}</span><span class="colon">:</span><span class="value">{{ $val3 }}</span></div>
                    <div class="info-row"><span class="label">{{ $lbl4 }}</span><span class="colon">:</span><span class="value">{{ $val4 }}</span></div>
                    <div class="info-row"><span class="label">{{ $lbl5 }}</span><span class="colon">:</span><span class="value">{{ $val5 }}</span></div>
                    <div class="info-row"><span class="label">{{ $lbl6 }}</span><span class="colon">:</span><span class="value">{{ $val6 }}</span></div>
                    <div class="info-row"><span class="label">{{ $lbl7 }}</span><span class="colon">:</span><span class="value" style="font-size: 9.5px;">{{ $val7 }}</span></div>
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
                        45, Green Valley Road, Lucknow - 226010
                    </div>
                    <div class="contact-line">Ph: 0522-4567890 | www.gvschool.in</div>
                </div>
            </div>
        </div>

        @elseif(isset($templateId) && $templateId == '3')
        <!-- Style 3: Purple -->
        <div class="id-card style-3">
            <div class="pattern-overlay"></div>
            <div class="card-content">
                <div class="card-header">
                    <img src="./logo-purple.png" alt="St. Andrew's Logo" class="school-logo">
                    <div class="school-info">
                        <div class="school-name">ST. ANDREW'S</div>
                        <div class="tagline">Academy &bull; Est. 1958</div>
                    </div>
                </div>

                <div class="profile-section">
                    <img src="{{ $photo ?? 'https://via.placeholder.com/130' }}" alt="Student Photo" class="student-photo"
                        onerror="this.src='https://via.placeholder.com/130'">
                    <div class="banner">{{ $holderName }}</div>
                </div>

                <div class="student-info">
                    <div class="info-row"><span class="label">{{ $lbl1 }}</span><span class="colon">:</span><span class="value">{{ $val1 }}</span></div>
                    <div class="info-row"><span class="label">{{ $lbl2 }}</span><span class="colon">:</span><span class="value">{{ $val2 }}</span></div>
                    <div class="info-row"><span class="label">{{ $lbl3 }}</span><span class="colon">:</span><span class="value">{{ $val3 }}</span></div>
                    <div class="info-row"><span class="label">{{ $lbl4 }}</span><span class="colon">:</span><span class="value">{{ $val4 }}</span></div>
                    <div class="info-row"><span class="label">{{ $lbl5 }}</span><span class="colon">:</span><span class="value">{{ $val5 }}</span></div>
                    <div class="info-row"><span class="label">{{ $lbl6 }}</span><span class="colon">:</span><span class="value">{{ $val6 }}</span></div>
                    <div class="info-row"><span class="label">{{ $lbl7 }}</span><span class="colon">:</span><span class="value" style="font-size: 9.5px;">{{ $val7 }}</span></div>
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
                        88, Modern Avenue, Mumbai - 400001
                    </div>
                    <div class="contact-line">Ph: 022-98765432 | www.mps.edu.in</div>
                </div>
            </div>
        </div>

        @elseif(isset($templateId) && $templateId == '4')
        <!-- Style 4: Orange -->
        <div class="id-card style-4">
            <div class="pattern-overlay"></div>
            <div class="card-content">
                <div class="card-header">
                    <img src="./logo-orange.jpg" alt="Torch Logo" class="school-logo">
                    <div class="school-info">
                        <div class="school-name">BRIGHT FUTURE</div>
                        <div class="tagline">Est. 2023</div>
                    </div>
                </div>

                <div class="profile-section">
                    <img src="{{ $photo ?? 'https://via.placeholder.com/130' }}" alt="Student Photo" class="student-photo"
                        onerror="this.src='https://via.placeholder.com/130'">
                    <div class="banner">{{ $holderName }}</div>
                </div>

                <div class="student-info">
                    <div class="info-row"><span class="label">{{ $lbl1 }}</span><span class="colon">:</span><span class="value">{{ $val1 }}</span></div>
                    <div class="info-row"><span class="label">{{ $lbl2 }}</span><span class="colon">:</span><span class="value">{{ $val2 }}</span></div>
                    <div class="info-row"><span class="label">{{ $lbl3 }}</span><span class="colon">:</span><span class="value">{{ $val3 }}</span></div>
                    <div class="info-row"><span class="label">{{ $lbl4 }}</span><span class="colon">:</span><span class="value">{{ $val4 }}</span></div>
                    <div class="info-row"><span class="label">{{ $lbl5 }}</span><span class="colon">:</span><span class="value">{{ $val5 }}</span></div>
                    <div class="info-row"><span class="label">{{ $lbl6 }}</span><span class="colon">:</span><span class="value">{{ $val6 }}</span></div>
                    <div class="info-row"><span class="label">{{ $lbl7 }}</span><span class="colon">:</span><span class="value" style="font-size: 9.5px;">{{ $val7 }}</span></div>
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
                        78, Bright Future Lane, Indore - 452010
                    </div>
                    <div class="contact-line">Ph: 0731-1234567 | www.bfps.edu.in</div>
                </div>
            </div>
        </div>

        @endif
    </div>

</body>

</html>