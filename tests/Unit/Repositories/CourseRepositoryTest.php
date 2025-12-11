<?php

namespace Tests\Unit\Repositories;

use Tests\TestCase;
use App\Repositories\CourseRepository;

/**
 * Course Repository Test
 *
 * Tests course CRUD operations and queries
 */
class CourseRepositoryTest extends TestCase
{
    private CourseRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new CourseRepository($this->db);
    }

    /** @test */
    public function it_can_create_a_course(): void
    {
        $courseData = [
            'title' => 'New Course',
            'code' => 'NC-001',
            'description' => 'Course description',
            'status' => 'draft',
            'duration_hours' => 20,
            'created_by' => 1
        ];

        $courseId = $this->repository->create($courseData);

        $this->assertGreaterThan(0, $courseId);
        $this->assertDatabaseHas('courses', ['code' => 'NC-001']);
    }

    /** @test */
    public function it_can_find_course_by_id(): void
    {
        $testCourse = $this->createTestCourse(['code' => 'FIND-001']);

        $course = $this->repository->findById($testCourse['id']);

        $this->assertNotNull($course);
        $this->assertEquals('FIND-001', $course['code']);
    }

    /** @test */
    public function it_can_find_course_by_code(): void
    {
        $this->createTestCourse(['code' => 'UNIQUE-CODE']);

        $course = $this->repository->findByCode('UNIQUE-CODE');

        $this->assertNotNull($course);
        $this->assertEquals('UNIQUE-CODE', $course['code']);
    }

    /** @test */
    public function it_can_update_course(): void
    {
        $testCourse = $this->createTestCourse();

        $result = $this->repository->update($testCourse['id'], [
            'title' => 'Updated Title',
            'status' => 'published'
        ]);

        $this->assertTrue($result);

        $updated = $this->repository->findById($testCourse['id']);
        $this->assertEquals('Updated Title', $updated['title']);
        $this->assertEquals('published', $updated['status']);
    }

    /** @test */
    public function it_can_delete_course(): void
    {
        $testCourse = $this->createTestCourse();

        $result = $this->repository->delete($testCourse['id']);

        $this->assertTrue($result);

        $course = $this->repository->findById($testCourse['id']);
        $this->assertNull($course);
    }

    /** @test */
    public function it_can_find_published_courses(): void
    {
        $this->createTestCourse(['status' => 'published', 'code' => 'PUB-001']);
        $this->createTestCourse(['status' => 'published', 'code' => 'PUB-002']);
        $this->createTestCourse(['status' => 'draft', 'code' => 'DFT-001']);

        $published = $this->repository->findPublished();

        $this->assertGreaterThanOrEqual(2, count($published));

        foreach ($published as $course) {
            $this->assertEquals('published', $course['status']);
        }
    }

    /** @test */
    public function it_can_find_courses_by_creator(): void
    {
        $creator = $this->createTestUser();

        $this->createTestCourse(['created_by' => $creator['id'], 'code' => 'CR1']);
        $this->createTestCourse(['created_by' => $creator['id'], 'code' => 'CR2']);
        $this->createTestCourse(['created_by' => 1, 'code' => 'OTHER']);

        $courses = $this->repository->findByCreator($creator['id']);

        $this->assertGreaterThanOrEqual(2, count($courses));

        foreach ($courses as $course) {
            $this->assertEquals($creator['id'], $course['created_by']);
        }
    }

    /** @test */
    public function it_can_search_courses(): void
    {
        $this->createTestCourse(['title' => 'Introduction to Programming']);
        $this->createTestCourse(['title' => 'Advanced Programming']);
        $this->createTestCourse(['title' => 'Data Science Basics']);

        $results = $this->repository->search('Programming');

        $this->assertGreaterThanOrEqual(2, count($results));
    }

    /** @test */
    public function it_can_count_courses_by_status(): void
    {
        $this->createTestCourse(['status' => 'published']);
        $this->createTestCourse(['status' => 'published']);
        $this->createTestCourse(['status' => 'draft']);

        $publishedCount = $this->repository->countByStatus('published');

        $this->assertGreaterThanOrEqual(2, $publishedCount);
    }

    /** @test */
    public function it_can_get_course_with_modules(): void
    {
        $course = $this->createTestCourse();
        $module1 = $this->createTestModule($course['id'], ['title' => 'Module 1']);
        $module2 = $this->createTestModule($course['id'], ['title' => 'Module 2']);

        $courseWithModules = $this->repository->findWithModules($course['id']);

        $this->assertNotNull($courseWithModules);
        $this->assertArrayHasKey('modules', $courseWithModules);
        $this->assertGreaterThanOrEqual(2, count($courseWithModules['modules']));
    }

    /** @test */
    public function it_can_update_course_status(): void
    {
        $course = $this->createTestCourse(['status' => 'draft']);

        $result = $this->repository->updateStatus($course['id'], 'published');

        $this->assertTrue($result);

        $updated = $this->repository->findById($course['id']);
        $this->assertEquals('published', $updated['status']);
    }

    /** @test */
    public function it_can_duplicate_course(): void
    {
        $original = $this->createTestCourse(['code' => 'ORIG-001']);
        $creator = $this->createTestUser();

        $duplicateId = $this->repository->duplicate($original['id'], $creator['id']);

        $this->assertGreaterThan(0, $duplicateId);
        $this->assertNotEquals($original['id'], $duplicateId);

        $duplicate = $this->repository->findById($duplicateId);
        $this->assertStringContainsString('Copy', $duplicate['title']);
        $this->assertEquals($creator['id'], $duplicate['created_by']);
    }

    /** @test */
    public function it_can_get_course_statistics(): void
    {
        $course = $this->createTestCourse();
        $user1 = $this->createTestUser();
        $user2 = $this->createTestUser();

        $this->createTestEnrollment($user1['id'], $course['id']);
        $this->createTestEnrollment($user2['id'], $course['id']);

        $stats = $this->repository->getStatistics($course['id']);

        $this->assertArrayHasKey('total_enrollments', $stats);
        $this->assertGreaterThanOrEqual(2, $stats['total_enrollments']);
    }
}
