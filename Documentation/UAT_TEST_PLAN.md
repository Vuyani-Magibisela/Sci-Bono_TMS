# UAT Test Plan

User Acceptance Testing plan for Sci-Bono Training Management System before production launch.

**Purpose:** Validate that the system meets business requirements and user needs through structured testing with real users.

**Duration:** 3 days

**Environment:** Staging server (production-identical configuration)

---

## Table of Contents

1. [Test Overview](#test-overview)
2. [Participants](#participants)
3. [Test Environment](#test-environment)
4. [Test Scenarios](#test-scenarios)
5. [Acceptance Criteria](#acceptance-criteria)
6. [Bug Reporting](#bug-reporting)
7. [Sign-Off Procedure](#sign-off-procedure)

---

## Test Overview

### Objectives

- Verify all business requirements are met
- Validate user workflows are intuitive and efficient
- Identify usability issues before production launch
- Ensure performance meets expectations
- Confirm data accuracy and integrity
- Test with real Dell Solar Lab content

### Testing Approach

- **Black-box testing:** Users test without technical knowledge of internals
- **Real-world scenarios:** Test using actual Dell Solar Lab courses
- **Multi-role testing:** Each user type tests their specific workflows
- **Exploratory testing:** Users encouraged to test beyond scripted scenarios
- **Performance observation:** Monitor response times and system behavior

### Success Metrics

- [ ] All critical workflows complete without errors
- [ ] No data loss or corruption
- [ ] Page load times < 3 seconds
- [ ] User satisfaction score > 4.0/5.0
- [ ] All critical bugs fixed
- [ ] Stakeholder sign-off obtained

---

## Participants

### Testing Team

| Role | Name | Responsibilities | Time Commitment |
|------|------|-----------------|-----------------|
| **Test Coordinator** | [Name] | Facilitate testing, track bugs, coordinate fixes | Full-time (3 days) |
| **Program Manager** | Ezekiel Shabe | Test admin workflows, Dell Solar Lab program | 4 hours/day |
| **System Administrator** | Zelda Fynn | Test system admin functions, user management | 4 hours/day |
| **Lead Trainer** | [Name] | Test course creation and delivery workflows | 6 hours/day |
| **Trainer 2** | [Name] | Test grading and progress monitoring | 4 hours/day |
| **Learner 1-3** | [Names] | Test learner experience, assessments | 2 hours/day each |
| **Technical Support** | Dev Team | Fix critical bugs, provide support | On-call |

### Training Session

Before UAT begins, conduct 1-hour orientation:
- System overview and objectives
- How to report bugs
- Testing best practices
- Q&A session

---

## Test Environment

### Staging Server Specifications

- **URL:** https://staging.sci-bono.co.za
- **Server:** Ubuntu 22.04 LTS
- **PHP:** 8.2
- **MySQL:** 8.0
- **Web Server:** Apache 2.4
- **SSL:** Valid Let's Encrypt certificate

### Test Data

- **Organizations:** 2 (Dell Solar Lab + Test School)
- **Users:** 30 accounts across all roles
- **Courses:** 4 complete Dell Solar Lab courses
- **Enrollments:** 50+ with varied progress states
- **Assessments:** 32 assessments with all question types
- **Resources:** 96 files (PDFs, videos, documents)

### Access Credentials

Test accounts will be provided to each participant:
- Admin: admin@test.com / TestPass123!
- Trainer: trainer1@test.com / TestPass123!
- Learner: learner1@test.com / TestPass123!

---

## Test Scenarios

### Admin Workflows (7 scenarios)

#### A1: User Management

**Tester:** System Administrator

**Steps:**
1. Log in as admin
2. Navigate to Users section
3. Create new user (trainer role)
4. Edit existing user details
5. Deactivate a user
6. Reactivate user
7. Delete a test user
8. Search for users by name, email, role
9. Filter users by organization
10. Export user list to Excel

**Expected Results:**
- All CRUD operations work correctly
- Search and filters return accurate results
- Soft delete prevents data loss
- Export contains all expected data

**Priority:** Critical

---

#### A2: Organization Management

**Tester:** Program Manager

**Steps:**
1. Create new organization "Test School"
2. Add organization details (logo, contact info)
3. Assign manager to organization
4. View organization dashboard
5. Generate organization report
6. Edit organization settings
7. Deactivate organization

**Expected Results:**
- Organization created successfully
- Logo upload works and displays correctly
- Manager has appropriate permissions
- Reports show accurate data

**Priority:** High

---

#### A3: Course Management

**Tester:** Program Manager

**Steps:**
1. View all courses in system
2. Filter courses by organization
3. Duplicate existing course
4. Change course visibility
5. Set enrollment limits
6. Enable/disable self-enrollment
7. Archive old course
8. Delete test course

**Expected Results:**
- All courses visible to admin
- Filters work correctly
- Duplication creates exact copy
- Visibility settings enforced

**Priority:** High

---

#### A4: Bulk Enrollment

**Tester:** System Administrator

**Steps:**
1. Navigate to Enrollments
2. Select course "Computer Literacy Fundamentals"
3. Use bulk enrollment feature
4. Upload CSV with 10 users
5. Review preview
6. Confirm enrollment
7. Verify email notifications sent
8. Check enrollment records created

**Expected Results:**
- CSV upload successful
- Preview shows correct data
- All 10 enrollments created
- Users receive email notifications

**Priority:** Critical

---

#### A5: System Reports

**Tester:** Program Manager

**Steps:**
1. Generate enrollment report
2. Generate completion report
3. Generate assessment results report
4. Export reports to Excel and PDF
5. Filter reports by date range
6. Filter by organization
7. Verify data accuracy against database

**Expected Results:**
- All report types generate successfully
- Export formats work correctly
- Filters produce accurate results
- Data matches actual system state

**Priority:** High

---

#### A6: System Configuration

**Tester:** System Administrator

**Steps:**
1. Access system settings
2. Update site name and logo
3. Configure email settings
4. Test email delivery
5. Configure file upload limits
6. Set session timeout
7. Enable/disable self-registration

**Expected Results:**
- All settings save correctly
- Changes take effect immediately
- Test email delivered successfully
- Upload limits enforced

**Priority:** Medium

---

#### A7: Audit Log Review

**Tester:** System Administrator

**Steps:**
1. Access audit log
2. Review login activities
3. Filter by user
4. Filter by action type
5. Export audit log
6. Search for specific event

**Expected Results:**
- All user actions logged
- Filters work correctly
- Export successful
- Search returns accurate results

**Priority:** Medium

---

### Trainer Workflows (12 scenarios)

#### T1: Course Creation

**Tester:** Lead Trainer

**Steps:**
1. Log in as trainer
2. Navigate to Course Builder
3. Create new course "Test Course 101"
4. Set course details (title, description, duration, thumbnail)
5. Set learning objectives (5 objectives)
6. Configure course settings
7. Set enrollment options
8. Save as draft
9. Preview course
10. Publish course

**Expected Results:**
- Course builder loads quickly
- All fields save correctly
- Preview shows accurate content
- Published course visible to learners

**Priority:** Critical

---

#### T2: Module and Lesson Creation

**Tester:** Lead Trainer

**Steps:**
1. Open existing course
2. Create new module "Introduction"
3. Add module description and objectives
4. Create 3 lessons in module
5. Add varied content blocks:
   - Text with rich formatting
   - Video embed (YouTube)
   - Image upload
   - PDF download
   - External link
6. Set lesson order (drag and drop)
7. Mark lessons as required
8. Set estimated duration
9. Save and preview

**Expected Results:**
- Modules and lessons create successfully
- All content types render correctly
- Drag and drop reordering works
- Preview matches editor view

**Priority:** Critical

---

#### T3: Assessment Creation - Multiple Choice

**Tester:** Lead Trainer

**Steps:**
1. Create new assessment "Module 1 Quiz"
2. Configure assessment settings:
   - Time limit: 30 minutes
   - Passing score: 70%
   - Max attempts: 3
   - Randomize questions
3. Add 5 multiple choice questions
4. Add 3 multiple select questions
5. Set point values
6. Configure auto-grading
7. Add feedback messages
8. Save and preview assessment

**Expected Results:**
- Assessment builder intuitive
- All question types available
- Settings save correctly
- Preview shows randomized questions

**Priority:** Critical

---

#### T4: Assessment Creation - Advanced Question Types

**Tester:** Trainer 2

**Steps:**
1. Create assessment "Practical Skills Test"
2. Add one of each question type:
   - True/False (5 questions)
   - Short Answer (3 questions)
   - Essay (2 questions)
   - File Upload (1 question)
   - Matching (2 questions)
   - Fill in the Blank (3 questions)
3. Configure grading options
4. Set rubrics for essay questions
5. Preview all question types
6. Publish assessment

**Expected Results:**
- All 8 question types work correctly
- Each type has appropriate settings
- Rubrics save correctly
- Preview displays all types properly

**Priority:** Critical

---

#### T5: Question Bank Management

**Tester:** Lead Trainer

**Steps:**
1. Access Question Bank
2. Create new category "Hardware Basics"
3. Add 10 questions to bank
4. Tag questions (difficulty, topic)
5. Search question bank
6. Import questions into assessment
7. Edit question from bank
8. Delete unused question
9. Export questions

**Expected Results:**
- Question bank creates successfully
- Search and filter work correctly
- Import adds questions to assessment
- Edits update correctly

**Priority:** High

---

#### T6: Grading - Auto-Graded Assessments

**Tester:** Trainer 2

**Steps:**
1. Navigate to Gradebook
2. View submitted assessments
3. Review auto-graded results
4. Verify scores calculated correctly
5. Check question-by-question breakdown
6. Add feedback comments
7. Release grades to students
8. Send grade notification emails

**Expected Results:**
- Auto-grading accurate for all types
- Scores calculated correctly
- Feedback saves successfully
- Email notifications sent

**Priority:** Critical

---

#### T7: Grading - Manual Grading

**Tester:** Trainer 2

**Steps:**
1. Open assessment with essay/file upload questions
2. Review student submissions
3. Grade essay questions using rubric
4. Review file upload submissions
5. Download submitted files
6. Add detailed feedback
7. Assign partial credit where appropriate
8. Calculate final score
9. Release grades

**Expected Results:**
- Essay responses display correctly
- File downloads work
- Rubric scoring intuitive
- Final scores calculate correctly

**Priority:** Critical

---

#### T8: Course Roster Management

**Tester:** Lead Trainer

**Steps:**
1. Open course roster
2. View all enrolled learners
3. Check individual learner progress
4. View learner's assessment scores
5. View time spent in course
6. Send message to learner
7. Remove learner from course
8. Re-enroll learner

**Expected Results:**
- Roster shows all enrollments
- Progress data accurate
- AJAX updates work without page refresh
- Messages sent successfully

**Priority:** High

---

#### T9: Progress Monitoring

**Tester:** Lead Trainer

**Steps:**
1. Access course analytics
2. View overall completion rate
3. View lesson-by-lesson completion
4. Identify at-risk learners
5. View engagement metrics
6. Export progress report
7. Filter by date range
8. Compare cohort performance

**Expected Results:**
- All analytics display correctly
- Charts render properly
- Filters work accurately
- Export contains all data

**Priority:** High

---

#### T10: Resource Management

**Tester:** Lead Trainer

**Steps:**
1. Upload course resources (PDF, DOCX, PPTX)
2. Add resource descriptions
3. Set resource visibility
4. Make resources downloadable
5. Organize resources in folders
6. Replace existing resource
7. Delete unused resource
8. Verify file size limits

**Expected Results:**
- All file types upload successfully
- File size limits enforced (100MB)
- MIME type validation works
- Downloads work correctly

**Priority:** High

---

#### T11: Course Editing

**Tester:** Lead Trainer

**Steps:**
1. Edit existing published course
2. Add new module
3. Reorder existing modules
4. Edit lesson content
5. Update assessment questions
6. Remove outdated content
7. Save changes
8. Verify learner view updates

**Expected Results:**
- Edits save successfully
- No data loss
- Learner progress preserved
- Changes reflect immediately

**Priority:** Critical

---

#### T12: Certificate Generation

**Tester:** Trainer 2

**Steps:**
1. View completed enrollments
2. Generate certificate for learner
3. Preview certificate PDF
4. Download certificate
5. Email certificate to learner
6. Verify certificate verification code
7. Test public certificate verification

**Expected Results:**
- Certificate generates successfully
- PDF renders correctly with all data
- Email delivery works
- Verification code works

**Priority:** Medium

---

### Learner Workflows (11 scenarios)

#### L1: Registration and Login

**Tester:** Learner 1

**Steps:**
1. Visit site homepage
2. Click "Register"
3. Complete registration form
4. Verify email (if enabled)
5. Log in with credentials
6. Update profile information
7. Upload profile picture
8. Log out
9. Test "Forgot Password" flow
10. Reset password and log in

**Expected Results:**
- Registration smooth and intuitive
- Email verification works
- Login successful
- Profile updates save
- Password reset flow works

**Priority:** Critical

---

#### L2: Course Browsing and Enrollment

**Tester:** Learner 1

**Steps:**
1. Browse available courses
2. Search for specific course
3. Filter courses by category
4. View course details
5. Read course description and objectives
6. Check course syllabus
7. Enroll in "Computer Literacy Fundamentals"
8. Access enrolled course from dashboard

**Expected Results:**
- All courses display correctly
- Search returns accurate results
- Filters work correctly
- Enrollment immediate
- Course accessible after enrollment

**Priority:** Critical

---

#### L3: Lesson Navigation

**Tester:** Learner 2

**Steps:**
1. Open enrolled course
2. View course modules
3. Start first lesson
4. Navigate through content blocks
5. Watch embedded video
6. Download PDF resource
7. Complete lesson
8. Verify progress updated
9. Navigate to next lesson
10. Return to previous lesson

**Expected Results:**
- Navigation intuitive
- All content renders correctly
- Video plays smoothly
- Downloads work
- Progress saves automatically

**Priority:** Critical

---

#### L4: Taking Assessment - Multiple Choice

**Tester:** Learner 2

**Steps:**
1. Start "Module 1 Quiz"
2. Review instructions and settings
3. Begin assessment
4. Answer multiple choice questions
5. Answer multiple select questions
6. Use "Review" feature to check answers
7. Flag questions for review
8. Submit assessment
9. View auto-graded results immediately
10. Review feedback

**Expected Results:**
- Assessment starts correctly
- Timer displays and counts down
- All question types display properly
- Submit button works
- Results show immediately
- Feedback displays correctly

**Priority:** Critical

---

#### L5: Taking Assessment - Advanced Types

**Tester:** Learner 3

**Steps:**
1. Start "Practical Skills Test"
2. Answer True/False questions
3. Type short answers
4. Write essay response
5. Upload file (Word doc)
6. Complete matching questions
7. Fill in the blank questions
8. Submit assessment
9. View partial results
10. Wait for manual grading

**Expected Results:**
- All question types work correctly
- File upload successful
- Essay editor functional
- Submission confirmed
- Partial results shown

**Priority:** Critical

---

#### L6: Assessment Retake

**Tester:** Learner 1

**Steps:**
1. View assessment results (score < 70%)
2. Click "Retake Assessment"
3. Review feedback from first attempt
4. Start new attempt
5. Complete assessment
6. Verify questions randomized
7. Submit second attempt
8. View improved score
9. Check attempts remaining

**Expected Results:**
- Retake option available (< max attempts)
- Questions randomized
- New attempt tracked separately
- Highest score recorded
- Attempts counter accurate

**Priority:** High

---

#### L7: Progress Tracking

**Tester:** Learner 2

**Steps:**
1. View dashboard
2. Check overall progress in courses
3. View completed vs. remaining lessons
4. Check time spent in courses
5. View assessment scores
6. See upcoming deadlines (if any)
7. View achievement badges/certificates

**Expected Results:**
- Progress percentages accurate
- All metrics display correctly
- Data updates in real-time
- Dashboard user-friendly

**Priority:** High

---

#### L8: Resource Downloads

**Tester:** Learner 3

**Steps:**
1. Navigate to course resources
2. Browse available downloads
3. Download PDF guide
4. Download Word template
5. Download PowerPoint presentation
6. Open downloaded files
7. Verify file integrity

**Expected Results:**
- All resources accessible
- Downloads complete successfully
- Files open correctly
- No corruption

**Priority:** High

---

#### L9: Mobile Responsiveness

**Tester:** Learner 1

**Device:** Smartphone (iOS or Android)

**Steps:**
1. Access site on mobile browser
2. Log in
3. Navigate dashboard
4. Open course
5. Complete lesson on mobile
6. Take assessment on mobile
7. Upload file from mobile
8. Download resource

**Expected Results:**
- Site responsive on mobile
- All features functional
- Touch interactions work
- Uploads work from mobile
- Downloads work

**Priority:** High

---

#### L10: Notifications

**Tester:** Learner 2

**Steps:**
1. Enroll in new course
2. Verify enrollment email received
3. Complete lesson
4. Check for progress notifications
5. Receive assessment graded notification
6. Receive course completion notification
7. Test notification preferences

**Expected Results:**
- All notification emails sent
- Emails contain correct information
- Links in emails work
- Preferences save correctly

**Priority:** Medium

---

#### L11: Certificate Download

**Tester:** Learner 3

**Steps:**
1. Complete all course requirements
2. Access certificates section
3. View earned certificate
4. Download certificate PDF
5. Verify certificate verification URL
6. Share certificate (social media integration)

**Expected Results:**
- Certificate available after completion
- PDF downloads correctly
- Verification URL works
- All details accurate on certificate

**Priority:** Medium

---

## Acceptance Criteria

### Functional Criteria

- [ ] All user registration and authentication flows work correctly
- [ ] RBAC (Role-Based Access Control) enforced properly
- [ ] Course creation wizard completes successfully
- [ ] All 8 assessment question types work correctly
- [ ] Auto-grading calculates scores accurately
- [ ] Manual grading interface functional
- [ ] Progress tracking updates in real-time
- [ ] File uploads work (with size and type validation)
- [ ] Email notifications sent reliably
- [ ] Certificate generation works
- [ ] Search and filter functions accurate
- [ ] Reports export successfully (Excel, PDF)

### Performance Criteria

- [ ] Page load time < 3 seconds (95th percentile)
- [ ] API response time < 500ms
- [ ] Assessment submission < 1 second
- [ ] File upload < 5 seconds for 10MB file
- [ ] Database queries < 100ms
- [ ] Supports 100 concurrent users without degradation

### Usability Criteria

- [ ] User satisfaction score > 4.0/5.0
- [ ] < 3 clicks to reach any major feature
- [ ] Intuitive navigation without training
- [ ] Consistent UI across all pages
- [ ] Helpful error messages
- [ ] Responsive design works on mobile

### Security Criteria

- [ ] No SQL injection vulnerabilities
- [ ] No XSS vulnerabilities
- [ ] CSRF protection on all POST requests
- [ ] Session management secure
- [ ] File upload validation enforced
- [ ] Rate limiting working
- [ ] HTTPS enforced

### Data Integrity Criteria

- [ ] No data loss during operations
- [ ] Progress saves correctly
- [ ] Scores calculate accurately
- [ ] Soft deletes work properly
- [ ] Foreign key constraints enforced
- [ ] Transactions prevent data corruption

---

## Bug Reporting

### Bug Priority Levels

| Priority | Definition | Response Time |
|----------|-----------|---------------|
| **Critical** | System crash, data loss, security issue | Fix immediately, block launch |
| **High** | Major feature broken, blocking user workflow | Fix within 4 hours |
| **Medium** | Feature partially broken, workaround available | Fix within 1 day |
| **Low** | Minor UI issue, cosmetic problem | Fix if time allows or defer |

### Bug Report Template

```markdown
**Bug ID:** [Auto-generated]
**Title:** [Brief description]
**Priority:** [Critical / High / Medium / Low]
**Reporter:** [Name]
**Date:** [YYYY-MM-DD]

**Steps to Reproduce:**
1. [Step 1]
2. [Step 2]
3. [Step 3]

**Expected Behavior:**
[What should happen]

**Actual Behavior:**
[What actually happened]

**Screenshots:**
[Attach screenshots if applicable]

**Environment:**
- Browser: [Chrome 120, Firefox 121, etc.]
- OS: [Windows 11, macOS 14, Ubuntu 22.04]
- Screen Resolution: [1920x1080]

**Additional Notes:**
[Any other relevant information]
```

### Bug Tracking

Use simple spreadsheet or GitHub Issues:

| ID | Title | Priority | Status | Assigned To | Date Reported | Date Fixed |
|----|-------|----------|--------|-------------|---------------|------------|
| 1 | Login fails with special characters | High | Fixed | Dev Team | 2025-01-10 | 2025-01-10 |
| 2 | Assessment timer doesn't start | Critical | Fixed | Dev Team | 2025-01-10 | 2025-01-10 |

---

## Sign-Off Procedure

### UAT Completion Checklist

- [ ] All test scenarios executed
- [ ] All critical bugs fixed and retested
- [ ] All high priority bugs fixed or documented workarounds
- [ ] Performance criteria met
- [ ] Security criteria verified
- [ ] User feedback collected and reviewed
- [ ] Test summary report completed

### Sign-Off Form

```markdown
# UAT Sign-Off Form

**Project:** Sci-Bono Training Management System
**UAT Period:** [Start Date] to [End Date]
**Environment:** Staging Server

## Test Results Summary

**Total Test Scenarios:** 30
**Scenarios Passed:** [Number]
**Scenarios Failed:** [Number]
**Critical Bugs Found:** [Number]
**Critical Bugs Fixed:** [Number]
**High Priority Bugs Found:** [Number]
**High Priority Bugs Fixed:** [Number]

## Performance Results

**Average Page Load Time:** [X seconds]
**Concurrent Users Tested:** [Number]
**System Stability:** [Pass/Fail]

## User Satisfaction

**Overall Rating:** [X.X / 5.0]
**Recommendation:** [Proceed to Production / Requires Additional Testing]

## Sign-Off

I hereby confirm that the Sci-Bono Training Management System has been tested and meets the acceptance criteria for production deployment.

**Name:** ___________________________
**Role:** ___________________________
**Signature:** ______________________
**Date:** ___________________________

**Comments:**
[Any additional comments or concerns]
```

---

## Post-UAT Activities

### After Successful UAT

1. **Document lessons learned**
   - What went well
   - What could be improved
   - Suggestions for future testing

2. **Update documentation**
   - Incorporate user feedback
   - Update guides based on UAT findings
   - Add FAQ entries for common issues

3. **Prepare for production deployment**
   - Schedule deployment window
   - Notify stakeholders
   - Prepare rollback plan
   - Brief support team

4. **User training sessions**
   - Schedule training for all user types
   - Provide recorded video tutorials
   - Distribute user guides

---

**Document Version:** 1.0
**Last Updated:** Sprint 6 - UAT Phase
**Next Review:** After UAT Completion
