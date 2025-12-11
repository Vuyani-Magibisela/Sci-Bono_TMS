<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset</title>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background-color: #f4f4f4;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f4; padding: 20px 0;">
        <tr>
            <td align="center">
                <!-- Main Container -->
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #1a2332 0%, #00b5e2 100%); padding: 30px 40px; text-align: center;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 24px; font-weight: 600;">Password Reset Request</h1>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px;">
                            <p style="margin: 0 0 20px; font-size: 16px; line-height: 1.6; color: #333333;">
                                Hi <strong><?= htmlspecialchars($name) ?></strong>,
                            </p>

                            <p style="margin: 0 0 20px; font-size: 16px; line-height: 1.6; color: #333333;">
                                We received a request to reset your password for the Sci-Bono Training Management System. If you didn't make this request, you can safely ignore this email.
                            </p>

                            <p style="margin: 0 0 30px; font-size: 16px; line-height: 1.6; color: #333333;">
                                To reset your password, click the button below:
                            </p>

                            <!-- Button -->
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="center" style="padding: 10px 0 30px;">
                                        <a href="<?= htmlspecialchars($reset_url) ?>" style="display: inline-block; padding: 14px 40px; background-color: #00b5e2; color: #ffffff; text-decoration: none; border-radius: 5px; font-size: 16px; font-weight: 600;">Reset Password</a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 0 0 20px; font-size: 14px; line-height: 1.6; color: #666666;">
                                Or copy and paste this link into your browser:
                            </p>

                            <p style="margin: 0 0 30px; font-size: 14px; line-height: 1.6; color: #00b5e2; word-break: break-all;">
                                <?= htmlspecialchars($reset_url) ?>
                            </p>

                            <div style="padding: 20px; background-color: #fff3cd; border-left: 4px solid #ff6b35; border-radius: 4px; margin-bottom: 20px;">
                                <p style="margin: 0; font-size: 14px; line-height: 1.6; color: #856404;">
                                    <strong>⚠️ Security Notice:</strong> This password reset link will expire in <?= $expiry_hours ?> hour<?= $expiry_hours > 1 ? 's' : '' ?>. For your security, do not share this link with anyone.
                                </p>
                            </div>

                            <p style="margin: 0; font-size: 14px; line-height: 1.6; color: #666666;">
                                If you didn't request a password reset, please contact our support team immediately at <a href="mailto:support@sci-bono.co.za" style="color: #00b5e2; text-decoration: none;">support@sci-bono.co.za</a>
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8f9fa; padding: 30px 40px; text-align: center; border-top: 1px solid #e9ecef;">
                            <p style="margin: 0 0 10px; font-size: 14px; color: #666666;">
                                <strong>Sci-Bono Science Centre</strong><br>
                                Training Management System
                            </p>
                            <p style="margin: 0; font-size: 12px; color: #999999;">
                                This is an automated message, please do not reply to this email.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
