<?php

namespace App\Services;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Email Service
 *
 * Handles all email sending using PHPMailer
 */
class EmailService
{
    private PHPMailer $mailer;
    private bool $enabled;

    public function __construct()
    {
        $this->mailer = new PHPMailer(true);
        $this->enabled = ($_ENV['MAIL_ENABLED'] ?? 'true') === 'true';

        if ($this->enabled) {
            $this->configureMailer();
        }
    }

    /**
     * Configure PHPMailer with SMTP settings from .env
     */
    private function configureMailer(): void
    {
        try {
            // Server settings
            $this->mailer->isSMTP();
            $this->mailer->Host = $_ENV['MAIL_HOST'] ?? 'smtp.gmail.com';
            $this->mailer->SMTPAuth = true;
            $this->mailer->Username = $_ENV['MAIL_USERNAME'] ?? '';
            $this->mailer->Password = $_ENV['MAIL_PASSWORD'] ?? '';
            $this->mailer->SMTPSecure = $_ENV['MAIL_ENCRYPTION'] ?? PHPMailer::ENCRYPTION_STARTTLS;
            $this->mailer->Port = (int)($_ENV['MAIL_PORT'] ?? 587);

            // Default sender
            $fromAddress = $_ENV['MAIL_FROM_ADDRESS'] ?? 'noreply@sci-bono.co.za';
            $fromName = $_ENV['MAIL_FROM_NAME'] ?? 'Sci-Bono Training System';
            $this->mailer->setFrom($fromAddress, $fromName);

            // Character encoding
            $this->mailer->CharSet = 'UTF-8';
            $this->mailer->Encoding = 'base64';
        } catch (Exception $e) {
            error_log("Email configuration error: " . $e->getMessage());
            $this->enabled = false;
        }
    }

    /**
     * Send password reset email
     *
     * @param string $email Recipient email
     * @param string $token Reset token
     * @param string $name Recipient name
     * @return array ['success' => bool, 'message' => string]
     */
    public function sendPasswordReset(string $email, string $token, string $name): array
    {
        if (!$this->enabled) {
            return [
                'success' => false,
                'message' => 'Email system is disabled'
            ];
        }

        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($email, $name);

            $this->mailer->isHTML(true);
            $this->mailer->Subject = 'Password Reset Request - Sci-Bono Training System';

            // Generate reset URL
            $resetUrl = $_ENV['APP_URL'] . '/auth/reset-password?token=' . $token;

            // Load email template
            $body = $this->loadTemplate('password_reset', [
                'name' => $name,
                'reset_url' => $resetUrl,
                'expiry_hours' => 1
            ]);

            $this->mailer->Body = $body;
            $this->mailer->AltBody = strip_tags($body);

            $this->mailer->send();

            return [
                'success' => true,
                'message' => 'Password reset email sent successfully'
            ];
        } catch (Exception $e) {
            error_log("Failed to send password reset email: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to send email: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Send email verification
     *
     * @param string $email Recipient email
     * @param string $token Verification token
     * @param string $name Recipient name
     * @return array ['success' => bool, 'message' => string]
     */
    public function sendEmailVerification(string $email, string $token, string $name): array
    {
        if (!$this->enabled) {
            return [
                'success' => false,
                'message' => 'Email system is disabled'
            ];
        }

        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($email, $name);

            $this->mailer->isHTML(true);
            $this->mailer->Subject = 'Verify Your Email - Sci-Bono Training System';

            $verifyUrl = $_ENV['APP_URL'] . '/auth/verify-email?token=' . $token;

            $body = $this->loadTemplate('email_verification', [
                'name' => $name,
                'verify_url' => $verifyUrl
            ]);

            $this->mailer->Body = $body;
            $this->mailer->AltBody = strip_tags($body);

            $this->mailer->send();

            return [
                'success' => true,
                'message' => 'Verification email sent successfully'
            ];
        } catch (Exception $e) {
            error_log("Failed to send verification email: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to send email: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Send enrollment notification
     *
     * @param string $email Recipient email
     * @param string $name Recipient name
     * @param string $courseName Course name
     * @param string $courseUrl Course URL
     * @return array ['success' => bool, 'message' => string]
     */
    public function sendEnrollmentNotification(string $email, string $name, string $courseName, string $courseUrl): array
    {
        if (!$this->enabled) {
            return [
                'success' => false,
                'message' => 'Email system is disabled'
            ];
        }

        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($email, $name);

            $this->mailer->isHTML(true);
            $this->mailer->Subject = "You've been enrolled in {$courseName}";

            $body = $this->loadTemplate('enrollment_notification', [
                'name' => $name,
                'course_name' => $courseName,
                'course_url' => $courseUrl
            ]);

            $this->mailer->Body = $body;
            $this->mailer->AltBody = strip_tags($body);

            $this->mailer->send();

            return [
                'success' => true,
                'message' => 'Enrollment notification sent successfully'
            ];
        } catch (Exception $e) {
            error_log("Failed to send enrollment notification: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to send email: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Send assessment graded notification
     *
     * @param string $email Recipient email
     * @param string $name Recipient name
     * @param string $assessmentTitle Assessment title
     * @param float $score Score achieved
     * @param float $percentage Percentage score
     * @param string $reviewUrl URL to review submission
     * @return array ['success' => bool, 'message' => string]
     */
    public function sendAssessmentGraded(
        string $email,
        string $name,
        string $assessmentTitle,
        float $score,
        float $percentage,
        string $reviewUrl
    ): array {
        if (!$this->enabled) {
            return [
                'success' => false,
                'message' => 'Email system is disabled'
            ];
        }

        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($email, $name);

            $this->mailer->isHTML(true);
            $this->mailer->Subject = "Assessment Graded: {$assessmentTitle}";

            $body = $this->loadTemplate('assessment_graded', [
                'name' => $name,
                'assessment_title' => $assessmentTitle,
                'score' => number_format($score, 2),
                'percentage' => number_format($percentage, 1),
                'review_url' => $reviewUrl
            ]);

            $this->mailer->Body = $body;
            $this->mailer->AltBody = strip_tags($body);

            $this->mailer->send();

            return [
                'success' => true,
                'message' => 'Assessment graded notification sent successfully'
            ];
        } catch (Exception $e) {
            error_log("Failed to send assessment graded notification: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to send email: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Load email template
     *
     * @param string $template Template name (without .php)
     * @param array $vars Variables to pass to template
     * @return string Rendered HTML
     */
    private function loadTemplate(string $template, array $vars = []): string
    {
        $templatePath = __DIR__ . '/../Views/emails/' . $template . '.php';

        if (!file_exists($templatePath)) {
            // Return basic HTML if template doesn't exist
            return $this->getBasicTemplate($vars);
        }

        // Extract vars for use in template
        extract($vars);

        // Start output buffering
        ob_start();
        include $templatePath;
        $content = ob_get_clean();

        return $content;
    }

    /**
     * Get basic email template as fallback
     *
     * @param array $vars Template variables
     * @return string Basic HTML email
     */
    private function getBasicTemplate(array $vars): string
    {
        $content = '<html><body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">';
        $content .= '<div style="max-width: 600px; margin: 0 auto; padding: 20px;">';

        foreach ($vars as $key => $value) {
            if (is_string($value)) {
                $content .= '<p><strong>' . ucwords(str_replace('_', ' ', $key)) . ':</strong> ' . htmlspecialchars($value) . '</p>';
            }
        }

        $content .= '</div></body></html>';
        return $content;
    }

    /**
     * Send session reminder with iCal attachment
     *
     * @param string $email Recipient email
     * @param string $name Recipient name
     * @param array $sessionData Session details
     * @param string $reminderLabel Time label (e.g., "24 hours", "1 hour")
     * @param string $icalContent iCalendar file content
     * @return array ['success' => bool, 'message' => string]
     */
    public function sendSessionReminder(
        string $email,
        string $name,
        array $sessionData,
        string $reminderLabel,
        string $icalContent
    ): array {
        if (!$this->enabled) {
            return [
                'success' => false,
                'message' => 'Email system is disabled'
            ];
        }

        try {
            $this->mailer->clearAddresses();
            $this->mailer->clearAttachments();
            $this->mailer->addAddress($email, $name);

            $this->mailer->isHTML(true);
            $this->mailer->Subject = "Reminder: {$sessionData['title']} in {$reminderLabel}";

            // Add iCal attachment
            $this->mailer->addStringAttachment(
                $icalContent,
                'session.ics',
                'base64',
                'text/calendar'
            );

            $body = $this->loadTemplate('session_reminder', [
                'name' => $name,
                'session' => $sessionData,
                'reminder_label' => $reminderLabel
            ]);

            $this->mailer->Body = $body;
            $this->mailer->AltBody = strip_tags($body);

            $this->mailer->send();

            return [
                'success' => true,
                'message' => 'Session reminder sent successfully'
            ];
        } catch (Exception $e) {
            error_log("Failed to send session reminder: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to send email: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Send session cancellation notification
     *
     * @param string $email Recipient email
     * @param string $name Recipient name
     * @param array $sessionData Session details
     * @param string $reason Cancellation reason
     * @return array ['success' => bool, 'message' => string]
     */
    public function sendSessionCancellation(
        string $email,
        string $name,
        array $sessionData,
        string $reason
    ): array {
        if (!$this->enabled) {
            return [
                'success' => false,
                'message' => 'Email system is disabled'
            ];
        }

        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($email, $name);

            $this->mailer->isHTML(true);
            $this->mailer->Subject = "Session Cancelled: {$sessionData['title']}";

            $body = $this->loadTemplate('session_cancelled', [
                'name' => $name,
                'session' => $sessionData,
                'reason' => $reason
            ]);

            $this->mailer->Body = $body;
            $this->mailer->AltBody = strip_tags($body);

            $this->mailer->send();

            return [
                'success' => true,
                'message' => 'Cancellation notification sent successfully'
            ];
        } catch (Exception $e) {
            error_log("Failed to send cancellation notification: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to send email: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Send session update notification
     *
     * @param string $email Recipient email
     * @param string $name Recipient name
     * @param array $sessionData Updated session details
     * @param string $changes Description of changes
     * @return array ['success' => bool, 'message' => string]
     */
    public function sendSessionUpdate(
        string $email,
        string $name,
        array $sessionData,
        string $changes
    ): array {
        if (!$this->enabled) {
            return [
                'success' => false,
                'message' => 'Email system is disabled'
            ];
        }

        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($email, $name);

            $this->mailer->isHTML(true);
            $this->mailer->Subject = "Session Updated: {$sessionData['title']}";

            $body = $this->loadTemplate('session_updated', [
                'name' => $name,
                'session' => $sessionData,
                'changes' => $changes
            ]);

            $this->mailer->Body = $body;
            $this->mailer->AltBody = strip_tags($body);

            $this->mailer->send();

            return [
                'success' => true,
                'message' => 'Update notification sent successfully'
            ];
        } catch (Exception $e) {
            error_log("Failed to send update notification: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to send email: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Send generic email
     *
     * @param string $to Recipient email
     * @param string $subject Email subject
     * @param string $body HTML body
     * @param string $toName Recipient name (optional)
     * @return array ['success' => bool, 'message' => string]
     */
    public function send(string $to, string $subject, string $body, string $toName = ''): array
    {
        if (!$this->enabled) {
            return [
                'success' => false,
                'message' => 'Email system is disabled'
            ];
        }

        try {
            $this->mailer->clearAddresses();
            $this->mailer->addAddress($to, $toName);

            $this->mailer->isHTML(true);
            $this->mailer->Subject = $subject;
            $this->mailer->Body = $body;
            $this->mailer->AltBody = strip_tags($body);

            $this->mailer->send();

            return [
                'success' => true,
                'message' => 'Email sent successfully'
            ];
        } catch (Exception $e) {
            error_log("Failed to send email: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to send email: ' . $e->getMessage()
            ];
        }
    }
}
