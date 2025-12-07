# Sprint 5 Quick Reference - Assessment System

## Quick Links

### Trainer/Admin URLs
- **Assessment List**: `/courses/{course_id}/assessments`
- **Create Assessment**: `/courses/{course_id}/assessments/create`
- **Assessment Builder**: `/assessments/{assessment_id}/builder`
- **Assessment Settings**: `/assessments/{assessment_id}/edit`
- **Grading Queue**: `/grading` or `/assessments/{assessment_id}/grading`
- **Gradebook (Course)**: `/courses/{course_id}/gradebook`
- **Gradebook (Assessment)**: `/assessments/{assessment_id}/gradebook`
- **Question Bank**: `/courses/{course_id}/question-bank`

### Student URLs
- **Available Assessments**: `/courses/{course_id}/assessments`
- **Instructions**: `/assessments/{assessment_id}/instructions`
- **Take Quiz**: `/submissions/{submission_id}/take`
- **View Results**: `/submissions/{submission_id}/review`

---

## Question Types Quick Reference

| Type | Auto-Grade | Grading Logic | Use Case |
|------|-----------|---------------|----------|
| **Multiple Choice** | ✅ Yes | Exact match | Single correct answer |
| **Multiple Select** | ✅ Yes | Partial credit: (correct - incorrect) / total | Multiple correct answers |
| **True/False** | ✅ Yes | Boolean match | Binary choice |
| **Short Answer** | ✅ Yes | String comparison (fuzzy matching optional) | Brief text responses |
| **Essay** | ❌ No | Manual grading | Long-form responses |
| **File Upload** | ❌ No | Manual grading | Document submissions |
| **Matching** | ✅ Yes | Position-based with partial credit | Pair matching |
| **Fill in Blank** | ✅ Yes | Multi-blank validation | Missing word completion |

---

## Database Schema Quick Reference

### Tables
1. **assessments** - Assessment definitions
2. **questions** - Individual questions
3. **question_options** - Answer choices
4. **assessment_submissions** - Student attempts
5. **question_answers** - Individual responses
6. **question_bank** - Reusable questions
7. **question_bank_options** - Bank options

### Key Fields

**assessments**:
- `type`: quiz, assignment, exam, survey
- `duration_minutes`: Time limit (NULL = no limit)
- `max_attempts`: Maximum tries allowed
- `pass_percentage`: Required score to pass
- `status`: draft, published, archived

**questions**:
- `type`: 8 question types
- `points`: Score value
- `settings`: JSON for type-specific config

**assessment_submissions**:
- `status`: not_started, in_progress, submitted, graded, returned
- `percentage`: Calculated score
- `passed`: Boolean pass/fail

---

## API Endpoints Quick Reference

### Assessment Management
```
POST   /courses/{id}/assessments          - Create
GET    /assessments/{id}/edit             - Edit form
POST   /assessments/{id}                  - Update
POST   /assessments/{id}/delete           - Delete
POST   /assessments/{id}/publish          - Publish
POST   /assessments/{id}/duplicate        - Clone
```

### Questions
```
POST   /assessments/{id}/questions        - Create question
POST   /questions/{id}                    - Update question
POST   /questions/{id}/delete             - Delete question
POST   /questions/reorder                 - Reorder questions
POST   /questions/{id}/clone              - Clone question
```

### Quiz Taking
```
POST   /assessments/{id}/start            - Start attempt
POST   /submissions/{id}/save             - Auto-save progress
POST   /submissions/{id}/submit           - Submit assessment
POST   /submissions/{id}/upload-file      - Upload file
```

### Grading
```
POST   /submissions/{id}/grade            - Save grades
POST   /answers/{id}/grade                - Grade single answer
POST   /assessments/{id}/release-grades   - Release all grades
```

---

## JavaScript Classes

### QuizTaker (quiz-taker.js)
```javascript
// Main class for quiz-taking
class QuizTaker {
    startTimer()           // Start countdown timer
    updateTimerDisplay()   // Update timer UI
    captureCurrentAnswer() // Save current answer
    autoSave()            // Save progress to server
    showQuestion(index)   // Navigate to question
    submit()              // Submit assessment
}
```

### AssessmentBuilder (assessment-builder.js)
```javascript
// Main class for question management
class AssessmentBuilder {
    generateQuestionForm(type)  // Create form for question type
    saveQuestion()              // Save question to server
    deleteQuestion()            // Remove question
    reorderQuestions()          // Save new order
    publishAssessment()         // Publish to students
}
```

---

## Grading Formulas

### Multiple Select Partial Credit
```
score = max(0, (correct_selected - incorrect_selected) / total_correct)
points_earned = score * question_points
```

### Matching Partial Credit
```
score = correct_matches / total_pairs
points_earned = score * question_points
```

### Fill in Blank Partial Credit
```
score = correct_blanks / total_blanks
points_earned = score * question_points
```

### Final Score
```
percentage = (score_earned / total_points) * 100
passed = percentage >= pass_percentage
```

---

## Common Code Patterns

### Creating Assessment (Service)
```php
$data = [
    'course_id' => $courseId,
    'title' => 'Quiz Title',
    'type' => 'quiz',
    'duration_minutes' => 30,
    'max_attempts' => 2,
    'pass_percentage' => 70.00,
    'status' => 'draft'
];

$result = $assessmentService->createAssessment($data, $userId);
```

### Creating Multiple Choice Question
```php
$questionData = [
    'question_text' => 'What is 2+2?',
    'points' => 1
];

$options = [
    ['option_text' => '3', 'is_correct' => 0],
    ['option_text' => '4', 'is_correct' => 1],
    ['option_text' => '5', 'is_correct' => 0]
];

$result = $questionService->createMultipleChoice(
    $assessmentId,
    $questionData,
    $options
);
```

### Starting Quiz Attempt
```php
$result = $submissionService->startAttempt(
    $userId,
    $assessmentId,
    $enrollmentId
);
```

### Auto-Grading Submission
```php
$result = $gradingService->autoGradeSubmission($submissionId);
$result = $gradingService->calculateSubmissionScore($submissionId);
```

---

## Troubleshooting Quick Fixes

### Issue: Timer not starting
**Check**: Ensure variables are set in view:
```php
const HAS_TIME_LIMIT = <?= $hasTimeLimit ? 'true' : 'false' ?>;
const TIME_LIMIT_SECONDS = <?= $time_data['time_limit_seconds'] ?>;
```

### Issue: Auto-save not working
**Check**: Browser console for errors, verify endpoint responds

### Issue: Questions not appearing
**Check**: Verify `findByAssessmentWithOptions()` returns data

### Issue: Grades not calculating
**Check**: Run `calculateSubmissionScore()` after grading

### Issue: File upload failing
**Check**: Directory permissions on `storage/uploads/submissions/`

---

## Configuration Settings

### Assessment Settings
- **Time Limit**: `duration_minutes` (NULL = no limit)
- **Attempts**: `max_attempts` (1-unlimited)
- **Pass Score**: `pass_percentage` (0-100)
- **Shuffle**: `shuffle_questions`, `shuffle_options` (boolean)
- **Results**: `show_results` (after_submit, after_deadline, never)
- **Show Answers**: `show_correct_answers` (boolean)

### Question Settings (JSON)
**Short Answer**:
```json
{
    "accepted_answers": ["answer1", "answer2"],
    "case_sensitive": false,
    "fuzzy_match": true,
    "fuzzy_threshold": 2
}
```

**Essay**:
```json
{
    "max_words": 500
}
```

**File Upload**:
```json
{
    "allowed_types": ["pdf", "doc", "docx"],
    "max_size_mb": 10
}
```

**Fill in Blank**:
```json
{
    "blanks": [
        {
            "accepted_answers": ["break", "BREAK"],
            "case_sensitive": false
        }
    ]
}
```

---

## Security Checklist

✅ CSRF tokens on all forms
✅ Role-based access control (Auth::requireRole)
✅ SQL injection prevention (PDO prepared statements)
✅ XSS prevention (htmlspecialchars on output)
✅ File upload validation (type, size)
✅ User ownership verification (student can't see other's submissions)
✅ Time limit server-side validation
✅ Attempt limit enforcement

---

## Performance Tips

1. **Use Indexes**: Already implemented on foreign keys
2. **Pagination**: Implement for large gradebooks
3. **Caching**: Cache assessment questions during quiz
4. **Lazy Loading**: Load answers only when needed
5. **Database Queries**: Use joins to reduce query count

---

## Extension Points

Want to add features? Here are the extension points:

1. **New Question Type**:
   - Add to `question.type` ENUM
   - Create grading logic in `GradingService`
   - Add form in `assessment-builder.js`
   - Add display in `take.php`

2. **Advanced Analytics**:
   - Extend `GradebookService`
   - Add new repository methods for statistics

3. **Rubric Grading**:
   - Add `rubrics` table
   - Extend `GradingService`
   - Update grading UI

4. **Question Pools**:
   - Add pool selection logic
   - Randomize from bank on quiz start

---

## Support

For issues or questions:
1. Check SPRINT5_TESTING_GUIDE.md
2. Review code comments in Services/Controllers
3. Check browser console for JavaScript errors
4. Check server logs for PHP errors

---

**Last Updated**: Sprint 5 Completion
**Status**: Production Ready ✅
