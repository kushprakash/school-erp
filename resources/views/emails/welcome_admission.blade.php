<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission Confirmed — {{ $schoolName }}</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#0f172a;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f1f5f9;padding:32px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;width:100%;background-color:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(15,23,42,0.08);border:1px solid #e2e8f0;">
                    <!-- Header Banner -->
                    <tr>
                        <td style="background:linear-gradient(135deg,#0b4a8b 0%,#0ea5e9 100%);padding:32px;text-align:center;color:#ffffff;">
                            <div style="display:inline-block;padding:5px 14px;border-radius:999px;background-color:rgba(255,255,255,0.18);font-size:11px;font-weight:700;letter-spacing:1.1px;text-transform:uppercase;margin-bottom:10px;">
                                {{ $schoolName }} • Enexa ERP
                            </div>
                            <h1 style="margin:0;font-size:24px;font-weight:800;">
                                Welcome to {{ $schoolName }}! 🎓
                            </h1>
                            <p style="margin:8px 0 0;font-size:13.5px;color:rgba(255,255,255,0.92);">
                                Admission Confirmed for <strong>{{ $studentName }}</strong> ({{ $className }}{{ $sectionName ? ' - ' . $sectionName : '' }})
                            </p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:28px 32px 12px;">
                            <p style="margin:0 0 12px;font-size:15px;">
                                Dear <strong>{{ $parentName }}</strong> &amp; <strong>{{ $studentName }}</strong>,
                            </p>
                            <p style="margin:0 0 20px;font-size:14px;line-height:1.65;color:#475569;">
                                Warm greetings! We are delighted to welcome you to <strong>{{ $schoolName }}</strong>. Your Student &amp; Parent Portal accounts are now active — you can check daily homework, attendance, fee receipts, exam results, and school notices anytime.
                            </p>

                            <!-- Student Portal Credentials -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f0f9ff;border:1px solid #bae6fd;border-radius:12px;margin-bottom:16px;">
                                <tr>
                                    <td style="padding:12px 18px;border-bottom:1px solid #bae6fd;font-size:12px;font-weight:800;color:#0369a1;text-transform:uppercase;">
                                        Student Portal Login Details
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 18px;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="4" style="font-size:13.5px;">
                                            <tr><td style="color:#64748b;width:44%;">School Code</td><td style="font-weight:800;color:#0284c7;">{{ $schoolCode }}</td></tr>
                                            <tr><td style="color:#64748b;">Admission No / Login ID</td><td style="font-weight:700;">{{ $admissionNo }} (or {{ $studentMobile }})</td></tr>
                                            <tr><td style="color:#64748b;">Class / Roll No</td><td style="font-weight:700;">{{ $className }}{{ $sectionName ? ' - ' . $sectionName : '' }} (Roll #{{ $rollNo }})</td></tr>
                                            <tr><td style="color:#64748b;">Password</td><td style="font-weight:700;font-family:monospace;">{{ $studentPassword }}</td></tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Parent Portal Credentials -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f8fafc;border:1px solid #cbd5e1;border-radius:12px;margin-bottom:22px;">
                                <tr>
                                    <td style="padding:12px 18px;border-bottom:1px solid #e2e8f0;font-size:12px;font-weight:800;color:#0b4a8b;text-transform:uppercase;">
                                        Parent Portal Login Details ({{ ucfirst($primaryParentType) }})
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:12px 18px;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="4" style="font-size:13.5px;">
                                            <tr><td style="color:#64748b;width:44%;">School Code</td><td style="font-weight:800;color:#0284c7;">{{ $schoolCode }}</td></tr>
                                            <tr><td style="color:#64748b;">Registered Mobile / Email</td><td style="font-weight:700;">{{ $parentMobile }}{{ $parentEmail ? ' / ' . $parentEmail : '' }}</td></tr>
                                            <tr><td style="color:#64748b;">Password</td><td style="font-weight:700;font-family:monospace;">{{ $parentPassword }}</td></tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-bottom:20px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $portalLoginUrl }}" style="display:inline-block;padding:13px 28px;background:linear-gradient(90deg,#0b4a8b 0%,#0ea5e9 100%);color:#ffffff;text-decoration:none;font-weight:700;font-size:14px;border-radius:10px;">
                                            Login to Student / Parent Portal →
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="background-color:#f8fafc;border-top:1px solid #e2e8f0;padding:16px 32px;text-align:center;font-size:12px;color:#64748b;">
                            <strong>{{ $schoolName }}</strong> • Powered by Enexa ERP
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
