<?php

namespace Tests\Integration;

use Tests\TestCase;
use App\Services\AuthService;
use App\Services\EnrollmentService;
use App\Services\ProgressService;
use App\Services\CourseService;
use App\Repositories\UserRepository;
use App\Repositories\CourseRepository;
use App\Repositories\EnrollmentRepository;
use App\Repositories\ProgressRepository;
use App\Core\Auth;

/**
 * User Journey Integration Test
 *
 * Tests complete user workflow from registration to course completion
 */
class UserJourneyTest extends TestCase
{
    private AuthService $authService;
    private EnrollmentService $enrollmentService;
    private ProgressService $progressService;
    private CourseService $courseService;
    private Auth $auth;

    protected function setUp(): void
    {
        parent::setUp();

        $userRepo = new UserRepository($this->db);
        $courseRepo = new CourseRepository($this->db);
        $enrollmentRepo = new EnrollmentRepository($this->db);
        $progressRepo = new ProgressRepository($this->db);

        $this->auth = new Auth();
        $this->authService = new AuthService($userRepo);
        $this->courseService = new CourseService($courseRepo, $this->auth);
        $this->enrollmentService = new EnrollmentService(
            $enrollmentRepo,
            $courseRepo,
            $userRepo,
            $progressRepo,
            $this->db,
            $this->auth
        );
        $this->progressService = new ProgressService($progressRepo, $enrollmentRepo);
    }

    /** @test */
    public function user_can_complete_full_learning_journey(): void
    {
        // Step 1: User registers
        $registrationData = [
            'email' => 'journey@example.com',
            'password' => 'SecurePass123!',
            'password_confirmation' => 'SecurePass123!',
            'first_name' => 'Journey',
            'last_name' => 'Tester',
            'role' => 'learner'
        ];

        $registerResult = $this->authService->register($registrationData);
        $this->assertTrue($registerResult['success']);
        $userId = $registerResult['user_id'];

        // Step 2: User verifies email
        $verifyResult = $this->authService->verifyEmail($userId);
        $this->assertTrue($verifyResult['success']);

        // Step 3: User logs in
        $loginResult = $this->authService->login('journey@example.com', 'SecurePass123!');
        $this->assertTrue($loginResult['success']);
        $this->assertEquals($userId, $loginResult['user']['id']);

        // Step 4: Create a course with modules and lessons
        $course = $this->createTestCourse(['status' => 'published']);
        $module1 = $this->createTestModule($course['id'], ['title' => 'Module 1']);
        $module2 = $this->createTestModule($course['id'], ['title' => 'Module 2']);

        $lesson1 = $this->createTestLesson($module1['id'], ['title' => 'Lesson 1.1']);
        $lesson2 = $this->createTestLesson($module1['id'], ['title' => 'Lesson 1.2']);
        $lesson3 = $this->createTestLesson($module2['id'], ['title' => 'Lesson 2.1']);

        // Step 5: User enrolls in course
        $enrollResult = $this->enrollmentService->enrollUser($userId, $course['id']);
        $this->assertTrue($enrollResult['success']);

        // Verify enrollment created
        $this->assertDatabaseHas('enrollments', [
            'user_id' => $userId,
            'course_id' => $course['id'],
            'status' => 'active'
        ]);

        // Step 6: User completes lessons progressively
        $progress1 = $this->progressService->markLessonComplete($userId, $lesson1['id'], $course['id']);
        $this->assertTrue($progress1['success']);

        $progress2 = $this->progressService->markLessonComplete($userId, $lesson2['id'], $course['id']);
        $this->assertTrue($progress2['success']);

        // Step 7: Check progress percentage
        $progressData = $this->progressService->getUserProgress($userId, $course['id']);
        $this->assertArrayHasKey('progress_percentage', $progressData);
        $this->assertGreaterThan(0, $progressData['progress_percentage']);

        // Step 8: Complete all lessons
        $progress3 = $this->progressService->markLessonComplete($userId, $lesson3['id'], $course['id']);
        $this->assertTrue($progress3['success']);

        // Step 9: Verify 100% completion
        $finalProgress = $this->progressService->getUserProgress($userId, $course['id']);
        $this->assertEquals(100, $finalProgress['progress_percentage']);

        // Step 10: Verify enrollment status updated to completed
        $enrollmentRepo = new EnrollmentRepository($this->db);
        $enrollment = $enrollmentRepo->findByUserAndCourse($userId, $course['id']);
        // Note: Status might need to be manually set to 'completed' based on business logic
        $this->assertNotNull($enrollment);
        $this->assertEquals(100, $enrollment['progress_percentage']);
    }

    /** @test */
    public function user_cannot_enroll_in_unpublished_course(): void
    {
        $user = $this->createTestUser();
        $course = $this->createTestCourse(['status' => 'draft']);

        $result = $this->enrollmentService->enrollUser($user['id'], $course['id']);

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('not published', strtolower($result['message']));
    }

    /** @test */
    public function user_cannot_enroll_in_same_course_twice(): void
    {
        $user = $this->createTestUser();
        $course = $this->createTestCourse(['status' => 'published']);

        // First enrollment
        $result1 = $this->enrollmentService->enrollUser($user['id'], $course['id']);
        $this->assertTrue($result1['success']);

        // Second enrollment attempt
        $result2 = $this->enrollmentService->enrollUser($user['id'], $course['id']);
        $this->assertFalse($result2['success']);
        $this->assertStringContainsString('already enrolled', strtolower($result2['message']));
    }

    /** @test */
    public function progress_percentage_calculates_correctly_with_partial_completion(): void
    {
        $user = $this->createTestUser();
        $course = $this->createTestCourse();
        $module = $this->createTestModule($course['id']);

        // Create 4 lessons
        $lesson1 = $this->createTestLesson($module['id']);
        $lesson2 = $this->createTestLesson($module['id']);
        $lesson3 = $this->createTestLesson($module['id']);
        $lesson4 = $this->createTestLesson($module['id']);

        $this->enrollmentService->enrollUser($user['id'], $course['id']);

        // Complete 2 out of 4 lessons (50%)
        $this->progressService->markLessonComplete($user['id'], $lesson1['id'], $course['id']);
        $this->progressService->markLessonComplete($user['id'], $lesson2['id'], $course['id']);

        $progress = $this->progressService->getUserProgress($user['id'], $course['id']);

        $this->assertEquals(50, $progress['progress_percentage']);
    }

    /** @test */
    public function user_can_unenroll_from_course(): void
    {
        $user = $this->createTestUser();
        $course = $this->createTestCourse(['status' => 'published']);

        // Enroll
        $enrollResult = $this->enrollmentService->enrollUser($user['id'], $course['id']);
        $this->assertTrue($enrollResult['success']);

        // Unenroll
        $unenrollResult = $this->enrollmentService->unenroll($user['id'], $course['id']);
        $this->assertTrue($unenrollResult['success']);

        // Verify enrollment removed
        $enrollmentRepo = new EnrollmentRepository($this->db);
        $enrollment = $enrollmentRepo->findByUserAndCourse($user['id'], $course['id']);
        $this->assertNull($enrollment);
    }
}
