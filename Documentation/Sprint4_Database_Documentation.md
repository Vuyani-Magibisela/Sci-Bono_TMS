# Sprint 4 - Database Documentation

## Overview

This document details the database schema for Sprint 4, covering enrollment management and progress tracking.

---

## Tables

### 1. `enrollments`

Stores user enrollments in courses.

**Schema:**

| Column | Type | Null | Default | Description |
|--------|------|------|---------|-------------|
| `id` | INT UNSIGNED | NO | AUTO_INCREMENT | Primary key |
| `user_id` | INT UNSIGNED | NO | - | Foreign key to users.id |
| `course_id` | INT UNSIGNED | NO | - | Foreign key to courses.id |
| `status` | ENUM | YES | 'active' | active, completed, dropped, suspended |
| `enrolled_at` | TIMESTAMP | YES | CURRENT_TIMESTAMP | Enrollment date/time |
| `completed_at` | TIMESTAMP | YES | NULL | Completion date/time |
| `progress_percentage` | DECIMAL(5,2) | YES | 0.00 | Overall progress (0-100) |
| `last_accessed_at` | TIMESTAMP | YES | NULL | Last time user accessed course |
| `certificate_issued` | TINYINT(1) | YES | 0 | Whether certificate was issued |
| `created_at` | TIMESTAMP | YES | CURRENT_TIMESTAMP | Record creation timestamp |
| `updated_at` | TIMESTAMP | YES | CURRENT_TIMESTAMP | Last update timestamp |

**Indexes:**
- PRIMARY KEY (`id`)
- INDEX `idx_user_course` (`user_id`, `course_id`)
- INDEX `idx_status` (`status`)
- INDEX `idx_enrolled_at` (`enrolled_at`)
- UNIQUE KEY `unique_enrollment` (`user_id`, `course_id`)

**Relationships:**
- `user_id` → `users.id` (ON DELETE CASCADE)
- `course_id` → `courses.id` (ON DELETE CASCADE)

**Example Query:**
```sql
-- Get all active enrollments for a user
SELECT e.*, c.title as course_title, c.description
FROM enrollments e
INNER JOIN courses c ON e.course_id = c.id
WHERE e.user_id = 1 AND e.status = 'active'
ORDER BY e.enrolled_at DESC;
```

---

### 2. `progress`

Tracks lesson-level progress within enrollments.

**Schema:**

| Column | Type | Null | Default | Description |
|--------|------|------|---------|-------------|
| `id` | INT UNSIGNED | NO | AUTO_INCREMENT | Primary key |
| `enrollment_id` | INT UNSIGNED | NO | - | Foreign key to enrollments.id |
| `lesson_id` | INT UNSIGNED | NO | - | Foreign key to lessons.id |
| `completed` | TINYINT(1) | YES | 0 | Whether lesson is completed |
| `completed_at` | TIMESTAMP | YES | NULL | Completion timestamp |
| `time_spent` | INT UNSIGNED | YES | 0 | Time spent in seconds |
| `last_accessed_at` | TIMESTAMP | YES | NULL | Last access timestamp |
| `notes` | TEXT | YES | NULL | Learner notes for this lesson |
| `created_at` | TIMESTAMP | YES | CURRENT_TIMESTAMP | Record creation |
| `updated_at` | TIMESTAMP | YES | CURRENT_TIMESTAMP | Last update |

**Indexes:**
- PRIMARY KEY (`id`)
- UNIQUE KEY `unique_progress` (`enrollment_id`, `lesson_id`)
- INDEX `idx_enrollment` (`enrollment_id`)
- INDEX `idx_lesson` (`lesson_id`)
- INDEX `idx_completed` (`completed`)

**Relationships:**
- `enrollment_id` → `enrollments.id` (ON DELETE CASCADE)
- `lesson_id` → `lessons.id` (ON DELETE CASCADE)

**Example Query:**
```sql
-- Get progress statistics for an enrollment
SELECT
    COUNT(*) as total_lessons,
    SUM(CASE WHEN completed = 1 THEN 1 ELSE 0 END) as completed_lessons,
    SUM(time_spent) as total_time_spent
FROM progress
WHERE enrollment_id = 1;
```

---

### 3. `enrollment_requests`

Stores pending enrollment requests (for courses requiring approval).

**Schema:**

| Column | Type | Null | Default | Description |
|--------|------|------|---------|-------------|
| `id` | INT UNSIGNED | NO | AUTO_INCREMENT | Primary key |
| `user_id` | INT UNSIGNED | NO | - | Requesting user |
| `course_id` | INT UNSIGNED | NO | - | Requested course |
| `status` | ENUM | YES | 'pending' | pending, approved, rejected |
| `message` | TEXT | YES | NULL | User's request message |
| `admin_notes` | TEXT | YES | NULL | Admin notes on decision |
| `reviewed_by` | INT UNSIGNED | YES | NULL | Admin who reviewed |
| `reviewed_at` | TIMESTAMP | YES | NULL | Review timestamp |
| `created_at` | TIMESTAMP | YES | CURRENT_TIMESTAMP | Request creation |
| `updated_at` | TIMESTAMP | YES | CURRENT_TIMESTAMP | Last update |

**Indexes:**
- PRIMARY KEY (`id`)
- INDEX `idx_user_course` (`user_id`, `course_id`)
- INDEX `idx_status` (`status`)
- INDEX `idx_created_at` (`created_at`)

**Relationships:**
- `user_id` → `users.id` (ON DELETE CASCADE)
- `course_id` → `courses.id` (ON DELETE CASCADE)
- `reviewed_by` → `users.id` (ON DELETE SET NULL)

---

## Database Relationships

### Enrollment Flow

```
users (1) ←→ (N) enrollments (N) ←→ (1) courses
                     ↓
                     (1)
                     ↓
                    (N) progress (N) ←→ (1) lessons
```

### Full Course Structure

```
courses (1)
   ↓
  (N) modules (1)
        ↓
       (N) lessons (1)
             ↓
            (N) content_blocks
             ↓
            (N) resources
```

---

## Key Queries

### 1. Initialize Progress for Enrollment

```sql
-- Create progress records for all lessons in a course
INSERT INTO progress (enrollment_id, lesson_id, completed, time_spent, created_at)
SELECT
    ? as enrollment_id,
    l.id as lesson_id,
    0 as completed,
    0 as time_spent,
    NOW() as created_at
FROM lessons l
INNER JOIN modules m ON l.module_id = m.id
INNER JOIN enrollments e ON m.course_id = e.course_id
WHERE e.id = ?
AND NOT EXISTS (
    SELECT 1 FROM progress p
    WHERE p.enrollment_id = ? AND p.lesson_id = l.id
);
```

### 2. Calculate Enrollment Progress

```sql
-- Calculate and update enrollment progress percentage
UPDATE enrollments e
SET progress_percentage = (
    SELECT ROUND((SUM(CASE WHEN p.completed = 1 THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2)
    FROM progress p
    WHERE p.enrollment_id = e.id
)
WHERE e.id = ?;
```

### 3. Get Next Incomplete Lesson

```sql
-- Find the next lesson to study
SELECT l.*, m.title as module_title
FROM lessons l
INNER JOIN modules m ON l.module_id = m.id
INNER JOIN enrollments e ON m.course_id = e.course_id
LEFT JOIN progress p ON p.lesson_id = l.id AND p.enrollment_id = e.id
WHERE e.id = ? AND (p.completed IS NULL OR p.completed = 0)
ORDER BY m.order_index ASC, l.order_index ASC
LIMIT 1;
```

### 4. Get Completion Report by Module

```sql
-- Generate completion report grouped by modules
SELECT
    m.id as module_id,
    m.title as module_title,
    m.order_index,
    COUNT(l.id) as total_lessons,
    SUM(CASE WHEN p.completed = 1 THEN 1 ELSE 0 END) as completed_lessons,
    ROUND((SUM(CASE WHEN p.completed = 1 THEN 1 ELSE 0 END) / COUNT(l.id)) * 100, 2) as completion_percentage
FROM modules m
INNER JOIN lessons l ON l.module_id = m.id
INNER JOIN enrollments e ON m.course_id = e.course_id
LEFT JOIN progress p ON p.lesson_id = l.id AND p.enrollment_id = e.id
WHERE e.id = ?
GROUP BY m.id, m.title, m.order_index
ORDER BY m.order_index ASC;
```

### 5. Get Recently Accessed Lessons

```sql
-- Get lessons accessed recently
SELECT p.*, l.title as lesson_title, m.title as module_title
FROM progress p
INNER JOIN lessons l ON p.lesson_id = l.id
INNER JOIN modules m ON l.module_id = m.id
WHERE p.enrollment_id = ? AND p.last_accessed_at IS NOT NULL
ORDER BY p.last_accessed_at DESC
LIMIT 5;
```

---

## Indexes and Performance

### Query Optimization

1. **Enrollment Lookups:**
   - Use `idx_user_course` for user-specific enrollment queries
   - Use `idx_status` for filtering by enrollment status

2. **Progress Queries:**
   - Use `unique_progress` for finding specific progress records
   - Use `idx_enrollment` for getting all progress for an enrollment
   - Use `idx_completed` for counting completed lessons

3. **Composite Indexes:**
   - Consider adding composite index on `(enrollment_id, completed)` if filtering completed lessons is common

### Performance Tips

1. **Batch Operations:**
   - Use batch inserts when initializing progress
   - Use transactions for operations affecting multiple tables

2. **Avoid N+1 Queries:**
   - Use JOINs to fetch related data in single query
   - Eager load course/module data when fetching enrollments

3. **Caching:**
   - Cache enrollment statistics in Redis for frequently accessed data
   - Invalidate cache on progress updates

---

## Data Integrity

### Constraints

1. **Unique Enrollment:**
   - A user can only have ONE enrollment per course
   - Enforced by unique constraint on `(user_id, course_id)`

2. **Unique Progress:**
   - Each enrollment can only have ONE progress record per lesson
   - Enforced by unique constraint on `(enrollment_id, lesson_id)`

3. **Cascade Deletes:**
   - Deleting a user cascades to their enrollments and progress
   - Deleting a course cascades to all enrollments and progress
   - Deleting a lesson cascades to all progress records

### Data Validation

1. **Progress Percentage:**
   - Must be between 0.00 and 100.00
   - Automatically calculated from lesson completion

2. **Time Spent:**
   - Must be non-negative
   - Stored in seconds (INT UNSIGNED)

3. **Status Values:**
   - Enrollments: active, completed, dropped, suspended
   - Requests: pending, approved, rejected

---

## Migration Scripts

### Create Tables

```bash
php scripts/migrate.php
```

### Seed Initial Data

```bash
php scripts/seed.php
```

### Test Sprint 4 Features

```bash
php scripts/test_sprint4_integration.php
```

---

## Backup and Maintenance

### Daily Backups

```bash
# Backup all Sprint 4 tables
mysqldump -u user -p sci_bono_tms \
  enrollments progress enrollment_requests \
  > backup_sprint4_$(date +%Y%m%d).sql
```

### Archive Old Data

```sql
-- Archive completed enrollments older than 2 years
INSERT INTO enrollments_archive
SELECT * FROM enrollments
WHERE status = 'completed'
AND completed_at < DATE_SUB(NOW(), INTERVAL 2 YEAR);

DELETE FROM enrollments
WHERE status = 'completed'
AND completed_at < DATE_SUB(NOW(), INTERVAL 2 YEAR);
```

---

## Monitoring

### Key Metrics to Monitor

1. **Enrollment Metrics:**
   - Total active enrollments
   - Enrollments per course
   - Average progress percentage
   - Completion rate

2. **Progress Metrics:**
   - Average time spent per lesson
   - Lesson completion rate
   - Most/least accessed lessons

3. **Performance Metrics:**
   - Query response times
   - Table sizes
   - Index usage

### Sample Monitoring Queries

```sql
-- Active enrollments per course
SELECT c.title, COUNT(e.id) as active_enrollments
FROM courses c
LEFT JOIN enrollments e ON c.id = e.course_id AND e.status = 'active'
GROUP BY c.id
ORDER BY active_enrollments DESC;

-- Average progress across all enrollments
SELECT AVG(progress_percentage) as avg_progress
FROM enrollments
WHERE status = 'active';

-- Lesson completion rates
SELECT l.title,
    COUNT(p.id) as total_attempts,
    SUM(p.completed) as completions,
    ROUND((SUM(p.completed) / COUNT(p.id)) * 100, 2) as completion_rate
FROM lessons l
LEFT JOIN progress p ON l.id = p.lesson_id
GROUP BY l.id
ORDER BY completion_rate DESC;
```

---

## Support

For database schema questions or issues, refer to the main database schema documentation or contact the development team.
