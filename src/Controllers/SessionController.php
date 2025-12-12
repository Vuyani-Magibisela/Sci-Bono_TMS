<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Services\SessionService;
use App\Services\AttendanceService;
use App\Services\CalendarService;
use App\Services\ReminderService;
use App\Repositories\SessionRepository;
use App\Repositories\AttendanceRepository;
use App\Repositories\SessionReminderRepository;
use App\Repositories\CourseRepository;
use App\Repositories\EnrollmentRepository;
use App\Repositories\CourseTrainerRepository;

/**
 * Session Controller
 *
 * Handles training session management, calendar, and attendance
 */
class SessionController extends Controller
{
    private SessionService $sessionService;
    private AttendanceService $attendanceService;
    private CalendarService $calendarService;
    private ReminderService $reminderService;
    private SessionRepository $sessionRepository;
    private AttendanceRepository $attendanceRepository;
    private CourseRepository $courseRepository;
    private CourseTrainerRepository $courseTrainerRepository;

    public function __construct()
    {
        parent::__construct();

        $db = $this->app()->getDatabase();

        // Repositories
        $this->sessionRepository = new SessionRepository($db);
        $this->attendanceRepository = new AttendanceRepository($db);
        $reminderRepository = new SessionReminderRepository($db);
        $this->courseRepository = new CourseRepository($db);
        $enrollmentRepository = new EnrollmentRepository($db);
        $this->courseTrainerRepository = new CourseTrainerRepository($db);

        // Services
        $this->reminderService = new ReminderService($reminderRepository, $enrollmentRepository);
        $this->sessionService = new SessionService(
            $this->sessionRepository,
            $this->courseRepository,
            $enrollmentRepository,
            $this->courseTrainerRepository,
            $this->attendanceRepository,
            $this->reminderService,
            $db
        );
        $this->attendanceService = new AttendanceService(
            $this->attendanceRepository,
            $this->sessionRepository,
            $enrollmentRepository,
            $db
        );
        $this->calendarService = new CalendarService(
            $this->sessionRepository,
            $enrollmentRepository
        );
    }

    /**
     * List all sessions for current user
     */
    public function index(): void
    {
        $userId = $this->auth()->id();

        $result = $this->sessionService->getUserSessions($userId);

        $this->view('sessions/index', [
            'sessions' => $result['data'] ?? [],
            'page_title' => 'My Training Sessions'
        ]);
    }

    /**
     * Show calendar view
     */
    public function calendar(): void
    {
        $this->view('sessions/calendar', [
            'page_title' => 'Session Calendar'
        ]);
    }

    /**
     * Show single session details
     */
    public function show(int $id): void
    {
        $result = $this->sessionService->getSessionWithStats($id);

        if (!$result['success']) {
            $this->session()->error($result['message']);
            $this->redirect('/sessions');
            return;
        }

        $session = $result['data']['session'];
        $statistics = $result['data']['statistics'];

        // Check if user has access (enrolled or trainer)
        $userId = $this->auth()->id();
        $isTrainer = $this->courseTrainerRepository->isTrainerAssignedToCourse($userId, $session['course_id']);
        $isEnrolled = $this->attendanceRepository->exists($id, $userId);

        if (!$isTrainer && !$isEnrolled && !$this->auth()->hasRole(['super_admin', 'admin'])) {
            $this->session()->error('You do not have access to this session.');
            $this->redirect('/sessions');
            return;
        }

        $this->view('sessions/show', [
            'session' => $session,
            'statistics' => $statistics,
            'is_trainer' => $isTrainer,
            'page_title' => $session['title']
        ]);
    }

    /**
     * Show create session form
     */
    public function createForm(int $courseId): void
    {
        // Check if user is trainer for this course
        $userId = $this->auth()->id();
        if (!$this->courseTrainerRepository->isTrainerAssignedToCourse($userId, $courseId)) {
            $this->session()->error('You are not assigned as a trainer for this course.');
            $this->redirect('/courses/' . $courseId);
            return;
        }

        $course = $this->courseRepository->findById($courseId);

        if (!$course) {
            $this->session()->error('Course not found.');
            $this->redirect('/courses');
            return;
        }

        // Get all trainers for this course
        $trainers = $this->courseTrainerRepository->findByCourse($courseId);

        $this->view('sessions/create', [
            'course' => $course,
            'trainers' => $trainers,
            'page_title' => 'Create Session - ' . $course['title']
        ]);
    }

    /**
     * Store new session
     */
    public function store(): void
    {
        $data = [
            'course_id' => (int)$this->input('course_id'),
            'trainer_id' => (int)$this->input('trainer_id'),
            'title' => $this->input('title'),
            'description' => $this->input('description'),
            'type' => $this->input('type'),
            'location' => $this->input('location'),
            'meeting_link' => $this->input('meeting_link'),
            'meeting_id' => $this->input('meeting_id'),
            'meeting_password' => $this->input('meeting_password'),
            'session_date' => $this->input('session_date'),
            'start_time' => $this->input('start_time'),
            'end_time' => $this->input('end_time'),
            'capacity' => $this->input('capacity') ? (int)$this->input('capacity') : null,
            'recurring_pattern' => $this->input('recurring_pattern') ?? 'none',
            'recurring_until' => $this->input('recurring_until'),
            'notes' => $this->input('notes')
        ];

        $result = $this->sessionService->createSession($data, $this->auth()->id());

        if ($result['success']) {
            $this->session()->success($result['message']);
            $this->redirect('/sessions/' . $result['data']['session_id']);
        } else {
            $this->session()->error($result['message']);
            $this->back();
        }
    }

    /**
     * Show edit session form
     */
    public function editForm(int $id): void
    {
        $session = $this->sessionRepository->findById($id, true);

        if (!$session) {
            $this->session()->error('Session not found.');
            $this->redirect('/sessions');
            return;
        }

        // Check if user is trainer for this course
        $userId = $this->auth()->id();
        if (!$this->courseTrainerRepository->isTrainerAssignedToCourse($userId, $session['course_id']) &&
            !$this->auth()->hasRole(['super_admin', 'admin'])) {
            $this->session()->error('You do not have permission to edit this session.');
            $this->redirect('/sessions/' . $id);
            return;
        }

        // Get all trainers for this course
        $trainers = $this->courseTrainerRepository->findByCourse($session['course_id']);

        $this->view('sessions/edit', [
            'session' => $session,
            'trainers' => $trainers,
            'page_title' => 'Edit Session - ' . $session['title']
        ]);
    }

    /**
     * Update session
     */
    public function update(int $id): void
    {
        $data = [
            'trainer_id' => (int)$this->input('trainer_id'),
            'title' => $this->input('title'),
            'description' => $this->input('description'),
            'type' => $this->input('type'),
            'location' => $this->input('location'),
            'meeting_link' => $this->input('meeting_link'),
            'meeting_id' => $this->input('meeting_id'),
            'meeting_password' => $this->input('meeting_password'),
            'session_date' => $this->input('session_date'),
            'start_time' => $this->input('start_time'),
            'end_time' => $this->input('end_time'),
            'capacity' => $this->input('capacity') ? (int)$this->input('capacity') : null,
            'notes' => $this->input('notes')
        ];

        $result = $this->sessionService->updateSession($id, $data);

        if ($result['success']) {
            $this->session()->success($result['message']);
            $this->redirect('/sessions/' . $id);
        } else {
            $this->session()->error($result['message']);
            $this->back();
        }
    }

    /**
     * Cancel session
     */
    public function cancel(int $id): void
    {
        $reason = $this->input('reason');

        $result = $this->sessionService->cancelSession($id, $reason);

        if ($result['success']) {
            $this->session()->success($result['message']);
        } else {
            $this->session()->error($result['message']);
        }

        $this->redirect('/sessions/' . $id);
    }

    /**
     * Delete session
     */
    public function delete(int $id): void
    {
        $result = $this->sessionService->deleteSession($id);

        if ($result['success']) {
            $this->session()->success($result['message']);
            $this->redirect('/sessions');
        } else {
            $this->session()->error($result['message']);
            $this->redirect('/sessions/' . $id);
        }
    }

    /**
     * Show attendance marking interface
     */
    public function attendance(int $id): void
    {
        $session = $this->sessionRepository->findById($id, true);

        if (!$session) {
            $this->session()->error('Session not found.');
            $this->redirect('/sessions');
            return;
        }

        // Check if user is trainer for this course
        $userId = $this->auth()->id();
        if (!$this->courseTrainerRepository->isTrainerAssignedToCourse($userId, $session['course_id']) &&
            !$this->auth()->hasRole(['super_admin', 'admin'])) {
            $this->session()->error('You do not have permission to mark attendance.');
            $this->redirect('/sessions/' . $id);
            return;
        }

        $result = $this->attendanceService->getAttendanceReport($id);

        $this->view('sessions/attendance', [
            'session' => $session,
            'attendance_records' => $result['data']['attendance_records'] ?? [],
            'statistics' => $result['data']['statistics'] ?? [],
            'page_title' => 'Attendance - ' . $session['title']
        ]);
    }

    /**
     * Save attendance (bulk update)
     */
    public function saveAttendance(int $id): void
    {
        $attendanceData = $this->input('attendance') ?? [];

        $result = $this->attendanceService->bulkMarkAttendance($id, $attendanceData, $this->auth()->id());

        if ($result['success']) {
            $this->session()->success($result['message']);
        } else {
            $this->session()->error($result['message']);
        }

        $this->redirect('/sessions/' . $id . '/attendance');
    }

    /**
     * Mark all present
     */
    public function markAllPresent(int $id): void
    {
        $result = $this->attendanceService->markAllPresent($id, $this->auth()->id());

        if ($result['success']) {
            $this->session()->success($result['message']);
        } else {
            $this->session()->error($result['message']);
        }

        $this->redirect('/sessions/' . $id . '/attendance');
    }

    /**
     * View session roster (enrolled users)
     */
    public function viewRoster(int $id): void
    {
        $session = $this->sessionRepository->findById($id, true);

        if (!$session) {
            $this->session()->error('Session not found.');
            $this->redirect('/sessions');
            return;
        }

        $result = $this->attendanceService->getAttendanceReport($id);

        $this->view('sessions/roster', [
            'session' => $session,
            'attendance_records' => $result['data']['attendance_records'] ?? [],
            'page_title' => 'Roster - ' . $session['title']
        ]);
    }

    /**
     * Download iCal file for session
     */
    public function downloadIcal(int $id): void
    {
        $result = $this->calendarService->generateICalFile($id);

        if (!$result['success']) {
            $this->session()->error($result['message']);
            $this->redirect('/sessions/' . $id);
            return;
        }

        // Set headers for iCal download
        header('Content-Type: text/calendar; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $result['data']['filename'] . '"');
        echo $result['data']['content'];
        exit;
    }

    /**
     * API: Get calendar events (for AJAX)
     */
    public function apiCalendarEvents(): void
    {
        $start = $this->input('start');
        $end = $this->input('end');
        $userId = $this->auth()->id();

        $result = $this->calendarService->getCalendarEventsForUser($userId, $start, $end);

        header('Content-Type: application/json');
        echo json_encode($result['data'] ?? []);
        exit;
    }

    /**
     * API: Get session details (for AJAX)
     */
    public function apiShow(int $id): void
    {
        $result = $this->sessionService->getSessionWithStats($id);

        header('Content-Type: application/json');
        echo json_encode($result);
        exit;
    }
}
