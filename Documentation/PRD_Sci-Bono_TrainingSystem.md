**Product Requirements Document (PRD)**

**Sci-Bono Training Management System (TMS)**

**Document Information**

| **Field** | **Value** |
| --- | --- |
| **Document Version** | 1.0 |
| **Date** | November 28, 2025 |
| **Author** | Vuks Shabe, Programs Developer |
| **Department** | ICT & Youth Development |
| **Status** | Draft |

**Table of Contents**

- [Executive Summary](#1-executive-summary)
- [Product Vision & Objectives](#2-product-vision--objectives)
- [User Personas & Roles](#3-user-personas--roles)
- [Functional Requirements](#4-functional-requirements)
- [Non-Functional Requirements](#5-non-functional-requirements)
- [Technical Architecture](#6-technical-architecture)
- [Database Design](#7-database-design)
- [Security Requirements](#8-security-requirements)
- [UI/UX Specifications](#9-uiux-specifications)
- [Integration Requirements](#10-integration-requirements)
- [Deployment & Infrastructure](#11-deployment--infrastructure)
- [Success Metrics & KPIs](#12-success-metrics--kpis)
- [Project Timeline](#13-project-timeline)
- [Risks & Mitigations](#14-risks--mitigations)
- [Appendices](#15-appendices)

**1\. Executive Summary**

**1.1 Purpose**

The Sci-Bono Training Management System (TMS) is a web-based learning management platform designed to host, manage, and deliver training programs for both internal trainer development (Train-the-Trainer programs) and external organizational clients seeking ICT and 4IR skills training services.

**1.2 Background**

The ICT & Youth Development Department at Sci-Bono Discovery Centre delivers multiple training programs including:

- Dell Solar Lab Trainers Training (Computer Literacy, Scratch, 3D Design, Robotics)
- Youth Development Program (YDP)
- Multi-Certification Skills Program (MCSP)
- Intel AI for Youth
- Cisco Networking Academy programs
- Digital Skills / End User Computing

Currently, training coordination relies on manual processes and disparate systems. A unified platform will streamline program delivery, improve tracking, and enable scalable service offerings to external organizations.

**1.3 Scope**

**In Scope:**

- Course content management and delivery
- User management (learners, trainers, administrators, organizations)
- Assessment and certification tracking
- Progress monitoring and reporting
- Organization/client management for B2B services
- Face-to-face and remote training session scheduling
- Resource and material distribution
- Certificate generation

**Out of Scope (Phase 1):**

- Live video conferencing (integration with external tools only)
- E-commerce/payment processing (manual invoicing initially)
- Mobile native applications (responsive web only)
- SCORM/xAPI compliance (future enhancement)

**1.4 Success Criteria**

- Successfully host the Dell Solar Lab Trainers Training program by Q2 2026
- Onboard at least 3 external organizations within 6 months of launch
- Achieve 90% user satisfaction rating from trainers and learners
- Reduce administrative overhead for training coordination by 50%
- Generate accurate completion reports for all training programs

**2\. Product Vision & Objectives**

**2.1 Vision Statement**

_"To create a centralized, scalable training platform that empowers Sci-Bono to deliver high-quality ICT and 4IR skills training to trainers and organizations, while maintaining comprehensive oversight of learner progress and program outcomes."_

**2.2 Strategic Alignment**

This system supports Sci-Bono's Strategic Goal 1:

"Advance Equitable access to science, technology, research, engineering, arts and mathematics (STREAM) Education."

And Strategic Objective 1.3:

"Establish a multi-certification skills development Centre focused on school and on post-school education and training."

**2.3 Business Objectives**

| **Objective** | **Description** | **Target** |
| --- | --- | --- |
| **O1** | Centralize training program management | 100% of new programs hosted on platform |
| **O2** | Enable B2B training services | Revenue stream from external organizations |
| **O3** | Improve trainer capacity building | Train 50+ trainers annually |
| **O4** | Streamline certification tracking | Automated certificate generation |
| **O5** | Enhance reporting capabilities | Real-time dashboards for stakeholders |

**2.4 Key Features Overview**

┌─────────────────────────────────────────────────────────────────┐

│ Sci-Bono TMS - Core Features │

├─────────────────────────────────────────────────────────────────┤

│ │

│ ┌─────────────┐ ┌─────────────┐ ┌─────────────┐ │

│ │ Course │ │ User │ │ Assessment │ │

│ │ Management │ │ Management │ │ Engine │ │

│ └─────────────┘ └─────────────┘ └─────────────┘ │

│ │

│ ┌─────────────┐ ┌─────────────┐ ┌─────────────┐ │

│ │ Organization│ │ Scheduling │ │ Reporting │ │

│ │ Portal │ │ System │ │ Dashboard │ │

│ └─────────────┘ └─────────────┘ └─────────────┘ │

│ │

│ ┌─────────────┐ ┌─────────────┐ ┌─────────────┐ │

│ │ Certificate │ │ Resource │ │Notification │ │

│ │ Generator │ │ Library │ │ System │ │

│ └─────────────┘ └─────────────┘ └─────────────┘ │

│ │

└─────────────────────────────────────────────────────────────────┘

**3\. User Personas & Roles**

**3.1 User Role Hierarchy**

┌──────────────────────────────────────────────────────────────┐

│ SYSTEM ADMINISTRATOR │

│ (Full System Access) │

└──────────────────────────┬───────────────────────────────────┘

│

┌──────────────────┼──────────────────┐

│ │ │

▼ ▼ ▼

┌───────────────┐ ┌───────────────┐ ┌───────────────┐

│ PROGRAM │ │ ORGANIZATION │ │ CONTENT │

│ MANAGER │ │ ADMIN │ │ CREATOR │

└───────┬───────┘ └───────┬───────┘ └───────────────┘

│ │

▼ ▼

┌───────────────┐ ┌───────────────┐

│ TRAINER/ │ │ ORG MANAGER │

│ INSTRUCTOR │ │ │

└───────┬───────┘ └───────┬───────┘

│ │

└────────┬─────────┘

▼

┌───────────────┐

│ LEARNER │

└───────────────┘

┌──────────────────────────────────────────────────────────────┐

│ SYSTEM ADMINISTRATOR │

│ (Full System Access) │

└──────────────────────────┬───────────────────────────────────┘

│

┌──────────────────┼──────────────────┐

│ │ │

▼ ▼ ▼

┌───────────────┐ ┌───────────────┐ ┌───────────────┐

│ PROGRAM │ │ ORGANIZATION │ │ CONTENT │

│ MANAGER │ │ ADMIN │ │ CREATOR │

└───────┬───────┘ └───────┬───────┘ └───────────────┘

│ │

▼ ▼

┌───────────────┐ ┌───────────────┐

│ TRAINER/ │ │ ORG MANAGER │

│ INSTRUCTOR │ │ │

└───────┬───────┘ └───────┬───────┘

│ │

└────────┬─────────┘

▼

┌───────────────┐

│ LEARNER │

└───────────────┘

**3.2 Persona Definitions**

**3.2.1 System Administrator**

**Profile:** Sci-Bono IT Staff / Programs Developer **Responsibilities:**

- System configuration and maintenance
- User role management
- Organization onboarding
- System-wide settings
- Backup and security management

**Key Needs:**

- Full access to all system functions
- Audit logs and system health monitoring
- Bulk user management capabilities

**3.2.2 Program Manager**

**Profile:** Sci-Bono Department Staff (e.g., Ezekiel Shabe, Zelda Fynn) **Responsibilities:**

- Create and manage training programs
- Assign trainers to programs
- Monitor program-level progress
- Generate program reports
- Manage program schedules

**Key Needs:**

- Dashboard showing all programs under management
- Ability to enroll learners in bulk
- Progress tracking across cohorts
- Export capabilities for reports

**3.2.3 Organization Administrator**

**Profile:** External Organization Contact (B2B Clients) **Responsibilities:**

- Manage organization profile
- View organization-wide training progress
- Assign internal managers
- Access organization reports
- Communicate with Sci-Bono

**Key Needs:**

- Branded organization portal
- Employee enrollment management
- Progress dashboards for their learners
- Certificate downloads

**3.2.4 Organization Manager**

**Profile:** Department Head at Client Organization **Responsibilities:**

- Manage team enrollments
- Track team progress
- View team reports

**Key Needs:**

- Subset access to organization data
- Team-specific dashboards

**3.2.5 Trainer/Instructor**

**Profile:** Sci-Bono ICT Trainers, Solar Lab Facilitators **Responsibilities:**

- Deliver training content
- Grade assessments
- Mark attendance
- Provide feedback to learners
- Schedule sessions

**Key Needs:**

- Class roster management
- Gradebook functionality
- Session scheduling tools
- Communication with learners
- Resource upload capabilities

**3.2.6 Content Creator**

**Profile:** Subject Matter Experts, Curriculum Developers **Responsibilities:**

- Create course content
- Build assessments
- Manage resource libraries
- Update existing materials

**Key Needs:**

- Rich text editor for content creation
- Media upload capabilities
- Assessment builder
- Content versioning

**3.2.7 Learner**

**Profile:** Trainee Teachers, Youth, Organization Employees **Responsibilities:**

- Complete assigned courses
- Submit assessments
- Attend scheduled sessions
- Track personal progress

**Key Needs:**

- Clear course navigation
- Progress indicators
- Certificate access
- Resource downloads
- Mobile-responsive interface

**3.3 Permission Matrix**

| **Feature/Action** | **Sys Admin** | **Prog Manager** | **Org Admin** | **Org Manager** | **Trainer** | **Content Creator** | **Learner** |
| --- | --- | --- | --- | --- | --- | --- | --- |
| System Settings | ✓   | \-  | \-  | \-  | \-  | \-  | \-  |
| Create Organizations | ✓   | \-  | \-  | \-  | \-  | \-  | \-  |
| Create Programs | ✓   | ✓   | \-  | \-  | \-  | \-  | \-  |
| Create Courses | ✓   | ✓   | \-  | \-  | \-  | ✓   | \-  |
| Create Content | ✓   | ✓   | \-  | \-  | ✓   | ✓   | \-  |
| Manage Users (All) | ✓   | \-  | \-  | \-  | \-  | \-  | \-  |
| Manage Users (Org) | \-  | \-  | ✓   | ✓   | \-  | \-  | \-  |
| Manage Users (Class) | \-  | ✓   | \-  | \-  | ✓   | \-  | \-  |
| Enroll Learners | ✓   | ✓   | ✓   | ✓   | ✓   | \-  | \-  |
| Grade Assessments | \-  | ✓   | \-  | \-  | ✓   | \-  | \-  |
| View All Reports | ✓   | \-  | \-  | \-  | \-  | \-  | \-  |
| View Program Reports | ✓   | ✓   | \-  | \-  | ✓   | \-  | \-  |
| View Org Reports | ✓   | \-  | ✓   | ✓   | \-  | \-  | \-  |
| View Own Progress | \-  | \-  | \-  | \-  | \-  | \-  | ✓   |
| Download Certificates | ✓   | ✓   | ✓   | \-  | \-  | \-  | ✓   |
| Schedule Sessions | ✓   | ✓   | \-  | \-  | ✓   | \-  | \-  |
| Mark Attendance | \-  | ✓   | \-  | \-  | ✓   | \-  | \-  |

**4\. Functional Requirements**

**4.1 User Management Module (UM)**

**UM-001: User Registration**

**Priority:** High **Description:** System shall allow user registration with approval workflow.

**Acceptance Criteria:**

- Users can self-register with email verification
- Registration requires: First Name, Last Name, Email, Phone, Password
- Organization users must select/enter organization during registration
- Admin approval required for trainer/content creator roles
- Auto-approval option for learner registrations

**Business Rules:**

- Email must be unique in system
- Password: minimum 8 characters, 1 uppercase, 1 number, 1 special character
- Phone number must be valid South African format (+27 or 0XX)

**UM-002: User Authentication**

**Priority:** High **Description:** Secure login system with session management.

**Acceptance Criteria:**

- Login via email and password
- "Remember me" option (30-day cookie)
- Password reset via email link (valid for 1 hour)
- Account lockout after 5 failed attempts (30-minute lockout)
- Session timeout after 30 minutes of inactivity
- Concurrent session limit: 3 devices per user

**UM-003: User Profile Management**

**Priority:** High **Description:** Users can view and edit their profile information.

**Acceptance Criteria:**

- View/edit personal information
- Upload profile photo (max 2MB, JPG/PNG)
- Change password (requires current password)
- View enrollment history
- View certificates earned
- Communication preferences (email notifications on/off)

**UM-004: Role-Based Access Control**

**Priority:** High **Description:** Implement granular permission system based on user roles.

**Acceptance Criteria:**

- Default roles as defined in Section 3
- Custom role creation capability
- Permission inheritance from parent roles
- Role assignment with effective date
- Audit log for role changes

**UM-005: Bulk User Management**

**Priority:** Medium **Description:** Import and manage users in bulk.

**Acceptance Criteria:**

- CSV import template download
- Bulk user import with validation
- Error reporting for failed imports
- Bulk role assignment
- Bulk enrollment to courses
- Export user lists to CSV

**4.2 Organization Management Module (OM)**

**OM-001: Organization Registration**

**Priority:** High **Description:** Register external organizations as clients.

**Acceptance Criteria:**

- Admin creates organization profile
- Required fields: Name, Type, Address, Contact Person, Email, Phone
- Optional: Logo upload, Description, Website
- Organization status: Active, Inactive, Pending
- Unique organization code generation

**OM-002: Organization Dashboard**

**Priority:** High **Description:** Dedicated portal for organization administrators.

**Acceptance Criteria:**

- Overview of enrolled learners
- Training progress summary
- Completion rates by program
- Upcoming sessions calendar
- Recent activity feed
- Quick actions: Add learner, View reports

**OM-003: Organization User Management**

**Priority:** High **Description:** Manage users within an organization.

**Acceptance Criteria:**

- Add individual users
- Bulk import organization users
- Assign organization roles (Admin, Manager, Learner)
- Deactivate users without deletion
- Transfer users between departments/teams

**OM-004: Organization Reporting**

**Priority:** Medium **Description:** Generate organization-specific reports.

**Acceptance Criteria:**

- Progress reports by program
- Completion reports by user
- Attendance reports
- Certificate reports
- Custom date range filtering
- Export to PDF and CSV

**4.3 Course Management Module (CM)**

**CM-001: Course Creation**

**Priority:** High **Description:** Create and configure training courses.

**Acceptance Criteria:**

- Course details: Title, Code, Description, Duration, Prerequisites
- Course thumbnail upload
- Category/tag assignment
- Visibility settings: Public, Private, Organization-specific
- Enrollment type: Open, Approval required, Invite only
- Capacity limits (optional)

**CM-002: Module/Lesson Structure**

**Priority:** High **Description:** Organize course content into hierarchical structure.

**Acceptance Criteria:**

- Create modules within courses
- Create lessons within modules
- Drag-and-drop reordering (SortableJS)
- Set module/lesson prerequisites
- Estimated duration per lesson
- Sequential or open navigation option

**CM-003: Content Types**

**Priority:** High **Description:** Support multiple content formats within lessons.

**Supported Content Types:**

| **Type** | **Description** | **Implementation** |
| --- | --- | --- |
| Text/HTML | Rich text content | Quill.js editor |
| Video | Embedded videos | YouTube/Vimeo embed, HTML5 video |
| Document | PDF, DOCX, PPTX | Preview + download |
| Image | JPG, PNG, GIF | Lightbox display |
| Audio | MP3, WAV | HTML5 audio player |
| Download | Any file type | Direct download link |
| External Link | Web resources | New tab opening |

**CM-004: Course Enrollment**

**Priority:** High **Description:** Manage learner enrollment in courses.

**Acceptance Criteria:**

- Self-enrollment for open courses
- Admin/trainer enrollment
- Bulk enrollment via CSV
- Enrollment approval workflow
- Enrollment notifications
- Waitlist for full courses
- Enrollment expiry dates (optional)

**CM-005: Course Cloning**

**Priority:** Medium **Description:** Duplicate courses for new cohorts.

**Acceptance Criteria:**

- Clone entire course structure
- Option to include/exclude content
- Reset enrollment and progress
- Modify cloned course details
- Maintain reference to original

**4.4 Assessment Module (AM)**

**AM-001: Quiz Builder**

**Priority:** High **Description:** Create and manage assessments within courses.

**Question Types:**

- Multiple Choice (single answer)
- Multiple Select (multiple answers)
- True/False
- Short Answer (text input)
- Essay/Long Answer (for manual grading)
- Matching
- Fill in the Blank
- File Upload (for practical submissions)

**Acceptance Criteria:**

- Rich text editor for questions
- Image support in questions
- Question bank per course
- Random question selection option
- Question weighting
- Feedback per question (correct/incorrect)

**AM-002: Quiz Settings**

**Priority:** High **Description:** Configure quiz behavior and rules.

**Acceptance Criteria:**

- Time limit (optional)
- Attempt limits
- Pass mark percentage
- Show results: Immediately, After due date, Never
- Show correct answers option
- Randomize question order
- Randomize answer order
- Availability window (start/end dates)

**AM-003: Assignment Submissions**

**Priority:** High **Description:** Handle practical assignment submissions.

**Acceptance Criteria:**

- File upload support (Dropzone.js)
- Multiple file submissions
- File type restrictions
- File size limits (configurable)
- Submission deadline
- Late submission handling
- Resubmission option
- Submission confirmation

**AM-004: Grading**

**Priority:** High **Description:** Assessment grading and feedback system.

**Acceptance Criteria:**

- Auto-grading for objective questions
- Manual grading interface
- Rubric support
- Inline feedback
- Overall feedback comments
- Grade release workflow
- Grade history/audit

**AM-005: Gradebook**

**Priority:** High **Description:** Comprehensive grade management.

**Acceptance Criteria:**

- Course gradebook view
- Weighted grade categories
- Grade calculations (total, average, weighted)
- Grade export to CSV
- Individual learner grade view
- Grade adjustment with reason logging

**4.5 Progress Tracking Module (PT)**

**PT-001: Lesson Completion**

**Priority:** High **Description:** Track learner progress through content.

**Acceptance Criteria:**

- Mark lesson as complete (manual or automatic)
- Time spent tracking per lesson
- Progress percentage calculation
- Last accessed timestamp
- Resume from last position

**PT-002: Course Progress**

**Priority:** High **Description:** Overall course progress tracking.

**Acceptance Criteria:**

- Visual progress indicator (percentage bar)
- Module completion status
- Assessment completion status
- Time spent in course
- Completion date recording

**PT-003: Learning Path**

**Priority:** Medium **Description:** Multi-course learning sequences.

**Acceptance Criteria:**

- Create learning paths (program = collection of courses)
- Sequential course requirements
- Path progress tracking
- Path completion certificate

**4.6 Scheduling Module (SM)**

**SM-001: Session Management**

**Priority:** High **Description:** Schedule face-to-face and online training sessions.

**Acceptance Criteria:**

- Create sessions linked to courses
- Session types: In-person, Online, Hybrid
- Location/venue details
- Date, start time, end time
- Recurring session support
- Maximum capacity
- Session resources/materials

**SM-002: Calendar View**

**Priority:** High **Description:** Visual calendar for sessions and deadlines.

**Acceptance Criteria:**

- Monthly, weekly, daily views
- Filter by course, trainer, location
- Color coding by session type
- iCal export
- Personal calendar per user
- System-wide calendar view (admin)

**SM-003: Attendance Management**

**Priority:** High **Description:** Track attendance for scheduled sessions.

**Acceptance Criteria:**

- Attendance statuses: Present, Absent, Late, Excused
- Bulk attendance marking
- Self check-in with code (optional)
- Attendance reports
- Attendance requirements for completion

**4.7 Communication Module (CO)**

**CO-001: Announcements**

**Priority:** High **Description:** Course and system-wide announcements.

**Acceptance Criteria:**

- Create announcements per course
- System-wide announcements (admin)
- Pin important announcements
- Schedule future announcements
- Email notification option
- Read receipt tracking

**CO-002: Notifications**

**Priority:** High **Description:** System notification system.

**Notification Triggers:**

- Enrollment confirmation
- New content available
- Assignment due reminder (3 days, 1 day, overdue)
- Grade released
- Certificate available
- Session reminder (1 day before)
- Announcement posted

**Acceptance Criteria:**

- In-app notification center
- Email notifications (configurable)
- Notification preferences per user
- Mark as read/unread
- Notification history

**CO-003: Messaging (Phase 2)**

**Priority:** Low **Description:** Direct messaging between users.

_Note: Defer to Phase 2 to maintain scope._

**4.8 Certificate Module (CE)**

**CE-001: Certificate Templates**

**Priority:** High **Description:** Create and manage certificate designs.

**Acceptance Criteria:**

- Template builder with placeholders
- Placeholders: {{learner_name}}, {{course_name}}, {{completion_date}}, {{certificate_id}}, {{trainer_name}}, {{organization_name}}
- Upload background image
- Signature image upload
- Logo placement
- Multiple templates per course

**CE-002: Certificate Generation**

**Priority:** High **Description:** Automatic certificate generation upon completion.

**Acceptance Criteria:**

- Auto-generate when completion criteria met
- Unique certificate ID
- QR code for verification
- PDF generation
- Download and email options
- Certificate verification page (public)

**CE-003: Certificate Verification**

**Priority:** Medium **Description:** Public verification of certificate authenticity.

**Acceptance Criteria:**

- Public verification URL
- Search by certificate ID
- QR code scanning
- Display certificate details
- Prevent duplicate verification pages (privacy)

**4.9 Reporting Module (RP)**

**RP-001: Dashboard Analytics**

**Priority:** High **Description:** Real-time analytics dashboards.

**Admin Dashboard:**

- Total users (by role)
- Active courses
- Enrollments this month
- Completion rate trends
- Recent activity feed

**Program Manager Dashboard:**

- Program-specific metrics
- Cohort progress comparison
- Upcoming deadlines
- At-risk learners

**Trainer Dashboard:**

- Classes overview
- Pending grading
- Upcoming sessions
- Learner progress

**Learner Dashboard:**

- Enrolled courses
- Progress overview
- Upcoming deadlines
- Recent activity
- Certificates earned

**RP-002: Standard Reports**

**Priority:** High **Description:** Pre-built report templates.

**Report Types:**

| **Report** | **Description** | **Access Level** |
| --- | --- | --- |
| User Report | User list with status | Admin |
| Enrollment Report | Enrollments by course/date | Admin, Program Manager |
| Progress Report | Learner progress by course | Admin, PM, Trainer |
| Completion Report | Completed courses/certificates | All (filtered) |
| Attendance Report | Session attendance | Admin, PM, Trainer |
| Assessment Report | Quiz/assignment results | Admin, PM, Trainer |
| Organization Report | Org-specific aggregate | Admin, Org Admin |
| Trainer Activity | Trainer workload/activity | Admin, PM |

**RP-003: Custom Reports**

**Priority:** Medium **Description:** Build custom reports with filters.

**Acceptance Criteria:**

- Select data fields
- Apply filters (date, course, organization, status)
- Grouping options
- Sort options
- Save report templates
- Schedule automated reports

**RP-004: Export Options**

**Priority:** High **Description:** Export reports in various formats.

**Supported Formats:**

- PDF (formatted report)
- CSV (data export)
- Excel (XLSX)

**4.10 Resource Library Module (RL)**

**RL-001: File Management**

**Priority:** Medium **Description:** Central repository for training resources.

**Acceptance Criteria:**

- Upload files with metadata
- Organize in folders
- File versioning
- Access control (course-specific, public, restricted)
- Search functionality
- File preview where supported

**RL-002: Resource Linking**

**Priority:** Medium **Description:** Link resources to courses and lessons.

**Acceptance Criteria:**

- Attach resources to lessons
- Supplementary materials section per course
- Resource download tracking
- Required vs optional resources

**4.11 Program Management Module (PM) - Dell Solar Lab Specific**

**PM-001: Training Program Structure**

**Priority:** High **Description:** Configure the Dell Solar Lab Trainers Training program.

**Program Structure:**

Dell Solar Lab Trainers Training Program

├── Computer Literacy (26 hours)

│ ├── Module 1: Basic Computer Concepts

│ ├── Module 2: Microsoft Word

│ ├── Module 3: Microsoft Excel

│ ├── Module 4: Microsoft PowerPoint

│ ├── Module 5: Internet Skills

│ └── Module 6: Assessment Methods

├── Scratch Programming (20 hours)

│ ├── Module 1: Computational Thinking

│ ├── Module 2: Scratch Interface

│ ├── Module 3: Animation & Storytelling

│ ├── Module 4: Game Development

│ ├── Module 5: Curriculum Integration

│ └── Module 6: Teaching Methodologies

├── 3D Design (24 hours)

│ ├── Module 1: 3D Design Concepts

│ ├── Module 2: Blender Interface

│ ├── Module 3: Creating 3D Models

│ ├── Module 4: Advanced Techniques

│ ├── Module 5: Project-Based Learning

│ └── Module 6: Assessment Strategies

└── Robotics - Option A: LEGO Spike (36 hours)

├── Module 1: Hardware & Software

├── Module 2: Movement & Sensors

├── Module 3: Programming Concepts

├── Module 4: Challenge Projects

├── Module 5: Competition Prep

└── Module 6: Teaching Strategies

**PM-002: Cohort Management**

**Priority:** High **Description:** Manage training cohorts within programs.

**Acceptance Criteria:**

- Create cohorts with start/end dates
- Assign trainers to cohorts
- Enroll learners in cohorts
- Cohort-specific announcements
- Cohort progress tracking
- Cohort comparison reports

**PM-003: Blended Learning Support**

**Priority:** High **Description:** Support face-to-face with remote follow-up model.

**Acceptance Criteria:**

- Tag sessions as Face-to-face or Remote
- Track completion by session type
- Integrate with video conferencing (external links)
- Record attendance by session type
- Report on blended learning metrics

**5\. Non-Functional Requirements**

**5.1 Performance Requirements**

| **Requirement** | **Specification** |
| --- | --- |
| Page Load Time | < 3 seconds (target < 2s) |
| API Response Time | < 500ms for standard operations |
| Concurrent Users | Support 500 simultaneous users |
| Database Queries | Optimize for < 100ms per query |
| File Upload | Support up to 100MB per file |
| Report Generation | < 30 seconds for large reports |

**5.2 Scalability Requirements**

- Horizontal scaling support via load balancer
- Database read replicas for reporting
- File storage scalable to 500GB initially
- User capacity: 10,000 users within 2 years

**5.3 Availability Requirements**

| **Metric** | **Target** |
| --- | --- |
| Uptime | 99.5% (excluding planned maintenance) |
| Planned Maintenance Window | Sundays 02:00-06:00 SAST |
| Recovery Time Objective (RTO) | 4 hours |
| Recovery Point Objective (RPO) | 1 hour |

**5.4 Browser Compatibility**

| **Browser** | **Minimum Version** |
| --- | --- |
| Chrome | 90+ |
| Firefox | 88+ |
| Safari | 14+ |
| Edge | 90+ |
| Mobile Chrome | 90+ |
| Mobile Safari | 14+ |

**5.5 Accessibility Requirements**

- WCAG 2.1 Level AA compliance
- Keyboard navigation support
- Screen reader compatibility
- Color contrast ratios (4.5:1 minimum)
- Alt text for images
- Form labels and error messages

**5.6 Localization**

- Primary language: English
- Date format: DD/MM/YYYY (South African standard)
- Time format: 24-hour
- Timezone: Africa/Johannesburg (SAST)
- Currency: ZAR (for future payment features)

**6\. Technical Architecture**

**6.1 System Architecture Overview**

┌─────────────────────────────────────────────────────────────────────┐

│ CLIENT LAYER │

│ ┌─────────────────┐ ┌─────────────────┐ ┌─────────────────┐ │

│ │ Desktop │ │ Tablet │ │ Mobile │ │

│ │ Browser │ │ Browser │ │ Browser │ │

│ └────────┬────────┘ └────────┬────────┘ └────────┬────────┘ │

└───────────┼────────────────────┼────────────────────┼────────────────┘

│ │ │

└────────────────────┼────────────────────┘

│

┌──────┴──────┐

│ HTTPS │

│ (SSL/TLS) │

└──────┬──────┘

│

┌────────────────────────────────┼────────────────────────────────────┐

│ WEB SERVER LAYER │

│ ┌───────────┴───────────┐ │

│ │ Apache/Nginx │ │

│ │ (mod_rewrite) │ │

│ └───────────┬───────────┘ │

└────────────────────────────────┼────────────────────────────────────┘

│

┌────────────────────────────────┼────────────────────────────────────┐

│ APPLICATION LAYER │

│ │ │

│ ┌─────────────────────────────┴─────────────────────────────────┐ │

│ │ PHP 8.0+ Application │ │

│ │ ┌──────────────────────────────────────────────────────────┐ │ │

│ │ │ Router (index.php) │ │ │

│ │ └────────────────────────────┬─────────────────────────────┘ │ │

│ │ │ │ │

│ │ ┌────────────┐ ┌────────────┴───────────┐ ┌────────────┐ │ │

│ │ │ Auth │ │ Controllers │ │ API │ │ │

│ │ │ Handlers │ │ (Page Controllers) │ │ Handlers │ │ │

│ │ └────────────┘ └────────────────────────┘ └────────────┘ │ │

│ │ │ │ │

│ │ ┌────────────────────────────┴─────────────────────────────┐ │ │

│ │ │ Service Layer │ │ │

│ │ │ ┌──────────┐ ┌──────────┐ ┌──────────┐ ┌──────────┐ │ │ │

│ │ │ │ User │ │ Course │ │Assessment│ │ Report │ │ │ │

│ │ │ │ Service │ │ Service │ │ Service │ │ Service │ │ │ │

│ │ │ └──────────┘ └──────────┘ └──────────┘ └──────────┘ │ │ │

│ │ └────────────────────────────┬─────────────────────────────┘ │ │

│ │ │ │ │

│ │ ┌────────────────────────────┴─────────────────────────────┐ │ │

│ │ │ Data Access Layer │ │ │

│ │ │ (PDO / Repository Pattern) │ │ │

│ │ └────────────────────────────┬─────────────────────────────┘ │ │

│ └───────────────────────────────┼───────────────────────────────┘ │

└──────────────────────────────────┼──────────────────────────────────┘

│

┌──────────────────────────────────┼──────────────────────────────────┐

│ DATA LAYER │

│ │ │

│ ┌─────────────────────────────┴─────────────────────────────┐ │

│ │ MySQL 8.0 / MariaDB │ │

│ │ (Primary Database) │ │

│ └─────────────────────────────┬─────────────────────────────┘ │

│ │ │

│ ┌─────────────────────────────┴─────────────────────────────┐ │

│ │ File Storage │ │

│ │ (Local filesystem / S3-compatible) │ │

│ └───────────────────────────────────────────────────────────┘ │

└─────────────────────────────────────────────────────────────────────┘

6.2 Directory Structure

/var/www/sci-bono-tms/

├── public/ # Web root (document root)

│ ├── index.php # Front controller

│ ├── .htaccess # URL rewriting rules

│ ├── assets/

│ │ ├── css/

│ │ │ ├── main.css # Main stylesheet

│ │ │ ├── components/ # Component styles

│ │ │ └── pages/ # Page-specific styles

│ │ ├── js/

│ │ │ ├── app.js # Main application JS

│ │ │ ├── components/ # Reusable components

│ │ │ ├── pages/ # Page-specific JS

│ │ │ └── vendor/ # Third-party libraries

│ │ │ ├── gsap.min.js

│ │ │ ├── chart.min.js

│ │ │ ├── dropzone.min.js

│ │ │ ├── quill.min.js

│ │ │ └── sortable.min.js

│ │ ├── images/

│ │ └── fonts/

│ └── uploads/ # User uploaded files (symlink)

│

├── src/ # Application source code

│ ├── Config/

│ │ ├── config.php # Main configuration

│ │ ├── database.php # Database configuration

│ │ └── routes.php # Route definitions

│ │

│ ├── Core/

│ │ ├── Application.php # Main application class

│ │ ├── Router.php # URL routing

│ │ ├── Request.php # Request handling

│ │ ├── Response.php # Response handling

│ │ ├── Session.php # Session management

│ │ ├── Database.php # Database connection (PDO)

│ │ ├── Validator.php # Input validation

│ │ └── Auth.php # Authentication

│ │

│ ├── Controllers/

│ │ ├── AuthController.php

│ │ ├── DashboardController.php

│ │ ├── UserController.php

│ │ ├── OrganizationController.php

│ │ ├── CourseController.php

│ │ ├── ModuleController.php

│ │ ├── LessonController.php

│ │ ├── AssessmentController.php

│ │ ├── EnrollmentController.php

│ │ ├── ScheduleController.php

│ │ ├── CertificateController.php

│ │ ├── ReportController.php

│ │ └── Api/ # API Controllers

│ │ ├── UserApiController.php

│ │ ├── CourseApiController.php

│ │ └── ProgressApiController.php

│ │

│ ├── Models/

│ │ ├── User.php

│ │ ├── Organization.php

│ │ ├── Role.php

│ │ ├── Permission.php

│ │ ├── Course.php

│ │ ├── Module.php

│ │ ├── Lesson.php

│ │ ├── Content.php

│ │ ├── Assessment.php

│ │ ├── Question.php

│ │ ├── Submission.php

│ │ ├── Enrollment.php

│ │ ├── Progress.php

│ │ ├── Session.php

│ │ ├── Attendance.php

│ │ ├── Certificate.php

│ │ └── Notification.php

│ │

│ ├── Services/

│ │ ├── UserService.php

│ │ ├── AuthService.php

│ │ ├── CourseService.php

│ │ ├── AssessmentService.php

│ │ ├── EnrollmentService.php

│ │ ├── ProgressService.php

│ │ ├── CertificateService.php

│ │ ├── NotificationService.php

│ │ ├── ReportService.php

│ │ ├── FileService.php

│ │ └── EmailService.php

│ │

│ ├── Repositories/

│ │ ├── BaseRepository.php

│ │ ├── UserRepository.php

│ │ ├── CourseRepository.php

│ │ ├── AssessmentRepository.php

│ │ └── ... (one per model)

│ │

│ ├── Middleware/

│ │ ├── AuthMiddleware.php

│ │ ├── RoleMiddleware.php

│ │ ├── CsrfMiddleware.php

│ │ └── RateLimitMiddleware.php

│ │

│ ├── Helpers/

│ │ ├── helpers.php # Global helper functions

│ │ ├── DateHelper.php

│ │ ├── FileHelper.php

│ │ └── StringHelper.php

│ │

│ └── Views/

│ ├── layouts/

│ │ ├── main.php # Main layout

│ │ ├── auth.php # Auth pages layout

│ │ └── email.php # Email template layout

│ ├── components/

│ │ ├── header.php

│ │ ├── sidebar.php

│ │ ├── footer.php

│ │ ├── pagination.php

│ │ └── alerts.php

│ ├── auth/

│ │ ├── login.php

│ │ ├── register.php

│ │ └── forgot-password.php

│ ├── dashboard/

│ │ ├── admin.php

│ │ ├── trainer.php

│ │ └── learner.php

│ ├── courses/

│ ├── assessments/

│ ├── users/

│ ├── organizations/

│ ├── reports/

│ └── emails/

│

├── storage/

│ ├── uploads/ # User uploads (symlinked to public)

│ ├── certificates/ # Generated certificates

│ ├── cache/ # Application cache

│ ├── logs/ # Application logs

│ └── temp/ # Temporary files

│

├── database/

│ ├── migrations/ # Database migration files

│ ├── seeds/ # Database seeders

│ └── schema.sql # Full schema export

│

├── tests/ # Unit and integration tests

│

├── vendor/ # Composer dependencies (if any)

│

├── .env # Environment variables

├── .env.example # Example environment file

├── composer.json # PHP dependencies

└── README.md

**6.3 Technology Stack Details**

**6.3.1 Backend Technologies**

| **Component** | **Technology** | **Version** | **Purpose** |
| --- | --- | --- | --- |
| Language | PHP | 8.0+ | Server-side processing |
| Database | MySQL/MariaDB | 8.0/10.5+ | Data persistence |
| Web Server | Apache/Nginx | 2.4+/1.18+ | HTTP server |
| Session | Native PHP Sessions | \-  | User sessions |
| Caching | File-based | \-  | Query caching |
| PDF Generation | TCPDF/Dompdf | Latest | Certificate generation |
| Email | PHPMailer | 6.x | Email sending |
| Spreadsheet | PhpSpreadsheet | Latest | Excel export |

**6.3.2 Frontend Technologies**

| **Component** | **Technology** | **Version** | **Purpose** |
| --- | --- | --- | --- |
| Markup | HTML5 | \-  | Page structure |
| Styling | CSS3 | \-  | Visual design |
| JavaScript | Vanilla JS | ES6+ | Interactivity |
| Animations | GSAP | 3.x | UI animations |
| Charts | Chart.js | 4.x | Data visualization |
| File Upload | Dropzone.js | 5.x | Drag-drop uploads |
| Rich Editor | Quill.js | 1.3.x | Content editing |
| Drag & Drop | SortableJS | 1.15.x | Reordering |

**6.4 API Design**

**6.4.1 API Endpoint Structure**

Base URL: /api/v1

Authentication:

POST /api/v1/auth/login

POST /api/v1/auth/logout

POST /api/v1/auth/refresh

Users:

GET /api/v1/users # List users

GET /api/v1/users/{id} # Get user

POST /api/v1/users # Create user

PUT /api/v1/users/{id} # Update user

DELETE /api/v1/users/{id} # Delete user

Courses:

GET /api/v1/courses # List courses

GET /api/v1/courses/{id} # Get course

POST /api/v1/courses # Create course

PUT /api/v1/courses/{id} # Update course

DELETE /api/v1/courses/{id} # Delete course

GET /api/v1/courses/{id}/modules # Get course modules

GET /api/v1/courses/{id}/enrollments # Get course enrollments

Enrollments:

GET /api/v1/enrollments # List enrollments

POST /api/v1/enrollments # Create enrollment

GET /api/v1/enrollments/{id} # Get enrollment

PUT /api/v1/enrollments/{id} # Update enrollment

DELETE /api/v1/enrollments/{id} # Delete enrollment

Progress:

GET /api/v1/progress/{enrollment_id} # Get progress

POST /api/v1/progress/{enrollment_id}/lessons/{lesson_id}/complete

GET /api/v1/progress/{enrollment_id}/summary

Assessments:

GET /api/v1/assessments/{id} # Get assessment

POST /api/v1/assessments/{id}/submit # Submit assessment

GET /api/v1/assessments/{id}/results # Get results

**6.4.2 API Response Format**

**Success Response:**

{

"success": true,

"data": {

// Response data

},

"meta": {

"total": 100,

"page": 1,

"per_page": 20

}

}

Error Response:

{

"success": false,

"error": {

"code": "VALIDATION_ERROR",

"message": "The given data was invalid.",

"details": {

"email": \["The email field is required."\]

}

}

}

**6.5 URL Routing**

**.htaccess Configuration:**

RewriteEngine On

RewriteBase /

\# Redirect to HTTPS

RewriteCond %{HTTPS} off

RewriteRule ^(.\*)\$ https://%{HTTP_HOST}%{REQUEST_URI} \[L,R=301\]

\# Handle Front Controller

RewriteCond %{REQUEST_FILENAME} !-f

RewriteCond %{REQUEST_FILENAME} !-d

RewriteRule ^(.\*)\$ index.php?url=\$1 \[QSA,L\]

\# Protect sensitive directories

RewriteRule ^(src|storage|database|vendor)/ - \[F,L\]

Route Definitions (routes.php):

<?php

return \[

// Public routes

'GET' => \[

'/' => \['HomeController', 'index'\],

'/login' => \['AuthController', 'loginForm'\],

'/register' => \['AuthController', 'registerForm'\],

'/forgot-password' => \['AuthController', 'forgotPasswordForm'\],

'/verify/{token}' => \['AuthController', 'verifyEmail'\],

'/certificate/verify/{id}' => \['CertificateController', 'publicVerify'\],

\],

'POST' => \[

'/login' => \['AuthController', 'login'\],

'/register' => \['AuthController', 'register'\],

'/forgot-password' => \['AuthController', 'forgotPassword'\],

'/reset-password' => \['AuthController', 'resetPassword'\],

\],

// Authenticated routes (middleware: auth)

'auth' => \[

'GET' => \[

'/dashboard' => \['DashboardController', 'index'\],

'/profile' => \['UserController', 'profile'\],

'/courses' => \['CourseController', 'index'\],

'/courses/{id}' => \['CourseController', 'show'\],

'/courses/{id}/learn' => \['CourseController', 'learn'\],

// ... more routes

\],

'POST' => \[

'/logout' => \['AuthController', 'logout'\],

'/profile' => \['UserController', 'updateProfile'\],

// ... more routes

\],

\],

// Admin routes (middleware: auth, role:admin)

'admin' => \[

'GET' => \[

'/admin/users' => \['Admin\\\\UserController', 'index'\],

'/admin/organizations' => \['Admin\\\\OrganizationController', 'index'\],

// ... more routes

\],

\],

// API routes

'api' => \[

'GET' => \[

'/api/v1/users' => \['Api\\\\UserApiController', 'index'\],

// ... more routes

\],

\],

\];

\`\`\`

\---

\## 7. Database Design

\### 7.1 Entity Relationship Diagram

\`\`\`

┌─────────────────────────────────────────────────────────────────────────────────────────┐

│ DATABASE SCHEMA OVERVIEW │

└─────────────────────────────────────────────────────────────────────────────────────────┘

┌──────────────┐

│organizations │

├──────────────┤

│ id │

│ name │◄───────────────────────────┐

│ code │ │

│ ... │ │

└──────┬───────┘ │

│ │

│ 1:N │

▼ │

┌──────────────┐ ┌──────────────┐ ┌──────────────┐ │

│ roles │ │ users │ │ user_roles │ │

├──────────────┤ ├──────────────┤ ├──────────────┤ │

│ id │◄───│ id │───►│ user_id │ │

│ name │ │ email │ │ role_id │ │

│ ... │ │ org_id │────┘ org_id │ │

└──────────────┘ │ ... │ │ │

└──────┬───────┘ │ │

│ │ │

┌──────────────────┼────────────────────┐ │ │

│ │ │ │ │

│ 1:N │ 1:N │ 1:N │ │

▼ ▼ ▼ │ │

┌──────────────┐ ┌──────────────┐ ┌──────────────┐ │

│ enrollments │ │ sessions │ │notifications │ │

├──────────────┤ ├──────────────┤ ├──────────────┤ │

│ id │ │ id │ │ id │ │

│ user_id │ │ course_id │ │ user_id │ │

│ course_id │ │ trainer_id │ │ ... │ │

│ ... │ │ ... │ └──────────────┘ │

└──────┬───────┘ └──────────────┘ │

│ │ │

│ │ │

│ ┌──────┴───────┐ │

│ ▼ │ │

│ ┌──────────────┐ │ │

│ │ attendance │ │ │

│ ├──────────────┤ │ │

│ │ session_id │ │ │

│ │ user_id │ │ │

│ │ status │ │ │

│ └──────────────┘ │ │

│ │ │

│ 1:N │ │

▼ │ │

┌──────────────┐ ┌──────┴───────┐ │

│ progress │ │ courses │ │

├──────────────┤ ├──────────────┤ │

│ enrollment_id│ │ id │◄──────────────────┤

│ lesson_id │ │ org_id │───────────────────┘

│ completed │◄───────────│ ... │

│ ... │ └──────┬───────┘

└──────────────┘ │

│ 1:N

┌───────────────────────────┼───────────────────────────┐

│ │ │

▼ ▼ ▼

┌──────────────┐ ┌──────────────┐ ┌──────────────┐

│ modules │ │ assessments │ │certificates │

├──────────────┤ ├──────────────┤ ├──────────────┤

│ id │ │ id │ │ id │

│ course_id │ │ course_id │ │ user_id │

│ ... │ │ ... │ │ course_id │

└──────┬───────┘ └──────┬───────┘ │ ... │

│ │ └──────────────┘

│ 1:N │ 1:N

▼ ▼

┌──────────────┐ ┌──────────────┐

│ lessons │ │ questions │

├──────────────┤ ├──────────────┤

│ id │ │ id │

│ module_id │ │ assessment_id│

│ ... │ │ ... │

└──────┬───────┘ └──────┬───────┘

│ │

│ 1:N │ 1:N

▼ ▼

┌──────────────┐ ┌──────────────┐

│ content │ │ answers │

├──────────────┤ ├──────────────┤

│ id │ │ id │

│ lesson_id │ │ question_id │

│ type │ │ ... │

│ ... │ └──────────────┘

└──────────────┘

┌──────────────┐

│ submissions │

├──────────────┤

│ id │

│ assessment_id│

│ user_id │

│ ... │

└──────────────┘

**7.2 Table Definitions**

**7.2.1 Users & Authentication**

\-- Organizations Table

CREATE TABLE organizations (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

code VARCHAR(20) UNIQUE NOT NULL,

name VARCHAR(255) NOT NULL,

type ENUM('school', 'corporate', 'ngo', 'government', 'other') DEFAULT 'other',

description TEXT,

logo VARCHAR(255),

website VARCHAR(255),

address_line1 VARCHAR(255),

address_line2 VARCHAR(255),

city VARCHAR(100),

province VARCHAR(100),

postal_code VARCHAR(20),

country VARCHAR(100) DEFAULT 'South Africa',

contact_name VARCHAR(255),

contact_email VARCHAR(255),

contact_phone VARCHAR(50),

status ENUM('active', 'inactive', 'pending') DEFAULT 'pending',

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

deleted_at TIMESTAMP NULL,

INDEX idx_status (status),

INDEX idx_code (code)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Users Table

CREATE TABLE users (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

organization_id INT UNSIGNED NULL,

email VARCHAR(255) UNIQUE NOT NULL,

password VARCHAR(255) NOT NULL,

first_name VARCHAR(100) NOT NULL,

last_name VARCHAR(100) NOT NULL,

phone VARCHAR(50),

profile_photo VARCHAR(255),

id_number VARCHAR(20),

date_of_birth DATE,

gender ENUM('male', 'female', 'other', 'prefer_not_to_say'),

address_line1 VARCHAR(255),

address_line2 VARCHAR(255),

city VARCHAR(100),

province VARCHAR(100),

postal_code VARCHAR(20),

country VARCHAR(100) DEFAULT 'South Africa',

status ENUM('active', 'inactive', 'pending', 'suspended') DEFAULT 'pending',

email_verified_at TIMESTAMP NULL,

last_login_at TIMESTAMP NULL,

login_count INT UNSIGNED DEFAULT 0,

remember_token VARCHAR(100),

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

deleted_at TIMESTAMP NULL,

FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE SET NULL,

INDEX idx_email (email),

INDEX idx_status (status),

INDEX idx_org (organization_id),

FULLTEXT idx_name (first_name, last_name)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Roles Table

CREATE TABLE roles (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

name VARCHAR(50) UNIQUE NOT NULL,

display_name VARCHAR(100) NOT NULL,

description TEXT,

is_system BOOLEAN DEFAULT FALSE,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Permissions Table

CREATE TABLE permissions (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

name VARCHAR(100) UNIQUE NOT NULL,

display_name VARCHAR(150) NOT NULL,

description TEXT,

module VARCHAR(50),

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Role Permissions (Many-to-Many)

CREATE TABLE role_permissions (

role_id INT UNSIGNED NOT NULL,

permission_id INT UNSIGNED NOT NULL,

PRIMARY KEY (role_id, permission_id),

FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,

FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- User Roles (Many-to-Many with Organization Context)

CREATE TABLE user_roles (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

user_id INT UNSIGNED NOT NULL,

role_id INT UNSIGNED NOT NULL,

organization_id INT UNSIGNED NULL,

assigned_by INT UNSIGNED,

assigned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

expires_at TIMESTAMP NULL,

FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,

FOREIGN KEY (role_id) REFERENCES roles(id) ON DELETE CASCADE,

FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE CASCADE,

FOREIGN KEY (assigned_by) REFERENCES users(id) ON DELETE SET NULL,

UNIQUE KEY unique_user_role_org (user_id, role_id, organization_id)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Password Resets

CREATE TABLE password_resets (

email VARCHAR(255) NOT NULL,

token VARCHAR(255) NOT NULL,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

INDEX idx_email (email),

INDEX idx_token (token)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

7.2.2 Course Structure

\-- Programs (Learning Paths)

CREATE TABLE programs (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

code VARCHAR(20) UNIQUE NOT NULL,

name VARCHAR(255) NOT NULL,

description TEXT,

thumbnail VARCHAR(255),

duration_hours DECIMAL(6,1),

status ENUM('draft', 'published', 'archived') DEFAULT 'draft',

is_sequential BOOLEAN DEFAULT TRUE,

created_by INT UNSIGNED,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

deleted_at TIMESTAMP NULL,

FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,

INDEX idx_status (status)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Courses Table

CREATE TABLE courses (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

program_id INT UNSIGNED NULL,

organization_id INT UNSIGNED NULL,

code VARCHAR(20) UNIQUE NOT NULL,

name VARCHAR(255) NOT NULL,

description TEXT,

short_description VARCHAR(500),

thumbnail VARCHAR(255),

duration_hours DECIMAL(6,1),

pass_percentage DECIMAL(5,2) DEFAULT 50.00,

category VARCHAR(100),

tags JSON,

prerequisites JSON,

visibility ENUM('public', 'private', 'organization') DEFAULT 'private',

enrollment_type ENUM('open', 'approval', 'invite') DEFAULT 'approval',

capacity INT UNSIGNED NULL,

status ENUM('draft', 'published', 'archived') DEFAULT 'draft',

is_sequential BOOLEAN DEFAULT TRUE,

allow_late_submission BOOLEAN DEFAULT TRUE,

certificate_template_id INT UNSIGNED NULL,

created_by INT UNSIGNED,

published_at TIMESTAMP NULL,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

deleted_at TIMESTAMP NULL,

FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE SET NULL,

FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE SET NULL,

FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,

INDEX idx_status (status),

INDEX idx_visibility (visibility),

INDEX idx_program (program_id),

FULLTEXT idx_search (name, description)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Program Courses (Order in Learning Path)

CREATE TABLE program_courses (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

program_id INT UNSIGNED NOT NULL,

course_id INT UNSIGNED NOT NULL,

sort_order INT UNSIGNED DEFAULT 0,

is_required BOOLEAN DEFAULT TRUE,

FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE CASCADE,

FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,

UNIQUE KEY unique_program_course (program_id, course_id)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Modules Table

CREATE TABLE modules (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

course_id INT UNSIGNED NOT NULL,

name VARCHAR(255) NOT NULL,

description TEXT,

sort_order INT UNSIGNED DEFAULT 0,

duration_minutes INT UNSIGNED,

unlock_date TIMESTAMP NULL,

status ENUM('draft', 'published') DEFAULT 'draft',

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,

INDEX idx_course_order (course_id, sort_order)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Lessons Table

CREATE TABLE lessons (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

module_id INT UNSIGNED NOT NULL,

name VARCHAR(255) NOT NULL,

description TEXT,

sort_order INT UNSIGNED DEFAULT 0,

duration_minutes INT UNSIGNED,

is_previewable BOOLEAN DEFAULT FALSE,

status ENUM('draft', 'published') DEFAULT 'draft',

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE CASCADE,

INDEX idx_module_order (module_id, sort_order)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Content Blocks Table

CREATE TABLE content_blocks (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

lesson_id INT UNSIGNED NOT NULL,

type ENUM('text', 'video', 'image', 'document', 'audio', 'embed', 'download') NOT NULL,

title VARCHAR(255),

content LONGTEXT,

file_path VARCHAR(500),

file_name VARCHAR(255),

file_size INT UNSIGNED,

mime_type VARCHAR(100),

external_url VARCHAR(500),

sort_order INT UNSIGNED DEFAULT 0,

settings JSON,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE,

INDEX idx_lesson_order (lesson_id, sort_order)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

7.2.2 Course Structure

\-- Programs (Learning Paths)

CREATE TABLE programs (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

code VARCHAR(20) UNIQUE NOT NULL,

name VARCHAR(255) NOT NULL,

description TEXT,

thumbnail VARCHAR(255),

duration_hours DECIMAL(6,1),

status ENUM('draft', 'published', 'archived') DEFAULT 'draft',

is_sequential BOOLEAN DEFAULT TRUE,

created_by INT UNSIGNED,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

deleted_at TIMESTAMP NULL,

FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,

INDEX idx_status (status)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Courses Table

CREATE TABLE courses (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

program_id INT UNSIGNED NULL,

organization_id INT UNSIGNED NULL,

code VARCHAR(20) UNIQUE NOT NULL,

name VARCHAR(255) NOT NULL,

description TEXT,

short_description VARCHAR(500),

thumbnail VARCHAR(255),

duration_hours DECIMAL(6,1),

pass_percentage DECIMAL(5,2) DEFAULT 50.00,

category VARCHAR(100),

tags JSON,

prerequisites JSON,

visibility ENUM('public', 'private', 'organization') DEFAULT 'private',

enrollment_type ENUM('open', 'approval', 'invite') DEFAULT 'approval',

capacity INT UNSIGNED NULL,

status ENUM('draft', 'published', 'archived') DEFAULT 'draft',

is_sequential BOOLEAN DEFAULT TRUE,

allow_late_submission BOOLEAN DEFAULT TRUE,

certificate_template_id INT UNSIGNED NULL,

created_by INT UNSIGNED,

published_at TIMESTAMP NULL,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

deleted_at TIMESTAMP NULL,

FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE SET NULL,

FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE SET NULL,

FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,

INDEX idx_status (status),

INDEX idx_visibility (visibility),

INDEX idx_program (program_id),

FULLTEXT idx_search (name, description)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Program Courses (Order in Learning Path)

CREATE TABLE program_courses (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

program_id INT UNSIGNED NOT NULL,

course_id INT UNSIGNED NOT NULL,

sort_order INT UNSIGNED DEFAULT 0,

is_required BOOLEAN DEFAULT TRUE,

FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE CASCADE,

FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,

UNIQUE KEY unique_program_course (program_id, course_id)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Modules Table

CREATE TABLE modules (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

course_id INT UNSIGNED NOT NULL,

name VARCHAR(255) NOT NULL,

description TEXT,

sort_order INT UNSIGNED DEFAULT 0,

duration_minutes INT UNSIGNED,

unlock_date TIMESTAMP NULL,

status ENUM('draft', 'published') DEFAULT 'draft',

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,

INDEX idx_course_order (course_id, sort_order)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Lessons Table

CREATE TABLE lessons (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

module_id INT UNSIGNED NOT NULL,

name VARCHAR(255) NOT NULL,

description TEXT,

sort_order INT UNSIGNED DEFAULT 0,

duration_minutes INT UNSIGNED,

is_previewable BOOLEAN DEFAULT FALSE,

status ENUM('draft', 'published') DEFAULT 'draft',

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE CASCADE,

INDEX idx_module_order (module_id, sort_order)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Content Blocks Table

CREATE TABLE content_blocks (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

lesson_id INT UNSIGNED NOT NULL,

type ENUM('text', 'video', 'image', 'document', 'audio', 'embed', 'download') NOT NULL,

title VARCHAR(255),

content LONGTEXT,

file_path VARCHAR(500),

file_name VARCHAR(255),

file_size INT UNSIGNED,

mime_type VARCHAR(100),

external_url VARCHAR(500),

sort_order INT UNSIGNED DEFAULT 0,

settings JSON,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE,

INDEX idx_lesson_order (lesson_id, sort_order)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

7.2.3 Assessments

\-- Assessments Table

CREATE TABLE assessments (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

course_id INT UNSIGNED NOT NULL,

module_id INT UNSIGNED NULL,

lesson_id INT UNSIGNED NULL,

name VARCHAR(255) NOT NULL,

description TEXT,

type ENUM('quiz', 'assignment', 'exam', 'survey') NOT NULL,

duration_minutes INT UNSIGNED NULL,

pass_percentage DECIMAL(5,2) DEFAULT 50.00,

max_attempts INT UNSIGNED DEFAULT 1,

shuffle_questions BOOLEAN DEFAULT FALSE,

shuffle_answers BOOLEAN DEFAULT FALSE,

show_results ENUM('immediately', 'after_due', 'manually', 'never') DEFAULT 'immediately',

show_correct_answers BOOLEAN DEFAULT TRUE,

available_from TIMESTAMP NULL,

available_until TIMESTAMP NULL,

late_submission_allowed BOOLEAN DEFAULT FALSE,

late_penalty_percent DECIMAL(5,2) DEFAULT 0.00,

status ENUM('draft', 'published', 'archived') DEFAULT 'draft',

created_by INT UNSIGNED,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,

FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE SET NULL,

FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE SET NULL,

FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,

INDEX idx_course (course_id),

INDEX idx_type (type)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Questions Table

CREATE TABLE questions (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

assessment_id INT UNSIGNED NOT NULL,

type ENUM('multiple_choice', 'multiple_select', 'true_false', 'short_answer', 'essay', 'matching', 'fill_blank', 'file_upload') NOT NULL,

question_text LONGTEXT NOT NULL,

explanation TEXT,

points DECIMAL(6,2) DEFAULT 1.00,

sort_order INT UNSIGNED DEFAULT 0,

is_required BOOLEAN DEFAULT TRUE,

settings JSON,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

FOREIGN KEY (assessment_id) REFERENCES assessments(id) ON DELETE CASCADE,

INDEX idx_assessment_order (assessment_id, sort_order)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Answer Options Table

CREATE TABLE answer_options (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

question_id INT UNSIGNED NOT NULL,

option_text TEXT NOT NULL,

is_correct BOOLEAN DEFAULT FALSE,

sort_order INT UNSIGNED DEFAULT 0,

match_pair VARCHAR(255),

feedback TEXT,

FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE,

INDEX idx_question (question_id)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Assessment Submissions

CREATE TABLE assessment_submissions (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

assessment_id INT UNSIGNED NOT NULL,

user_id INT UNSIGNED NOT NULL,

enrollment_id INT UNSIGNED NOT NULL,

attempt_number INT UNSIGNED DEFAULT 1,

status ENUM('in_progress', 'submitted', 'graded', 'returned') DEFAULT 'in_progress',

started_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

submitted_at TIMESTAMP NULL,

graded_at TIMESTAMP NULL,

graded_by INT UNSIGNED NULL,

score DECIMAL(6,2) NULL,

max_score DECIMAL(6,2) NULL,

percentage DECIMAL(5,2) NULL,

passed BOOLEAN NULL,

feedback TEXT,

time_spent_seconds INT UNSIGNED,

is_late BOOLEAN DEFAULT FALSE,

FOREIGN KEY (assessment_id) REFERENCES assessments(id) ON DELETE CASCADE,

FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,

FOREIGN KEY (enrollment_id) REFERENCES enrollments(id) ON DELETE CASCADE,

FOREIGN KEY (graded_by) REFERENCES users(id) ON DELETE SET NULL,

INDEX idx_user_assessment (user_id, assessment_id),

INDEX idx_status (status)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Question Responses

CREATE TABLE question_responses (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

submission_id INT UNSIGNED NOT NULL,

question_id INT UNSIGNED NOT NULL,

response_text LONGTEXT,

selected_options JSON,

file_path VARCHAR(500),

file_name VARCHAR(255),

points_earned DECIMAL(6,2) NULL,

is_correct BOOLEAN NULL,

feedback TEXT,

graded_at TIMESTAMP NULL,

FOREIGN KEY (submission_id) REFERENCES assessment_submissions(id) ON DELETE CASCADE,

FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE,

INDEX idx_submission (submission_id)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

7.2.4 Enrollments & Progress

\-- Cohorts Table

CREATE TABLE cohorts (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

program_id INT UNSIGNED NULL,

course_id INT UNSIGNED NULL,

name VARCHAR(255) NOT NULL,

description TEXT,

start_date DATE NOT NULL,

end_date DATE,

capacity INT UNSIGNED,

status ENUM('upcoming', 'active', 'completed', 'cancelled') DEFAULT 'upcoming',

created_by INT UNSIGNED,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE SET NULL,

FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL,

FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,

INDEX idx_status (status)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Enrollments Table

CREATE TABLE enrollments (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

user_id INT UNSIGNED NOT NULL,

course_id INT UNSIGNED NOT NULL,

cohort_id INT UNSIGNED NULL,

organization_id INT UNSIGNED NULL,

enrolled_by INT UNSIGNED,

status ENUM('pending', 'active', 'completed', 'dropped', 'expired') DEFAULT 'pending',

progress_percentage DECIMAL(5,2) DEFAULT 0.00,

enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

started_at TIMESTAMP NULL,

completed_at TIMESTAMP NULL,

expires_at TIMESTAMP NULL,

final_grade DECIMAL(5,2) NULL,

completion_certificate_id INT UNSIGNED NULL,

notes TEXT,

FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,

FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,

FOREIGN KEY (cohort_id) REFERENCES cohorts(id) ON DELETE SET NULL,

FOREIGN KEY (organization_id) REFERENCES organizations(id) ON DELETE SET NULL,

FOREIGN KEY (enrolled_by) REFERENCES users(id) ON DELETE SET NULL,

UNIQUE KEY unique_enrollment (user_id, course_id, cohort_id),

INDEX idx_user (user_id),

INDEX idx_course (course_id),

INDEX idx_status (status)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Lesson Progress

CREATE TABLE lesson_progress (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

enrollment_id INT UNSIGNED NOT NULL,

lesson_id INT UNSIGNED NOT NULL,

status ENUM('not_started', 'in_progress', 'completed') DEFAULT 'not_started',

progress_percentage DECIMAL(5,2) DEFAULT 0.00,

time_spent_seconds INT UNSIGNED DEFAULT 0,

started_at TIMESTAMP NULL,

completed_at TIMESTAMP NULL,

last_accessed_at TIMESTAMP NULL,

FOREIGN KEY (enrollment_id) REFERENCES enrollments(id) ON DELETE CASCADE,

FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE,

UNIQUE KEY unique_progress (enrollment_id, lesson_id),

INDEX idx_enrollment (enrollment_id)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

7.2.5 Scheduling & Attendance

\-- Training Sessions

CREATE TABLE training_sessions (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

course_id INT UNSIGNED NOT NULL,

cohort_id INT UNSIGNED NULL,

trainer_id INT UNSIGNED NOT NULL,

title VARCHAR(255) NOT NULL,

description TEXT,

type ENUM('face_to_face', 'online', 'hybrid') NOT NULL,

location VARCHAR(255),

meeting_link VARCHAR(500),

meeting_id VARCHAR(100),

session_date DATE NOT NULL,

start_time TIME NOT NULL,

end_time TIME NOT NULL,

capacity INT UNSIGNED,

recurring_pattern ENUM('none', 'daily', 'weekly', 'monthly') DEFAULT 'none',

recurring_until DATE NULL,

parent_session_id INT UNSIGNED NULL,

status ENUM('scheduled', 'in_progress', 'completed', 'cancelled') DEFAULT 'scheduled',

notes TEXT,

created_by INT UNSIGNED,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,

FOREIGN KEY (cohort_id) REFERENCES cohorts(id) ON DELETE SET NULL,

FOREIGN KEY (trainer_id) REFERENCES users(id) ON DELETE CASCADE,

FOREIGN KEY (parent_session_id) REFERENCES training_sessions(id) ON DELETE SET NULL,

FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,

INDEX idx_date (session_date),

INDEX idx_trainer (trainer_id),

INDEX idx_course (course_id)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Session Attendance

CREATE TABLE session_attendance (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

session_id INT UNSIGNED NOT NULL,

user_id INT UNSIGNED NOT NULL,

status ENUM('present', 'absent', 'late', 'excused') DEFAULT 'absent',

check_in_time TIMESTAMP NULL,

check_out_time TIMESTAMP NULL,

notes TEXT,

marked_by INT UNSIGNED,

marked_at TIMESTAMP NULL,

FOREIGN KEY (session_id) REFERENCES training_sessions(id) ON DELETE CASCADE,

FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,

FOREIGN KEY (marked_by) REFERENCES users(id) ON DELETE SET NULL,

UNIQUE KEY unique_attendance (session_id, user_id),

INDEX idx_session (session_id),

INDEX idx_user (user_id)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

7.2.6 Certificates

\-- Certificate Templates

CREATE TABLE certificate_templates (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

name VARCHAR(255) NOT NULL,

description TEXT,

background_image VARCHAR(500),

html_template LONGTEXT NOT NULL,

css_styles LONGTEXT,

orientation ENUM('landscape', 'portrait') DEFAULT 'landscape',

paper_size ENUM('A4', 'Letter') DEFAULT 'A4',

is_default BOOLEAN DEFAULT FALSE,

status ENUM('active', 'inactive') DEFAULT 'active',

created_by INT UNSIGNED,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Certificates Issued

CREATE TABLE certificates (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

certificate_number VARCHAR(50) UNIQUE NOT NULL,

user_id INT UNSIGNED NOT NULL,

course_id INT UNSIGNED NULL,

program_id INT UNSIGNED NULL,

enrollment_id INT UNSIGNED NULL,

template_id INT UNSIGNED NOT NULL,

issued_date DATE NOT NULL,

expiry_date DATE NULL,

final_grade DECIMAL(5,2),

completion_hours DECIMAL(6,1),

trainer_name VARCHAR(255),

trainer_signature VARCHAR(500),

qr_code VARCHAR(500),

file_path VARCHAR(500),

metadata JSON,

status ENUM('active', 'revoked', 'expired') DEFAULT 'active',

issued_by INT UNSIGNED,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,

FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL,

FOREIGN KEY (program_id) REFERENCES programs(id) ON DELETE SET NULL,

FOREIGN KEY (enrollment_id) REFERENCES enrollments(id) ON DELETE SET NULL,

FOREIGN KEY (template_id) REFERENCES certificate_templates(id) ON DELETE RESTRICT,

FOREIGN KEY (issued_by) REFERENCES users(id) ON DELETE SET NULL,

INDEX idx_certificate_number (certificate_number),

INDEX idx_user (user_id)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

7.2.7 Notifications & Activity

\-- Notifications

CREATE TABLE notifications (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

user_id INT UNSIGNED NOT NULL,

type VARCHAR(50) NOT NULL,

title VARCHAR(255) NOT NULL,

message TEXT NOT NULL,

data JSON,

link VARCHAR(500),

is_read BOOLEAN DEFAULT FALSE,

read_at TIMESTAMP NULL,

sent_via_email BOOLEAN DEFAULT FALSE,

email_sent_at TIMESTAMP NULL,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,

INDEX idx_user_read (user_id, is_read),

INDEX idx_created (created_at)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Activity Log

CREATE TABLE activity_logs (

id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

user_id INT UNSIGNED NULL,

action VARCHAR(100) NOT NULL,

model_type VARCHAR(100),

model_id INT UNSIGNED,

description TEXT,

old_values JSON,

new_values JSON,

ip_address VARCHAR(45),

user_agent VARCHAR(500),

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,

INDEX idx_user (user_id),

INDEX idx_model (model_type, model_id),

INDEX idx_created (created_at)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Announcements

CREATE TABLE announcements (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

course_id INT UNSIGNED NULL,

title VARCHAR(255) NOT NULL,

content LONGTEXT NOT NULL,

type ENUM('info', 'warning', 'urgent') DEFAULT 'info',

is_pinned BOOLEAN DEFAULT FALSE,

publish_at TIMESTAMP NULL,

expires_at TIMESTAMP NULL,

send_email BOOLEAN DEFAULT FALSE,

created_by INT UNSIGNED,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,

FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,

INDEX idx_course (course_id),

INDEX idx_publish (publish_at)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

7.2.8 Resources & Files

\-- Resources Library

CREATE TABLE resources (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

course_id INT UNSIGNED NULL,

folder_id INT UNSIGNED NULL,

name VARCHAR(255) NOT NULL,

description TEXT,

file_path VARCHAR(500),

file_name VARCHAR(255),

file_size BIGINT UNSIGNED,

mime_type VARCHAR(100),

external_url VARCHAR(500),

download_count INT UNSIGNED DEFAULT 0,

visibility ENUM('public', 'course', 'restricted') DEFAULT 'course',

uploaded_by INT UNSIGNED,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE SET NULL,

FOREIGN KEY (folder_id) REFERENCES resource_folders(id) ON DELETE SET NULL,

FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL,

INDEX idx_course (course_id)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

\-- Resource Folders

CREATE TABLE resource_folders (

id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

parent_id INT UNSIGNED NULL,

name VARCHAR(255) NOT NULL,

course_id INT UNSIGNED NULL,

created_by INT UNSIGNED,

created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

FOREIGN KEY (parent_id) REFERENCES resource_folders(id) ON DELETE CASCADE,

FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,

FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

7.3 Seed Data

\-- Default Roles

INSERT INTO roles (name, display_name, description, is_system) VALUES

('admin', 'System Administrator', 'Full system access', TRUE),

('program_manager', 'Program Manager', 'Manage programs and courses', TRUE),

('trainer', 'Trainer/Instructor', 'Deliver training and grade assessments', TRUE),

('content_creator', 'Content Creator', 'Create and edit course content', TRUE),

('org_admin', 'Organization Administrator', 'Manage organization users and view reports', TRUE),

('org_manager', 'Organization Manager', 'Manage team enrollments', TRUE),

('learner', 'Learner', 'Access enrolled courses and complete training', TRUE);

\-- Default Permissions (subset)

INSERT INTO permissions (name, display_name, module) VALUES

\-- User Management

('users.view', 'View Users', 'users'),

('users.create', 'Create Users', 'users'),

('users.edit', 'Edit Users', 'users'),

('users.delete', 'Delete Users', 'users'),

\-- Course Management

('courses.view', 'View Courses', 'courses'),

('courses.create', 'Create Courses', 'courses'),

('courses.edit', 'Edit Courses', 'courses'),

('courses.delete', 'Delete Courses', 'courses'),

('courses.publish', 'Publish Courses', 'courses'),

\-- Enrollments

('enrollments.view', 'View Enrollments', 'enrollments'),

('enrollments.create', 'Create Enrollments', 'enrollments'),

('enrollments.edit', 'Edit Enrollments', 'enrollments'),

('enrollments.delete', 'Delete Enrollments', 'enrollments'),

\-- Assessments

('assessments.view', 'View Assessments', 'assessments'),

('assessments.create', 'Create Assessments', 'assessments'),

('assessments.edit', 'Edit Assessments', 'assessments'),

('assessments.grade', 'Grade Assessments', 'assessments'),

\-- Reports

('reports.view_all', 'View All Reports', 'reports'),

('reports.view_own', 'View Own Reports', 'reports'),

('reports.export', 'Export Reports', 'reports'),

\-- Settings

('settings.view', 'View Settings', 'settings'),

('settings.edit', 'Edit Settings', 'settings');

**8\. Security Requirements**

**8.1 Authentication Security**

| **Requirement** | **Implementation** |
| --- | --- |
| Password Hashing | bcrypt with cost factor 12 |
| Password Policy | Min 8 chars, uppercase, number, special char |
| Session Management | PHP native sessions with secure flags |
| Session Timeout | 30 minutes inactivity |
| Remember Me | Secure token with 30-day expiry |
| Account Lockout | 5 failed attempts = 30 min lockout |
| Email Verification | Required for new accounts |
| Password Reset | Secure token valid for 1 hour |

**8.2 Authorization Security**

// Example RBAC Implementation

class Authorization {

public function hasPermission(User \$user, string \$permission): bool {

// Get all user roles

\$roles = \$user->getRoles();

foreach (\$roles as \$role) {

\$permissions = \$role->getPermissions();

if (in_array(\$permission, \$permissions)) {

return true;

}

}

return false;

}

public function canAccessCourse(User \$user, Course \$course): bool {

// Admin can access all

if (\$this->hasRole(\$user, 'admin')) {

return true;

}

// Check enrollment

if (\$this->isEnrolled(\$user, \$course)) {

return true;

}

// Check if trainer

if (\$this->isTrainerFor(\$user, \$course)) {

return true;

}

// Check organization access

if (\$course->organization_id === \$user->organization_id) {

return true;

}

return false;

}

}

**8.3 Data Security**

| **Area** | **Protection** |
| --- | --- |
| SQL Injection | PDO prepared statements only |
| XSS Prevention | htmlspecialchars() output escaping |
| CSRF Protection | Token per session, validate on POST |
| File Upload | Whitelist extensions, scan uploads, store outside webroot |
| Input Validation | Server-side validation for all inputs |
| Output Encoding | Context-appropriate encoding |

**8.4 CSRF Implementation**

// CSRF Token Generation

class Csrf {

public static function generateToken(): string {

if (empty(\$\_SESSION\['csrf_token'\])) {

\$\_SESSION\['csrf_token'\] = bin2hex(random_bytes(32));

}

return \$\_SESSION\['csrf_token'\];

}

public static function validateToken(string \$token): bool {

return hash_equals(\$\_SESSION\['csrf_token'\] ?? '', \$token);

}

public static function getField(): string {

return '<input type="hidden" name="csrf_token" value="' .

self::generateToken() . '">';

}

}

8.5 File Upload Security

class FileUploader {

private array \$allowedExtensions = \[

'jpg', 'jpeg', 'png', 'gif', 'pdf', 'doc', 'docx',

'ppt', 'pptx', 'xls', 'xlsx', 'mp3', 'mp4', 'zip'

\];

private int \$maxFileSize = 104857600; // 100MB

public function upload(array \$file, string \$directory): array {

// Validate file

\$this->validateFile(\$file);

// Generate safe filename

\$extension = strtolower(pathinfo(\$file\['name'\], PATHINFO_EXTENSION));

\$newFilename = bin2hex(random_bytes(16)) . '.' . \$extension;

// Move to storage (outside webroot)

\$storagePath = STORAGE_PATH . '/uploads/' . \$directory;

if (!is_dir(\$storagePath)) {

mkdir(\$storagePath, 0755, true);

}

\$fullPath = \$storagePath . '/' . \$newFilename;

if (!move_uploaded_file(\$file\['tmp_name'\], \$fullPath)) {

throw new Exception('Failed to upload file');

}

return \[

'path' => \$directory . '/' . \$newFilename,

'name' => \$file\['name'\],

'size' => \$file\['size'\],

'mime' => \$file\['type'\]

\];

}

private function validateFile(array \$file): void {

// Check for errors

if (\$file\['error'\] !== UPLOAD_ERR_OK) {

throw new Exception('Upload error: ' . \$file\['error'\]);

}

// Check size

if (\$file\['size'\] > \$this->maxFileSize) {

throw new Exception('File exceeds maximum size');

}

// Check extension

\$extension = strtolower(pathinfo(\$file\['name'\], PATHINFO_EXTENSION));

if (!in_array(\$extension, \$this->allowedExtensions)) {

throw new Exception('File type not allowed');

}

// Verify MIME type matches extension

\$finfo = new finfo(FILEINFO_MIME_TYPE);

\$mimeType = \$finfo->file(\$file\['tmp_name'\]);

// Additional MIME type validation...

}

}

8.6 HTTPS Configuration

\# Force HTTPS (Apache)

&lt;VirtualHost \*:80&gt;

ServerName training.sci-bono.co.za

Redirect permanent / https://training.sci-bono.co.za/

&lt;/VirtualHost&gt;

&lt;VirtualHost \*:443&gt;

ServerName training.sci-bono.co.za

DocumentRoot /var/www/sci-bono-tms/public

SSLEngine on

SSLCertificateFile /etc/ssl/certs/sci-bono.crt

SSLCertificateKeyFile /etc/ssl/private/sci-bono.key

\# Security Headers

Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"

Header always set X-Content-Type-Options "nosniff"

Header always set X-Frame-Options "SAMEORIGIN"

Header always set X-XSS-Protection "1; mode=block"

Header always set Content-Security-Policy "default-src 'self'; script-src 'self' 'unsafe-inline' cdnjs.cloudflare.com; style-src 'self' 'unsafe-inline' fonts.googleapis.com; font-src 'self' fonts.gstatic.com; img-src 'self' data:;"

&lt;/VirtualHost&gt;

**9\. UI/UX Specifications**

**9.1 Design System (Use the Provide design-system.html)**

**9.1.1 Color Palette**

**9.1.3 Spacing System**

**9.2 Component Library**

**9.2.1 Buttons**

**9.2.2 Form Elements**

**9.2.3 Cards**

**9.3 Page Layouts**

**9.3.1 Main Layout Structure**

**&lt;!DOCTYPE html&gt;**

**&lt;html lang="en"&gt;**

**&lt;head&gt;**

**&lt;meta charset="UTF-8"&gt;**

**&lt;meta name="viewport" content="width=device-width, initial-scale=1.0"&gt;**

**&lt;title&gt;&lt;?= \$pageTitle ?&gt; - Sci-Bono TMS&lt;/title&gt;**

**&lt;link rel="stylesheet" href="/assets/css/main.css"&gt;**

**&lt;/head&gt;**

**&lt;body class="<?= \$bodyClass ?? '' ?&gt;">**

**&lt;!-- Skip Link for Accessibility --&gt;**

**&lt;a href="#main-content" class="skip-link"&gt;Skip to main content&lt;/a&gt;**

**&lt;!-- Sidebar Navigation --&gt;**

**&lt;aside class="sidebar" id="sidebar"&gt;**

**&lt;div class="sidebar-header"&gt;**

**&lt;img src="/assets/images/logo.svg" alt="Sci-Bono" class="logo"&gt;**

**&lt;/div&gt;**

**&lt;nav class="sidebar-nav"&gt;**

**&lt;!-- Navigation Items --&gt;**

**&lt;/nav&gt;**

**&lt;div class="sidebar-footer"&gt;**

**&lt;!-- User Menu --&gt;**

**&lt;/div&gt;**

**&lt;/aside&gt;**

**&lt;!-- Main Content Area --&gt;**

**&lt;div class="main-wrapper"&gt;**

**&lt;!-- Top Header --&gt;**

**&lt;header class="main-header"&gt;**

**&lt;button class="sidebar-toggle" id="sidebarToggle"&gt;**

**&lt;span class="sr-only"&gt;Toggle sidebar&lt;/span&gt;**

**&lt;/button&gt;**

**&lt;div class="header-search"&gt;**

**&lt;!-- Global Search --&gt;**

**&lt;/div&gt;**

**&lt;div class="header-actions"&gt;**

**&lt;button class="notification-btn"&gt;**

**&lt;span class="notification-count"&gt;3&lt;/span&gt;**

**&lt;/button&gt;**

**&lt;div class="user-dropdown"&gt;**

**&lt;!-- User Menu --&gt;**

**&lt;/div&gt;**

**&lt;/div&gt;**

**&lt;/header&gt;**

**&lt;!-- Page Content --&gt;**

**&lt;main class="main-content" id="main-content"&gt;**

**&lt;!-- Breadcrumb --&gt;**

**&lt;nav class="breadcrumb"&gt;**

**&lt;!-- Breadcrumb items --&gt;**

**&lt;/nav&gt;**

**&lt;!-- Page Header --&gt;**

**&lt;div class="page-header"&gt;**

**&lt;h1 class="page-title"&gt;&lt;?= \$pageTitle ?&gt;&lt;/h1&gt;**

**&lt;div class="page-actions"&gt;**

**&lt;!-- Page-specific actions --&gt;**

**&lt;/div&gt;**

**&lt;/div&gt;**

**&lt;!-- Page Body --&gt;**

**&lt;div class="page-body"&gt;**

**&lt;?= \$content ?&gt;**

**&lt;/div&gt;**

**&lt;/main&gt;**

**&lt;/div&gt;**

**&lt;!-- Scripts --&gt;**

**&lt;script src="/assets/js/vendor/gsap.min.js"&gt;&lt;/script&gt;**

**&lt;script src="/assets/js/app.js"&gt;&lt;/script&gt;**

**&lt;/body&gt;**

**&lt;/html&gt;**

**\`\`\`**

**\### 9.4 Key Page Wireframes**

**\#### 9.4.1 Learner Dashboard**

**\`\`\`**

**┌──────────────────────────────────────────────────────────────────────────┐**

**│ ┌──────────┐ 🔔 👤 John Doe ▾│**

**│ │ LOGO │ \[Search courses...\] │**

**│ └──────────┘ │**

**├────────────────┬─────────────────────────────────────────────────────────┤**

**│ │ │**

**│ 📊 Dashboard │ Welcome back, John! │**

**│ 📚 My Courses │ ──────────────────────────────────────────────────── │**

**│ 📅 Schedule │ │**

**│ 📜 Certificates│ ┌─────────────────────────────────────────────────┐ │**

**│ 👤 Profile │ │ CONTINUE LEARNING │ │**

**│ │ ├─────────────────────────────────────────────────┤ │**

**│ │ │ ┌─────────┐ Computer Literacy \[75%\] │ │**

**│ │ │ │ IMG │ Module 4: PowerPoint │ │**

**│ │ │ └─────────┘ Last accessed: 2 hours ago │ │**

**│ │ │ \[Continue →\] │ │**

**│ │ └─────────────────────────────────────────────────┘ │**

**│ │ │**

**│ │ MY COURSES │**

**│ │ ┌────────────┐ ┌────────────┐ ┌────────────┐ │**

**│ │ │ IMG │ │ IMG │ │ IMG │ │**

**│ │ │ │ │ │ │ │ │**

**│ │ │ Computer │ │ Scratch │ │ 3D Design │ │**

**│ │ │ Literacy │ │ Program. │ │ (Blender) │ │**

**│ │ │ ████████░░ │ │ ██████░░░░ │ │ ░░░░░░░░░░ │ │**

**│ │ │ 75% │ │ 60% │ │ 0% │ │**

**│ │ └────────────┘ └────────────┘ └────────────┘ │**

**│ │ │**

**│ │ UPCOMING SESSIONS │**

**│ │ ┌─────────────────────────────────────────────────┐ │**

**│ │ │ 📍 Dec 02, 10:00 AM - Scratch: Module 3 │ │**

**│ │ │ Location: Dell Solar Lab - Mapetla │ │**

**│ │ ├─────────────────────────────────────────────────┤ │**

**│ │ │ 💻 Dec 05, 2:00 PM - Computer Literacy Quiz │ │**

**│ │ │ Online Assessment │ │**

**│ │ └─────────────────────────────────────────────────┘ │**

**│ │ │**

**└────────────────┴─────────────────────────────────────────────────────────┘**

**\`\`\`**

**\#### 9.4.2 Course Learning View**

**\`\`\`**

**┌──────────────────────────────────────────────────────────────────────────┐**

**│ ← Back to Courses Computer Literacy Progress: 75% │**

**├────────────────┬─────────────────────────────────────────────────────────┤**

**│ │ │**

**│ MODULES │ MODULE 4: Microsoft PowerPoint │**

**│ ────────── │ ══════════════════════════════════════════════════ │**

**│ │ │**

**│ ✓ Module 1 │ LESSON 4.2: Creating Presentations │**

**│ Basic │ ───────────────────────────────────────────────── │**

**│ Concepts │ │**

**│ │ ┌───────────────────────────────────────────────┐ │**

**│ ✓ Module 2 │ │ │ │**

**│ MS Word │ │ │ │**

**│ │ │ VIDEO PLAYER │ │**

**│ ✓ Module 3 │ │ \[15:32 / 22:45\] │ │**

**│ MS Excel │ │ │ │**

**│ │ │ │ │**

**│ ▶ Module 4 │ └───────────────────────────────────────────────┘ │**

**│ PowerPoint │ │**

**│ ├ 4.1 ✓ │ In this lesson, you will learn: │**

**│ ├ 4.2 ● │ • How to create a new presentation │**

**│ ├ 4.3 ○ │ • Adding and formatting slides │**

**│ └ Quiz ○ │ • Working with templates │**

**│ │ • Adding transitions and animations │**

**│ ○ Module 5 │ │**

**│ Internet │ ───────────────────────────────────────────────── │**

**│ │ │**

**│ ○ Module 6 │ 📎 Resources │**

**│ Assessment │ • PowerPoint Quick Reference Guide.pdf │**

**│ │ • Sample Presentation Template.pptx │**

**│ │ │**

**│ │ ───────────────────────────────────────────────── │**

**│ │ │**

**│ │ \[← Previous\] \[Mark Complete\] \[Next →\] │**

**│ │ │**

**└────────────────┴─────────────────────────────────────────────────────────┘**

**9.5 Animation Specifications (GSAP)**

**9.6 Responsive Breakpoints**

**10\. Integration Requirements**

**10.1 Email Integration**

Provider: SMTP (PHPMailer)

// Email Configuration

return \[

'driver' => 'smtp',

'host' => env('MAIL_HOST', 'smtp.gmail.com'),

'port' => env('MAIL_PORT', 587),

'encryption' => 'tls',

'username' => env('MAIL_USERNAME'),

'password' => env('MAIL_PASSWORD'),

'from' => \[

'address' => 'training@sci-bono.co.za',

'name' => 'Sci-Bono Training'

\]

\];

**Email Templates:**

- Welcome/Registration
- Password Reset
- Enrollment Confirmation
- Course Completion
- Certificate Issued
- Session Reminder
- Assessment Due
- Announcement

**10.2 Video Conferencing Integration**

**Supported Platforms:**

- Microsoft Teams (link embedding)
- Zoom (link embedding)
- Google Meet (link embedding)

_Note: No direct API integration in Phase 1. Links stored and displayed._

**10.3 Calendar Integration**

**iCal Export:**

class CalendarExporter {

public function generateIcal(array \$sessions): string {

\$ical = "BEGIN:VCALENDAR\\r\\n";

\$ical .= "VERSION:2.0\\r\\n";

\$ical .= "PRODID:-//Sci-Bono TMS//Training Sessions//EN\\r\\n";

foreach (\$sessions as \$session) {

\$ical .= "BEGIN:VEVENT\\r\\n";

\$ical .= "UID:" . \$session\['id'\] . "@tms.sci-bono.co.za\\r\\n";

\$ical .= "DTSTART:" . \$this->formatDate(\$session\['start'\]) . "\\r\\n";

\$ical .= "DTEND:" . \$this->formatDate(\$session\['end'\]) . "\\r\\n";

\$ical .= "SUMMARY:" . \$session\['title'\] . "\\r\\n";

\$ical .= "LOCATION:" . \$session\['location'\] . "\\r\\n";

\$ical .= "DESCRIPTION:" . \$session\['description'\] . "\\r\\n";

\$ical .= "END:VEVENT\\r\\n";

}

\$ical .= "END:VCALENDAR\\r\\n";

return \$ical;

}

}

**10.4 Future Integration Points (Phase 2+)**

| **Integration** | **Purpose** | **Priority** |
| --- | --- | --- |
| Cisco NetAcad API | Sync course completions | Medium |
| OneDrive/SharePoint | Document storage | Medium |
| Payment Gateway (PayFast) | Course payments | Low |
| SAQA/SETA API | Qualification verification | Low |
| SSO (Azure AD) | Enterprise login | Medium |

**11\. Deployment & Infrastructure**

**11.1 Server Requirements**

**Minimum Specifications:**

| **Component** | **Specification** |
| --- | --- |
| CPU | 4 vCPU |
| RAM | 8 GB |
| Storage | 100 GB SSD |
| Bandwidth | 5 TB/month |
| OS  | Ubuntu 22.04 LTS |

**Recommended for Production:**

| **Component** | **Specification** |
| --- | --- |
| CPU | 8 vCPU |
| RAM | 16 GB |
| Storage | 250 GB SSD |
| Bandwidth | Unmetered |
| Load Balancer | Yes |
| CDN | Cloudflare |

**11.2 Software Stack**

\# Server Software

web_server: Apache 2.4 or Nginx 1.18+

php_version: 8.0+ with extensions:

\- pdo_mysql

\- mbstring

\- json

\- xml

\- curl

\- gd

\- fileinfo

\- zip

database: MySQL 8.0 or MariaDB 10.5+

ssl: Let's Encrypt or commercial SSL

**11.3 Environment Configuration**

**.env Example:**

\# Application

APP_NAME="Sci-Bono TMS"

APP_ENV=production

APP_DEBUG=false

APP_URL=https://training.sci-bono.co.za

\# Database

DB_HOST=localhost

DB_PORT=3306

DB_DATABASE=scibono_tms

DB_USERNAME=tms_user

DB_PASSWORD=secure_password_here

\# Email

MAIL_HOST=smtp.example.com

MAIL_PORT=587

MAIL_USERNAME=training@sci-bono.co.za

MAIL_PASSWORD=email_password_here

MAIL_FROM_ADDRESS=training@sci-bono.co.za

MAIL_FROM_NAME="Sci-Bono Training"

\# Security

SESSION_LIFETIME=30

CSRF_TOKEN_EXPIRE=3600

\# File Storage

UPLOAD_MAX_SIZE=104857600

STORAGE_PATH=/var/www/storage

\# Logging

LOG_LEVEL=error

LOG_PATH=/var/log/sci-bono-tms

11.4 Deployment Process

#!/bin/bash

\# deployment.sh

\# 1. Pull latest code

cd /var/www/sci-bono-tms

git pull origin main

\# 2. Install dependencies (if using Composer)

composer install --no-dev --optimize-autoloader

\# 3. Run database migrations

php database/migrate.php

\# 4. Clear and warm cache

php bin/cache-clear.php

php bin/cache-warm.php

\# 5. Set permissions

chown -R www-data:www-data /var/www/sci-bono-tms

chmod -R 755 /var/www/sci-bono-tms

chmod -R 775 /var/www/sci-bono-tms/storage

\# 6. Restart services

systemctl reload apache2

\# or: systemctl reload nginx && systemctl reload php8.0-fpm

11.5 Backup Strategy

Backup TypeFrequencyRetentionDatabase FullDaily (2 AM)30 daysDatabase IncrementalEvery 6 hours7 daysFile StorageDaily (3 AM)30 daysSystem ConfigWeekly12 weeks

\# Database backup script

#!/bin/bash

DATE=\$(date +%Y%m%d_%H%M%S)

BACKUP_DIR=/backups/database

mysqldump -u backup_user -p'password' \\

\--single-transaction \\

\--routines \\

\--triggers \\

scibono_tms > \$BACKUP_DIR/tms_\$DATE.sql

gzip \$BACKUP_DIR/tms_\$DATE.sql

\# Remove backups older than 30 days

find \$BACKUP_DIR -name "\*.sql.gz" -mtime +30 -delete

\`\`\`

\---

\## 12. Success Metrics & KPIs

\### 12.1 System Performance KPIs

| Metric | Target | Measurement |

|--------|--------|-------------|

| Page Load Time | < 3s | Google Analytics, monitoring |

| Uptime | 99.5% | UptimeRobot |

| Error Rate | < 1% | Application logs |

| API Response Time | < 500ms | Server monitoring |

\### 12.2 User Engagement KPIs

| Metric | Target | Measurement |

|--------|--------|-------------|

| Daily Active Users | 100+ | Database queries |

| Average Session Duration | > 15 min | Analytics |

| Course Completion Rate | > 70% | System reports |

| Return User Rate | > 60% | Analytics |

\### 12.3 Business KPIs

| Metric | Target (Year 1) | Measurement |

|--------|-----------------|-------------|

| Total Registered Users | 1,000 | System count |

| Courses Hosted | 15 | System count |

| Organizations Onboarded | 5 | System count |

| Certificates Issued | 500 | System count |

| Training Hours Delivered | 5,000 | System calculation |

| Trainer Utilization | 80% | Session tracking |

\### 12.4 Quality KPIs

| Metric | Target | Measurement |

|--------|--------|-------------|

| User Satisfaction Score | > 4.0/5.0 | In-app surveys |

| Support Ticket Volume | < 50/month | Support system |

| Bug Resolution Time | < 48 hours | Issue tracker |

| Feature Request Implementation | 2/month | Sprint tracking |

\---

\## 13. Project Timeline

\### 13.1 Phase 1: Foundation (12 weeks)

\`\`\`

Week 1-2: Project Setup

├── Environment setup

├── Database schema implementation

├── Core authentication system

└── Base UI components

Week 3-4: User Management

├── Registration/login flows

├── Role-based access control

├── Profile management

└── Organization structure

Week 5-6: Course Management

├── Course CRUD operations

├── Module/Lesson structure

├── Content block system

└── File upload handling

Week 7-8: Learning Experience

├── Course enrollment

├── Progress tracking

├── Learning interface

└── Resource library

Week 9-10: Assessments

├── Quiz builder

├── Question types

├── Submission handling

├── Grading system

Week 11-12: Testing & Launch

├── Integration testing

├── User acceptance testing

├── Bug fixes

├── Production deployment

└── Dell Solar Lab program upload

\`\`\`

\### 13.2 Phase 2: Enhancement (8 weeks)

\`\`\`

Week 13-14: Scheduling & Attendance

├── Session management

├── Calendar integration

├── Attendance tracking

└── Email reminders

Week 15-16: Certificates & Reporting

├── Certificate templates

├── PDF generation

├── Dashboard analytics

├── Report builder

Week 17-18: Organization Portal

├── Organization dashboard

├── Bulk enrollment

├── Organization reports

└── Branded experience

Week 19-20: Polish & Optimization

├── Performance optimization

├── UI/UX refinements

├── Mobile responsiveness

└── Documentation

\`\`\`

\### 13.3 Phase 3: Scale (Ongoing)

\- Additional course programs

\- Advanced analytics

\- API development

\- Integration with external systems

\- Mobile app consideration

\### 13.4 Gantt Chart Overview

\`\`\`

2025-2026 Timeline:

Dec Jan Feb Mar Apr May Jun Jul Aug

Phase 1: Foundation |████████████████████████████|

Phase 2: Enhancement |████████████████|

Phase 3: Scale |→

Milestones:

\- M1: Core system live - End Feb 2026

\- M2: Dell Solar Lab launched - Mar 2026

\- M3: First external org - May 2026

\- M4: Full feature complete - Jul 2026

\`\`\`

\---

\## 14. Risks & Mitigations

\### 14.1 Technical Risks

| Risk | Probability | Impact | Mitigation |

|------|-------------|--------|------------|

| Database performance issues | Medium | High | Index optimization, query caching |

| File storage capacity | Low | Medium | Cloud storage option, monitoring |

| Security vulnerabilities | Low | High | Regular audits, updates, OWASP guidelines |

| Browser compatibility | Low | Medium | Progressive enhancement, testing |

| Server downtime | Low | High | Backup server, monitoring alerts |

\### 14.2 Project Risks

| Risk | Probability | Impact | Mitigation |

|------|-------------|--------|------------|

| Scope creep | High | High | Strict change control, MVP focus |

| Resource constraints | Medium | Medium | Prioritization, phased approach |

| Stakeholder availability | Medium | Medium | Scheduled reviews, async communication |

| Timeline delays | Medium | Medium | Buffer time, weekly progress tracking |

| Content readiness | Medium | High | Parallel content development |

\### 14.3 Business Risks

| Risk | Probability | Impact | Mitigation |

|------|-------------|--------|------------|

| Low user adoption | Medium | High | User training, change management |

| Organization resistance | Medium | Medium | Executive sponsorship, pilot program |

| Budget constraints | Medium | Medium | Phased investment, open-source focus |

| Competition from existing LMS | Low | Medium | Custom features, integration |

\### 14.4 Risk Matrix

\`\`\`

IMPACT

Low Medium High

Low │ 1 │ 2 │ 3 │

PROBABILITY ─────────────────────────────

Medium │ 2 │ 3 │ 4 │

├──────┼────────┼──────┤

High │ 3 │ 4 │ 5 │

└──────┴────────┴──────┘

Legend:

1-2: Monitor

3: Mitigate

4-5: Immediate action required

**15\. Appendices**

**Appendix A: Dell Solar Lab Training Program Content Mapping**

| **Program** | **Modules** | **Hours** | **Assessments** |
| --- | --- | --- | --- |
| Computer Literacy | 6   | 26  | 6 quizzes, 1 final project |
| Scratch Programming | 6   | 20  | 5 quizzes, 2 projects |
| 3D Design (Blender) | 6   | 24  | 4 quizzes, 3 projects |
| Robotics (LEGO Spike) | 6   | 36  | 4 quizzes, 4 challenges |

**Appendix B: Glossary**

| **Term** | **Definition** |
| --- | --- |
| TMS | Training Management System |
| LMS | Learning Management System |
| RBAC | Role-Based Access Control |
| CSRF | Cross-Site Request Forgery |
| PDO | PHP Data Objects |
| GSAP | GreenSock Animation Platform |
| WCAG | Web Content Accessibility Guidelines |

**Appendix C: Reference Documents**

-  Sci-Bono Strategic Plan 2024-2029
-  ICT & Youth Department Quarterly Reports (Q1-Q4 2024-2025)
-  Dell Solar Lab Trainers Training Plan
-  Cisco Network Academy Guidelines
-  MICT SETA Qualification Requirements

**Appendix D: Change Log**

| **Version** | **Date** | **Author** | **Changes** |
| --- | --- | --- | --- |
| 1.0 | Nov 28, 2025 | Vuks Shabe | Initial document |

**Document Sign-Off**

| **Role** | **Name** | **Signature** | **Date** |
| --- | --- | --- | --- |
| Author | Vuks Shabe | \___\___\___\____ | \___\____ |
| Reviewed By | \___\___\___\____ | \___\___\___\____ | \___\____ |
| Approved By | Anele Davids | \___\___\___\____ | \___\____ |

_End of Document_