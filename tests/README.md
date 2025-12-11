# Sci-Bono TMS Test Suite

This directory contains comprehensive automated tests for the Sci-Bono Training Management System.

## Test Structure

```
tests/
├── bootstrap.php              # PHPUnit bootstrap file
├── TestCase.php               # Base test class with helper methods
├── Unit/                      # Unit tests (isolated component tests)
│   ├── Repositories/          # Repository layer tests
│   └── Services/              # Service layer tests
├── Integration/               # Integration tests (multi-component workflows)
└── Security/                  # Security-focused tests
```

## Running Tests

### All Tests
```bash
composer test
# OR
./vendor/bin/phpunit
```

### Unit Tests Only
```bash
composer test:unit
```

### Integration Tests Only
```bash
composer test:integration
```

### Security Tests Only
```bash
composer test:security
```

### With Coverage Report
```bash
composer test:coverage
```

## Test Database

Tests use a separate test database: `sci_bono_tms_test`

- Automatically created during bootstrap
- Each test runs in a transaction and rolls back
- Database is never permanently modified by tests

## Writing Tests

### Basic Repository Test Example

```php
namespace Tests\Unit\Repositories;

use Tests\TestCase;
use App\Repositories\UserRepository;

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
        $userId = $this->repository->create([
            'email' => 'test@example.com',
            'password' => password_hash('password', PASSWORD_BCRYPT),
            'first_name' => 'Test',
            'last_name' => 'User'
        ]);

        $this->assertGreaterThan(0, $userId);
        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
    }
}
```

### Helper Methods Available in TestCase

**Database Helpers:**
- `createTestUser(array $overrides = [])` - Create a test user
- `createTestCourse(array $overrides = [])` - Create a test course
- `createTestModule(int $courseId, array $overrides = [])` - Create a test module
- `createTestLesson(int $moduleId, array $overrides = [])` - Create a test lesson
- `createTestEnrollment(int $userId, int $courseId, array $overrides = [])` - Create enrollment
- `createTestAssessment(int $courseId, array $overrides = [])` - Create assessment

**Assertion Helpers:**
- `assertDatabaseCount(string $table, int $expected)` - Assert row count
- `assertDatabaseHas(string $table, array $conditions)` - Assert row exists
- `assertDatabaseMissing(string $table, array $conditions)` - Assert row doesn't exist

**Auth Helpers:**
- `actingAs(array $user)` - Mock authentication as user
- `logout()` - Clear authentication

## Test Coverage Goals

- **Repository Layer**: 100% coverage (all CRUD operations)
- **Service Layer**: 90%+ coverage (all business logic)
- **Integration Tests**: All critical user workflows
- **Security Tests**: All OWASP Top 10 vulnerabilities

## Current Test Status

### Implemented Tests (9 files):
1. ✅ **UserRepositoryTest** - 15 tests
2. ✅ **CourseRepositoryTest** - 13 tests
3. ✅ **EnrollmentRepositoryTest** - 16 tests
4. ✅ **AssessmentRepositoryTest** - 11 tests
5. ✅ **AuthServiceTest** - 14 tests
6. ✅ **UserJourneyTest** - 6 integration tests
7. ✅ **AuthenticationTest** - 13 security tests

**Total: 88 tests implemented**

### Remaining Tests to Implement (28 files):

**Repository Tests (10 remaining):**
- QuestionRepositoryTest
- QuestionAnswerRepositoryTest
- QuestionBankRepositoryTest
- ModuleRepositoryTest
- LessonRepositoryTest
- ResourceRepositoryTest
- ContentBlockRepositoryTest
- ProgressRepositoryTest
- AssessmentSubmissionRepositoryTest
- QuestionOptionRepositoryTest

**Service Tests (10 remaining):**
- AssessmentServiceTest
- GradingServiceTest
- CourseServiceTest
- EnrollmentServiceTest
- FileServiceTest
- ProgressServiceTest
- QuestionServiceTest
- ResourceServiceTest
- SubmissionServiceTest
- GradebookServiceTest

**Integration Tests (5 remaining):**
- CourseCreationTest
- EnrollmentFlowTest
- AssessmentFlowTest
- GradingWorkflowTest
- ProgressTrackingTest

**Security Tests (6 remaining):**
- AuthorizationTest
- CsrfProtectionTest
- FileUploadSecurityTest
- SqlInjectionTest
- XssProtectionTest
- RateLimitingTest

**Target: 350+ tests total**

## Continuous Integration

Tests should be run automatically on:
- Every commit to main branch
- Every pull request
- Before deployment to staging/production

## Best Practices

1. **Descriptive Test Names**: Use `it_can_do_something` or `it_validates_something` format
2. **One Assertion per Test**: Test one thing at a time (where possible)
3. **Arrange-Act-Assert**: Structure tests clearly
4. **Test Both Success and Failure**: Test happy path AND edge cases
5. **Use Transactions**: All tests run in transactions (automatic rollback)
6. **Mock External Services**: Don't call external APIs in tests
7. **Fast Tests**: Keep tests fast (< 1 second each if possible)

## Troubleshooting

### Tests Fail with Database Connection Error
Ensure test database exists:
```sql
CREATE DATABASE IF NOT EXISTS sci_bono_tms_test;
```

### Tests Pass Locally But Fail in CI
Check environment variables in `.env.testing`

### Coverage Report Not Generated
Ensure Xdebug is installed:
```bash
php -m | grep xdebug
```

## Contributing

When adding new features:
1. Write tests FIRST (TDD approach preferred)
2. Ensure all existing tests still pass
3. Add both unit and integration tests
4. Update this README with test counts
