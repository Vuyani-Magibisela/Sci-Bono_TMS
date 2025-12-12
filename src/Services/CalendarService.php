<?php

namespace App\Services;

use App\Repositories\SessionRepository;
use App\Repositories\EnrollmentRepository;
use Eluceo\iCal\Domain\Entity\Calendar;
use Eluceo\iCal\Domain\Entity\Event;
use Eluceo\iCal\Domain\ValueObject\DateTime;
use Eluceo\iCal\Domain\ValueObject\TimeSpan;
use Eluceo\iCal\Domain\ValueObject\Uri;
use Eluceo\iCal\Presentation\Factory\CalendarFactory;

/**
 * Calendar Service
 *
 * Handles calendar integration and iCal file generation
 */
class CalendarService
{
    private SessionRepository $sessionRepository;
    private EnrollmentRepository $enrollmentRepository;

    public function __construct(
        SessionRepository $sessionRepository,
        EnrollmentRepository $enrollmentRepository
    ) {
        $this->sessionRepository = $sessionRepository;
        $this->enrollmentRepository = $enrollmentRepository;
    }

    /**
     * Generate iCal file for a single session
     */
    public function generateICalFile(int $sessionId): array
    {
        try {
            $session = $this->sessionRepository->findById($sessionId, true);

            if (!$session) {
                return ['success' => false, 'message' => 'Session not found.'];
            }

            // Create event
            $event = $this->createEventFromSession($session);

            // Create calendar
            $calendar = new Calendar([$event]);

            // Convert to string
            $componentFactory  = new CalendarFactory();
            $calendarComponent = $componentFactory->createCalendar($calendar);
            $icalContent = (string) $calendarComponent;

            return [
                'success' => true,
                'data' => [
                    'content' => $icalContent,
                    'filename' => $this->generateICalFilename($session)
                ]
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error generating iCal file: ' . $e->getMessage()];
        }
    }

    /**
     * Generate iCal file for multiple sessions
     */
    public function generateICalFileForSessions(array $sessionIds): array
    {
        try {
            $events = [];

            foreach ($sessionIds as $sessionId) {
                $session = $this->sessionRepository->findById($sessionId, true);

                if ($session) {
                    $events[] = $this->createEventFromSession($session);
                }
            }

            if (empty($events)) {
                return ['success' => false, 'message' => 'No valid sessions found.'];
            }

            // Create calendar with all events
            $calendar = new Calendar($events);

            // Convert to string
            $componentFactory  = new CalendarFactory();
            $calendarComponent = $componentFactory->createCalendar($calendar);
            $icalContent = (string) $calendarComponent;

            return [
                'success' => true,
                'data' => [
                    'content' => $icalContent,
                    'filename' => 'training_sessions_' . date('Ymd') . '.ics'
                ]
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error generating iCal file: ' . $e->getMessage()];
        }
    }

    /**
     * Create iCal event from session data
     */
    private function createEventFromSession(array $session): Event
    {
        // Parse session date and time
        $startDateTime = new \DateTimeImmutable(
            $session['session_date'] . ' ' . $session['start_time'],
            new \DateTimeZone('Africa/Johannesburg')
        );

        $endDateTime = new \DateTimeImmutable(
            $session['session_date'] . ' ' . $session['end_time'],
            new \DateTimeZone('Africa/Johannesburg')
        );

        // Create event
        $event = new Event();
        $event
            ->setSummary($session['title'])
            ->setDescription($this->formatEventDescription($session))
            ->setOccurrence(new TimeSpan(
                new DateTime($startDateTime, false),
                new DateTime($endDateTime, false)
            ));

        // Add location for face-to-face/hybrid sessions
        if (in_array($session['type'], ['face_to_face', 'hybrid']) && !empty($session['location'])) {
            $event->setLocation($session['location']);
        }

        // Add meeting link as URL for online/hybrid sessions
        if (in_array($session['type'], ['online', 'hybrid']) && !empty($session['meeting_link'])) {
            $event->setUrl(new Uri($session['meeting_link']));
        }

        return $event;
    }

    /**
     * Format event description
     */
    private function formatEventDescription(array $session): string
    {
        $description = '';

        // Course info
        if (!empty($session['course_title'])) {
            $description .= "Course: {$session['course_title']}\n";
        }

        // Session type
        $typeLabel = match($session['type']) {
            'online' => 'Online Session',
            'face_to_face' => 'Face-to-Face Session',
            'hybrid' => 'Hybrid Session',
            default => 'Training Session'
        };
        $description .= "Type: $typeLabel\n";

        // Trainer info
        if (!empty($session['trainer_first_name'])) {
            $description .= "Trainer: {$session['trainer_first_name']} {$session['trainer_last_name']}\n";
        }

        // Session description
        if (!empty($session['description'])) {
            $description .= "\nDescription:\n{$session['description']}\n";
        }

        // Location
        if (!empty($session['location'])) {
            $description .= "\nLocation: {$session['location']}\n";
        }

        // Meeting details for online sessions
        if (in_array($session['type'], ['online', 'hybrid'])) {
            if (!empty($session['meeting_link'])) {
                $description .= "\nMeeting Link: {$session['meeting_link']}\n";
            }
            if (!empty($session['meeting_id'])) {
                $description .= "Meeting ID: {$session['meeting_id']}\n";
            }
            if (!empty($session['meeting_password'])) {
                $description .= "Password: {$session['meeting_password']}\n";
            }
        }

        // Notes
        if (!empty($session['notes'])) {
            $description .= "\nNotes:\n{$session['notes']}\n";
        }

        return $description;
    }

    /**
     * Generate iCal filename
     */
    private function generateICalFilename(array $session): string
    {
        $title = preg_replace('/[^a-z0-9]+/i', '_', $session['title']);
        $date = date('Ymd', strtotime($session['session_date']));

        return strtolower($title) . '_' . $date . '.ics';
    }

    /**
     * Get calendar events for a user (based on enrollments)
     * Formatted for FullCalendar.js
     */
    public function getCalendarEventsForUser(int $userId, string $start, string $end): array
    {
        try {
            $sessions = $this->sessionRepository->findByUser($userId);

            // Filter by date range
            $sessions = array_filter($sessions, function($session) use ($start, $end) {
                return $session['session_date'] >= $start && $session['session_date'] <= $end;
            });

            $events = array_map(function($session) {
                return $this->formatSessionForFullCalendar($session);
            }, $sessions);

            return [
                'success' => true,
                'data' => array_values($events)
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error retrieving calendar events: ' . $e->getMessage()];
        }
    }

    /**
     * Get calendar events for a course
     * Formatted for FullCalendar.js
     */
    public function getCalendarEventsForCourse(int $courseId, string $start, string $end): array
    {
        try {
            $sessions = $this->sessionRepository->findByDateRange($start, $end, [
                'course_id' => $courseId
            ]);

            $events = array_map(function($session) {
                return $this->formatSessionForFullCalendar($session);
            }, $sessions);

            return [
                'success' => true,
                'data' => $events
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error retrieving calendar events: ' . $e->getMessage()];
        }
    }

    /**
     * Get calendar events for a trainer
     * Formatted for FullCalendar.js
     */
    public function getCalendarEventsForTrainer(int $trainerId, string $start, string $end): array
    {
        try {
            $sessions = $this->sessionRepository->findByDateRange($start, $end, [
                'trainer_id' => $trainerId
            ]);

            $events = array_map(function($session) {
                return $this->formatSessionForFullCalendar($session);
            }, $sessions);

            return [
                'success' => true,
                'data' => $events
            ];

        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error retrieving calendar events: ' . $e->getMessage()];
        }
    }

    /**
     * Format session for FullCalendar.js
     */
    private function formatSessionForFullCalendar(array $session): array
    {
        // Determine color based on session type
        $color = match($session['type']) {
            'online' => '#00b5e2',       // Electric Cyan
            'face_to_face' => '#1a2332', // Deep Blue
            'hybrid' => '#ff6b35',       // Vibrant Orange
            default => '#6c757d'
        };

        // Determine border color based on status
        $borderColor = match($session['status']) {
            'scheduled' => $color,
            'in_progress' => '#ffc107',  // Warning yellow
            'completed' => '#28a745',    // Success green
            'cancelled' => '#dc3545',    // Danger red
            default => $color
        };

        return [
            'id' => $session['id'],
            'title' => $session['title'],
            'start' => $session['session_date'] . 'T' . $session['start_time'],
            'end' => $session['session_date'] . 'T' . $session['end_time'],
            'backgroundColor' => $color,
            'borderColor' => $borderColor,
            'extendedProps' => [
                'type' => $session['type'],
                'status' => $session['status'],
                'course_title' => $session['course_title'] ?? null,
                'trainer_name' => isset($session['trainer_first_name']) ?
                    $session['trainer_first_name'] . ' ' . $session['trainer_last_name'] : null,
                'location' => $session['location'] ?? null,
                'meeting_link' => $session['meeting_link'] ?? null,
                'description' => $session['description'] ?? null
            ]
        ];
    }
}
