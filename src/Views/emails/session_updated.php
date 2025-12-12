<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session Updated</title>
</head>
<body style="margin: 0; padding: 0; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif; background-color: #f4f4f4;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f4f4f4; padding: 20px 0;">
        <tr>
            <td align="center">
                <!-- Main Container -->
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%); padding: 30px 40px; text-align: center;">
                            <h1 style="margin: 0; color: #ffffff; font-size: 24px; font-weight: 600;">📝 Session Updated</h1>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px;">
                            <p style="margin: 0 0 20px; font-size: 16px; line-height: 1.6; color: #333333;">
                                Hi <strong><?= htmlspecialchars($name) ?></strong>,
                            </p>

                            <p style="margin: 0 0 30px; font-size: 16px; line-height: 1.6; color: #333333;">
                                Important: The following training session has been updated. Please review the changes below:
                            </p>

                            <!-- Session Details Box -->
                            <div style="padding: 25px; background: linear-gradient(135deg, #fff9e6 0%, #fff3cc 100%); border-left: 4px solid #ffc107; border-radius: 8px; margin-bottom: 30px;">
                                <h2 style="margin: 0 0 15px; font-size: 20px; color: #1a2332;">
                                    <?= htmlspecialchars($session['title']) ?>
                                </h2>

                                <p style="margin: 0 0 10px; font-size: 14px; color: #666666;">
                                    <strong>Course:</strong> <?= htmlspecialchars($session['course_title']) ?>
                                </p>

                                <table width="100%" cellpadding="5" cellspacing="0" style="margin-top: 15px;">
                                    <tr>
                                        <td width="30%" style="padding: 8px 0; font-size: 14px; color: #666666;"><strong>📅 Date:</strong></td>
                                        <td style="padding: 8px 0; font-size: 14px; color: #333333;"><?= htmlspecialchars($session['date']) ?></td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 8px 0; font-size: 14px; color: #666666;"><strong>🕐 Time:</strong></td>
                                        <td style="padding: 8px 0; font-size: 14px; color: #333333;"><?= htmlspecialchars($session['start_time']) ?> - <?= htmlspecialchars($session['end_time']) ?></td>
                                    </tr>
                                    <tr>
                                        <td style="padding: 8px 0; font-size: 14px; color: #666666;"><strong>📍 Type:</strong></td>
                                        <td style="padding: 8px 0; font-size: 14px; color: #333333;"><?= ucfirst(str_replace('_', ' ', $session['type'])) ?></td>
                                    </tr>
                                    <?php if ($session['type'] === 'face_to_face' || $session['type'] === 'hybrid'): ?>
                                    <tr>
                                        <td style="padding: 8px 0; font-size: 14px; color: #666666;"><strong>📌 Location:</strong></td>
                                        <td style="padding: 8px 0; font-size: 14px; color: #333333;"><?= htmlspecialchars($session['location']) ?></td>
                                    </tr>
                                    <?php endif; ?>
                                </table>
                            </div>

                            <!-- Changes Box -->
                            <div style="padding: 20px; background-color: #fff3e0; border-left: 4px solid #ff9800; border-radius: 4px; margin-bottom: 30px;">
                                <h3 style="margin: 0 0 10px; font-size: 16px; color: #1a2332;">🔄 What Changed?</h3>
                                <p style="margin: 0; font-size: 14px; line-height: 1.6; color: #666666;">
                                    <?= nl2br(htmlspecialchars($changes)) ?>
                                </p>
                            </div>

                            <?php if ($session['type'] === 'online' || $session['type'] === 'hybrid'): ?>
                            <!-- Meeting Details -->
                            <div style="padding: 20px; background-color: #e7f7ff; border-left: 4px solid #00b5e2; border-radius: 4px; margin-bottom: 30px;">
                                <h3 style="margin: 0 0 15px; font-size: 16px; color: #1a2332;">💻 Online Meeting Details</h3>

                                <?php if (!empty($session['meeting_link'])): ?>
                                <table width="100%" cellpadding="0" cellspacing="0">
                                    <tr>
                                        <td align="center" style="padding: 10px 0;">
                                            <a href="<?= htmlspecialchars($session['meeting_link']) ?>" style="display: inline-block; padding: 12px 30px; background-color: #00b5e2; color: #ffffff; text-decoration: none; border-radius: 5px; font-size: 14px; font-weight: 600;">Join Meeting</a>
                                        </td>
                                    </tr>
                                </table>
                                <?php endif; ?>

                                <?php if (!empty($session['meeting_id'])): ?>
                                <p style="margin: 10px 0 0; font-size: 13px; color: #666666; text-align: center;">
                                    <strong>Meeting ID:</strong> <?= htmlspecialchars($session['meeting_id']) ?>
                                    <?php if (!empty($session['meeting_password'])): ?>
                                    <br><strong>Password:</strong> <?= htmlspecialchars($session['meeting_password']) ?>
                                    <?php endif; ?>
                                </p>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>

                            <!-- Action Required -->
                            <div style="padding: 20px; background-color: #f8f9fa; border-radius: 4px; margin-bottom: 20px;">
                                <h3 style="margin: 0 0 15px; font-size: 16px; color: #1a2332;">✓ Action Required</h3>
                                <ul style="margin: 0; padding-left: 20px; font-size: 14px; line-height: 1.8; color: #666666;">
                                    <li>Update your calendar with the new session details</li>
                                    <li>Review the changes carefully to avoid confusion</li>
                                    <li>Confirm your availability for the new date/time</li>
                                    <li>Contact your trainer if you have conflicts</li>
                                </ul>
                            </div>

                            <p style="margin: 0 0 15px; font-size: 14px; line-height: 1.6; color: #333333;">
                                Please make note of these changes and update your schedule accordingly.
                            </p>

                            <p style="margin: 0; font-size: 14px; line-height: 1.6; color: #666666;">
                                Questions or concerns? Contact your trainer or email us at <a href="mailto:support@sci-bono.co.za" style="color: #00b5e2; text-decoration: none;">support@sci-bono.co.za</a>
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
                                This is an automated notification.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
