<?php

namespace Tests\Unit\Services;

use Tests\TestCase;
use App\Services\AuthService;
use App\Repositories\UserRepository;
use Mockery;

/**
 * Auth Service Test
 *
 * Tests authentication and user management business logic
 */
class AuthServiceTest extends TestCase
{
    private AuthService $service;
    private UserRepository $userRepo;

    protected function setUp(): void
    {
        parent::setUp();
        $this->userRepo = new UserRepository($this->db);
        $this->service = new AuthService($this->userRepo);
    }

    /** @test */
    public function it_can_register_new_user(): void
    {
        $userData = [
            'email' => 'newuser@example.com',
            'password' => 'SecurePass123!',
            'password_confirmation' => 'SecurePass123!',
            'first_name' => 'New',
            'last_name' => 'User',
            'role' => 'learner'
        ];

        $result = $this->service->register($userData);

        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('user_id', $result);
        $this->assertDatabaseHas('users', ['email' => 'newuser@example.com']);
    }

    /** @test */
    public function it_validates_email_uniqueness_on_registration(): void
    {
        $this->createTestUser(['email' => 'existing@example.com']);

        $userData = [
            'email' => 'existing@example.com',
            'password' => 'SecurePass123!',
            'password_confirmation' => 'SecurePass123!',
            'first_name' => 'Duplicate',
            'last_name' => 'User'
        ];

        $result = $this->service->register($userData);

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('already exists', $result['message']);
    }

    /** @test */
    public function it_validates_password_confirmation(): void
    {
        $userData = [
            'email' => 'test@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'DifferentPassword!',
            'first_name' => 'Test',
            'last_name' => 'User'
        ];

        $result = $this->service->register($userData);

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('match', strtolower($result['message']));
    }

    /** @test */
    public function it_hashes_password_on_registration(): void
    {
        $password = 'PlainTextPassword123!';

        $userData = [
            'email' => 'hashtest@example.com',
            'password' => $password,
            'password_confirmation' => $password,
            'first_name' => 'Hash',
            'last_name' => 'Test'
        ];

        $result = $this->service->register($userData);

        $this->assertTrue($result['success']);

        $user = $this->userRepo->findById($result['user_id']);
        $this->assertNotEquals($password, $user['password']);
        $this->assertTrue(password_verify($password, $user['password']));
    }

    /** @test */
    public function it_can_login_with_valid_credentials(): void
    {
        $password = 'ValidPassword123!';
        $user = $this->createTestUser([
            'email' => 'login@example.com',
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'status' => 'active',
            'email_verified' => 1
        ]);

        $result = $this->service->login('login@example.com', $password);

        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('user', $result);
        $this->assertEquals($user['id'], $result['user']['id']);
    }

    /** @test */
    public function it_rejects_login_with_invalid_password(): void
    {
        $user = $this->createTestUser([
            'email' => 'badpass@example.com',
            'password' => password_hash('CorrectPassword', PASSWORD_BCRYPT)
        ]);

        $result = $this->service->login('badpass@example.com', 'WrongPassword');

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('Invalid', $result['message']);
    }

    /** @test */
    public function it_rejects_login_for_nonexistent_user(): void
    {
        $result = $this->service->login('nonexistent@example.com', 'AnyPassword');

        $this->assertFalse($result['success']);
    }

    /** @test */
    public function it_rejects_login_for_inactive_user(): void
    {
        $password = 'Password123!';
        $this->createTestUser([
            'email' => 'inactive@example.com',
            'password' => password_hash($password, PASSWORD_BCRYPT),
            'status' => 'inactive'
        ]);

        $result = $this->service->login('inactive@example.com', $password);

        $this->assertFalse($result['success']);
        $this->assertStringContainsString('inactive', strtolower($result['message']));
    }

    /** @test */
    public function it_can_initiate_password_reset(): void
    {
        $user = $this->createTestUser(['email' => 'reset@example.com']);

        $result = $this->service->forgotPassword('reset@example.com');

        $this->assertTrue($result['success']);
        $this->assertArrayHasKey('token', $result);

        // Verify token was stored in database
        $this->assertDatabaseHas('password_resets', ['email' => 'reset@example.com']);
    }

    /** @test */
    public function it_can_reset_password_with_valid_token(): void
    {
        $user = $this->createTestUser(['email' => 'resetvalid@example.com']);

        // Initiate reset to get token
        $resetResult = $this->service->forgotPassword('resetvalid@example.com');
        $token = $resetResult['token'];

        $newPassword = 'NewSecurePassword123!';

        $result = $this->service->resetPassword($token, $newPassword, $newPassword);

        $this->assertTrue($result['success']);

        // Verify can login with new password
        $loginResult = $this->service->login('resetvalid@example.com', $newPassword);
        $this->assertTrue($loginResult['success']);
    }

    /** @test */
    public function it_rejects_password_reset_with_invalid_token(): void
    {
        $result = $this->service->resetPassword('invalid-token-12345', 'NewPass123!', 'NewPass123!');

        $this->assertFalse($result['success']);
    }

    /** @test */
    public function it_can_verify_email(): void
    {
        $user = $this->createTestUser([
            'email' => 'verify@example.com',
            'email_verified' => 0
        ]);

        $result = $this->service->verifyEmail($user['id']);

        $this->assertTrue($result['success']);

        $verified = $this->userRepo->findById($user['id']);
        $this->assertEquals(1, $verified['email_verified']);
    }

    /** @test */
    public function it_validates_email_format(): void
    {
        $userData = [
            'email' => 'invalid-email-format',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
            'first_name' => 'Test',
            'last_name' => 'User'
        ];

        $result = $this->service->register($userData);

        $this->assertFalse($result['success']);
    }
}
