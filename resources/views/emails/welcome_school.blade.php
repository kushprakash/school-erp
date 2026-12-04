<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Enexa ERP</title>
</head>
<body style="margin:0;padding:0;background-color:#f1f5f9;font-family:'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#0f172a;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f1f5f9;padding:32px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" style="max-width:600px;width:100%;background-color:#ffffff;border-radius:16px;overflow:hidden;box-shadow:0 10px 30px rgba(15,23,42,0.08);border:1px solid #e2e8f0;">
                    <!-- Header Banner -->
                    <tr>
                        <td style="background:linear-gradient(135deg,#0b4a8b 0%,#0ea5e9 100%);padding:34px 32px;text-align:center;color:#ffffff;">
                            <div style="display:inline-block;padding:6px 14px;border-radius:999px;background-color:rgba(255,255,255,0.18);font-size:11px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase;margin-bottom:12px;">
                                Enexa ERP • Cloud School Platform
                            </div>
                            <h1 style="margin:0;font-size:26px;font-weight:800;letter-spacing:-0.3px;">
                                Welcome to Enexa ERP! 🎉
                            </h1>
                            <p style="margin:8px 0 0;font-size:14px;color:rgba(255,255,255,0.92);">
                                Your dedicated school database &amp; digital campus is now live.
                            </p>
                        </td>
                    </tr>

                    <!-- Greeting Body -->
                    <tr>
                        <td style="padding:30px 32px 10px;">
                            <p style="margin:0 0 12px;font-size:15px;line-height:1.6;">
                                Dear <strong>{{ $ownerName }}</strong>,
                            </p>
                            <p style="margin:0 0 20px;font-size:14px;line-height:1.65;color:#475569;">
                                Warm greetings from <strong>Enexa IT Solutions Private Limited</strong>! Thank you for choosing <strong>Enexa ERP</strong>. Your school <strong>{{ $schoolName }}</strong> has been provisioned with an isolated cloud database, automated academic setup, and your public school website.
                            </p>

                            <!-- Credentials Card -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color:#f8fafc;border:1px solid #cbd5e1;border-radius:12px;margin-bottom:22px;">
                                <tr>
                                    <td style="padding:16px 20px;border-bottom:1px solid #e2e8f0;font-size:12px;font-weight:800;color:#0b4a8b;text-transform:uppercase;letter-spacing:0.8px;">
                                        Your School ERP Login Credentials
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:14px 20px;">
                                        <table role="presentation" width="100%" cellspacing="0" cellpadding="6" style="font-size:13.5px;">
                                            <tr>
                                                <td style="color:#64748b;width:42%;">School Name</td>
                                                <td style="font-weight:700;color:#0f172a;">{{ $schoolName }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color:#64748b;">Unique School Code</td>
                                                <td style="font-weight:800;color:#0284c7;font-size:15px;">{{ $schoolCode }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color:#64748b;">Employee ID / Login Email</td>
                                                <td style="font-weight:700;color:#0f172a;">{{ $employeeCode }} / {{ $email }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color:#64748b;">Default Password</td>
                                                <td style="font-weight:700;color:#0f172a;font-family:monospace;">{{ $password }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color:#64748b;">Active Plan</td>
                                                <td style="font-weight:700;color:#0f172a;">{{ $planName }}</td>
                                            </tr>
                                            <tr>
                                                <td style="color:#64748b;">Plan Expiry Date</td>
                                                <td style="font-weight:700;color:#059669;">{{ $expiryDate }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- CTA Buttons -->
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-bottom:22px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ $loginUrl }}" style="display:inline-block;padding:13px 28px;background:linear-gradient(90deg,#0b4a8b 0%,#0ea5e9 100%);color:#ffffff;text-decoration:none;font-weight:700;font-size:14px;border-radius:10px;margin:4px;">
                                            Launch School ERP Dashboard →
                                        </a>
                                        <a href="{{ $websiteUrl }}" style="display:inline-block;padding:12px 22px;background-color:#f1f5f9;color:#0f172a;text-decoration:none;font-weight:700;font-size:13.5px;border-radius:10px;border:1px solid #cbd5e1;margin:4px;">
                                            View Live School Website
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin:0 0 18px;font-size:12.5px;line-height:1.6;color:#64748b;background-color:#fffbeb;border:1px solid #fde68a;border-radius:8px;padding:10px 14px;">
                                <strong>Security Tip:</strong> For your account safety, please update your default password from <strong>Profile / Settings</strong> after your first login.
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color:#f8fafc;border-top:1px solid #e2e8f0;padding:18px 32px;text-align:center;font-size:12px;color:#64748b;">
                            <div style="font-weight:700;color:#334155;margin-bottom:4px;">Enexa ERP — Enexa IT Solutions Private Limited</div>
                            <div>Need help? Reply to <a href="mailto:contact@enexa.in" style="color:#0284c7;text-decoration:none;">contact@enexa.in</a></div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
