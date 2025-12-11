# System Administrator Guide - Sci-Bono Training Management System

## Table of Contents

1. [Introduction](#introduction)
2. [Dashboard Overview](#dashboard-overview)
3. [User Management](#user-management)
4. [Organization Management](#organization-management)
5. [Course Management](#course-management)
6. [Enrollment Management](#enrollment-management)
7. [Reporting and Analytics](#reporting-and-analytics)
8. [System Configuration](#system-configuration)
9. [Troubleshooting](#troubleshooting)
10. [Best Practices](#best-practices)

---

## Introduction

This guide is designed for System Administrators and Organization Managers responsible for the day-to-day operation of the Sci-Bono Training Management System.

### User Roles

| Role | Permissions | Typical Users |
|------|-------------|---------------|
| **Super Admin** | Full system access | IT administrators |
| **Admin** | Manage all organizations, users, courses | Sci-Bono managers |
| **Organization Manager** | Manage own organization | School principals, program coordinators |
| **Trainer** | Create courses, manage enrollments, grade assessments | Teachers, facilitators |
| **Learner** | Access enrolled courses, take assessments | Students, trainees |

### Accessing the System

**URL:** https://training.sci-bono.co.za
**Admin Login:** Use credentials provided during setup

---

## Dashboard Overview

### Admin Dashboard

Upon login, administrators see:

**Key Metrics (Top Cards):**
- Total Users
- Active Courses
- Total Enrollments
- Completion Rate

**Quick Actions:**
- Create User
- Create Course
- Bulk Enroll
- View Reports

**Recent Activity:**
- New enrollments
- Course completions
- Assessment submissions
- User registrations

**Navigation Menu:**
- Dashboard
- Users
- Organizations
- Courses
- Enrollments
- Reports
- Settings

---

## User Management

### Creating a New User

**Step 1:** Navigate to **Users** → **Create New User**

**Step 2:** Fill in user details:
- **Email** (required, must be unique)
- **First Name** (required)
- **Last Name** (required)
- **Role** (select from dropdown)
- **Organization** (select if applicable)
- **Status** (Active/Inactive)

**Step 3:** Click **Create User**

The system will:
- Generate a temporary password
- Send welcome email with login credentials
- Require password change on first login

### Editing Users

**Step 1:** Navigate to **Users** → Find user → Click **Edit**

**Editable Fields:**
- Name
- Email
- Role
- Organization
- Status (Active/Inactive/Suspended)

**Note:** Changing email requires email verification.

### User Roles and Permissions

**To Change User Role:**
1. Navigate to **Users** → Select user
2. Click **Edit**
3. Select new role from dropdown
4. Click **Save**

**Role Permissions Matrix:**

| Permission | Super Admin | Admin | Org Manager | Trainer | Learner |
|------------|-------------|-------|-------------|---------|---------|
| Create Users | ✓ | ✓ | ✓ (own org) | ✗ | ✗ |
| Delete Users | ✓ | ✓ | ✓ (own org) | ✗ | ✗ |
| Create Courses | ✓ | ✓ | ✓ | ✓ | ✗ |
| Delete Courses | ✓ | ✓ | ✓ (own) | ✓ (own) | ✗ |
| Enroll Users | ✓ | ✓ | ✓ | ✓ | ✗ |
| View All Reports | ✓ | ✓ | ✓ (own org) | ✓ (own courses) | ✗ |
| System Settings | ✓ | ✗ | ✗ | ✗ | ✗ |

### Bulk User Import

**Step 1:** Navigate to **Users** → **Bulk Import**

**Step 2:** Download CSV template

**Step 3:** Fill in user details:
```csv
email,first_name,last_name,role,organization_code
john.doe@school.com,John,Doe,learner,SCH-001
jane.smith@school.com,Jane,Smith,learner,SCH-001
```

**Step 4:** Upload CSV file

**Step 5:** Review preview and click **Import**

The system will:
- Validate all entries
- Skip duplicates (by email)
- Create valid users
- Send welcome emails
- Show import summary

**CSV Format Requirements:**
- UTF-8 encoding
- Header row required
- Valid email addresses
- Valid role names: super_admin, admin, organization_manager, trainer, learner

### Deactivating Users

**Temporary Deactivation:**
1. Navigate to **Users** → Select user
2. Click **Edit**
3. Change status to **Inactive**
4. User cannot login but data is preserved

**Permanent Deletion:**
1. Navigate to **Users** → Select user
2. Click **Delete**
3. Confirm deletion
4. **Warning:** This is irreversible and removes all user data

**Best Practice:** Use **Inactive** status instead of deletion to preserve historical data.

### Password Reset

**Admin-Initiated Reset:**
1. Navigate to **Users** → Select user
2. Click **Reset Password**
3. System generates temporary password
4. Email sent to user
5. User must change password on next login

**User Self-Service Reset:**
- Users can use "Forgot Password" on login page
- Receive reset link via email
- Link expires after 1 hour

---

## Organization Management

### Creating an Organization

**Step 1:** Navigate to **Organizations** → **Create Organization**

**Step 2:** Enter details:
- **Name** (e.g., "Johannesburg District School A")
- **Code** (unique, e.g., "JHB-DSA")
- **Description** (optional)
- **Contact Email**
- **Phone Number**
- **Address**

**Step 3:** Click **Create**

### Organization Settings

**Branding:**
- Upload organization logo
- Set primary color
- Customize email templates

**Enrollment Settings:**
- Auto-enrollment rules
- Approval requirements
- Default course visibility

**Reporting:**
- Enable/disable specific reports
- Set report recipients
- Schedule automated reports

### Assigning Organization Manager

**Step 1:** Create/edit user
**Step 2:** Set role to "Organization Manager"
**Step 3:** Assign to organization

**Manager Capabilities:**
- View all users in organization
- Enroll organization users
- View organization reports
- Cannot access other organizations

### Multi-Organization Setup

For schools or districts managing multiple entities:

1. Create parent organization
2. Create child organizations
3. Assign hierarchical structure
4. Set up cross-organization reporting

**Example Structure:**
```
Gauteng Education District
├── School A
├── School B
└── School C
```

---

## Course Management

### Course Lifecycle

**States:**
1. **Draft** - Being created, not visible to learners
2. **Published** - Available for enrollment
3. **Archived** - Completed, read-only access

### Creating a Course

**Basic Information:**
1. Navigate to **Courses** → **Create Course**
2. Fill in:
   - Title
   - Course Code (unique)
   - Description
   - Category
   - Duration (hours)
   - Difficulty Level
   - Thumbnail image

**Course Structure:**
3. Add Modules (sections)
4. Add Lessons to each module
5. Add Assessments
6. Add Resources

**Publishing:**
7. Preview course
8. Click **Publish** when ready

### Course Builder Interface

**Left Sidebar:**
- Module list
- Drag-to-reorder
- Add/delete modules

**Center Panel:**
- Lesson editor
- Content blocks (text, video, image, file)
- Rich text formatting

**Right Sidebar:**
- Lesson settings
- Resources
- Prerequisites

### Managing Course Content

**Adding Lessons:**
1. Select module
2. Click **Add Lesson**
3. Choose lesson type:
   - Text/HTML
   - Video
   - PDF
   - External Link
   - Interactive Activity
4. Enter content
5. Set duration estimate

**Adding Resources:**
1. Click **Resources** tab
2. Upload files (PDF, Word, Excel, etc.)
3. Add title and description
4. Link to specific lessons (optional)

**Adding Assessments:**
See [Assessment Creation](#assessment-creation) section

### Course Settings

**Enrollment Settings:**
- Open enrollment vs. approval required
- Enrollment capacity
- Prerequisites
- Enrollment deadline

**Completion Settings:**
- Required lessons
- Required assessments
- Minimum passing score
- Certificate generation

**Visibility:**
- Public (all users)
- Organization only
- Specific users/groups
- Private (invitation only)

### Duplicating Courses

**Use Case:** Create similar courses quickly

**Steps:**
1. Navigate to course
2. Click **Duplicate**
3. Modify duplicated course
4. Publish when ready

**What's Duplicated:**
- All modules and lessons
- Assessment templates (not submissions)
- Resources
- Settings

**Not Duplicated:**
- Enrollments
- Progress data
- Assessment submissions

---

## Enrollment Management

### Manual Enrollment

**Single User:**
1. Navigate to **Courses** → Select course → **Enrollments**
2. Click **Enroll User**
3. Search for user
4. Select enrollment date
5. Click **Enroll**

### Bulk Enrollment

**Step 1:** Navigate to course → **Bulk Enroll**

**Step 2:** Select users:
- Search by name/email
- Filter by organization
- Select all matching
- Or upload CSV

**Step 3:** Review and confirm

**Step 4:** Send enrollment notifications

### Course Roster

**View All Enrollments:**
Navigate to **Course** → **Roster**

**Roster Table Shows:**
- Learner name
- Email
- Enrollment date
- Progress percentage
- Last activity
- Status (Active/Completed/Dropped)

**Actions Available:**
- View detailed progress
- Send reminder email
- Unenroll user
- Export roster to Excel

### Monitoring Progress

**Individual Progress:**
1. Click on learner name in roster
2. View:
   - Modules completed
   - Lessons completed
   - Time spent
   - Assessment scores
   - Last activity timestamp

**Class Progress:**
- Progress distribution chart
- Average completion rate
- Time to completion
- At-risk learners (no activity in 7 days)

### Managing Enrollments

**Unenrolling Users:**
1. Find enrollment in roster
2. Click **Unenroll**
3. Confirm action
4. **Note:** Progress data is preserved but user loses access

**Changing Enrollment Status:**
- Active → Completed (manual completion)
- Active → Suspended (temporary access removal)
- Suspended → Active (restore access)
- Any → Dropped (user withdrew)

---

## Reporting and Analytics

### Available Reports

**1. Enrollment Report**
- Total enrollments
- New enrollments (this month)
- Completion rate
- Drop rate
- Trend analysis

**2. Course Performance Report**
- Average completion time
- Assessment pass rate
- Most popular courses
- Least engaged courses

**3. User Activity Report**
- Active users
- Inactive users (no login in 30 days)
- Average login frequency
- Peak usage times

**4. Assessment Report**
- Average scores by course
- Question difficulty analysis
- Most missed questions
- Grading workload

**5. Organization Report** (for org managers)
- Enrollment summary
- Completion rates
- Top performers
- Progress tracking

### Generating Reports

**Step 1:** Navigate to **Reports**

**Step 2:** Select report type

**Step 3:** Set parameters:
- Date range
- Organization filter
- Course filter
- User group filter

**Step 4:** Choose format:
- View online
- Export to Excel
- Export to PDF
- Schedule email delivery

**Step 5:** Click **Generate**

### Scheduled Reports

**Set Up Automated Reports:**
1. Navigate to **Reports** → **Schedule**
2. Select report type
3. Set frequency (daily, weekly, monthly)
4. Add email recipients
5. Click **Save**

**Example Schedules:**
- Weekly enrollment summary (every Monday)
- Monthly completion report (1st of month)
- Daily at-risk learner alert

### Dashboard Analytics

**Real-Time Metrics:**
- Current active users
- Assessments in progress
- Today's completions
- Server health status

**Charts and Graphs:**
- Enrollment trend (line chart)
- Course category distribution (pie chart)
- Completion rate by course (bar chart)
- User growth over time (area chart)

---

## System Configuration

### Email Settings

**Navigate to:** Settings → Email Configuration

**SMTP Settings:**
- Mail Host (e.g., smtp.gmail.com)
- Mail Port (587 for TLS)
- Username
- Password
- Encryption (TLS/SSL)
- From Address
- From Name

**Email Templates:**
- Welcome email
- Password reset
- Enrollment notification
- Course completion
- Assessment graded

**Customization:**
- Edit subject lines
- Modify email body (HTML)
- Insert variables: {user_name}, {course_title}, etc.

### General Settings

**System Name:**
- Application name
- Support email
- Contact phone

**Regional Settings:**
- Timezone: Africa/Johannesburg
- Date format: DD/MM/YYYY
- Language: English (South African)

**Session Settings:**
- Session timeout (120 minutes default)
- Concurrent logins allowed
- Remember me duration

### Security Settings

**Password Policy:**
- Minimum length (8 characters)
- Require uppercase
- Require numbers
- Require special characters
- Password expiration (90 days)

**Two-Factor Authentication:**
- Enable/disable 2FA
- Require for admins
- Optional for users

**Rate Limiting:**
- Login attempts (5 per 5 minutes)
- Password reset requests (3 per 10 minutes)
- API requests (60 per minute)

### File Upload Settings

**Allowed File Types:**
- Documents: PDF, DOC, DOCX, XLS, XLSX, PPT, PPTX
- Images: JPG, PNG, GIF
- Videos: MP4, AVI, MOV
- Archives: ZIP, RAR

**Size Limits:**
- Per file: 100MB
- Per user quota: 1GB
- Total system quota: unlimited (or set limit)

**Storage:**
- Local filesystem (current)
- AWS S3 (future)
- Azure Blob (future)

### Maintenance Mode

**Enabling Maintenance Mode:**
1. Navigate to **Settings** → **Maintenance**
2. Click **Enable Maintenance Mode**
3. Set custom message for users
4. Add estimated downtime

**Accessing in Maintenance:**
- Admins can still login
- Users see maintenance message
- Scheduled tasks still run

**Disabling:**
1. Click **Disable Maintenance Mode**
2. System returns to normal

---

## Troubleshooting

### Common Issues

**Issue: User cannot login**

**Troubleshoot:**
1. Check if account is active (not suspended/inactive)
2. Verify email address is correct
3. Check if password reset is needed
4. Review login attempt logs for account lockout
5. Clear browser cache/cookies

**Solution:**
- Reset password
- Activate account if inactive
- Remove account lockout if present

---

**Issue: Emails not sending**

**Troubleshoot:**
1. Check SMTP settings in **Settings** → **Email**
2. Test email connection
3. Check email queue/logs
4. Verify firewall allows outbound port 587/465
5. Check spam folder

**Solution:**
- Update SMTP credentials
- Switch email provider
- Check email logs: `storage/logs/email.log`

---

**Issue: Slow performance**

**Troubleshoot:**
1. Check server load (contact IT)
2. Review database query performance
3. Check file storage usage
4. Review user activity logs

**Solution:**
- Optimize database queries
- Clear old logs
- Archive completed courses
- Upgrade server resources

---

**Issue: File upload fails**

**Troubleshoot:**
1. Check file size (under 100MB?)
2. Check file type (allowed?)
3. Verify storage permissions
4. Check disk space

**Solution:**
- Compress large files
- Convert to allowed format
- Contact IT if permissions issue
- Free up disk space

---

## Best Practices

### User Management

✅ **Do:**
- Use organization structure for better management
- Regularly review inactive users
- Enforce strong password policy
- Send welcome emails for new users
- Use bulk import for large user sets

❌ **Don't:**
- Create duplicate accounts
- Share admin credentials
- Delete users (use inactive status)
- Bypass email verification
- Use weak passwords

### Course Management

✅ **Do:**
- Test course before publishing
- Use consistent naming conventions
- Add clear instructions for learners
- Include estimated time for each lesson
- Provide course prerequisites

❌ **Don't:**
- Publish incomplete courses
- Change course structure after enrollment
- Delete published courses (archive instead)
- Exceed recommended course length (20 hours)

### Enrollment Management

✅ **Do:**
- Monitor enrollment capacity
- Send enrollment confirmations
- Track progress regularly
- Reach out to inactive learners
- Set realistic completion deadlines

❌ **Don't:**
- Over-enroll courses
- Unenroll users without notice
- Ignore low engagement rates
- Force enrollment without consent

### Reporting

✅ **Do:**
- Schedule regular reports
- Share insights with stakeholders
- Use data for decision-making
- Archive old reports
- Export data for analysis

❌ **Don't:**
- Ignore negative trends
- Over-rely on single metrics
- Share sensitive data publicly
- Delete historical data

### System Maintenance

✅ **Do:**
- Perform regular backups
- Monitor system logs
- Update documentation
- Test new features in staging
- Communicate planned downtime

❌ **Don't:**
- Make changes without backup
- Ignore error logs
- Update production without testing
- Change settings without documentation

---

## Quick Reference

### Keyboard Shortcuts

| Action | Shortcut |
|--------|----------|
| Global search | Ctrl + K |
| Create new user | Alt + N |
| Dashboard | Alt + D |
| Reports | Alt + R |
| Settings | Alt + S |

### Common Tasks Checklist

**Weekly Tasks:**
- [ ] Review new enrollments
- [ ] Check system health
- [ ] Review support tickets
- [ ] Monitor course progress

**Monthly Tasks:**
- [ ] Generate performance reports
- [ ] Review user activity
- [ ] Audit user permissions
- [ ] Clean up inactive accounts
- [ ] Review storage usage

**Quarterly Tasks:**
- [ ] Backup verification test
- [ ] Security audit
- [ ] Review and update documentation
- [ ] System performance review

---

## Support and Resources

**Technical Support:**
- Email: support@sci-bono.co.za
- Phone: +27 11 639 8400
- Hours: Monday-Friday, 8:00-17:00 SAST

**Resources:**
- Video tutorials: /help/videos
- Knowledge base: /help/kb
- User forum: /community
- API documentation: /docs/api

**Emergency Contact:**
- System downtime: emergency@sci-bono.co.za
- Security incidents: security@sci-bono.co.za

---

**Document Version:** 1.0
**Last Updated:** Sprint 6 - 2024
**Author:** Sci-Bono IT Team
