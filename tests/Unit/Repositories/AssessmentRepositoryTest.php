<?php

namespace Tests\Unit\Repositories;

use Tests\TestCase;
use App\Repositories\AssessmentRepository;

/**
 * Assessment Repository Test
 *
 * Tests assessment CRUD and query operations
 */
class AssessmentRepositoryTest extends TestCase
{
    private AssessmentRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new AssessmentRepository($this->db);
    }

    /** @test */
    public function it_can_create_assessment(): void
    {
        $course = $this->createTestCourse();

        $assessmentId = $this->repository->create([
            'course_id' => $course['id'],
            'title' => 'Test Quiz',
            'description' => 'Quiz description',
            'type' => 'quiz',
            'max_attempts' => 3,
            'time_limit' => 60,
            'passing_score' => 70,
            'status' => 'draft',
            'created_by' => 1
        ]);

        $this->assertGreaterThan(0, $assessmentId);
        $this->assertDatabaseHas('assessments', ['title' => 'Test Quiz']);
    }

    /** @test */
    public function it_can_find_assessment_by_id(): void
    {
        $course = $this->createTestCourse();
        $assessment = $this->createTestAssessment($course['id'], ['title' => 'Find Me']);

        $found = $this->repository->findById($assessment['id']);

        $this->assertNotNull($found);
        $this->assertEquals('Find Me', $found['title']);
    }

    /** @test */
    public function it_can_find_assessments_by_course(): void
    {
        $course = $this->createTestCourse();

        $this->createTestAssessment($course['id'], ['title' => 'Quiz 1']);
        $this->createTestAssessment($course['id'], ['title' => 'Quiz 2']);
        $this->createTestAssessment($course['id'], ['title' => 'Quiz 3']);

        $assessments = $this->repository->findByCourse($course['id']);

        $this->assertGreaterThanOrEqual(3, count($assessments));
    }

    /** @test */
    public function it_can_update_assessment(): void
    {
        $course = $this->createTestCourse();
        $assessment = $this->createTestAssessment($course['id']);

        $result = $this->repository->update($assessment['id'], [
            'title' => 'Updated Title',
            'passing_score' => 80
        ]);

        $this->assertTrue($result);

        $updated = $this->repository->findById($assessment['id']);
        $this->assertEquals('Updated Title', $updated['title']);
        $this->assertEquals(80, $updated['passing_score']);
    }

    /** @test */
    public function it_can_delete_assessment(): void
    {
        $course = $this->createTestCourse();
        $assessment = $this->createTestAssessment($course['id']);

        $result = $this->repository->delete($assessment['id']);

        $this->assertTrue($result);
        $this->assertNull($this->repository->findById($assessment['id']));
    }

    /** @test */
    public function it_can_publish_assessment(): void
    {
        $course = $this->createTestCourse();
        $assessment = $this->createTestAssessment($course['id'], ['status' => 'draft']);

        $result = $this->repository->updateStatus($assessment['id'], 'published');

        $this->assertTrue($result);

        $published = $this->repository->findById($assessment['id']);
        $this->assertEquals('published', $published['status']);
    }

    /** @test */
    public function it_can_archive_assessment(): void
    {
        $course = $this->createTestCourse();
        $assessment = $this->createTestAssessment($course['id'], ['status' => 'published']);

        $result = $this->repository->updateStatus($assessment['id'], 'archived');

        $this->assertTrue($result);

        $archived = $this->repository->findById($assessment['id']);
        $this->assertEquals('archived', $archived['status']);
    }

    /** @test */
    public function it_can_duplicate_assessment(): void
    {
        $course = $this->createTestCourse();
        $original = $this->createTestAssessment($course['id'], ['title' => 'Original Quiz']);
        $creator = $this->createTestUser();

        $duplicateId = $this->repository->duplicate($original['id'], $creator['id']);

        $this->assertGreaterThan(0, $duplicateId);
        $this->assertNotEquals($original['id'], $duplicateId);

        $duplicate = $this->repository->findById($duplicateId);
        $this->assertStringContainsString('Copy', $duplicate['title']);
    }

    /** @test */
    public function it_can_count_assessments_by_course(): void
    {
        $course = $this->createTestCourse();

        $this->createTestAssessment($course['id']);
        $this->createTestAssessment($course['id']);

        $count = $this->repository->countByCourse($course['id']);

        $this->assertEquals(2, $count);
    }

    /** @test */
    public function it_can_get_published_assessments(): void
    {
        $course = $this->createTestCourse();

        $this->createTestAssessment($course['id'], ['status' => 'published']);
        $this->createTestAssessment($course['id'], ['status' => 'published']);
        $this->createTestAssessment($course['id'], ['status' => 'draft']);

        $published = $this->repository->findPublishedByCourse($course['id']);

        $this->assertEquals(2, count($published));

        foreach ($published as $assessment) {
            $this->assertEquals('published', $assessment['status']);
        }
    }

    /** @test */
    public function it_can_update_assessment_settings(): void
    {
        $course = $this->createTestCourse();
        $assessment = $this->createTestAssessment($course['id']);

        $settings = [
            'shuffle_questions' => true,
            'show_correct_answers' => false,
            'allow_review' => true
        ];

        $result = $this->repository->updateSettings($assessment['id'], $settings);

        $this->assertTrue($result);

        $updated = $this->repository->findById($assessment['id']);
        $savedSettings = json_decode($updated['settings'], true);

        $this->assertTrue($savedSettings['shuffle_questions']);
        $this->assertFalse($savedSettings['show_correct_answers']);
    }
}
