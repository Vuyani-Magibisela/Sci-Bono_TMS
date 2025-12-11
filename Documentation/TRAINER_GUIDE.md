# Trainer Guide - Sci-Bono Training Management System

## Table of Contents

1. [Getting Started](#getting-started)
2. [Dashboard and Navigation](#dashboard-and-navigation)
3. [Creating Your First Course](#creating-your-first-course)
4. [Course Builder](#course-builder)
5. [Content Creation](#content-creation)
6. [Assessment Creation](#assessment-creation)
7. [Grading and Feedback](#grading-and-feedback)
8. [Managing Your Course Roster](#managing-your-course-roster)
9. [Progress Monitoring](#progress-monitoring)
10. [Best Practices](#best-practices)
11. [FAQs](#faqs)
12. [Quick Reference](#quick-reference)

---

## Getting Started

Welcome to the Sci-Bono Training Management System! This guide will help you create engaging courses, manage learners, and facilitate effective online learning.

### Your Role as a Trainer

As a trainer, you can:
- ✅ Create and publish courses
- ✅ Enroll learners
- ✅ Create assessments and quizzes
- ✅ Grade submissions
- ✅ Monitor learner progress
- ✅ Generate course reports

### First Login

**Step 1:** Go to https://training.sci-bono.co.za

**Step 2:** Enter your email and temporary password (sent to you)

**Step 3:** Create a new password when prompted

**Step 4:** Complete your profile:
- Upload profile photo
- Add bio/description
- Set notification preferences

---

## Dashboard and Navigation

### Trainer Dashboard

Your dashboard shows:

**Quick Stats:**
- Your courses (total and published)
- Total learners enrolled
- Assessments pending grading
- Recent activity

**Quick Actions:**
- Create New Course
- View My Courses
- Grading Queue
- Course Reports

**Main Menu:**
- **Courses** - View all your courses
- **Grading** - Pending assessments to grade
- **Roster** - View all enrolled learners
- **Reports** - Progress and performance analytics
- **Resources** - Upload and manage course materials

---

## Creating Your First Course

### Planning Your Course

Before you start building, plan:

1. **Learning Objectives** - What will learners achieve?
2. **Course Structure** - How many modules/lessons?
3. **Assessment Strategy** - How will you measure learning?
4. **Required Resources** - What materials do learners need?
5. **Time Commitment** - How long will it take?

**Example Course Outline:**
```
Course: Introduction to Microsoft Excel
├── Module 1: Getting Started (3 lessons, 2 hours)
│   ├── Lesson 1: Excel Interface
│   ├── Lesson 2: Basic Data Entry
│   └── Lesson 3: Formatting Basics
├── Module 2: Formulas and Functions (3 lessons, 3 hours)
│   ├── Lesson 4: Basic Formulas
│   ├── Lesson 5: Common Functions
│   └── Lesson 6: Cell References
└── Assessment: Module 1 Quiz
```

### Creating a Course

**Step 1: Basic Information**

Navigate to **Courses** → **Create New Course**

Fill in:
- **Title** - Clear, descriptive (e.g., "Computer Literacy for Educators")
- **Course Code** - Unique identifier (e.g., "CLE-101")
- **Description** - What learners will learn (2-3 paragraphs)
- **Category** - Select from list (IT Skills, Teaching Methods, etc.)
- **Duration** - Estimated hours to complete
- **Difficulty Level** - Beginner, Intermediate, Advanced
- **Thumbnail** - Upload eye-catching image (1200x630px recommended)

**Step 2: Click "Create Course"**

Your course is now in **Draft** status - visible only to you.

---

## Course Builder

### Understanding the Interface

**Left Panel - Course Structure:**
- Lists all modules
- Drag to reorder
- Click to expand/collapse

**Center Panel - Content Editor:**
- Add/edit lesson content
- Rich text editor
- Media embedding

**Right Panel - Settings:**
- Lesson settings
- Prerequisites
- Resources

### Adding Modules

Modules are the main sections of your course.

**Step 1:** Click **Add Module**

**Step 2:** Enter:
- Module title (e.g., "Introduction to Word Processing")
- Description (brief overview)
- Order (modules can be reordered by dragging)

**Step 3:** Click **Save**

**Best Practice:** Aim for 3-6 modules per course, each covering a distinct topic.

### Adding Lessons

Lessons are the individual learning units within modules.

**Step 1:** Select a module

**Step 2:** Click **Add Lesson**

**Step 3:** Choose lesson type:
- **Text/HTML** - Written content with formatting
- **Video** - Embedded video or upload
- **PDF** - Document viewer
- **External Link** - Link to external resource
- **Interactive** - Embedded H5P content (future)

**Step 4:** Add content (see Content Creation section)

**Step 5:** Set lesson settings:
- Estimated time (e.g., "15 minutes")
- Required/Optional
- Prerequisites (must complete other lessons first)

### Reordering Content

**To Reorder Modules:**
- Drag module up/down in left panel

**To Reorder Lessons:**
- Drag lesson within module list

**To Move Lesson to Different Module:**
- Drag lesson to target module

Changes save automatically.

---

## Content Creation

### Text Lessons

Use the rich text editor to create engaging content:

**Formatting Options:**
- **Bold**, *Italic*, <u>Underline</u>
- Headings (H1, H2, H3)
- Bullet lists
- Numbered lists
- Block quotes
- Code blocks

**Adding Media:**
1. Click **Insert Image**
2. Upload or provide URL
3. Add alt text (for accessibility)
4. Set alignment and size

**Best Practices:**
- Use headings to organize content
- Keep paragraphs short (3-4 sentences)
- Use bullet points for lists
- Add images to break up text
- Include examples and real-world applications

### Video Lessons

**Option 1: Upload Video**
1. Click **Upload Video**
2. Select file (MP4 recommended, max 500MB)
3. Wait for processing
4. Add title and description

**Option 2: Embed YouTube/Vimeo**
1. Click **Embed Video**
2. Paste video URL
3. Video automatically embeds

**Best Practices:**
- Keep videos short (5-10 minutes)
- Add transcript or captions
- Test video playback before publishing
- Use clear audio and visuals

### PDF Documents

**Uploading PDFs:**
1. Click **Add PDF**
2. Upload file (max 50MB)
3. PDF displays in embedded viewer

**Use Cases:**
- Handouts and worksheets
- Reference materials
- Slides from presentations
- Reading assignments

### External Links

**Adding External Resources:**
1. Click **Add External Link**
2. Enter URL and title
3. Choose: Open in new tab or embedded

**Use Cases:**
- Link to external tools (Google Docs, Padlet)
- Reference websites
- Interactive simulations
- Related articles

---

## Assessment Creation

### Assessment Types

**Quiz** - Multiple choice, true/false, short answer
**Exam** - Comprehensive assessment with time limit
**Assignment** - File upload or essay submission
**Survey** - Feedback collection (not graded)

### Creating an Assessment

**Step 1:** Navigate to course → **Assessments** → **Create Assessment**

**Step 2:** Basic Settings
- **Title** - e.g., "Module 1 Quiz"
- **Type** - Quiz/Exam/Assignment
- **Description** - Instructions for learners

**Step 3:** Assessment Settings
- **Time Limit** - Minutes allowed (0 = unlimited)
- **Max Attempts** - How many tries? (1-5 or unlimited)
- **Passing Score** - Percentage to pass (typically 70%)
- **Show Correct Answers** - After submission? After grading?
- **Shuffle Questions** - Randomize order?
- **Shuffle Options** - Randomize answer choices?

**Step 4:** Availability
- **Available From** - Start date/time
- **Available Until** - End date/time (optional)
- **Prerequisites** - Required lessons/assessments

**Step 5:** Click **Create Assessment**

### Adding Questions

The system supports 8 question types:

#### 1. Multiple Choice (Single Answer)

**Use When:** One correct answer

**Creating:**
1. Click **Add Question** → **Multiple Choice**
2. Enter question text
3. Add options (2-6 choices)
4. Mark one as correct
5. Set points (typically 1-5)
6. Add explanation (optional, shown after submission)

**Example:**
```
Question: What does CPU stand for?
○ Central Processing Unit [✓ Correct]
○ Computer Personal Unit
○ Central Program Utility
○ Central Peripheral Unit

Points: 2
Explanation: CPU stands for Central Processing Unit,
often called the "brain" of the computer.
```

#### 2. Multiple Select (Multiple Answers)

**Use When:** Multiple correct answers

**Creating:**
1. Select **Multiple Select**
2. Add options
3. Mark multiple as correct
4. Enable partial credit (optional)

**Example:**
```
Question: Which of these are input devices? (Select all)
☑ Keyboard [✓]
☑ Mouse [✓]
☐ Monitor
☑ Scanner [✓]
☐ Printer

Points: 4 (1 point per correct selection)
Partial Credit: Yes
```

#### 3. True/False

**Use When:** Binary choice

**Example:**
```
Question: The Internet and the World Wide Web are
the same thing.
○ True
● False [✓]

Points: 1
```

#### 4. Short Answer

**Use When:** Brief text response

**Settings:**
- Accepted answers (comma-separated)
- Case sensitive? Yes/No
- Auto-grade or manual review

**Example:**
```
Question: What Excel function calculates the average?
Accepted Answers: AVERAGE, =AVERAGE(), average
Case Sensitive: No
Auto-grade: Yes

Points: 2
```

#### 5. Essay

**Use When:** Detailed written response

**Settings:**
- Minimum word count
- Maximum word count
- Rich text editor? Yes/No

**Note:** Always requires manual grading

**Example:**
```
Question: Describe three ways technology can enhance
classroom learning. Provide specific examples from
your teaching experience.

Min Words: 100
Max Words: 300
Points: 15
```

#### 6. File Upload

**Use When:** Document/project submission

**Settings:**
- Allowed file types (PDF, DOC, XLSX, etc.)
- Maximum file size (MB)
- Number of files allowed

**Example:**
```
Question: Upload your completed Excel budget spreadsheet.
Allowed Types: XLSX, XLS
Max Size: 10 MB
Max Files: 1

Points: 20
```

#### 7. Matching

**Use When:** Pairing items

**Creating:**
1. Add left column items
2. Add right column items
3. System shuffles right column

**Example:**
```
Match the Excel function to its purpose:
SUM          → Counts cells with numbers
AVERAGE      → Adds numbers
COUNT        → Finds average
MAX          → Returns largest value

Points: 8 (2 per correct match)
```

#### 8. Fill in the Blank

**Use When:** Completing sentences

**Creating:**
1. Write statement with blanks marked as [blank]
2. Add accepted answers for each blank

**Example:**
```
Question: The [blank] key is used to delete
characters to the left of the cursor, while the
[blank] key deletes to the right.

Blank 1: Backspace, backspace, BACKSPACE
Blank 2: Delete, delete, DELETE, Del

Points: 4
```

### Question Bank

Reuse questions across assessments:

**To Add to Question Bank:**
1. Create question in assessment
2. Click **Save to Question Bank**
3. Add category and tags

**To Import from Question Bank:**
1. In assessment, click **Import from Bank**
2. Filter by category/tags
3. Select questions
4. Click **Import**

---

## Grading and Feedback

### Auto-Grading

These question types are auto-graded:
- Multiple Choice
- Multiple Select
- True/False
- Short Answer (if accepted answers provided)
- Matching
- Fill in the Blank

**Learners see results immediately after submission.**

### Manual Grading

These require manual grading:
- Essay
- File Upload
- Short Answer (if manual review enabled)

### Grading Workflow

**Step 1:** Navigate to **Grading** → **Pending**

You'll see list of submissions waiting for review.

**Step 2:** Click on submission to grade

**Grading Interface Shows:**
- Learner name
- Submission date/time
- Questions and responses
- Grading rubric (if created)

**Step 3:** Grade each question
- Enter points (0 to maximum)
- Add feedback comments
- Mark correct/incorrect

**Step 4:** Overall Feedback
- Add general comments
- Highlight strengths
- Suggest improvements

**Step 5:** Click **Save Grade**

**Step 6:** Release grades (or release all at once later)

### Effective Feedback

**Be Specific:**
❌ "Good job"
✅ "Your analysis of the data shows strong understanding of Excel functions."

**Be Constructive:**
❌ "Wrong answer"
✅ "This answer is partially correct. Remember to include error handling in your formula."

**Be Timely:**
- Grade within 48 hours when possible
- Set expectations for grading turnaround

**Be Encouraging:**
- Acknowledge effort and progress
- Provide actionable next steps

### Grading Rubrics

Create rubrics for consistent grading:

**Step 1:** Assessment → **Create Rubric**

**Step 2:** Define criteria:
```
Essay Rubric Example:
- Content (40 points) - Addresses all parts of question
- Organization (30 points) - Clear structure, logical flow
- Evidence (20 points) - Specific examples provided
- Grammar (10 points) - Proper spelling and grammar
```

**Step 3:** Use rubric when grading
- Click criteria to assign points
- Add comments per criterion

---

## Managing Your Course Roster

### Viewing Enrollments

Navigate to **Course** → **Roster**

**Roster Table Shows:**
- Learner name and email
- Enrollment date
- Progress percentage
- Last activity
- Status

**Filter Options:**
- Status (Active/Completed/Dropped)
- Progress range (0-25%, 26-50%, etc.)
- Last activity (Active, At-risk, Inactive)

### Enrolling Learners

**Single Enrollment:**
1. Click **Enroll Learner**
2. Search by name or email
3. Select user
4. Click **Enroll**

**Bulk Enrollment:**
1. Click **Bulk Enroll**
2. Upload CSV or select multiple users
3. Review and confirm
4. Learners receive notification email

**Enrollment Settings:**
- Send welcome email? Yes/No
- Set custom enrollment date
- Add personal message

### Managing Enrolled Learners

**View Progress Details:**
1. Click on learner name
2. See completed/incomplete lessons
3. View assessment scores
4. Check time spent

**Send Message:**
1. Select learner(s)
2. Click **Send Message**
3. Choose template or write custom
4. Send

**Unenroll Learner:**
1. Select learner
2. Click **Unenroll**
3. Choose: Keep progress or delete data
4. Confirm

**Extension/Deadline:**
1. Select learner
2. Click **Extend Deadline**
3. Set new date
4. Learner receives notification

---

## Progress Monitoring

### Individual Progress

**Progress Dashboard Shows:**
- Completion percentage
- Lessons completed
- Assessments completed
- Total time spent
- Last activity
- Average score

**Identifying At-Risk Learners:**
- No activity in 7+ days
- Low assessment scores (< 60%)
- Not progressing (stuck on same lesson)
- Not accessing resources

**Intervention Strategies:**
- Send reminder email
- Offer one-on-one support
- Provide additional resources
- Extend deadline

### Class Progress

**Analytics Dashboard:**
- Overall completion rate
- Average time to completion
- Assessment score distribution
- Most/least engaged lessons

**Reports:**
- Export to Excel
- Share with management
- Track trends over time

---

## Best Practices

### Course Design

✅ **Do:**
- Start with clear learning objectives
- Use varied content types (text, video, activities)
- Break content into digestible chunks
- Include real-world examples
- Provide practice opportunities

❌ **Don't:**
- Overwhelm with too much content
- Use long text-heavy lessons
- Skip learning objectives
- Create courses longer than 20 hours
- Use low-quality videos/images

### Assessment Design

✅ **Do:**
- Align with learning objectives
- Use varied question types
- Provide clear instructions
- Give immediate feedback when possible
- Allow reasonable time limits

❌ **Don't:**
- Make assessments too easy or too hard
- Use trick questions
- Grade without feedback
- Have unclear scoring criteria
- Make all-or-nothing assessments

### Learner Engagement

✅ **Do:**
- Respond to questions promptly
- Celebrate milestones
- Provide personalized feedback
- Encourage peer interaction
- Share success stories

❌ **Don't:**
- Ignore inactive learners
- Use generic feedback
- Be unavailable for extended periods
- Overcomplicate instructions

---

## FAQs

**Q: Can I edit a course after learners are enrolled?**
A: Yes, but be cautious. Changes to assessments or removing content can affect enrolled learners. Best practice: duplicate course for major changes.

**Q: How do I know if my course is ready to publish?**
A: Use this checklist:
- [ ] All lessons have content
- [ ] At least one assessment per module
- [ ] Resources uploaded
- [ ] Preview tested
- [ ] Learning objectives clear
- [ ] Estimated time set

**Q: Can learners retake assessments?**
A: Yes, if you set "Max Attempts" > 1. System can show highest score or most recent.

**Q: How do I grade partial credit for multiple select?**
A: Enable "Partial Credit" when creating question. System awards points proportionally (e.g., 2 of 4 correct = 50%).

**Q: Can I copy questions between assessments?**
A: Yes! Save questions to Question Bank, then import to other assessments.

**Q: What if a learner misses a deadline?**
A: You can extend individual deadlines or allow late submissions.

**Q: How do I backup my course?**
A: Use **Export Course** feature. Creates ZIP file with all content.

**Q: Can I co-teach with another trainer?**
A: Yes! Add them as co-trainer in course settings. Both can edit and grade.

---

## Quick Reference

### Keyboard Shortcuts

| Action | Shortcut |
|--------|----------|
| Save | Ctrl + S |
| Preview | Ctrl + P |
| Add lesson | Ctrl + L |
| Add question | Ctrl + Q |
| Search | Ctrl + F |

### Recommended Course Structure

| Course Length | Modules | Lessons per Module | Assessments |
|---------------|---------|-------------------|-------------|
| 5 hours | 2-3 | 3-4 | 3-4 |
| 10 hours | 3-4 | 3-4 | 4-6 |
| 20 hours | 4-6 | 3-4 | 6-8 |

### Question Type Quick Guide

| Question Type | Auto-Grade? | Use For | Points Range |
|--------------|-------------|---------|--------------|
| Multiple Choice | ✅ | Knowledge recall | 1-5 |
| Multiple Select | ✅ | Multiple facts | 2-10 |
| True/False | ✅ | Quick checks | 1 |
| Short Answer | ✅/❌ | Key terms | 1-5 |
| Essay | ❌ | Analysis | 10-20 |
| File Upload | ❌ | Projects | 10-50 |
| Matching | ✅ | Relationships | 4-12 |
| Fill Blank | ✅ | Completion | 2-8 |

---

## Support

**Need Help?**
- **Email:** support@sci-bono.co.za
- **Phone:** +27 11 639 8400
- **Help Center:** /help
- **Video Tutorials:** /help/videos

**Feedback:**
We value your input! Submit feature requests and bug reports to: feedback@sci-bono.co.za

---

**Document Version:** 1.0
**Last Updated:** Sprint 6 - 2024
**Author:** Sci-Bono IT Team

Happy Teaching! 📚
