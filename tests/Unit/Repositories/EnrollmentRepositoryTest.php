<?php

namespace Tests\Unit\Repositories;

use Tests\TestCase;
use App\Repositories\EnrollmentRepository;

/**
 * Enrollment Repository Test
 *
 * Tests enrollment management operations
 */
class EnrollmentRepositoryTest extends TestCase
{
    private EnrollmentRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new EnrollmentRepository($this->db);
    }

    /** @test */
    public function it_can_create_enrollment(): void
    {
        $user = $this->createTestUser();
        $course = $this->createTestCourse();

        $enrollmentId = $this->repository->create([
            'user_id' => $user['id'],
            'course_id' => $course['id'],
            'status' => 'active'
        ]);

        $this->assertGreaterThan(0, $enrollmentId);
        $this->assertDatabaseHas('enrollments', [
            'user_id' => $user['id'],
            'course_id' => $course['id']
        ]);
    }

    /** @test */
    public function it_can_find_enrollment_by_id(): void
    {
        $user = $this->createTestUser();
        $course = $this->createTestCourse();
        $enrollment = $this->createTestEnrollment($user['id'], $course['id']);

        $found = $this->repository->findById($enrollment['id']);

        $this->assertNotNull($found);
        $this->assertEquals($enrollment['id'], $found['id']);
        $this->assertEquals($user['id'], $found['user_id']);
    }

    /** @test */
    public function it_can_find_enrollment_by_user_and_course(): void
    {
        $user = $this->createTestUser();
        $course = $this->createTestCourse();
        $this->createTestEnrollment($user['id'], $course['id']);

        $enrollment = $this->repository->findByUserAndCourse($user['id'], $course['id']);

        $this->assertNotNull($enrollment);
        $this->assertEquals($user['id'], $enrollment['user_id']);
        $this->assertEquals($course['id'], $enrollment['course_id']);
    }

    /** @test */
    public function it_returns_null_when_enrollment_not_found(): void
    {
        $user = $this->createTestUser();
        $course = $this->createTestCourse();

        $enrollment = $this->repository->findByUserAndCourse($user['id'], $course['id']);

        $this->assertNull($enrollment);
    }

    /** @test */
    public function it_can_find_enrollments_by_user(): void
    {
        $user = $this->createTestUser();
        $course1 = $this->createTestCourse(['code' => 'C1']);
        $course2 = $this->createTestCourse(['code' => 'C2']);

        $this->createTestEnrollment($user['id'], $course1['id']);
        $this->createTestEnrollment($user['id'], $course2['id']);

        $enrollments = $this->repository->findByUser($user['id']);

        $this->assertGreaterThanOrEqual(2, count($enrollments));
    }

    /** @test */
    public function it_can_find_enrollments_by_course(): void
    {
        $course = $this->createTestCourse();
        $user1 = $this->createTestUser();
        $user2 = $this->createTestUser();
        $user3 = $this->createTestUser();

        $this->createTestEnrollment($user1['id'], $course['id']);
        $this->createTestEnrollment($user2['id'], $course['id']);
        $this->createTestEnrollment($user3['id'], $course['id']);

        $enrollments = $this->repository->findByCourse($course['id']);

        $this->assertGreaterThanOrEqual(3, count($enrollments));
    }

    /** @test */
    public function it_can_update_enrollment_status(): void
    {
        $user = $this->createTestUser();
        $course = $this->createTestCourse();
        $enrollment = $this->createTestEnrollment($user['id'], $course['id'], ['status' => 'active']);

        $result = $this->repository->updateStatus($enrollment['id'], 'completed');

        $this->assertTrue($result);

        $updated = $this->repository->findById($enrollment['id']);
        $this->assertEquals('completed', $updated['status']);
    }

    /** @test */
    public function it_can_update_progress_percentage(): void
    {
        $user = $this->createTestUser();
        $course = $this->createTestCourse();
        $enrollment = $this->createTestEnrollment($user['id'], $course['id']);

        $result = $this->repository->updateProgress($enrollment['id'], 75.5);

        $this->assertTrue($result);

        $updated = $this->repository->findById($enrollment['id']);
        $this->assertEquals(75.5, $updated['progress_percentage']);
    }

    /** @test */
    public function it_can_delete_enrollment(): void
    {
        $user = $this->createTestUser();
        $course = $this->createTestCourse();
        $enrollment = $this->createTestEnrollment($user['id'], $course['id']);

        $result = $this->repository->delete($enrollment['id']);

        $this->assertTrue($result);

        $deleted = $this->repository->findById($enrollment['id']);
        $this->assertNull($deleted);
    }

    /** @test */
    public function it_can_check_if_user_is_enrolled(): void
    {
        $user = $this->createTestUser();
        $course = $this->createTestCourse();
        $this->createTestEnrollment($user['id'], $course['id']);

        $isEnrolled = $this->repository->isUserEnrolled($user['id'], $course['id']);

        $this->assertTrue($isEnrolled);
    }

    /** @test */
    public function it_returns_false_if_user_not_enrolled(): void
    {
        $user = $this->createTestUser();
        $course = $this->createTestCourse();

        $isEnrolled = $this->repository->isUserEnrolled($user['id'], $course['id']);

        $this->assertFalse($isEnrolled);
    }

    /** @test */
    public function it_can_count_enrollments_by_course(): void
    {
        $course = $this->createTestCourse();
        $user1 = $this->createTestUser();
        $user2 = $this->createTestUser();

        $this->createTestEnrollment($user1['id'], $course['id']);
        $this->createTestEnrollment($user2['id'], $course['id']);

        $count = $this->repository->countByCourse($course['id']);

        $this->assertEquals(2, $count);
    }

    /** @test */
    public function it_can_count_enrollments_by_user(): void
    {
        $user = $this->createTestUser();
        $course1 = $this->createTestCourse(['code' => 'C1']);
        $course2 = $this->createTestCourse(['code' => 'C2']);
        $course3 = $this->createTestCourse(['code' => 'C3']);

        $this->createTestEnrollment($user['id'], $course1['id']);
        $this->createTestEnrollment($user['id'], $course2['id']);
        $this->createTestEnrollment($user['id'], $course3['id']);

        $count = $this->repository->countByUser($user['id']);

        $this->assertEquals(3, $count);
    }

    /** @test */
    public function it_can_get_active_enrollments(): void
    {
        $user = $this->createTestUser();
        $course1 = $this->createTestCourse(['code' => 'AC1']);
        $course2 = $this->createTestCourse(['code' => 'AC2']);
        $course3 = $this->createTestCourse(['code' => 'AC3']);

        $this->createTestEnrollment($user['id'], $course1['id'], ['status' => 'active']);
        $this->createTestEnrollment($user['id'], $course2['id'], ['status' => 'active']);
        $this->createTestEnrollment($user['id'], $course3['id'], ['status' => 'completed']);

        $active = $this->repository->findActiveByUser($user['id']);

        $this->assertEquals(2, count($active));

        foreach ($active as $enrollment) {
            $this->assertEquals('active', $enrollment['status']);
        }
    }

    /** @test */
    public function it_can_bulk_enroll_users(): void
    {
        $course = $this->createTestCourse();
        $user1 = $this->createTestUser();
        $user2 = $this->createTestUser();
        $user3 = $this->createTestUser();

        $userIds = [$user1['id'], $user2['id'], $user3['id']];

        $enrolled = $this->repository->bulkEnroll($userIds, $course['id']);

        $this->assertEquals(3, $enrolled);
        $this->assertEquals(3, $this->repository->countByCourse($course['id']));
    }

    /** @test */
    public function it_can_get_enrollment_with_progress_details(): void
    {
        $user = $this->createTestUser();
        $course = $this->createTestCourse();
        $enrollment = $this->createTestEnrollment($user['id'], $course['id']);

        $details = $this->repository->findWithProgressDetails($enrollment['id']);

        $this->assertNotNull($details);
        $this->assertArrayHasKey('user_id', $details);
        $this->assertArrayHasKey('course_id', $details);
    }
}
