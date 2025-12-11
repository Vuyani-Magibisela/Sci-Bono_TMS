<?php

namespace Tests\Unit\Repositories;

use Tests\TestCase;
use App\Repositories\UserRepository;

/**
 * User Repository Test
 *
 * Tests CRUD operations and user management functionality
 */
class UserRepositoryTest extends TestCase
{
    private UserRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new UserRepository($this->db);
    }

    /** @test */
    public function it_can_create_a_user(): void
    {
        $userData = [
            'email' => 'newuser@example.com',
            'password' => password_hash('password123', PASSWORD_BCRYPT),
            'first_name' => 'John',
            'last_name' => 'Doe',
            'role' => 'learner'
        ];

        $userId = $this->repository->create($userData);

        $this->assertGreaterThan(0, $userId);
        $this->assertDatabaseHas('users', ['email' => 'newuser@example.com']);
    }

    /** @test */
    public function it_can_find_user_by_id(): void
    {
        $testUser = $this->createTestUser(['email' => 'findme@example.com']);

        $user = $this->repository->findById($testUser['id']);

        $this->assertNotNull($user);
        $this->assertEquals('findme@example.com', $user['email']);
        $this->assertEquals($testUser['id'], $user['id']);
    }

    /** @test */
    public function it_returns_null_for_nonexistent_user(): void
    {
        $user = $this->repository->findById(999999);

        $this->assertNull($user);
    }

    /** @test */
    public function it_can_find_user_by_email(): void
    {
        $this->createTestUser(['email' => 'unique@example.com']);

        $user = $this->repository->findByEmail('unique@example.com');

        $this->assertNotNull($user);
        $this->assertEquals('unique@example.com', $user['email']);
    }

    /** @test */
    public function it_can_update_user(): void
    {
        $testUser = $this->createTestUser();

        $result = $this->repository->update($testUser['id'], [
            'first_name' => 'Updated',
            'last_name' => 'Name'
        ]);

        $this->assertTrue($result);

        $updatedUser = $this->repository->findById($testUser['id']);
        $this->assertEquals('Updated', $updatedUser['first_name']);
        $this->assertEquals('Name', $updatedUser['last_name']);
    }

    /** @test */
    public function it_can_delete_user(): void
    {
        $testUser = $this->createTestUser();

        $result = $this->repository->delete($testUser['id']);

        $this->assertTrue($result);

        // Soft delete - should still exist but with deleted_at set
        $user = $this->repository->findById($testUser['id']);
        $this->assertNull($user); // findById should not return deleted users
    }

    /** @test */
    public function it_can_find_all_users(): void
    {
        $this->createTestUser(['email' => 'user1@example.com']);
        $this->createTestUser(['email' => 'user2@example.com']);
        $this->createTestUser(['email' => 'user3@example.com']);

        $users = $this->repository->findAll();

        $this->assertGreaterThanOrEqual(3, count($users));
    }

    /** @test */
    public function it_can_find_users_by_role(): void
    {
        $this->createTestUser(['role' => 'trainer', 'email' => 'trainer1@example.com']);
        $this->createTestUser(['role' => 'trainer', 'email' => 'trainer2@example.com']);
        $this->createTestUser(['role' => 'learner', 'email' => 'learner1@example.com']);

        $trainers = $this->repository->findByRole('trainer');

        $this->assertGreaterThanOrEqual(2, count($trainers));

        foreach ($trainers as $trainer) {
            $this->assertEquals('trainer', $trainer['role']);
        }
    }

    /** @test */
    public function it_can_verify_password(): void
    {
        $password = 'secretpassword123';
        $testUser = $this->createTestUser([
            'password' => password_hash($password, PASSWORD_BCRYPT)
        ]);

        $result = $this->repository->verifyPassword($testUser['id'], $password);

        $this->assertTrue($result);
    }

    /** @test */
    public function it_rejects_invalid_password(): void
    {
        $testUser = $this->createTestUser([
            'password' => password_hash('correctpassword', PASSWORD_BCRYPT)
        ]);

        $result = $this->repository->verifyPassword($testUser['id'], 'wrongpassword');

        $this->assertFalse($result);
    }

    /** @test */
    public function it_can_update_password(): void
    {
        $testUser = $this->createTestUser();
        $newPassword = 'newpassword123';

        $result = $this->repository->updatePassword($testUser['id'], password_hash($newPassword, PASSWORD_BCRYPT));

        $this->assertTrue($result);
        $this->assertTrue($this->repository->verifyPassword($testUser['id'], $newPassword));
    }

    /** @test */
    public function it_can_verify_email(): void
    {
        $testUser = $this->createTestUser(['email_verified' => 0]);

        $result = $this->repository->markEmailVerified($testUser['id']);

        $this->assertTrue($result);

        $user = $this->repository->findById($testUser['id']);
        $this->assertEquals(1, $user['email_verified']);
    }

    /** @test */
    public function it_can_count_users_by_role(): void
    {
        $this->createTestUser(['role' => 'admin']);
        $this->createTestUser(['role' => 'admin']);
        $this->createTestUser(['role' => 'trainer']);

        $count = $this->repository->countByRole('admin');

        $this->assertGreaterThanOrEqual(2, $count);
    }

    /** @test */
    public function it_can_search_users_by_name(): void
    {
        $this->createTestUser(['first_name' => 'Alice', 'last_name' => 'Johnson']);
        $this->createTestUser(['first_name' => 'Bob', 'last_name' => 'Alice']);

        $results = $this->repository->search('Alice');

        $this->assertGreaterThanOrEqual(2, count($results));
    }

    /** @test */
    public function it_can_check_if_email_exists(): void
    {
        $this->createTestUser(['email' => 'exists@example.com']);

        $exists = $this->repository->emailExists('exists@example.com');
        $notExists = $this->repository->emailExists('notexists@example.com');

        $this->assertTrue($exists);
        $this->assertFalse($notExists);
    }
}
