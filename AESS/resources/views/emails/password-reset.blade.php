<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AESS Password Reset</title>
</head>
<body style="margin:0;padding:0;background:#f5f3f1;font-family:Arial,Helvetica,sans-serif;color:#242424;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#f5f3f1;padding:32px 12px;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="max-width:600px;width:100%;background:#fffdf0;border-radius:18px;overflow:hidden;">
                    <tr>
                        <td style="background:#6f1d2b;padding:25px 32px;text-align:center;color:#ffffff;">
                            <div style="font-size:15px;font-weight:700;letter-spacing:1.5px;line-height:1.6;">
                                AUTISM EARLY SCREENING<br>SUPPORT SYSTEM
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:38px 36px 24px;">
                            <div style="width:58px;height:58px;border-radius:50%;background:#a9c9ff;margin:0 auto 18px;text-align:center;line-height:58px;font-size:27px;">🔑</div>
                            <h1 style="margin:0 0 14px;text-align:center;font-size:25px;color:#242424;">Reset Your Password</h1>
                            <p style="margin:0 0 18px;font-size:15px;line-height:1.7;">Hello {{ $name }},</p>
                            <p style="margin:0 0 22px;font-size:15px;line-height:1.7;color:#555555;">
                                We received a request to reset the password for your AESS account. Use the button below to create a new password.
                            </p>
                            <div style="text-align:center;margin:28px 0;">
                                <a href="{{ $resetLink }}" style="display:inline-block;background:#6f1d2b;color:#ffffff;text-decoration:none;padding:14px 30px;border-radius:9px;font-size:15px;font-weight:700;">Reset Password</a>
                            </div>
                            <p style="margin:0 0 12px;font-size:13px;line-height:1.7;color:#666666;">
                                This link will expire in <strong>1 hour</strong>. If the button does not work, copy and paste this link into your browser:
                            </p>
                            <p style="margin:0 0 20px;font-size:12px;line-height:1.6;word-break:break-all;color:#6f1d2b;">{{ $resetLink }}</p>
                            <div style="border-top:1px solid #e8e2dd;padding-top:18px;">
                                <p style="margin:0;font-size:13px;line-height:1.7;color:#777777;">
                                    If you did not request a password reset, you can safely ignore this email. Your password will remain unchanged.
                                </p>
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td style="background:#a9c9ff;padding:18px 28px;text-align:center;">
                            <p style="margin:0;font-size:12px;line-height:1.6;color:#242424;">AESS — Autism Early Screening Support System</p>
                            <p style="margin:4px 0 0;font-size:11px;color:#4d5661;">This is an automated message. Please do not reply.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
