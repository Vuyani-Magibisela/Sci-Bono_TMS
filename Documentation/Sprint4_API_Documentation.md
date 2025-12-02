# Sprint 4 - API Documentation

## Overview

This document covers all API endpoints implemented in Sprint 4 for enrollment management, progress tracking, and the learning interface.

## Base URL

All API endpoints are prefixed with: `/api`

## Authentication

All endpoints require authentication via session. User must be logged in with appropriate permissions.

---

## Enrollment Endpoints

### 1. Enroll in Course

**Endpoint:** `POST /api/enrollments/enroll`

**Description:** Enroll a user in a course

**Request Body:**
```json
{
  "course_id": 1
}
```

**Response:**
```json
{
  "success": true,
  "message": "Successfully enrolled in course",
  "data": {
    "enrollment_id": 1,
    "course_id": 1,
    "user_id": 5,
    "status": "active",
    "enrolled_at": "2025-12-02 10:00:00"
  }
}
```

**Status Codes:**
- `200` - Success
- `400` - Invalid request or already enrolled
- `401` - Unauthorized
- `404` - Course not found

---

### 2. Get My Enrollments

**Endpoint:** `GET /api/enrollments/my`

**Description:** Get all enrollments for the authenticated user

**Query Parameters:**
- `status` (optional): Filter by enrollment status (active, completed, dropped, suspended)
- `limit` (optional): Number of results per page (default: 20)
- `offset` (optional): Pagination offset

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "id": 1,
      "course_id": 1,
      "course_title": "Introduction to Programming",
      "course_description": "Learn the basics...",
      "status": "active",
      "progress_percentage": 50.00,
      "enrolled_at": "2025-12-01 10:00:00",
      "last_accessed_at": "2025-12-02 10:00:00"
    }
  ],
  "meta": {
    "total": 5,
    "limit": 20,
    "offset": 0
  }
}
```

---

### 3. Check Enrollment Status

**Endpoint:** `GET /api/enrollments/check/{courseId}`

**Description:** Check if user is enrolled in a specific course

**Response:**
```json
{
  "success": true,
  "data": {
    "enrolled": true,
    "enrollment_id": 1,
    "status": "active",
    "progress_percentage": 50.00
  }
}
```

---

### 4. Get Course Roster

**Endpoint:** `GET /api/enrollments/roster/{courseId}`

**Description:** Get all enrollments for a course (trainers and admins only)

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "enrollment_id": 1,
      "user_id": 5,
      "user_name": "John Doe",
      "user_email": "john@example.com",
      "status": "active",
      "progress_percentage": 50.00,
      "enrolled_at": "2025-12-01 10:00:00"
    }
  ]
}
```

---

## Progress Tracking Endpoints

### 5. Mark Lesson as Complete

**Endpoint:** `POST /api/progress/mark-complete`

**Description:** Mark a lesson as completed

**Request Body:**
```json
{
  "enrollment_id": 1,
  "lesson_id": 10
}
```

**Response:**
```json
{
  "success": true,
  "message": "Lesson marked as complete",
  "data": {
    "progress": {
      "statistics": {
        "total_lessons": 10,
        "completed_lessons": 5,
        "completion_percentage": 50.00
      }
    }
  }
}
```

**Status Codes:**
- `200` - Success
- `400` - Invalid parameters
- `401` - Unauthorized
- `404` - Enrollment or lesson not found

---

### 6. Mark Lesson as Incomplete

**Endpoint:** `POST /api/progress/mark-incomplete`

**Description:** Mark a lesson as incomplete (undo completion)

**Request Body:**
```json
{
  "enrollment_id": 1,
  "lesson_id": 10
}
```

**Response:**
```json
{
  "success": true,
  "message": "Lesson marked as incomplete",
  "data": {
    "progress": {
      "statistics": {
        "total_lessons": 10,
        "completed_lessons": 4,
        "completion_percentage": 40.00
      }
    }
  }
}
```

---

### 7. Track Lesson Access

**Endpoint:** `POST /api/progress/track-access`

**Description:** Update the last accessed timestamp for a lesson

**Request Body:**
```json
{
  "enrollment_id": 1,
  "lesson_id": 10
}
```

**Response:**
```json
{
  "success": true,
  "message": "Access tracked"
}
```

---

### 8. Update Time Spent

**Endpoint:** `POST /api/progress/update-time`

**Description:** Add time spent on a lesson (incremental)

**Request Body:**
```json
{
  "enrollment_id": 1,
  "lesson_id": 10,
  "seconds": 120
}
```

**Response:**
```json
{
  "success": true,
  "message": "Time tracked"
}
```

---

### 9. Save Lesson Notes

**Endpoint:** `POST /api/progress/save-notes`

**Description:** Save or update learner notes for a lesson

**Request Body:**
```json
{
  "enrollment_id": 1,
  "lesson_id": 10,
  "notes": "Key takeaways from this lesson..."
}
```

**Response:**
```json
{
  "success": true,
  "message": "Notes saved"
}
```

---

### 10. Get Enrollment Progress

**Endpoint:** `GET /api/progress/{enrollmentId}`

**Description:** Get detailed progress for an enrollment

**Response:**
```json
{
  "success": true,
  "data": {
    "statistics": {
      "total_lessons": 10,
      "completed_lessons": 5,
      "accessed_lessons": 7,
      "total_time_spent": 3600,
      "completion_percentage": 50.00
    },
    "lessons": [
      {
        "lesson_id": 10,
        "lesson_title": "Introduction to Variables",
        "module_title": "Module 1",
        "completed": true,
        "time_spent": 300,
        "last_accessed_at": "2025-12-02 10:00:00",
        "completed_at": "2025-12-02 09:30:00"
      }
    ],
    "next_lesson": {
      "id": 11,
      "title": "Data Types",
      "module_title": "Module 1"
    }
  }
}
```

---

### 11. Get Next Lesson

**Endpoint:** `GET /api/progress/next-lesson/{enrollmentId}`

**Description:** Get the next incomplete lesson for an enrollment

**Response:**
```json
{
  "success": true,
  "data": {
    "next_lesson": {
      "id": 11,
      "title": "Data Types",
      "slug": "data-types",
      "module_id": 1,
      "module_title": "Module 1",
      "order_index": 2
    }
  }
}
```

---

### 12. Get Completion Report

**Endpoint:** `GET /api/progress/report/{enrollmentId}`

**Description:** Get a detailed completion report grouped by modules

**Response:**
```json
{
  "success": true,
  "data": {
    "statistics": {
      "total_lessons": 20,
      "completed_lessons": 10,
      "total_time_spent": 7200,
      "completion_percentage": 50.00
    },
    "modules": [
      {
        "id": 1,
        "title": "Module 1: Introduction",
        "order": 1,
        "total_lessons": 5,
        "completed_lessons": 5,
        "completion_percentage": 100.00,
        "lessons": [
          {
            "lesson_id": 10,
            "lesson_title": "Lesson 1.1",
            "lesson_type": "video",
            "completed": true,
            "completed_at": "2025-12-02 10:00:00"
          }
        ]
      }
    ]
  }
}
```

---

### 13. Initialize Progress

**Endpoint:** `POST /api/progress/initialize`

**Description:** Initialize progress tracking for an enrollment (creates progress records for all lessons)

**Request Body:**
```json
{
  "enrollment_id": 1
}
```

**Response:**
```json
{
  "success": true,
  "message": "Progress tracking initialized",
  "data": {
    "lessons_initialized": 20
  }
}
```

---

### 14. Bulk Mark Complete

**Endpoint:** `POST /api/progress/bulk-complete`

**Description:** Mark multiple lessons as complete (admin/trainer only)

**Request Body:**
```json
{
  "enrollment_id": 1,
  "lesson_ids": [10, 11, 12, 13]
}
```

**Response:**
```json
{
  "success": true,
  "message": "Marked 4 lessons as complete",
  "data": {
    "completed_count": 4
  }
}
```

---

### 15. Reset Progress

**Endpoint:** `POST /api/progress/reset`

**Description:** Reset all progress for an enrollment (admin only)

**Request Body:**
```json
{
  "enrollment_id": 1
}
```

**Response:**
```json
{
  "success": true,
  "message": "Progress reset successfully"
}
```

---

## Error Responses

All error responses follow this format:

```json
{
  "success": false,
  "message": "Error description",
  "errors": {
    "field_name": ["Error detail"]
  }
}
```

**Common Error Status Codes:**
- `400` - Bad Request (invalid parameters)
- `401` - Unauthorized (not logged in)
- `403` - Forbidden (insufficient permissions)
- `404` - Not Found
- `422` - Validation Error
- `500` - Internal Server Error

---

## Rate Limiting

API endpoints are rate-limited to:
- 100 requests per minute for authenticated users
- 20 requests per minute for unauthenticated users

Rate limit headers are included in all responses:
```
X-RateLimit-Limit: 100
X-RateLimit-Remaining: 95
X-RateLimit-Reset: 1638450000
```

---

## Testing

Use the integration test script to verify all endpoints:

```bash
php scripts/test_sprint4_integration.php
```

---

## Support

For API issues or questions, contact the development team or refer to the main PRD documentation.
