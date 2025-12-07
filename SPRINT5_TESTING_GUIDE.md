# Sprint 5 Testing Guide - Assessment System

## Overview
This guide outlines how to test the newly implemented assessment system.

## Prerequisites
- Database migration completed: `php scripts/migrate_sprint5.php`
- User accounts with different roles (Admin/Trainer and Learner)
- At least one course with modules and lessons
- At least one student enrolled in a course

---

## Test Scenario 1: Create Assessment (Trainer)

### Steps:
1. **Login as Trainer/Admin**
   - Navigate to `/dashboard`
   - Click on a course

2. **Create Assessment**
   - Go to `/courses/{id}/assessments`
   - Click "Create Assessment"
   - Fill in form:
     - Title: "Introduction to Programming Quiz"
     - Type: Quiz
     - Duration: 30 minutes
     - Max Attempts: 2
     - Pass Percentage: 70%
     - Shuffle Questions: Yes
     - Show Results: After submission
   - Click "Create Assessment"

3. **Verify**
   - Should redirect to `/assessments/{id}/builder`
   - Assessment should be in "draft" status
   - No questions yet

**Expected Result**: Assessment created successfully

---

## Test Scenario 2: Add Questions (All 8 Types)

### Navigate to Assessment Builder
URL: `/assessments/{id}/builder`

### Add Each Question Type:

#### 1. Multiple Choice Question
- Click "Add" → "Multiple Choice"
- Question Text: "What is 2 + 2?"
- Points: 1
- Options:
  - [ ] 3
  - [x] 4 (correct)
  - [ ] 5
  - [ ] 6
- Click "Save Question"

#### 2. Multiple Select Question
- Click "Add" → "Multiple Select"
- Question Text: "Select all prime numbers:"
- Points: 2
- Options:
  - [x] 2 (correct)
  - [x] 3 (correct)
  - [ ] 4
  - [x] 5 (correct)
- Click "Save Question"

#### 3. True/False Question
- Click "Add" → "True/False"
- Question Text: "Python is a compiled language."
- Correct Answer: False
- Points: 1
- Click "Save Question"

#### 4. Short Answer Question
- Click "Add" → "Short Answer"
- Question Text: "What is the capital of France?"
- Accepted Answers (one per line):
  ```
  Paris
  paris
  ```
- Case Sensitive: No
- Points: 1
- Click "Save Question"

#### 5. Essay Question
- Click "Add" → "Essay"
- Question Text: "Explain object-oriented programming in your own words."
- Max Words: 200
- Points: 5
- Click "Save Question"

#### 6. File Upload Question
- Click "Add" → "File Upload"
- Question Text: "Upload your completed assignment."
- Allowed Types: pdf,doc,docx
- Max Size: 10 MB
- Points: 10
- Click "Save Question"

#### 7. Matching Question
- Click "Add" → "Matching"
- Question Text: "Match the programming languages with their creators:"
- Left Items (one per line):
  ```
  Python
  Java
  JavaScript
  ```
- Right Items (one per line):
  ```
  Guido van Rossum
  James Gosling
  Brendan Eich
  ```
- Points: 3
- Click "Save Question"

#### 8. Fill in the Blank Question
- Click "Add" → "Fill in the Blank"
- Question Text: "The [blank] statement is used to exit a loop."
- Accepted Answers: break, BREAK
- Points: 1
- Click "Save Question"

### Verify:
- All 8 questions appear in the question list
- Total Points should be calculated: 24 points
- Questions can be reordered by dragging

**Expected Result**: All 8 question types created successfully

---

## Test Scenario 3: Publish Assessment

### Steps:
1. Click "Publish" button on builder page
2. Confirm publication
3. Verify status changes to "published"

**Expected Result**: Assessment published and visible to students

---

## Test Scenario 4: Take Assessment (Student)

### Steps:
1. **Login as Student/Learner**
   - Navigate to course assessments: `/courses/{id}/assessments`

2. **View Instructions**
   - Click "View Details" on the assessment
   - Should see:
     - Assessment title and description
     - Time limit: 30 minutes
     - 8 questions
     - Pass percentage: 70%
     - Attempts allowed: 2

3. **Start Assessment**
   - Click "Start Assessment"
   - Should redirect to `/submissions/{id}/take`
   - Timer should start counting down from 30:00

4. **Answer Questions**

   **Question 1 (Multiple Choice)**
   - Select "4"

   **Question 2 (Multiple Select)**
   - Check: 2, 3, 5

   **Question 3 (True/False)**
   - Select "False"

   **Question 4 (Short Answer)**
   - Type: "Paris"

   **Question 5 (Essay)**
   - Write a response (at least 50 words)

   **Question 6 (File Upload)**
   - Upload a test PDF file

   **Question 7 (Matching)**
   - Match correctly:
     - Python → Guido van Rossum
     - Java → James Gosling
     - JavaScript → Brendan Eich

   **Question 8 (Fill in Blank)**
   - Type: "break"

5. **Navigation Test**
   - Click different questions using navigator
   - Verify answers are saved
   - Check progress bar updates
   - Verify auto-save indicator shows "Auto-saved"

6. **Submit Assessment**
   - Click "Submit Assessment"
   - Confirm submission
   - Should redirect to `/submissions/{id}/review`

### Verify During Quiz Taking:
- ✅ Timer counts down correctly
- ✅ Warning at 5 minutes (yellow)
- ✅ Warning at 1 minute (red)
- ✅ Auto-save every 30 seconds
- ✅ Question navigator shows answered/current/unanswered
- ✅ Progress bar updates
- ✅ All question types render correctly
- ✅ Can navigate between questions
- ✅ Answers persist when navigating
- ✅ Warning when trying to leave page

**Expected Result**: Assessment submitted successfully

---

## Test Scenario 5: View Results (Student)

### Steps:
1. On review page, verify:
   - **Score Display**: Should show percentage and pass/fail
   - **Auto-Graded Questions** (1-4, 7-8):
     - Should show correct/incorrect
     - Should show points earned
     - Should show correct answers (if enabled)
   - **Manual Grading Required** (5-6):
     - Should show "Pending Grading"

### Verify:
- Question 1 (MCQ): ✅ Correct (1/1)
- Question 2 (MSQ): ✅ Correct (2/2) - full credit
- Question 3 (T/F): ✅ Correct (1/1)
- Question 4 (Short): ✅ Correct (1/1) - case insensitive match
- Question 5 (Essay): ⏳ Pending (0/5)
- Question 6 (File): ⏳ Pending (0/10)
- Question 7 (Matching): ✅ Correct (3/3)
- Question 8 (Fill): ✅ Correct (1/1)

**Expected Auto-Graded Score**: 9/24 = 37.5% (before manual grading)

**Expected Result**: Results displayed correctly with partial grading

---

## Test Scenario 6: Manual Grading (Trainer)

### Steps:
1. **Login as Trainer**
2. Navigate to `/grading` or `/assessments/{id}/grading`
3. Should see pending submissions
4. Click on the student's submission

5. **Grade Essay Question**
   - Read student's essay
   - Award points: 4/5
   - Add feedback: "Good explanation, but could use more examples."

6. **Grade File Upload**
   - Download and review file
   - Award points: 9/10
   - Add feedback: "Excellent work, minor formatting issue."

7. Click "Save Grades"

8. **Calculate Final Score**
   - System should auto-calculate: 9 (auto) + 4 (essay) + 9 (file) = 22/24 = 91.7%
   - Status should update to "graded"

9. **Release Grades**
   - Click "Release Grade"
   - Student can now view full results

### Verify:
- ✅ Pending submissions appear in grading queue
- ✅ Can grade essay and file upload questions
- ✅ Feedback saves correctly
- ✅ Final score calculates correctly
- ✅ Pass/fail status updates (91.7% > 70% = PASSED)

**Expected Result**: Manual grading completed, final score: 91.7% PASSED

---

## Test Scenario 7: Gradebook (Trainer)

### Steps:
1. Navigate to `/courses/{id}/gradebook`
2. Verify gradebook shows:
   - Student name and email
   - Assessment title
   - Score: 91.7%
   - Status: PASSED

3. **Export to CSV**
   - Click "Export" button
   - Download CSV file
   - Verify data is correct

4. **View Assessment Gradebook**
   - Navigate to `/assessments/{id}/gradebook`
   - Verify statistics:
     - Total submissions: 1
     - Average percentage
     - Grade distribution

### Verify:
- ✅ Gradebook displays correctly
- ✅ CSV export works
- ✅ Statistics are accurate
- ✅ Grade distribution chart displays

**Expected Result**: Gradebook fully functional

---

## Test Scenario 8: Multiple Attempts

### Steps:
1. **Login as Student**
2. Navigate to assessment
3. Click "Start Assessment" again (2nd attempt)
4. Answer differently (e.g., get some questions wrong)
5. Submit
6. Verify:
   - Attempt number shown: 2/2
   - Cannot start 3rd attempt (max attempts = 2)
   - Both attempts visible in history

**Expected Result**: Multiple attempts work correctly

---

## Test Scenario 9: Time Limit Expiration

### Steps:
1. **Login as Student**
2. Start a new assessment with short time limit (e.g., 2 minutes)
3. Wait for time to expire
4. Verify:
   - Alert shows "Time is up!"
   - Assessment auto-submits
   - Answers up to that point are saved

**Expected Result**: Auto-submit on time expiration works

---

## Test Scenario 10: Question Bank

### Steps:
1. **Login as Trainer**
2. Navigate to `/courses/{id}/question-bank`
3. **Add Question to Bank**
   - Create a reusable question
   - Set category: "Programming Basics"
   - Set difficulty: "Medium"
   - Add tags: "python, loops"

4. **Import from Bank**
   - In assessment builder
   - Click "Import from Question Bank"
   - Select questions
   - Click "Import Selected"

5. Verify:
   - Questions added to assessment
   - times_used counter incremented

**Expected Result**: Question bank functionality works

---

## Edge Cases to Test

### 1. Unanswered Questions
- Submit with some questions unanswered
- Verify: Score calculated only for answered questions

### 2. Partial Credit (Multiple Select)
- Answer MSQ with mix of correct/incorrect selections
- Verify: Partial credit formula works: (correct - incorrect) / total

### 3. File Upload Validation
- Try uploading wrong file type
- Try uploading file too large
- Verify: Appropriate error messages

### 4. Timer Warning Colors
- At 5 minutes: Timer should be yellow
- At 1 minute: Timer should be red

### 5. Navigation Prevention
- Try to leave page during quiz
- Verify: Browser warning appears

### 6. Auto-Save Failure
- Disable network
- Verify: Error indicator shows

### 7. Assessment Availability
- Set availability dates in past
- Verify: Students cannot access

### 8. Attempt Limits
- Reach max attempts
- Verify: Cannot start new attempt

---

## Database Verification

### Check Tables Have Data

```sql
-- Verify assessment created
SELECT * FROM assessments;

-- Verify questions
SELECT * FROM questions;

-- Verify options
SELECT * FROM question_options;

-- Verify submission
SELECT * FROM assessment_submissions;

-- Verify answers
SELECT * FROM question_answers;
```

### Expected Record Counts:
- assessments: 1
- questions: 8
- question_options: ~15 (varies by question types)
- assessment_submissions: 1-2 (depending on attempts)
- question_answers: 8 per submission

---

## Performance Tests

### 1. Large Assessment
- Create assessment with 50+ questions
- Verify: Page loads reasonably fast
- Verify: Auto-save doesn't lag

### 2. Many Students
- Have 20+ students take same assessment
- Verify: Gradebook loads quickly
- Verify: Statistics calculate correctly

### 3. File Upload Size
- Upload maximum allowed file size
- Verify: Handles large files correctly

---

## Known Limitations (To Be Enhanced)

1. **Question Editing**: Currently need to delete and recreate
2. **Advanced Analytics**: Basic statistics only
3. **Question Randomization from Bank**: UI ready, needs backend
4. **Rubric Grading**: Manual grading is simple points/feedback
5. **Peer Review**: Not implemented
6. **Quiz Analytics**: No per-question difficulty analysis

---

## Success Criteria

Sprint 5 is successful if:
- ✅ All 8 question types work correctly
- ✅ Auto-grading is accurate for 6 objective types
- ✅ Manual grading interface is functional
- ✅ Timer works and auto-submits
- ✅ Auto-save prevents data loss
- ✅ Gradebook shows correct data
- ✅ Multiple attempts work
- ✅ File upload functions properly
- ✅ Question bank allows reuse
- ✅ No critical bugs or errors

---

## Troubleshooting

### Issue: Assessment not appearing
**Solution**: Check that assessment is published and availability dates

### Issue: Timer not working
**Solution**: Verify JavaScript file loaded: `/assets/js/quiz-taker.js`

### Issue: Auto-save failing
**Solution**: Check browser console for errors, verify route `/submissions/{id}/save`

### Issue: Questions not saving
**Solution**: Verify CSRF token, check network tab for 500 errors

### Issue: Grades not calculating
**Solution**: Check that all answers are graded, run `calculateSubmissionScore()`

---

## Next Steps After Testing

1. Fix any bugs discovered
2. Optimize performance if needed
3. Add remaining views (if any)
4. User acceptance testing with real trainers/students
5. Production deployment

---

## Documentation Complete
System is ready for thorough testing!
