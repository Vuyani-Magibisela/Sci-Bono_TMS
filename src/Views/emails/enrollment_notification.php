<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Enrollment</title>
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
                            <h1 style="margin: 0; color: #ffffff; font-size: 24px; font-weight: 600;">🎉 You're Enrolled!</h1>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px;">
                            <p style="margin: 0 0 20px; font-size: 16px; line-height: 1.6; color: #333333;">
                                Hi <strong><?= htmlspecialchars($name) ?></strong>,
                            </p>

                            <p style="margin: 0 0 20px; font-size: 16px; line-height: 1.6; color: #333333;">
                                Great news! You've been successfully enrolled in:
                            </p>

                            <div style="padding: 20px; background-color: #e7f7ff; border-left: 4px solid #00b5e2; border-radius: 4px; margin-bottom: 30px;">
                                <h2 style="margin: 0 0 10px; font-size: 20px; color: #1a2332;">
                                    <?= htmlspecialchars($course_name) ?>
                                </h2>
                            </div>

                            <p style="margin: 0 0 30px; font-size: 16px; line-height: 1.6; color: #333333;">
                                You can now access all course materials, lessons, and assessments. Start learning at your own pace!
                            </p>

                            <!-- Button -->
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="center" style="padding: 10px 0 30px;">
                                        <a href="<?= htmlspecialchars($course_url) ?>" style="display: inline-block; padding: 14px 40px; background-color: #00b5e2; color: #ffffff; text-decoration: none; border-radius: 5px; font-size: 16px; font-weight: 600;">Start Learning</a>
                                    </td>
                                </tr>
                            </table>

                            <div style="padding: 20px; background-color: #f8f9fa; border-radius: 4px; margin-bottom: 20px;">
                                <h3 style="margin: 0 0 15px; font-size: 16px; color: #1a2332;">📚 What's Next?</h3>
                                <ul style="margin: 0; padding-left: 20px; font-size: 14px; line-height: 1.8; color: #666666;">
                                    <li>Explore the course modules and lessons</li>
                                    <li>Complete lessons at your own pace</li>
                                    <li>Take assessments to test your knowledge</li>
                                    <li>Download course resources and materials</li>
                                    <li>Track your progress in the dashboard</li>
                                </ul>
                            </div>

                            <p style="margin: 0; font-size: 14px; line-height: 1.6; color: #666666;">
                                If you have any questions or need assistance, please contact your trainer or reach out to us at <a href="mailto:support@sci-bono.co.za" style="color: #00b5e2; text-decoration: none;">support@sci-bono.co.za</a>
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
