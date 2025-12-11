# API Documentation - Sci-Bono Training Management System

## Table of Contents

1. [Overview](#overview)
2. [Authentication](#authentication)
3. [Rate Limiting](#rate-limiting)
4. [Response Format](#response-format)
5. [Error Codes](#error-codes)
6. [Endpoints](#endpoints)
   - [Authentication](#authentication-endpoints)
   - [Users](#user-endpoints)
   - [Courses](#course-endpoints)
   - [Enrollments](#enrollment-endpoints)
   - [Progress](#progress-endpoints)
   - [Assessments](#assessment-endpoints)
   - [Questions](#question-endpoints)
   - [Grading](#grading-endpoints)
7. [Webhooks](#webhooks)
8. [Code Examples](#code-examples)

---

## Overview

The Sci-Bono TMS API provides programmatic access to the training management system.

**Base URL:** `https://training.sci-bono.co.za/api`

**API Version:** v1 (current)

**Protocol:** HTTPS only

**Data Format:** JSON

---

## Authentication

### Session-Based Authentication

The API uses session-based authentication for web clients.

**Login Flow:**

```http
POST /auth/login
Content-Type: application/json

{
  "email": "user@example.com",
  "password": "password123"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {
      "id": 123,
      "email": "user@example.com",
      "first_name": "John",
      "last_name": "Doe",
      "role": "learner"
    },
    "session_id": "abc123..."
  }
}
```

### Checking Authentication Status

```http
GET /auth/check
```

**Response:**
```json
{
  "authenticated": true,
  "user": {
    "id": 123,
    "role": "learner"
  }
}
```

---

## Rate Limiting

Rate limits prevent abuse and ensure fair usage.

### Limits by Type

| Endpoint Type | Limit | Window |
|---------------|-------|---------|
| Authentication | 5 requests | 5 minutes |
| Password Reset | 3 requests | 10 minutes |
| API (general) | 60 requests | 1 minute |
| Submissions | 30 requests | 1 minute |
| File Uploads | 10 requests | 1 minute |

### Rate Limit Headers

Every response includes:

```http
X-RateLimit-Limit: 60
X-RateLimit-Remaining: 45
X-RateLimit-Reset: 1640995200
```

### Exceeding Limits

**Response (429 Too Many Requests):**
```json
{
  "success": false,
  "error": {
    "code": "RATE_LIMIT_EXCEEDED",
    "message": "Too many requests. Please try again in 60 seconds.",
    "retry_after": 60
  }
}
```

---

## Response Format

### Success Response

```json
{
  "success": true,
  "message": "Operation successful",
  "data": {
    // Response data
  },
  "meta": {
    "total": 100,
    "page": 1,
    "per_page": 20,
    "total_pages": 5
  }
}
```

### Error Response

```json
{
  "success": false,
  "error": {
    "code": "VALIDATION_ERROR",
    "message": "The given data was invalid",
    "details": {
      "email": ["The email field is required"],
      "password": ["The password must be at least 8 characters"]
    }
  }
}
```

---

## Error Codes

| Code | HTTP Status | Description |
|------|-------------|-------------|
| `VALIDATION_ERROR` | 400 | Invalid input data |
| `UNAUTHORIZED` | 401 | Not authenticated |
| `FORBIDDEN` | 403 | Insufficient permissions |
| `NOT_FOUND` | 404 | Resource not found |
| `RATE_LIMIT_EXCEEDED` | 429 | Too many requests |
| `SERVER_ERROR` | 500 | Internal server error |

---

## Endpoints

### Authentication Endpoints

#### POST /auth/login

Authenticate user and create session.

**Request:**
```json
{
  "email": "user@example.com",
  "password": "password123"
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "user": { /* user object */ },
    "session_id": "abc123..."
  }
}
```

#### POST /auth/register

Register new user account.

**Request:**
```json
{
  "email": "newuser@example.com",
  "password": "SecurePass123!",
  "password_confirmation": "SecurePass123!",
  "first_name": "Jane",
  "last_name": "Smith",
  "role": "learner"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Registration successful. Please verify your email.",
  "data": {
    "user_id": 456
  }
}
```

#### POST /auth/logout

End current session.

**Response:**
```json
{
  "success": true,
  "message": "Logged out successfully"
}
```

#### POST /auth/forgot-password

Request password reset.

**Request:**
```json
{
  "email": "user@example.com"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Password reset link sent to your email"
}
```

---

### User Endpoints

#### GET /api/users/{id}

Get user details.

**Permissions:** Admin, or own user

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 123,
    "email": "user@example.com",
    "first_name": "John",
    "last_name": "Doe",
    "role": "learner",
    "status": "active",
    "created_at": "2024-01-15 10:30:00"
  }
}
```

#### GET /api/users

List users (with pagination).

**Permissions:** Admin only

**Query Parameters:**
- `page` (int) - Page number (default: 1)
- `per_page` (int) - Results per page (default: 20, max: 100)
- `role` (string) - Filter by role
- `status` (string) - Filter by status
- `search` (string) - Search by name or email

**Example:**
```http
GET /api/users?page=1&per_page=20&role=learner&search=john
```

**Response:**
```json
{
  "success": true,
  "data": [
    { /* user 1 */ },
    { /* user 2 */ }
  ],
  "meta": {
    "total": 150,
    "page": 1,
    "per_page": 20,
    "total_pages": 8
  }
}
```

---

### Course Endpoints

#### GET /api/courses

List available courses.

**Query Parameters:**
- `status` - Filter by status (published, draft, archived)
- `category` - Filter by category
- `search` - Search in title/description

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "title": "Computer Literacy Fundamentals",
      "code": "CL-101",
      "description": "Essential digital skills...",
      "duration_hours": 20,
      "difficulty_level": "beginner",
      "status": "published",
      "thumbnail_url": "/uploads/courses/thumbnail.jpg",
      "enrolled_count": 45
    }
  ]
}
```

#### GET /api/courses/{id}

Get course details with modules and lessons.

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 1,
    "title": "Computer Literacy Fundamentals",
    "modules": [
      {
        "id": 1,
        "title": "Understanding Hardware",
        "order_index": 0,
        "lessons": [
          {
            "id": 1,
            "title": "Introduction to Computers",
            "lesson_type": "text",
            "duration_minutes": 15,
            "order_index": 0
          }
        ]
      }
    ],
    "assessments": [
      {
        "id": 1,
        "title": "Final Assessment",
        "type": "quiz",
        "question_count": 10
      }
    ]
  }
}
```

---

### Enrollment Endpoints

#### POST /api/enrollments/enroll

Enroll user in course.

**Permissions:** Admin, Trainer, or self-enrollment (if course allows)

**Request:**
```json
{
  "course_id": 1,
  "user_id": 123
}
```

**Response:**
```json
{
  "success": true,
  "message": "Enrollment successful",
  "data": {
    "enrollment_id": 789,
    "enrolled_at": "2024-01-20 14:30:00"
  }
}
```

#### GET /api/enrollments/my

Get current user's enrollments.

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 789,
      "course": {
        "id": 1,
        "title": "Computer Literacy Fundamentals"
      },
      "status": "active",
      "progress_percentage": 45.5,
      "enrolled_at": "2024-01-20 14:30:00",
      "last_accessed": "2024-01-25 16:15:00"
    }
  ]
}
```

#### GET /api/enrollments/{id}/progress

Get detailed progress for enrollment.

**Response:**
```json
{
  "success": true,
  "data": {
    "enrollment_id": 789,
    "progress_percentage": 45.5,
    "total_time_hours": 8.5,
    "last_activity": "2024-01-25 16:15:00",
    "module_progress": [
      {
        "module_id": 1,
        "module_title": "Understanding Hardware",
        "total_lessons": 3,
        "completed_lessons": 3,
        "percentage": 100
      },
      {
        "module_id": 2,
        "module_title": "Internet Basics",
        "total_lessons": 3,
        "completed_lessons": 1,
        "percentage": 33
      }
    ],
    "assessments": [
      {
        "id": 1,
        "title": "Module 1 Quiz",
        "score": 18,
        "max_score": 20,
        "percentage": 90,
        "status": "graded",
        "submitted_at": "2024-01-23 11:00:00"
      }
    ]
  }
}
```

#### DELETE /api/enrollments/{id}

Unenroll user from course.

**Permissions:** Admin, Trainer, or self

**Response:**
```json
{
  "success": true,
  "message": "Enrollment removed successfully"
}
```

---

### Progress Endpoints

#### POST /api/progress/mark-complete

Mark lesson as completed.

**Request:**
```json
{
  "lesson_id": 5,
  "course_id": 1
}
```

**Response:**
```json
{
  "success": true,
  "message": "Lesson marked as complete",
  "data": {
    "progress_percentage": 50.0,
    "lessons_completed": 6,
    "total_lessons": 12
  }
}
```

#### POST /api/progress/update-time

Track time spent on lesson.

**Request:**
```json
{
  "lesson_id": 5,
  "time_spent": 15
}
```

**Response:**
```json
{
  "success": true,
  "data": {
    "total_time_spent": 125
  }
}
```

#### GET /api/progress/{enrollmentId}

Get overall progress for enrollment.

**Response:**
```json
{
  "success": true,
  "data": {
    "progress_percentage": 45.5,
    "completed_lessons": 6,
    "total_lessons": 12,
    "completed_assessments": 1,
    "total_assessments": 3
  }
}
```

---

### Assessment Endpoints

#### POST /api/assessments/{id}/start

Start new assessment attempt.

**Response:**
```json
{
  "success": true,
  "data": {
    "submission_id": 999,
    "assessment": {
      "id": 1,
      "title": "Final Assessment",
      "time_limit": 45,
      "question_count": 10
    },
    "questions": [
      {
        "id": 1,
        "type": "multiple_choice",
        "question_text": "What does CPU stand for?",
        "points": 2,
        "options": [
          {
            "id": 1,
            "option_text": "Central Processing Unit"
          },
          {
            "id": 2,
            "option_text": "Computer Personal Unit"
          }
        ]
      }
    ],
    "started_at": "2024-01-25 16:30:00",
    "expires_at": "2024-01-25 17:15:00"
  }
}
```

#### POST /api/submissions/{id}/save-answer

Save answer to question.

**Request:**
```json
{
  "question_id": 1,
  "answer": {
    "selected_option_id": 1
  }
}
```

**Response:**
```json
{
  "success": true,
  "message": "Answer saved"
}
```

#### POST /api/submissions/{id}/submit

Submit assessment for grading.

**Response:**
```json
{
  "success": true,
  "message": "Assessment submitted successfully",
  "data": {
    "submission_id": 999,
    "status": "submitted",
    "auto_graded": true,
    "score": 18,
    "max_score": 20,
    "percentage": 90,
    "passed": true
  }
}
```

#### GET /api/submissions/{id}/review

View submission with grades and feedback.

**Response:**
```json
{
  "success": true,
  "data": {
    "submission_id": 999,
    "status": "graded",
    "score": 18,
    "max_score": 20,
    "percentage": 90,
    "submitted_at": "2024-01-25 17:00:00",
    "graded_at": "2024-01-25 18:30:00",
    "feedback": "Great work! Review question 5.",
    "answers": [
      {
        "question_id": 1,
        "question_text": "What does CPU stand for?",
        "answer_text": "Central Processing Unit",
        "is_correct": true,
        "points_earned": 2,
        "points_possible": 2,
        "feedback": "Correct!"
      }
    ]
  }
}
```

---

### Question Endpoints

#### POST /api/assessments/{id}/questions

Add question to assessment.

**Permissions:** Trainer, Admin

**Request (Multiple Choice):**
```json
{
  "type": "multiple_choice",
  "question_text": "What is the capital of France?",
  "points": 2,
  "options": [
    {"option_text": "London", "is_correct": false},
    {"option_text": "Paris", "is_correct": true},
    {"option_text": "Berlin", "is_correct": false}
  ]
}
```

**Response:**
```json
{
  "success": true,
  "message": "Question created successfully",
  "data": {
    "question_id": 555
  }
}
```

#### PUT /api/questions/{id}

Update question.

**Request:**
```json
{
  "question_text": "Updated question text",
  "points": 3
}
```

**Response:**
```json
{
  "success": true,
  "message": "Question updated successfully"
}
```

#### DELETE /api/questions/{id}

Delete question.

**Response:**
```json
{
  "success": true,
  "message": "Question deleted successfully"
}
```

---

### Grading Endpoints

#### GET /api/grading/pending

Get submissions pending grading.

**Permissions:** Trainer, Admin

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "submission_id": 999,
      "assessment_id": 1,
      "assessment_title": "Final Assessment",
      "user_id": 123,
      "user_name": "John Doe",
      "submitted_at": "2024-01-25 17:00:00",
      "manual_questions": 3
    }
  ]
}
```

#### POST /api/submissions/{id}/grade

Submit grades for assessment.

**Permissions:** Trainer, Admin

**Request:**
```json
{
  "answers": [
    {
      "answer_id": 1,
      "points": 8,
      "feedback": "Good analysis, but missing key point about..."
    },
    {
      "answer_id": 2,
      "points": 15,
      "feedback": "Excellent work! Very thorough."
    }
  ],
  "overall_feedback": "Strong performance overall. Review Module 2."
}
```

**Response:**
```json
{
  "success": true,
  "message": "Grades saved successfully",
  "data": {
    "total_score": 85,
    "max_score": 100,
    "percentage": 85,
    "passed": true
  }
}
```

---

## Webhooks

### Configuring Webhooks

Webhooks allow external systems to receive notifications about events.

**Setup:**
1. Navigate to Settings → Webhooks
2. Add webhook URL
3. Select events to subscribe
4. Save secret key

### Events

| Event | Trigger |
|-------|---------|
| `user.created` | New user registered |
| `enrollment.created` | User enrolled in course |
| `enrollment.completed` | User completed course |
| `assessment.submitted` | Assessment submitted |
| `assessment.graded` | Assessment graded |

### Webhook Payload

```json
{
  "event": "enrollment.completed",
  "timestamp": "2024-01-25 18:00:00",
  "data": {
    "enrollment_id": 789,
    "user_id": 123,
    "course_id": 1,
    "completed_at": "2024-01-25 18:00:00"
  },
  "signature": "sha256_hash_of_payload"
}
```

### Verifying Webhooks

```php
$payload = file_get_contents('php://input');
$signature = $_SERVER['HTTP_X_WEBHOOK_SIGNATURE'];
$secret = 'your_webhook_secret';

$computed_signature = hash_hmac('sha256', $payload, $secret);

if (hash_equals($signature, $computed_signature)) {
    // Webhook is authentic
    $data = json_decode($payload, true);
    // Process event
}
```

---

## Code Examples

### JavaScript (Fetch API)

```javascript
// Login
async function login(email, password) {
    const response = await fetch('/auth/login', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ email, password })
    });

    const data = await response.json();
    return data;
}

// Get user enrollments
async function getMyEnrollments() {
    const response = await fetch('/api/enrollments/my');
    const data = await response.json();

    if (data.success) {
        return data.data;
    }
    throw new Error(data.error.message);
}

// Mark lesson complete
async function markLessonComplete(lessonId, courseId) {
    const response = await fetch('/api/progress/mark-complete', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            lesson_id: lessonId,
            course_id: courseId
        })
    });

    return await response.json();
}
```

### PHP (cURL)

```php
<?php
// Enroll user in course
function enrollUser($userId, $courseId) {
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, 'https://training.sci-bono.co.za/api/enrollments/enroll');
    curl_setopt($ch, CURLOPT_POST, 1);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
        'user_id' => $userId,
        'course_id' => $courseId
    ]));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_COOKIEJAR, 'cookies.txt');
    curl_setopt($ch, CURLOPT_COOKIEFILE, 'cookies.txt');

    $response = curl_exec($ch);
    curl_close($ch);

    return json_decode($response, true);
}

// Get course details
function getCourse($courseId) {
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, "https://training.sci-bono.co.za/api/courses/{$courseId}");
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_COOKIEJAR, 'cookies.txt');
    curl_setopt($ch, CURLOPT_COOKIEFILE, 'cookies.txt');

    $response = curl_exec($ch);
    curl_close($ch);

    return json_decode($response, true);
}
```

### Python (Requests)

```python
import requests

BASE_URL = 'https://training.sci-bono.co.za/api'

# Login
def login(email, password):
    response = requests.post(f'{BASE_URL}/auth/login', json={
        'email': email,
        'password': password
    })
    return response.json()

# Get user progress
def get_progress(enrollment_id):
    response = requests.get(f'{BASE_URL}/enrollments/{enrollment_id}/progress')
    return response.json()

# Submit assessment
def submit_assessment(submission_id):
    response = requests.post(f'{BASE_URL}/submissions/{submission_id}/submit')
    return response.json()
```

---

## Best Practices

1. **Use HTTPS** - Always use secure connections
2. **Handle Errors** - Check `success` field in responses
3. **Respect Rate Limits** - Implement exponential backoff
4. **Cache When Possible** - Don't fetch same data repeatedly
5. **Validate Input** - Sanitize data before sending
6. **Log API Calls** - For debugging and audit trails
7. **Keep Credentials Secure** - Never expose in client code

---

## Support

**Technical Support:**
- Email: api-support@sci-bono.co.za
- Documentation: https://training.sci-bono.co.za/docs/api
- Status Page: https://status.sci-bono.co.za

---

**API Version:** 1.0
**Last Updated:** Sprint 6 - 2024
**Changelog:** /docs/api/changelog
