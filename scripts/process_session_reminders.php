#!/usr/bin/env php
<?php
/**
 * Session Reminder Processor
 *
 * Processes pending session reminders and sends email notifications
 * Runs via cron every 5 minutes
 *
 * Usage: php scripts/process_session_reminders.php
 * Cron: */5 * * * * php /var/www/html/Sci-Bono_TrainingSys/scripts/process_session_reminders.php >> /var/www/html/Sci-Bono_TrainingSys/storage/logs/reminder-processor.log 2>&1
 */

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Services\ReminderService;
use App\Services\CalendarService;
use App\Services\EmailService;
use App\Repositories\SessionReminderRepository;
use App\Repositories\EnrollmentRepository;
use App\Repositories\SessionRepository;

// Colors for terminal output
class Colors {
    public static $GREEN = "\033[0;32m";
    public static $RED = "\033[0;31m";
    public static $YELLOW = "\033[1;33m";
    public static $BLUE = "\033[0;34m";
    public static $NC = "\033[0m";
}

function log_info($message) {
    $timestamp = date('Y-m-d H:i:s');
    echo Colors::$BLUE . "[$timestamp] [INFO] " . Colors::$NC . $message . "\n";
}

function log_success($message) {
    $timestamp = date('Y-m-d H:i:s');
    echo Colors::$GREEN . "[$timestamp] ✓ " . Colors::$NC . $message . "\n";
}

function log_error($message) {
    $timestamp = date('Y-m-d H:i:s');
    echo Colors::$RED . "[$timestamp] ✗ " . Colors::$NC . $message . "\n";
}

function log_warning($message) {
    $timestamp = date('Y-m-d H:i:s');
    echo Colors::$YELLOW . "[$timestamp] ⚠ " . Colors::$NC . $message . "\n";
}

// File locking to prevent concurrent execution
$lockFile = __DIR__ . '/../storage/locks/reminder-processor.lock';
$lockDir = dirname($lockFile);

// Create locks directory if it doesn't exist
if (!is_dir($lockDir)) {
    mkdir($lockDir, 0755, true);
}

$fp = fopen($lockFile, 'w');
if (!flock($fp, LOCK_EX | LOCK_NB)) {
    log_warning("Another instance is already running. Exiting.");
    exit(0);
}

// Script start
log_info("========================================");
log_info("Session Reminder Processor - Starting");
log_info("========================================");

try {
    $db = new Database(require __DIR__ . '/../src/Config/database.php');

    // Initialize repositories
    $reminderRepository = new SessionReminderRepository($db);
    $enrollmentRepository = new EnrollmentRepository($db);
    $sessionRepository = new SessionRepository($db);

    // Initialize services
    $reminderService = new ReminderService($reminderRepository, $enrollmentRepository);
    $calendarService = new CalendarService($sessionRepository, $enrollmentRepository);
    $emailService = new EmailService();

    // Get current time
    $currentTime = date('Y-m-d H:i:s');
    log_info("Current time: $currentTime");

    // Get pending reminders
    $result = $reminderService->getPendingReminders($currentTime);

    if (!$result['success']) {
        log_error("Failed to retrieve pending reminders: " . $result['message']);
        flock($fp, LOCK_UN);
        fclose($fp);
        exit(1);
    }

    $pendingReminders = $result['data'];
    $totalReminders = count($pendingReminders);

    log_info("Found $totalReminders pending reminders to process");

    if ($totalReminders === 0) {
        log_success("No reminders to process");
        flock($fp, LOCK_UN);
        fclose($fp);
        exit(0);
    }

    // Process each reminder
    $successCount = 0;
    $failedCount = 0;

    foreach ($pendingReminders as $reminder) {
        $reminderId = $reminder['id'];
        $sessionId = $reminder['session_id'];
        $userId = $reminder['user_id'];
        $userEmail = $reminder['email'];
        $userName = $reminder['first_name'] . ' ' . $reminder['last_name'];
        $sessionTitle = $reminder['session_title'];
        $reminderType = $reminder['reminder_type'];

        log_info("Processing reminder #$reminderId for user $userName ($userEmail)");

        try {
            // Generate iCal file for the session
            $icalResult = $calendarService->generateICalFile($sessionId);

            if (!$icalResult['success']) {
                throw new \Exception("Failed to generate iCal file: " . $icalResult['message']);
            }

            $icalContent = $icalResult['data']['content'];

            // Prepare session data for email template
            $sessionData = [
                'title' => $reminder['session_title'],
                'date' => date('d/m/Y', strtotime($reminder['session_date'])),
                'start_time' => date('H:i', strtotime($reminder['start_time'])),
                'end_time' => date('H:i', strtotime($reminder['end_time'])),
                'type' => $reminder['session_type'],
                'course_title' => $reminder['course_title'],
                'location' => $reminder['location'] ?? 'N/A',
                'meeting_link' => $reminder['meeting_link'] ?? null,
                'meeting_id' => $reminder['meeting_id'] ?? null,
                'meeting_password' => $reminder['meeting_password'] ?? null
            ];

            // Determine reminder time label
            $reminderLabel = match($reminderType) {
                '24_hours' => '24 hours',
                '1_hour' => '1 hour',
                '15_minutes' => '15 minutes',
                default => 'soon'
            };

            // Send reminder email
            $emailResult = $emailService->sendSessionReminder(
                $userEmail,
                $userName,
                $sessionData,
                $reminderLabel,
                $icalContent
            );

            if ($emailResult['success']) {
                // Mark reminder as sent
                $reminderService->markReminderAsSent($reminderId);
                log_success("Reminder sent to $userName for '$sessionTitle'");
                $successCount++;
            } else {
                throw new \Exception("Email sending failed: " . $emailResult['message']);
            }

        } catch (\Exception $e) {
            log_error("Failed to process reminder #$reminderId: " . $e->getMessage());

            // Mark reminder as failed
            $reminderService->markReminderAsFailed($reminderId, $e->getMessage());
            $failedCount++;
        }
    }

    // Summary
    log_info("========================================");
    log_info("Processing Complete");
    log_success("Successfully sent: $successCount");
    if ($failedCount > 0) {
        log_error("Failed: $failedCount");
    }
    log_info("========================================");

    // Release lock
    flock($fp, LOCK_UN);
    fclose($fp);

    exit(0);

} catch (\Exception $e) {
    log_error("Fatal error: " . $e->getMessage());
    log_error("Stack trace: " . $e->getTraceAsString());

    // Release lock
    flock($fp, LOCK_UN);
    fclose($fp);

    exit(1);
}
